<?php

namespace App\Services;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\Course;
use App\Models\Department;
use Illuminate\Support\Facades\Auth;

class DataService
{
    /**
     * Get dashboard statistics for admin
     */
    public static function getAdminDashboardStats()
    {
        return [
            'total_students' => Student::count(),
            'active_students' => Student::where('status', 'active')->count(),
            'total_teachers' => Teacher::count(),
            'active_teachers' => Teacher::where('status', 'active')->count(),
            'total_courses' => Course::count(),
            'active_courses' => Course::where('is_active', true)->count(),
            'total_departments' => Department::count(),
            'active_departments' => Department::where('is_active', true)->count(),
        ];
    }

    /**
     * Get dashboard statistics for teacher
     */
    public static function getTeacherDashboardStats($teacherId)
    {
        $teacher = Teacher::with(['courses', 'students'])->findOrFail($teacherId);
        
        return [
            'total_courses' => $teacher->courses()->count(),
            'total_students' => $teacher->students()->count(),
            'pending_attendance' => $teacher->attendance()
                ->where('date', today())
                ->where('status', 'absent')
                ->count(),
        ];
    }

    /**
     * Get dashboard statistics for student
     */
    public static function getStudentDashboardStats($studentId)
    {
        $student = Student::with(['courses', 'results'])->findOrFail($studentId);
        
        return [
            'enrolled_courses' => $student->courses()->count(),
            'completed_courses' => $student->results()->where('grade', '!=', 'F')->count(),
            'current_gpa' => $student->gpa ?? 0.0,
            'attendance_rate' => self::calculateStudentAttendanceRate($student)
        ];
    }

    /**
     * Calculate student's attendance rate
     */
    private static function calculateStudentAttendanceRate($student)
    {
        $totalClasses = 0;
        $presentClasses = 0;

        $courses = $student->courses()->with('attendances')->get();
        
        foreach ($courses as $course) {
            $total = $course->attendances->count();
            $present = $course->attendances->where('status', 'present')->count();
            
            $totalClasses += $total;
            $presentClasses += $present;
        }

        return $totalClasses > 0 ? round(($presentClasses / $totalClasses) * 100, 2) : 0;
    }

    /**
     * Get recent activities across the system
     */
    public static function getRecentActivities($limit = 5)
    {
        // This is a simplified example - you would typically query your activity logs here
        return [
            // Example activities
            ['type' => 'enrollment', 'message' => 'New student enrolled in course', 'time' => now()->subMinutes(30)],
            ['type' => 'result', 'message' => 'Grades updated for CS101', 'time' => now()->subHours(2)],
            ['type' => 'attendance', 'message' => 'Attendance marked for Math 101', 'time' => now()->subHours(5)],
        ];
    }
}
