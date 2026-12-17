<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'attendance';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'class_id',
        'student_id',
        'status',
    ];

    /**
     * Get the training class associated with this attendance record.
     */
    public function trainingClass()
    {
        return $this->belongsTo(TrainingClass::class, 'class_id');
    }

    /**
     * Get the student associated with this attendance record.
     */
    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }
}
