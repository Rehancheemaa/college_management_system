<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\Student;
use App\Models\Course;
use App\Models\Result;
use App\Models\Attendance;
use App\Models\Department;

class StudentController extends Controller
{
    public function __construct()
    {
        $this->middleware('student');
    }

    /**
     * Display the student dashboard
     */
    public function dashboard()
    {
        $user = Auth::user();
        
        // Check if user has a student profile
        if (!$user->student) {
            // Redirect to student profile completion
            return redirect()->route('student.profile.show')
                ->with('error', 'Please complete your student profile first.');
        }
        
        $student = $user->student->load(['user', 'department']);
        $currentSemester = 'Fall'; // You can make this dynamic
        $currentYear = date('Y');

        // Get stats from DataService
        $dataService = new \App\Services\DataService();
        $stats = $dataService::getStudentDashboardStats($student->id);
        $recentActivities = $dataService::getRecentActivities();

        // Get current courses
        $currentCourses = $student->currentSemesterCourses($currentSemester, $currentYear)
            ->with(['teacher.user', 'department'])
            ->get();

        // Get recent results
        $recentResults = $student->results()
            ->with('course')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Get upcoming assignments (if you have an assignments model)
        $upcomingAssignments = [];
        // Example: $upcomingAssignments = Assignment::where('due_date', '>=', now())->orderBy('due_date')->take(5)->get();

        // Get announcements (if you have an announcements model)
        $announcements = [];
        // Example: $announcements = Announcement::where('target', 'all')
        //     ->orWhere('target', 'students')
        //     ->orderBy('created_at', 'desc')
        //     ->take(5)
        //     ->get();

        return view('dashboard.student_dashboard', [
            'stats' => $stats,
            'currentCourses' => $currentCourses,
            'recentResults' => $recentResults,
            'upcomingAssignments' => $upcomingAssignments,
            'announcements' => $announcements,
            'student' => $student,
            'recentActivities' => $recentActivities,
            'currentSemester' => $currentSemester,
            'currentYear' => $currentYear
        ]);
    }

    /**
     * Calculate student's attendance rate
     */
    private function calculateAttendanceRate($student)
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
     * View student's courses
     */
    public function myCourses()
    {
        $student = Auth::user()->student;
        $currentSemester = 'Fall'; // You can make this dynamic
        $currentYear = date('Y');

        $current_courses = $student->currentSemesterCourses($currentSemester, $currentYear)
            ->with(['teacher.user', 'department'])
            ->get();

        $all_courses = $student->courses()
            ->with(['teacher.user', 'department'])
            ->orderBy('course_student.created_at', 'desc')
            ->get();

        return view('student.my_courses', compact('current_courses', 'all_courses'));
    }

    /**
     * View student's results
     */
    public function viewResults()
    {
        $student = Auth::user()->student;
        
        $results = $student->results()
            ->with(['course', 'teacher.user'])
            ->orderBy('academic_year', 'desc')
            ->orderBy('semester', 'desc')
            ->get()
            ->groupBy(['academic_year', 'semester']);

        $cgpa_history = $this->calculateCGPABySemester($student);

        return view('student.view_results', compact('results', 'cgpa_history'));
    }

