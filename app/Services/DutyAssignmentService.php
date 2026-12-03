<?php

namespace App\Services;

use App\Models\DutyAssignment;
use App\Models\DutyAssignmentMember;
use App\Models\Event;
use App\Models\VolunteerProfile;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DutyAssignmentService
{
    /**
     * Detect schedule conflicts for a list of people on a given date and time range.
     * Returns an array of conflicts keyed by person_id.
     */
    public function detectConflicts(array $personIds, string $date, string $startTime, string $endTime, ?int $excludeAssignmentId = null): array
    {
        if (empty($personIds)) {
            return [];
        }

        $dateOnly = substr($date, 0, 10);
        $formattedStart = strlen($startTime) === 5 ? "{$startTime}:00" : $startTime;
        $formattedEnd = strlen($endTime) === 5 ? "{$endTime}:00" : $endTime;

        $query = DB::table('duty_assignment_members as dam')
            ->join('duty_assignments as da', 'dam.duty_assignment_id', '=', 'da.id')
            ->join('people as p', 'dam.person_id', '=', 'p.id')
            ->whereIn('dam.person_id', $personIds)
            ->whereDate('da.duty_date', $dateOnly)
            ->where('da.status', '!=', DutyAssignment::STATUS_CANCELLED)
            ->whereNull('da.deleted_at')
            ->where('da.start_time', '<', $formattedEnd)
            ->where('da.end_time', '>', $formattedStart);

        if ($excludeAssignmentId) {
            $query->where('da.id', '!=', $excludeAssignmentId);
        }

        $conflicts = $query->select(
            'dam.person_id',
            'p.name_en',
            'p.name_bn',
            'p.person_code',
            'da.id as assignment_id',
            'da.assignment_code',
            'da.title_en',
            'da.start_time',
            'da.end_time'
        )->get();

        $grouped = [];
        foreach ($conflicts as $conflict) {
            $grouped[$conflict->person_id][] = $conflict;
        }

        return $grouped;
    }

    /**
     * Create a new Duty Assignment with assigned members and conflict checking.
     */
    public function createAssignment(array $data, array $memberIds, bool $overrideConflict = false, ?int $userId = null): DutyAssignment
    {
        // Validate Event eligibility: only active or upcoming events can receive duty assignments
        $event = Event::find($data['event_id'] ?? null);
        if (! $event || ! in_array($event->status, [Event::STATUS_ACTIVE, Event::STATUS_UPCOMING], true)) {
            throw ValidationException::withMessages([
                'event_id' => [__('volunteers.error_event_must_be_active_or_upcoming')],
            ]);
        }

        // Validate time
        if (strtotime($data['end_time']) <= strtotime($data['start_time'])) {
            throw ValidationException::withMessages([
                'end_time' => [__('volunteers.error_end_time_must_be_after_start_time')],
            ]);
        }

        // Validate volunteer eligibility: only active profiles can be assigned
        $inactiveVolunteers = VolunteerProfile::whereIn('person_id', $memberIds)
            ->where('service_status', '!=', VolunteerProfile::STATUS_ACTIVE)
            ->with('person')
            ->get();

        if ($inactiveVolunteers->isNotEmpty()) {
            $names = $inactiveVolunteers->pluck('person.name_en')->implode(', ');
            throw ValidationException::withMessages([
                'member_ids' => [__('volunteers.error_inactive_volunteers_cannot_be_assigned', ['names' => $names])],
            ]);
        }

        // Conflict check
        $conflicts = $this->detectConflicts($memberIds, $data['duty_date'], $data['start_time'], $data['end_time']);
        if (! empty($conflicts) && ! $overrideConflict) {
            $conflictDetails = [];
            foreach ($conflicts as $personId => $duties) {
                $dutyTitles = collect($duties)->map(fn ($d) => "{$d->title_en} ({$d->start_time}-{$d->end_time})")->implode(', ');
                $conflictDetails[] = "{$duties[0]->name_en}: {$dutyTitles}";
            }

            throw ValidationException::withMessages([
                'schedule_conflict' => [__('volunteers.error_schedule_conflict_detected', ['details' => implode(' | ', $conflictDetails)])],
            ]);
        }

        return DB::transaction(function () use ($data, $memberIds, $userId) {
            $dutyDate = Carbon::parse($data['duty_date']);
            $data['assignment_code'] = DutyAssignment::generateAssignmentCode($dutyDate);
            $data['status'] = $data['status'] ?? DutyAssignment::STATUS_SCHEDULED;
            $data['created_by'] = $userId;
            $data['updated_by'] = $userId;

            $assignment = DutyAssignment::create($data);

            // Attach members
            $memberData = [];
            foreach ($memberIds as $personId) {
                $memberData[] = [
                    'duty_assignment_id' => $assignment->id,
                    'person_id' => $personId,
                    'role' => 'member',
                    'status' => 'assigned',
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            DutyAssignmentMember::insert($memberData);

            AuditLogger::log(
                'create_duty_assignment',
                "Created duty assignment {$assignment->assignment_code}: {$assignment->title_en} on {$assignment->duty_date->toDateString()} with ".count($memberIds).' members',
                $assignment
            );

            return $assignment->load(['event', 'serviceCategory', 'assignedPeople']);
        });
    }

    /**
     * Update an existing Duty Assignment.
     */
    public function updateAssignment(DutyAssignment $assignment, array $data, ?array $memberIds = null, bool $overrideConflict = false, ?int $userId = null): DutyAssignment
    {
        if ($assignment->status === DutyAssignment::STATUS_CANCELLED) {
            throw new Exception(__('volunteers.cannot_update_cancelled_duty'));
        }

        // Validate Event eligibility: only active or upcoming events can receive duty assignments
        $targetEventId = $data['event_id'] ?? $assignment->event_id;
        $event = Event::find($targetEventId);
        if (! $event || ! in_array($event->status, [Event::STATUS_ACTIVE, Event::STATUS_UPCOMING], true)) {
            throw ValidationException::withMessages([
                'event_id' => [__('volunteers.error_event_must_be_active_or_upcoming')],
            ]);
        }

        // Validate time
        $dutyDate = $data['duty_date'] ?? $assignment->duty_date->toDateString();
        $startTime = $data['start_time'] ?? $assignment->start_time;
        $endTime = $data['end_time'] ?? $assignment->end_time;

        if (strtotime($endTime) <= strtotime($startTime)) {
            throw ValidationException::withMessages([
                'end_time' => [__('volunteers.error_end_time_must_be_after_start_time')],
            ]);
        }

        $targetMemberIds = $memberIds ?? $assignment->members()->pluck('person_id')->toArray();

        // Validate volunteer eligibility
        $inactiveVolunteers = VolunteerProfile::whereIn('person_id', $targetMemberIds)
            ->where('service_status', '!=', VolunteerProfile::STATUS_ACTIVE)
            ->with('person')
            ->get();

        if ($inactiveVolunteers->isNotEmpty()) {
            $names = $inactiveVolunteers->pluck('person.name_en')->implode(', ');
            throw ValidationException::withMessages([
                'member_ids' => [__('volunteers.error_inactive_volunteers_cannot_be_assigned', ['names' => $names])],
            ]);
        }

        // Conflict check
        $conflicts = $this->detectConflicts($targetMemberIds, $dutyDate, $startTime, $endTime, $assignment->id);
        if (! empty($conflicts) && ! $overrideConflict) {
            $conflictDetails = [];
            foreach ($conflicts as $personId => $duties) {
                $dutyTitles = collect($duties)->map(fn ($d) => "{$d->title_en} ({$d->start_time}-{$d->end_time})")->implode(', ');
                $conflictDetails[] = "{$duties[0]->name_en}: {$dutyTitles}";
            }

            throw ValidationException::withMessages([
                'schedule_conflict' => [__('volunteers.error_schedule_conflict_detected', ['details' => implode(' | ', $conflictDetails)])],
            ]);
        }

        return DB::transaction(function () use ($assignment, $data, $memberIds, $userId) {
            $data['updated_by'] = $userId;
            $assignment->update($data);

            if ($memberIds !== null) {
                // Determine removed and added members
                $currentMembers = $assignment->members()->pluck('person_id')->toArray();
                $toRemove = array_diff($currentMembers, $memberIds);
                $toAdd = array_diff($memberIds, $currentMembers);

                if (! empty($toRemove)) {
                    DutyAssignmentMember::where('duty_assignment_id', $assignment->id)
                        ->whereIn('person_id', $toRemove)
                        ->delete();
                }

                if (! empty($toAdd)) {
                    $insertData = [];
                    foreach ($toAdd as $personId) {
                        $insertData[] = [
                            'duty_assignment_id' => $assignment->id,
                            'person_id' => $personId,
                            'role' => 'member',
                            'status' => 'assigned',
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    }
                    DutyAssignmentMember::insert($insertData);
                }
            }

            AuditLogger::log(
                'update_duty_assignment',
                "Updated duty assignment {$assignment->assignment_code}: {$assignment->title_en}",
                $assignment
            );

            return $assignment->fresh(['event', 'serviceCategory', 'assignedPeople']);
        });
    }

    /**
     * Cancel a Duty Assignment with recorded reason.
     */
    public function cancelAssignment(DutyAssignment $assignment, string $reason, int $userId): DutyAssignment
    {
        if ($assignment->status === DutyAssignment::STATUS_COMPLETED) {
            throw new Exception(__('volunteers.error_cannot_cancel_completed_duty'));
        }

        $assignment->update([
            'status' => DutyAssignment::STATUS_CANCELLED,
            'cancellation_reason' => $reason,
            'cancelled_by' => $userId,
            'cancelled_at' => now(),
            'updated_by' => $userId,
        ]);

        AuditLogger::log(
            'cancel_duty_assignment',
            "Cancelled duty assignment {$assignment->assignment_code} with reason: {$reason}",
            $assignment,
            ['reason' => $reason]
        );

        return $assignment;
    }

    /**
     * Mark a Duty Assignment as Completed with notes.
     */
    public function completeAssignment(DutyAssignment $assignment, ?string $notes, int $userId): DutyAssignment
    {
        if ($assignment->status === DutyAssignment::STATUS_CANCELLED) {
            throw new Exception(__('volunteers.error_cannot_complete_cancelled_duty'));
        }

        $assignment->update([
            'status' => DutyAssignment::STATUS_COMPLETED,
            'completion_notes' => $notes,
            'completed_by' => $userId,
            'completed_at' => now(),
            'updated_by' => $userId,
        ]);

        AuditLogger::log(
            'complete_duty_assignment',
            "Marked duty assignment {$assignment->assignment_code} as completed",
            $assignment,
            ['notes' => $notes]
        );

        return $assignment;
    }
}
