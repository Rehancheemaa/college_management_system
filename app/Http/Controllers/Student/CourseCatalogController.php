<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseCatalogController extends Controller
{
    public function index()
    {
        $student = Auth::user()->student;
        $currentSemester = 'Fall'; // Make this dynamic based on academic calendar
        $currentYear = date('Y');

        // Get all available courses (not already enrolled by student)
        $availableCourses = Course::whereDoesntHave('students', function($query) use ($student) {
                $query->where('student_id', $student->id);
            })
            ->with(['department', 'teacher.user'])
            ->where('is_active', true)
            ->orderBy('department_id')
            ->orderBy('course_code')
            ->paginate(10);

        $departments = Department::orderBy('name')->get();

        return view('student.courses.catalog', compact('availableCourses', 'departments'));
    }

    public function show(Course $course)
    {
        $course->load(['department', 'teacher.user', 'prerequisites']);
        
        // Check if student is already enrolled
        $isEnrolled = $course->students()->where('student_id', Auth::user()->student->id)->exists();
        
        return view('student.courses.show', compact('course', 'isEnrolled'));
    }

    public function enrolled()
    {
        $student = Auth::user()->student;
        $currentSemester = 'Fall'; // Make this dynamic
        $currentYear = date('Y');

        $enrolledCourses = $student->courses()
            ->wherePivot('semester', $currentSemester)
            ->wherePivot('academic_year', $currentYear)
            ->with(['department', 'teacher.user'])
            ->orderBy('department_id')
            ->orderBy('course_code')
            ->get();

        return view('student.courses.enrolled', compact('enrolledCourses'));
    }

    public function enroll(Request $request, Course $course)
    {
        $student = Auth::user()->student;
        $currentSemester = 'Fall'; // Make this dynamic
        $currentYear = date('Y');

        // Check if already enrolled
        if ($student->courses()->where('course_id', $course->id)->exists()) {
            return redirect()->back()->with('error', 'You are already enrolled in this course.');
        }

        // Check prerequisites
        $prerequisites = $course->prerequisites->pluck('id')->toArray();
        $completedCourses = $student->completedCourses()->pluck('course_id')->toArray();
        
        $missingPrerequisites = array_diff($prerequisites, $completedCourses);
        
        if (!empty($missingPrerequisites)) {
            $missingCourses = Course::whereIn('id', $missingPrerequisites)->pluck('course_code')->implode(', ');
            return redirect()->back()->with('error', 'You have not completed the following prerequisite courses: ' . $missingCourses);
        }

        // Enroll student
        $student->courses()->attach($course->id, [
            'semester' => $currentSemester,
            'academic_year' => $currentYear,
            'enrollment_date' => now(),
        ]);

        return redirect()->route('student.courses.enrolled')
            ->with('success', 'Successfully enrolled in ' . $course->course_code . ' - ' . $course->name);
    }

    public function drop(Course $course)
    {
        $student = Auth::user()->student;
        
        // Check if enrolled
        if (!$student->courses()->where('course_id', $course->id)->exists()) {
            return redirect()->back()->with('error', 'You are not enrolled in this course.');
        }

        // Drop the course
        $student->courses()->detach($course->id);

        return redirect()->route('student.courses.enrolled')
            ->with('success', 'Successfully dropped ' . $course->course_code . ' - ' . $course->name);
    }
}
