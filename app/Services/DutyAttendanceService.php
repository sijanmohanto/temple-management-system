<?php

namespace App\Services;

use App\Models\DutyAssignment;
use App\Models\DutyAttendance;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DutyAttendanceService
{
    /**
     * Record or update bulk attendance for a duty assignment.
     */
    public function recordBulkAttendance(DutyAssignment $assignment, array $records, int $userId): int
    {
        if ($assignment->status === DutyAssignment::STATUS_CANCELLED) {
            throw new Exception(__('volunteers.cannot_record_attendance_for_cancelled_duty'));
        }

        // Fetch valid assigned member person IDs
        $assignedMemberIds = $assignment->members()->pluck('person_id')->toArray();

        $savedCount = 0;

        DB::transaction(function () use ($assignment, $records, $assignedMemberIds, $userId, &$savedCount) {
            foreach ($records as $record) {
                $personId = (int) ($record['person_id'] ?? 0);

                // Validation: person must be assigned to this duty
                if (! in_array($personId, $assignedMemberIds, true)) {
                    continue;
                }

                $status = $record['attendance_status'] ?? DutyAttendance::STATUS_PRESENT;

                DutyAttendance::updateOrCreate(
                    [
                        'duty_assignment_id' => $assignment->id,
                        'person_id' => $personId,
                    ],
                    [
                        'attendance_status' => $status,
                        'check_in_time' => ! empty($record['check_in_time']) ? $record['check_in_time'] : null,
                        'check_out_time' => ! empty($record['check_out_time']) ? $record['check_out_time'] : null,
                        'remarks' => ! empty($record['remarks']) ? trim($record['remarks']) : null,
                        'recorded_by' => $userId,
                        'updated_by' => $userId,
                    ]
                );

                $savedCount++;
            }

            AuditLogger::log(
                'record_duty_attendance',
                "Recorded attendance for {$savedCount} members on duty assignment {$assignment->assignment_code}",
                $assignment,
                ['count' => $savedCount]
            );
        });

        return $savedCount;
    }

    /**
     * Quick record single attendance.
     */
    public function recordSingleAttendance(DutyAssignment $assignment, int $personId, array $data, int $userId): DutyAttendance
    {
        if ($assignment->status === DutyAssignment::STATUS_CANCELLED) {
            throw new Exception(__('volunteers.cannot_record_attendance_for_cancelled_duty'));
        }

        $isAssigned = $assignment->members()->where('person_id', $personId)->exists();
        if (! $isAssigned) {
            throw ValidationException::withMessages([
                'person_id' => [__('volunteers.error_person_not_assigned_to_this_duty')],
            ]);
        }

        $attendance = DutyAttendance::updateOrCreate(
            [
                'duty_assignment_id' => $assignment->id,
                'person_id' => $personId,
            ],
            [
                'attendance_status' => $data['attendance_status'] ?? DutyAttendance::STATUS_PRESENT,
                'check_in_time' => ! empty($data['check_in_time']) ? $data['check_in_time'] : null,
                'check_out_time' => ! empty($data['check_out_time']) ? $data['check_out_time'] : null,
                'remarks' => ! empty($data['remarks']) ? trim($data['remarks']) : null,
                'recorded_by' => $userId,
                'updated_by' => $userId,
            ]
        );

        AuditLogger::log(
            'record_single_duty_attendance',
            "Recorded {$attendance->attendance_status} attendance for person ID {$personId} on duty {$assignment->assignment_code}",
            $attendance
        );

        return $attendance;
    }
}
