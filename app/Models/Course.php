<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'department_id', 'prerequisite_id', 'code', 'title', 'description',
        'credits', 'capacity', 'instructor', 'day_of_week', 'start_time',
        'end_time', 'room', 'thumbnail', 'status'
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function prerequisite()
    {
        return $this->belongsTo(Course::class, 'prerequisite_id');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function enrolledCount(): int
    {
        return $this->enrollments()->where('status', 'enrolled')->count();
    }

    public function seatsLeft(): int
    {
        return max(0, $this->capacity - $this->enrolledCount());
    }
}
