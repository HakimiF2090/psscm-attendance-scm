<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'student';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama',
        'no',
        'email',
        'intake_id',
        'batch_id',
    ];

    /**
     * Get the user account associated with the student (mapped by matching email).
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'email', 'email');
    }

    /**
     * Get the intake that the student belongs to.
     */
    public function intake()
    {
        return $this->belongsTo(Intake::class, 'intake_id');
    }

    /**
     * Get the batch that the student belongs to.
     */
    public function batch()
    {
        return $this->belongsTo(Batch::class, 'batch_id');
    }

    /**
     * Get the attendance records for the student.
     */
    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'student_id');
    }

    /**
     * Get the attendance absence reasons submitted by the student.
     */
    public function attendanceReasons()
    {
        return $this->hasMany(AttendanceReason::class, 'student_id');
    }
}
