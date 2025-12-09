<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Result extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'course_id',
        'teacher_id',
        'midterm_marks',
        'final_marks',
        'assignment_marks',
        'quiz_marks',
        'total_marks',
        'gpa',
        'grade',
        'status',
        'remarks',
        'semester',
        'academic_year',
    ];

    protected $casts = [
        'midterm_marks' => 'decimal:2',
        'final_marks' => 'decimal:2',
        'assignment_marks' => 'decimal:2',
        'quiz_marks' => 'decimal:2',
        'total_marks' => 'decimal:2',
        'gpa' => 'decimal:2',
    ];

    /**
     * Get the student that owns the result
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the course that this result belongs to
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the teacher who graded this result
     */
    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    /**
     * Calculate GPA based on marks
     */
    public static function calculateGPA($marks)
    {
        if ($marks >= 90) return 4.0;
        if ($marks >= 85) return 3.7;
        if ($marks >= 80) return 3.3;
        if ($marks >= 75) return 3.0;
        if ($marks >= 70) return 2.7;
        if ($marks >= 65) return 2.3;
        if ($marks >= 60) return 2.0;
        if ($marks >= 55) return 1.7;
        if ($marks >= 50) return 1.3;
        if ($marks >= 45) return 1.0;
        return 0.0;
    }

    /**
     * Calculate grade based on marks
     */
    public static function calculateGrade($marks)
    {
        if ($marks >= 90) return 'A+';
        if ($marks >= 85) return 'A';
        if ($marks >= 80) return 'A-';
        if ($marks >= 75) return 'B+';
        if ($marks >= 70) return 'B';
        if ($marks >= 65) return 'B-';
        if ($marks >= 60) return 'C+';
        if ($marks >= 55) return 'C';
        if ($marks >= 50) return 'C-';
        if ($marks >= 45) return 'D';
        return 'F';
    }

    /**
     * Determine pass/fail status
     */
    public static function determineStatus($marks)
    {
        return $marks >= 50 ? 'pass' : 'fail';
    }

    /**
     * Boot method to automatically calculate GPA, grade, and status
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($result) {
            if ($result->total_marks !== null) {
                $result->gpa = self::calculateGPA($result->total_marks);
                $result->grade = self::calculateGrade($result->total_marks);
                $result->status = self::determineStatus($result->total_marks);
            }
        });
    }
}
