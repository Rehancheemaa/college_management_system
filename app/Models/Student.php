<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'student_id',
        'department_id',
        'admission_date',
        'status',
        'guardian_name',
        'guardian_phone',
        'guardian_address',
        'cgpa',
        'total_credits',
    ];

    protected $casts = [
        'admission_date' => 'date',
        'cgpa' => 'decimal:2',
    ];

    /**
     * Get the user that owns the student profile
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the department that the student belongs to
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get the courses that the student is enrolled in
     */
    public function courses()
    {
        return $this->belongsToMany(Course::class, 'course_student')
                    ->withPivot(['semester', 'academic_year', 'status'])
                    ->withTimestamps();
    }

    /**
     * Get the student's results
     */
    public function results()
    {
        return $this->hasMany(Result::class);
    }

    /**
     * Get the student's attendance records
     */
    public function attendance()
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Calculate current semester courses
     */
    public function currentSemesterCourses($semester, $academicYear)
    {
        return $this->courses()
                    ->wherePivot('semester', $semester)
                    ->wherePivot('academic_year', $academicYear)
                    ->wherePivot('status', 'enrolled');
    }

    /**
     * Calculate attendance percentage for a course
     */
    public function attendancePercentage($courseId, $semester, $academicYear)
    {
        $totalClasses = $this->attendance()
                            ->where('course_id', $courseId)
                            ->where('semester', $semester)
                            ->where('academic_year', $academicYear)
                            ->count();

        if ($totalClasses === 0) {
            return 0;
        }

        $presentClasses = $this->attendance()
                              ->where('course_id', $courseId)
                              ->where('semester', $semester)
                              ->where('academic_year', $academicYear)
                              ->whereIn('status', ['present', 'late'])
                              ->count();

        return round(($presentClasses / $totalClasses) * 100, 2);
    }
}
