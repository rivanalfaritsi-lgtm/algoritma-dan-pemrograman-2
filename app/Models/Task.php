<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Task extends Model
{
    protected $fillable = [
        'title',
        'description',
        'subject',
        'priority',
        'deadline',
        'is_completed'
    ];

    protected $casts = [
        'deadline' => 'datetime',
        'is_completed' => 'boolean',
    ];

    // Cek apakah sudah melewati deadline
    public function isOverdue(): bool
    {
        return !$this->is_completed && $this->deadline < Carbon::now();
    }

    // Cek apakah deadline dalam 2 hari
    public function isNearDeadline(): bool
    {
        return !$this->is_completed && 
               $this->deadline <= Carbon::now()->addDays(2) && 
               $this->deadline > Carbon::now();
    }
}
