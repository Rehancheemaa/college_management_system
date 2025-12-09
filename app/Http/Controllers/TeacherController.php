<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Student;
use App\Models\Course;
use App\Models\Result;
use App\Models\Attendance;

class TeacherController extends Controller
{
    public function __construct()
    {
        $this->middleware('teacher');
    }

    /**
     * Display the teacher dashboard
     */
    public function dashboard()
    {
        $user = Auth::user();
        $teacher = $user->teacher;
        
        $currentSemester = 'Fall'; // You can make this dynamic
        $currentYear = date('Y');

        // Get assigned courses for current semester
        $assignedCourses = $teacher->courses()
            ->where('course_teacher.semester', $currentSemester)
            ->where('course_teacher.academic_year', $currentYear)
            ->with(['department'])
            ->get();

        // Get recent attendance records
        $recentAttendance = $teacher->attendance()
            ->with(['course', 'student.user'])
            ->orderBy('date', 'desc')
            ->take(5)
            ->get();

        // Get recent results
        $recentResults = $teacher->results()
            ->with(['course', 'student.user'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Get statistics from DataService
        $dataService = new \App\Services\DataService();
        $stats = $dataService::getTeacherDashboardStats($teacher->id);
        $recentActivities = $dataService::getRecentActivities();

        return view('teacher.dashboard', [
            'assignedCourses' => $assignedCourses,
            'recentAttendance' => $recentAttendance,
            'recentResults' => $recentResults,
            'stats' => $stats,
            'teacher' => $teacher,
            'recentActivities' => $recentActivities,
            'currentSemester' => $currentSemester,
            'currentYear' => $currentYear
        ]);
    }

    /**
     * View assigned courses
     */
    public function assignedCourses()
    {
        $teacher = Auth::user()->teacher;
        
        $courses = $teacher->courses()
            ->with(['department', 'students'])
            ->where('is_active', true)
            ->get();

        return view('teacher.assigned_courses', compact('courses'));
    }

    /**
     * Manage students for a specific course
     */
    public function manageStudents(Request $request)
    {
        $teacher = Auth::user()->teacher;
        $courseId = $request->get('course_id');
        
        $courses = $teacher->courses()
            ->where('is_active', true)
            ->get();

        $students = collect();
        $course = null;

        if ($courseId) {
            $course = Course::findOrFail($courseId);
            $students = $course->students()
                ->with(['user', 'department'])
                ->wherePivot('status', 'enrolled')
                ->get();
        }

        return view('teacher.manage_students', compact('courses', 'students', 'course'));
    }

    /**
     * Mark attendance for students
     */
    public function markAttendance(Request $request)
    {
        $teacher = Auth::user()->teacher;
        
        $validator = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'date' => 'required|date',
            'attendance' => 'required|array',
            'attendance.*.student_id' => 'required|exists:students,id',
            'attendance.*.status' => 'required|in:present,absent,late,excused',
            'attendance.*.remarks' => 'nullable|string|max:255',
        ]);

        $course = Course::findOrFail($request->course_id);
        
        // Check if teacher is assigned to this course
        if ($course->teacher_id !== $teacher->id) {
            return redirect()->back()->with('error', 'You are not assigned to this course.');
        }

        foreach ($request->attendance as $attendanceData) {
            Attendance::updateOrCreate(
                [
                    'student_id' => $attendanceData['student_id'],
                    'course_id' => $request->course_id,
                    'date' => $request->date,
                ],
                [
                    'teacher_id' => $teacher->id,
                    'status' => $attendanceData['status'],
                    'remarks' => $attendanceData['remarks'] ?? null,
                    'semester' => 'Fall', // You can make this dynamic
                    'academic_year' => date('Y'),
                ]
            );
        }

        return redirect()->back()->with('success', 'Attendance marked successfully.');
    }

    /**
     * View attendance for a course
     */
    public function viewAttendance(Request $request)
    {
        $teacher = Auth::user()->teacher;
        $courseId = $request->get('course_id');
        
        $courses = $teacher->courses()
            ->where('is_active', true)
            ->get();

        $attendance = collect();
        $course = null;

        if ($courseId) {
            $course = Course::findOrFail($courseId);
            $attendance = Attendance::where('course_id', $courseId)
                ->where('teacher_id', $teacher->id)
                ->with(['student.user'])
                ->orderBy('date', 'desc')
                ->paginate(20);
        }

        return view('teacher.view_attendance', compact('courses', 'attendance', 'course'));
    }

