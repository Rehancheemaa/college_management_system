<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'description',
        'department_id',
        'teacher_id',
        'credits',
        'semester',
        'type',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the department that offers this course
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get the teacher who teaches this course
     */
    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }
    
    /**
     * Get all teachers who teach this course (for courses with multiple teachers)
     */
    public function teachers()
    {
        return $this->belongsToMany(Teacher::class, 'course_teacher')
            ->withPivot(['semester', 'academic_year'])
            ->withTimestamps();
    }

    /**
     * Get the students enrolled in this course
     */
    public function students()
    {
        return $this->belongsToMany(Student::class, 'course_student')
                    ->withPivot(['semester', 'academic_year', 'status'])
                    ->withTimestamps();
    }

    /**
     * Get the results for this course
     */
    public function results()
    {
        return $this->hasMany(Result::class);
    }

    /**
     * Get the prerequisite courses for this course
     */
    public function prerequisites()
    {
        return $this->belongsToMany(Course::class, 'course_prerequisites', 'course_id', 'prerequisite_id')
            ->withTimestamps();
    }

    /**
     * Get the attendance records for this course
     */
    public function attendance()
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Get students enrolled in current semester
     */
    public function currentSemesterStudents($semester, $academicYear)
    {
        return $this->students()
                    ->wherePivot('semester', $semester)
                    ->wherePivot('academic_year', $academicYear)
                    ->wherePivot('status', 'enrolled');
    }

    /**
     * Get average marks for this course
     */
    public function averageMarks($semester = null, $academicYear = null)
    {
        $query = $this->results();
        
        if ($semester) {
            $query->where('semester', $semester);
        }
        
        if ($academicYear) {
            $query->where('academic_year', $academicYear);
        }
        
        return $query->avg('total_marks');
    }

    /**
     * Get pass rate for this course
     */
    public function passRate($semester = null, $academicYear = null)
    {
        $query = $this->results();
        
        if ($semester) {
            $query->where('semester', $semester);
        }
        
        if ($academicYear) {
            $query->where('academic_year', $academicYear);
        }
        
        $totalStudents = $query->count();
        
        if ($totalStudents === 0) {
            return 0;
        }
        
        $passedStudents = $query->where('status', 'pass')->count();
        
        return round(($passedStudents / $totalStudents) * 100, 2);
    }
}
