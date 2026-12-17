<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttendanceReason extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'attendance_reason';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'class_id',
        'student_id',
        'reason_text',
        'file_path',
        'status',
        'submitted_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
        ];
    }

    /**
     * Get the training class associated with this absence reason.
     */
    public function trainingClass()
    {
        return $this->belongsTo(TrainingClass::class, 'class_id');
    }

    /**
     * Get the student associated with this absence reason.
     */
    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }
}
