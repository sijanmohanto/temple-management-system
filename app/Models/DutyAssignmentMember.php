<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DutyAssignmentMember extends Model
{
    use HasFactory;

    protected $table = 'duty_assignment_members';

    protected $fillable = [
        'duty_assignment_id',
        'person_id',
        'role',
        'status',
    ];

    /**
     * Parent duty assignment.
     */
    public function dutyAssignment(): BelongsTo
    {
        return $this->belongsTo(DutyAssignment::class, 'duty_assignment_id');
    }

    /**
     * Assigned person.
     */
    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class, 'person_id');
    }

    /**
     * Attendance recorded for this member in this assignment.
     */
    public function attendance(): HasOne
    {
        return $this->hasOne(DutyAttendance::class, 'duty_assignment_id', 'duty_assignment_id')
            ->where('duty_attendances.person_id', $this->person_id);
    }
}
