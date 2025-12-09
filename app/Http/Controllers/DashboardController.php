<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Course;
use App\Models\Department;
use App\Models\Result;
use App\Models\Attendance;

class DashboardController extends Controller
{
    /**
     * Show dashboard based on user role
     */
    public function index()
    {
        $user = Auth::user();
        
        if ($user->isAdmin()) {
            return $this->adminDashboard();
        } elseif ($user->isTeacher()) {
            return $this->teacherDashboard();
        } else {
            return $this->studentDashboard();
        }
    }

    /**
     * Admin Dashboard
     */
    private function adminDashboard()
    {
        $stats = [
            'total_students' => Student::where('status', 'active')->count(),
            'total_teachers' => Teacher::where('status', 'active')->count(),
            'total_courses' => Course::where('is_active', true)->count(),
            'total_departments' => Department::where('is_active', true)->count(),
        ];

        $recent_students = Student::with(['user', 'department'])
            ->where('status', 'active')
            ->latest()
            ->limit(5)
            ->get();

        $recent_teachers = Teacher::with(['user', 'department'])
            ->where('status', 'active')
            ->latest()
            ->limit(5)
            ->get();

        $departments = Department::with(['head', 'students', 'teachers'])
            ->where('is_active', true)
            ->get();

        return view('dashboard.admin_dashboard', compact(
            'stats',
            'recent_students',
            'recent_teachers',
            'departments'
        ));
    }

    /**
     * Teacher Dashboard
     */
    private function teacherDashboard()
    {
        $teacher = Auth::user()->teacher;
        if (!$teacher) {
            return redirect()->route('login')->with('error', 'Teacher profile not found.');
        }

        $stats = [
            'assigned_courses' => $teacher->courses()->where('is_active', true)->count(),
            'total_students' => $teacher->courses()
                ->join('course_student', 'courses.id', '=', 'course_student.course_id')
                ->where('course_student.status', 'enrolled')
                ->distinct('course_student.student_id')
                ->count(),
            'pending_results' => Result::where('teacher_id', $teacher->id)
                ->whereNull('total_marks')
                ->count(),
        ];

        $assigned_courses = $teacher->courses()
            ->with(['department', 'students'])
            ->where('is_active', true)
            ->get();

        $recent_attendance = Attendance::where('teacher_id', $teacher->id)
            ->with(['student.user', 'course'])
            ->latest()
            ->limit(10)
            ->get();

        return view('dashboard.teacher_dashboard', compact(
            'stats',
            'assigned_courses',
            'recent_attendance'
        ));
    }

    /**
     * Student Dashboard
     */
    private function studentDashboard()
    {
        $student = Auth::user()->student;
        
        if (!$student) {
            return redirect()->route('login')->with('error', 'Student profile not found.');
        }

        $currentSemester = 'Fall'; // You can make this dynamic
        $currentYear = date('Y');

        // Initialize stats with default values
        $stats = [
            'enrolled_courses' => 0,
            'completed_courses' => 0,
            'current_cgpa' => 0.00,
            'total_credits' => 0,
        ];

        try {
            // Get current semester courses
            $currentCourses = $student->currentSemesterCourses($currentSemester, $currentYear);
            
            // Update stats with actual values
            $stats = [
                'enrolled_courses' => $currentCourses->count(),
                'completed_courses' => $student->courses()
                    ->wherePivot('status', 'completed')
                    ->count(),
                'current_cgpa' => $student->cgpa ?? 0.00,
                'total_credits' => $student->total_credits ?? 0,
            ];
        } catch (\Exception $e) {
            // Log error and use default values
            \Log::error('Error in studentDashboard: ' . $e->getMessage());
        }

        $current_courses = $student->currentSemesterCourses($currentSemester, $currentYear)
            ->with(['teacher.user', 'department'])
            ->get();

        $recent_results = $student->results()
            ->with(['course', 'teacher.user'])
            ->latest()
            ->limit(5)
            ->get();

        $attendance_summary = [];
        foreach ($current_courses as $course) {
            $attendance_summary[$course->id] = [
                'course' => $course,
                'percentage' => $student->attendancePercentage($course->id, $currentSemester, $currentYear)
            ];
        }

        return view('dashboard.student_dashboard', compact(
            'stats',
            'current_courses',
            'recent_results',
            'attendance_summary'
        ));
    }
}
