<?php

namespace App\Services;

use App\Models\Classification;
use App\Models\Person;
use App\Models\VolunteerProfile;
use Exception;
use Illuminate\Support\Facades\DB;

class VolunteerService
{
    /**
     * Option A: Register an existing Person as Sevak / Volunteer.
     */
    public function registerExistingPerson(array $data, ?int $userId = null): VolunteerProfile
    {
        return DB::transaction(function () use ($data, $userId) {
            $person = Person::findOrFail($data['person_id']);

            // Ensure person has volunteer profile or create one
            $profile = VolunteerProfile::withTrashed()->firstOrNew(['person_id' => $person->id]);

            if ($profile->trashed()) {
                $profile->restore();
            }

            $profile->fill([
                'service_status' => $data['service_status'] ?? VolunteerProfile::STATUS_ACTIVE,
                'registration_date' => $data['registration_date'] ?? now()->toDateString(),
                'availability_notes' => $data['availability_notes'] ?? null,
                'emergency_contact_name' => $data['emergency_contact_name'] ?? null,
                'emergency_contact_relation' => $data['emergency_contact_relation'] ?? null,
                'emergency_contact_phone' => $data['emergency_contact_phone'] ?? null,
                'experience_notes' => $data['experience_notes'] ?? null,
                'remarks' => $data['remarks'] ?? null,
                'created_by' => $profile->exists ? $profile->created_by : $userId,
                'updated_by' => $userId,
            ]);
            $profile->save();

            // Sync skills / service categories
            if (isset($data['skill_ids']) && is_array($data['skill_ids'])) {
                $profile->skills()->sync($data['skill_ids']);
            }

            // Attach classifications (sevak, volunteer or both)
            $classifications = (array) ($data['classifications'] ?? ['volunteer']);
            $this->syncPersonClassifications($person, $classifications);

            AuditLogger::log(
                'register_volunteer',
                "Registered existing person {$person->name_en} ({$person->person_code}) as Sevak/Volunteer",
                $profile,
                ['person_id' => $person->id, 'classifications' => $classifications]
            );

            return $profile->load(['person', 'skills']);
        });
    }

    /**
     * Option B: Create a New Person and Register as Sevak / Volunteer in a single transaction.
     */
    public function registerNewPerson(array $personData, array $profileData, ?int $userId = null): VolunteerProfile
    {
        return DB::transaction(function () use ($personData, $profileData, $userId) {
            // Generate person code
            $personData['person_code'] = Person::generatePersonCode();
            $personData['status'] = $personData['status'] ?? 'active';
            $personData['created_by'] = $userId;
            $personData['updated_by'] = $userId;

            $person = Person::create($personData);

            // Create Volunteer Profile
            $profile = new VolunteerProfile;
            $profile->fill([
                'person_id' => $person->id,
                'service_status' => $profileData['service_status'] ?? VolunteerProfile::STATUS_ACTIVE,
                'registration_date' => $profileData['registration_date'] ?? now()->toDateString(),
                'availability_notes' => $profileData['availability_notes'] ?? null,
                'emergency_contact_name' => $profileData['emergency_contact_name'] ?? null,
                'emergency_contact_relation' => $profileData['emergency_contact_relation'] ?? null,
                'emergency_contact_phone' => $profileData['emergency_contact_phone'] ?? null,
                'experience_notes' => $profileData['experience_notes'] ?? null,
                'remarks' => $profileData['remarks'] ?? null,
                'created_by' => $userId,
                'updated_by' => $userId,
            ]);
            $profile->save();

            // Sync skills
            if (isset($profileData['skill_ids']) && is_array($profileData['skill_ids'])) {
                $profile->skills()->sync($profileData['skill_ids']);
            }

            // Attach classifications
            $classifications = (array) ($profileData['classifications'] ?? ['volunteer']);
            $this->syncPersonClassifications($person, $classifications);

            AuditLogger::log(
                'create_and_register_volunteer',
                "Created new person {$person->name_en} ({$person->person_code}) and registered as Sevak/Volunteer",
                $profile,
                ['person_id' => $person->id, 'classifications' => $classifications]
            );

            return $profile->load(['person', 'skills']);
        });
    }

    /**
     * Update Volunteer Profile.
     */
    public function updateProfile(VolunteerProfile $profile, array $data, ?int $userId = null): VolunteerProfile
    {
        return DB::transaction(function () use ($profile, $data, $userId) {
            $profile->fill([
                'registration_date' => $data['registration_date'] ?? $profile->registration_date,
                'availability_notes' => $data['availability_notes'] ?? $profile->availability_notes,
                'emergency_contact_name' => $data['emergency_contact_name'] ?? $profile->emergency_contact_name,
                'emergency_contact_relation' => $data['emergency_contact_relation'] ?? $profile->emergency_contact_relation,
                'emergency_contact_phone' => $data['emergency_contact_phone'] ?? $profile->emergency_contact_phone,
                'experience_notes' => $data['experience_notes'] ?? $profile->experience_notes,
                'remarks' => $data['remarks'] ?? $profile->remarks,
                'updated_by' => $userId,
            ]);
            $profile->save();

            // Sync skills if provided
            if (isset($data['skill_ids'])) {
                $profile->skills()->sync($data['skill_ids']);
            }

            // Sync classifications if provided
            if (isset($data['classifications'])) {
                $this->syncPersonClassifications($profile->person, (array) $data['classifications']);
            }

            // Update basic person fields if provided
            if (isset($data['person']) && is_array($data['person'])) {
                $profile->person->update($data['person']);
            }

            AuditLogger::log(
                'update_volunteer_profile',
                "Updated Sevak/Volunteer profile for {$profile->person->name_en} ({$profile->person->person_code})",
                $profile
            );

            return $profile->load(['person', 'skills']);
        });
    }

    /**
     * Update Sevak / Volunteer Service Status.
     */
    public function updateStatus(VolunteerProfile $profile, string $status, ?string $reason, int $userId): VolunteerProfile
    {
        $validStatuses = [
            VolunteerProfile::STATUS_ACTIVE,
            VolunteerProfile::STATUS_INACTIVE,
            VolunteerProfile::STATUS_SUSPENDED,
        ];

        if (! in_array($status, $validStatuses, true)) {
            throw new Exception("Invalid service status: {$status}");
        }

        $oldStatus = $profile->service_status;

        $profile->update([
            'service_status' => $status,
            'status_change_reason' => $reason,
            'status_changed_by' => $userId,
            'status_changed_at' => now(),
            'updated_by' => $userId,
        ]);

        AuditLogger::log(
            'change_volunteer_status',
            "Changed service status of {$profile->person->name_en} from {$oldStatus} to {$status}",
            $profile,
            ['old_status' => $oldStatus, 'new_status' => $status, 'reason' => $reason]
        );

        return $profile;
    }

    /**
     * Helper to sync person classifications preserving non-volunteer classifications (e.g. Donor, Resident).
     */
    protected function syncPersonClassifications(Person $person, array $targetVolunteerClassifications): void
    {
        // Get existing classifications that are NOT sevak or volunteer
        $otherClassifications = $person->classifications()
            ->whereNotIn('slug', ['sevak', 'volunteer'])
            ->pluck('classifications.id')
            ->toArray();

        // Get IDs of target volunteer classifications
        $newVolunteerIds = Classification::whereIn('slug', $targetVolunteerClassifications)
            ->pluck('id')
            ->toArray();

        $allIds = array_unique(array_merge($otherClassifications, $newVolunteerIds));
        $person->classifications()->sync($allIds);
    }
}
