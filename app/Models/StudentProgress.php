<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StudentProgress extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'course_id',
        'lesson_id',
        'status',
        'progress_percentage',
        'time_spent_minutes',
        'started_at',
        'completed_at',
        'last_accessed_at',
        'notes',
        'progress_data',
    ];

    protected $casts = [
        'progress_percentage' => 'decimal:2',
        'time_spent_minutes' => 'integer',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'last_accessed_at' => 'datetime',
        'progress_data' => 'array',
    ];

    /**
     * Relationships
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }

    /**
     * Scopes for different statuses
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', 'in_progress');
    }

    public function scopeNotStarted($query)
    {
        return $query->where('status', 'not_started');
    }

    /**
     * Check if progress is completed
     */
    public function isCompleted()
    {
        return $this->status === 'completed';
    }

    /**
     * Check if progress is in progress
     */
    public function isInProgress()
    {
        return $this->status === 'in_progress';
    }

    /**
     * Check if progress has not started
     */
    public function isNotStarted()
    {
        return $this->status === 'not_started';
    }

    /**
     * Mark lesson as completed
     */
    public function markAsCompleted()
    {
        $this->status = 'completed';
        $this->progress_percentage = 100.00;
        $this->completed_at = now();
        $this->save();
    }

    /**
     * Update progress
     */
    public function updateProgress($percentage, $timeSpent = null)
    {
        $this->progress_percentage = min($percentage, 100.00);
        if ($timeSpent !== null) {
            $this->time_spent_minutes = $timeSpent;
        }
        $this->last_accessed_at = now();
        
        if ($this->progress_percentage >= 100.00 && $this->status !== 'completed') {
            $this->markAsCompleted();
        } else {
            $this->save();
        }
    }

    /**
     * Start lesson progress
     */
    public function start()
    {
        if ($this->status === 'not_started') {
            $this->status = 'in_progress';
            $this->started_at = now();
            $this->last_accessed_at = now();
            $this->save();
        }
    }

    /**
     * Get time spent in human readable format
     */
    public function getTimeSpentFormattedAttribute()
    {
        if (!$this->time_spent_minutes) {
            return '0 min';
        }

        $hours = floor($this->time_spent_minutes / 60);
        $minutes = $this->time_spent_minutes % 60;

        if ($hours > 0) {
            return "{$hours}h {$minutes}m";
        }

        return "{$minutes} min";
    }

    /**
     * Get status description
     */
    public function getStatusDescriptionAttribute()
    {
        return match($this->status) {
            'not_started' => 'Not Started',
            'in_progress' => 'In Progress',
            'completed' => 'Completed',
            default => 'Unknown',
        };
    }

    /**
     * Get completion percentage formatted
     */
    public function getProgressFormattedAttribute()
    {
        return number_format($this->progress_percentage, 1) . '%';
    }
}
