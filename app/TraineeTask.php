<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TraineeTask extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'id',
        'trainee_id',
        'task',
        'desc',
        'start_date',
        'deadline',
        'status',
        'is_confirmed',
        'confirmed_at'
    ];

    protected $keyType = 'string';
    public $incrementing = false;

    protected $casts = [
        'start_date' => 'datetime',
        'deadline' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
        'confirmed_at' => 'datetime',
        'is_confirmed' => 'boolean',
    ];

    /**
     * Get the trainee associated with the task
     */
    public function trainee()
    {
        return $this->belongsTo('App\Models\User', 'trainee_id');
    }
}
