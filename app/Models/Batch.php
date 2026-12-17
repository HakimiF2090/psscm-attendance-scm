<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Batch extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'batch';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'batch_no',
    ];

    /**
     * Get the intakes associated with the batch.
     */
    public function intakes()
    {
        return $this->belongsToMany(Intake::class, 'batch_intake', 'batch_id', 'intake_id')->withTimestamps();
    }

    /**
     * Get the training classes assigned to this batch.
     */
    public function classes()
    {
        return $this->belongsToMany(TrainingClass::class, 'class_batch', 'batch_id', 'class_id')->withTimestamps();
    }

    /**
     * Get the students belonging to this batch.
     */
    public function students()
    {
        return $this->hasMany(Student::class, 'batch_id');
    }
}
