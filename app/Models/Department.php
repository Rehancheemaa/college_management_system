<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'description',
        'head_id',
        'contact_email',
        'contact_phone',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the head of the department
     */
    public function head()
    {
        return $this->belongsTo(Teacher::class, 'head_id');
    }

    /**
     * Get the teachers in this department
     */
    public function teachers()
    {
        return $this->hasMany(Teacher::class);
    }

    /**
     * Get the students in this department
     */
    public function students()
    {
        return $this->hasMany(Student::class);
    }

    /**
     * Get the courses offered by this department
     */
    public function courses()
    {
        return $this->hasMany(Course::class);
    }

    /**
     * Get active teachers
     */
    public function activeTeachers()
    {
        return $this->teachers()->where('status', 'active');
    }

    /**
     * Get active students
     */
    public function activeStudents()
    {
        return $this->students()->where('status', 'active');
    }

    /**
     * Get active courses
     */
    public function activeCourses()
    {
        return $this->courses()->where('is_active', true);
    }
}
