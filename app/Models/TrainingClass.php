<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingClass extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'classes';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'date',
        'time',
        'intake_id',
    ];

    /**
     * Get the intake associated with the class.
     */
    public function intake()
    {
        return $this->belongsTo(Intake::class, 'intake_id');
    }

    /**
     * Get the batches assigned to this class.
     */
    public function batches()
    {
        return $this->belongsToMany(Batch::class, 'class_batch', 'class_id', 'batch_id')->withTimestamps();
    }

    /**
     * Get the attendance records for this class.
     */
    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'class_id');
    }

    /**
     * Get the absence reasons submitted for this class.
     */
    public function attendanceReasons()
    {
        return $this->hasMany(AttendanceReason::class, 'class_id');
    }
}
