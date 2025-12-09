<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'employee_id',
        'department_id',
        'qualification',
        'specialization',
        'experience_years',
        'salary',
        'joining_date',
        'status',
    ];

    protected $casts = [
        'joining_date' => 'date',
        'salary' => 'decimal:2',
    ];

    /**
     * Get the user that owns the teacher profile
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the department that the teacher belongs to
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get the courses that the teacher teaches
     */
    public function courses()
    {
        return $this->belongsToMany(Course::class, 'course_teacher')
            ->withPivot(['semester', 'academic_year'])
            ->withTimestamps();
    }

    /**
     * Get the results that the teacher has graded
     */
    public function results()
    {
        return $this->hasMany(Result::class);
    }

    /**
     * Get the attendance records that the teacher has marked
     */
    public function attendance()
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Get departments where this teacher is the head
     */
    public function headedDepartments()
    {
        return $this->hasMany(Department::class, 'head_id');
    }

    /**
     * Get students taught by this teacher
     */
    public function students()
    {
        return $this->hasManyThrough(
            Student::class,
            Course::class,
            'teacher_id',
            'id',
            'id',
            'id'
        )->join('course_student', 'students.id', '=', 'course_student.student_id')
         ->where('course_student.course_id', '=', 'courses.id');
    }
}