    /**
     * Manage results for students
     */
    public function manageResults(Request $request)
    {
        $teacher = Auth::user()->teacher;
        $courseId = $request->get('course_id');
        
        $courses = $teacher->courses()
            ->where('is_active', true)
            ->get();

        $results = collect();
        $course = null;

        if ($courseId) {
            $course = Course::findOrFail($courseId);
            $results = Result::where('course_id', $courseId)
                ->where('teacher_id', $teacher->id)
                ->with(['student.user'])
                ->get();
        }

        return view('teacher.manage_results', compact('courses', 'results', 'course'));
    }

    /**
     * Store or update student results
     */
    /**
     * Show the form for creating a new result
     */
    public function createResult(Request $request)
    {
        $teacher = Auth::user()->teacher;
        $courseId = $request->get('course_id');
        
        $courses = $teacher->courses()
            ->where('is_active', true)
            ->get();

        $students = collect();
        $course = null;

        if ($courseId) {
            $course = Course::findOrFail($courseId);
            $students = $course->students()
                ->with('user')
                ->wherePivot('status', 'enrolled')
                ->get();
        }

        return view('teacher.results.create', compact('courses', 'students', 'course'));
    }

    /**
     * Store or update student results
     */
    public function storeResults(Request $request)
    {
        $teacher = Auth::user()->teacher;
        
        $validator = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'results' => 'required|array',
            'results.*.student_id' => 'required|exists:students,id',
            'results.*.midterm_marks' => 'nullable|numeric|min:0|max:100',
            'results.*.final_marks' => 'nullable|numeric|min:0|max:100',
            'results.*.assignment_marks' => 'nullable|numeric|min:0|max:100',
            'results.*.quiz_marks' => 'nullable|numeric|min:0|max:100',
            'results.*.remarks' => 'nullable|string|max:255',
        ]);

        $course = Course::findOrFail($request->course_id);
        
        // Check if teacher is assigned to this course
        if ($course->teacher_id !== $teacher->id) {
            return redirect()->back()->with('error', 'You are not assigned to this course.');
        }

        foreach ($request->results as $resultData) {
            $totalMarks = ($resultData['midterm_marks'] ?? 0) + 
                         ($resultData['final_marks'] ?? 0) + 
                         ($resultData['assignment_marks'] ?? 0) + 
                         ($resultData['quiz_marks'] ?? 0);

            Result::updateOrCreate(
                [
                    'student_id' => $resultData['student_id'],
                    'course_id' => $request->course_id,
                    'semester' => 'Fall', // You can make this dynamic
                    'academic_year' => date('Y'),
                ],
                [
                    'teacher_id' => $teacher->id,
                    'midterm_marks' => $resultData['midterm_marks'] ?? null,
                    'final_marks' => $resultData['final_marks'] ?? null,
                    'assignment_marks' => $resultData['assignment_marks'] ?? null,
                    'quiz_marks' => $resultData['quiz_marks'] ?? null,
                    'total_marks' => $totalMarks,
                    'remarks' => $resultData['remarks'] ?? null,
                ]
            );
        }

        return redirect()->back()->with('success', 'Results updated successfully.');
    }

    /**
     * View teacher profile
     */
    public function profile()
    {
        $teacher = Auth::user()->teacher;
        
        return view('teacher.profile', compact('teacher'));
    }

    /**
     * Update teacher profile
     */
    public function updateProfile(Request $request)
    {
        $teacher = Auth::user()->teacher;
        
        $validator = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'address' => 'nullable|string|max:500',
            'qualification' => 'required|string|max:255',
            'specialization' => 'nullable|string|max:255',
            'experience_years' => 'required|integer|min:0',
        ]);

        $teacher->user->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'date_of_birth' => $request->date_of_birth,
            'gender' => $request->gender,
            'address' => $request->address,
        ]);

        $teacher->update([
            'qualification' => $request->qualification,
            'specialization' => $request->specialization,
            'experience_years' => $request->experience_years,
        ]);

        return redirect()->back()->with('success', 'Profile updated successfully.');
    }
}