    /**
     * View student's attendance
     */
    public function viewAttendance(Request $request)
    {
        $student = Auth::user()->student;
        $courseId = $request->get('course_id');
        $semester = $request->get('semester', 'Fall');
        $academicYear = $request->get('academic_year', date('Y'));
        
        // Get courses for the selected semester and year
        $courses = $student->courses()
            ->wherePivot('semester', $semester)
            ->wherePivot('academic_year', $academicYear)
            ->get();
        
        // Get attendance records with filters
        $query = $student->attendance()
            ->with('course')
            ->where('semester', $semester)
            ->where('academic_year', $academicYear)
            ->orderBy('date', 'desc');
            
        if ($courseId) {
            $query->where('course_id', $courseId);
        }
        
        $attendance = $query->paginate(15);
        
        // Calculate attendance summary
        $attendance_summary = [];
        foreach ($courses as $course) {
            $totalClasses = $student->attendance()
                ->where('course_id', $course->id)
                ->where('semester', $semester)
                ->where('academic_year', $academicYear)
                ->count();
                
            $presentClasses = $student->attendance()
                ->where('course_id', $course->id)
                ->where('semester', $semester)
                ->where('academic_year', $academicYear)
                ->whereIn('status', ['present', 'late'])
                ->count();
                
            $attendance_summary[$course->id] = [
                'course' => $course,
                'total_classes' => $totalClasses,
                'present_classes' => $presentClasses,
                'percentage' => $totalClasses > 0 ? round(($presentClasses / $totalClasses) * 100, 2) : 0
            ];
        }

        return view('student.view_attendance', [
            'courses' => $courses,
            'attendance' => $attendance,
            'attendance_summary' => $attendance_summary,
            'courseId' => $courseId,
            'semester' => $semester,
            'academic_year' => $academicYear
        ]);
    }

    /**
     * View student profile
     */
    public function profile()
    {
        $user = Auth::user();
        $student = $user->student;
        
        // Get active departments
        $departments = Department::where('is_active', true)->get();
        
        // If student profile doesn't exist, create a new empty one
        if (!$student) {
            // Get the first active department or create a default one if none exists
            $defaultDepartment = $departments->first();
            
            if (!$defaultDepartment) {
                // Create a default department if none exists
                $defaultDepartment = Department::create([
                    'name' => 'General Studies',
                    'code' => 'GEN',
                    'is_active' => true,
                    'description' => 'Default department for new students'
                ]);
            }
            
            $student = new Student([
                'user_id' => $user->id,
                'student_id' => 'STU' . strtoupper(Str::random(8)),
                'department_id' => $defaultDepartment->id,
                'admission_date' => now(),
                'status' => 'active',
            ]);
            
            // Save the empty student profile
            $user->student()->save($student);
            
            // Reload the relationship
            $student = $user->fresh()->student;
        }
        
        // Load the department relationship
        $departments = Department::where('is_active', true)->get();
        
        return view('student.profile', [
            'student' => $student->load('department'),
            'departments' => $departments
        ]);
    }

    /**
     * Update student profile
     */
    public function updateProfile(Request $request)
    {
        $student = Auth::user()->student;
        
        $validator = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'address' => 'nullable|string|max:500',
            'guardian_name' => 'nullable|string|max:255',
            'guardian_phone' => 'nullable|string|max:20',
            'guardian_address' => 'nullable|string|max:500',
        ]);

        $student->user->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'date_of_birth' => $request->date_of_birth,
            'gender' => $request->gender,
            'address' => $request->address,
        ]);

        $student->update([
            'guardian_name' => $request->guardian_name,
            'guardian_phone' => $request->guardian_phone,
            'guardian_address' => $request->guardian_address,
        ]);

        return redirect()->back()->with('success', 'Profile updated successfully.');
    }

    /**
     * Calculate CGPA by semester
     */
    private function calculateCGPABySemester($student)
    {
        $results = $student->results()
            ->selectRaw('academic_year, semester, AVG(gpa) as avg_gpa, COUNT(*) as total_courses')
            ->groupBy('academic_year', 'semester')
            ->orderBy('academic_year', 'desc')
            ->orderBy('semester', 'desc')
            ->get();

        return $results;
    }

    /**
     * Get academic transcript
     */
    public function academicTranscript()
    {
        $student = Auth::user()->student;
        
        $results = $student->results()
            ->with(['course', 'teacher.user'])
            ->orderBy('academic_year', 'desc')
            ->orderBy('semester', 'desc')
            ->get()
            ->groupBy(['academic_year', 'semester']);

        $overall_stats = [
            'total_credits' => $student->total_credits,
            'cgpa' => $student->cgpa,
            'total_courses' => $student->results()->count(),
            'passed_courses' => $student->results()->where('status', 'pass')->count(),
        ];

        return view('student.academic_transcript', compact('results', 'overall_stats'));
    }
}
