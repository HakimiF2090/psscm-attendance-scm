<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Intake extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'intake';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'year',
        'sesi',
    ];

    /**
     * Get the batches associated with the intake.
     */
    public function batches()
    {
        return $this->belongsToMany(Batch::class, 'batch_intake', 'intake_id', 'batch_id')->withTimestamps();
    }

    /**
     * Get the training classes scheduled for this intake.
     */
    public function classes()
    {
        return $this->hasMany(TrainingClass::class, 'intake_id');
    }

    /**
     * Get the students registered under this intake.
     */
    public function students()
    {
        return $this->hasMany(Student::class, 'intake_id');
    }
}
