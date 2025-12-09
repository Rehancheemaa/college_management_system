<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Course;
use App\Models\Department;
use App\Models\Teacher;

class CourseController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    /**
     * Display a listing of courses
     */
    public function index()
    {
        $courses = Course::with(['department', 'teacher.user'])
            ->latest()
            ->paginate(15);

        $departments = Department::where('is_active', true)->get();
        $teachers = Teacher::where('status', 'active')->with('user')->get();

        return view('admin.manage_courses', compact('courses', 'departments', 'teachers'));
    }

    /**
     * Show the form for creating a new course
     */
    public function create()
    {
        $departments = Department::where('is_active', true)->get();
        $teachers = Teacher::where('status', 'active')
            ->with('user')
            ->get()
            ->map(function($teacher) {
                return [
                    'id' => $teacher->id,
                    'name' => $teacher->user->name
                ];
            });

        return view('admin.courses.create', compact('departments', 'teachers'));
    }

    /**
     * Store a newly created course
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:courses',
            'description' => 'nullable|string|max:1000',
            'department_id' => 'required|exists:departments,id',
            'teacher_id' => 'required|exists:teachers,id',
            'credits' => 'required|integer|min:1|max:6',
            'semester' => 'required|integer|min:1|max:8',
            'type' => 'required|in:core,elective,practical,thesis',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        Course::create($request->all());

        return redirect()->back()->with('success', 'Course created successfully.');
    }

    /**
     * Update the specified course
     */
    public function update(Request $request, $id)
    {
        $course = Course::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:courses,code,' . $id,
            'description' => 'nullable|string|max:1000',
            'department_id' => 'required|exists:departments,id',
            'teacher_id' => 'required|exists:teachers,id',
            'credits' => 'required|integer|min:1|max:6',
            'semester' => 'required|integer|min:1|max:8',
            'type' => 'required|in:core,elective,practical,thesis',
            'is_active' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $course->update($request->all());

        return redirect()->back()->with('success', 'Course updated successfully.');
    }

    /**
     * Remove the specified course
     */
    public function destroy($id)
    {
        $course = Course::findOrFail($id);
        $course->delete();

        return redirect()->back()->with('success', 'Course deleted successfully.');
    }

    /**
     * Enroll students in a course
     */
    public function enrollStudents(Request $request, $id)
    {
        $course = Course::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'student_ids' => 'required|array',
            'student_ids.*' => 'exists:students,id',
            'semester' => 'required|string',
            'academic_year' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        foreach ($request->student_ids as $studentId) {
            $course->students()->syncWithoutDetaching([
                $studentId => [
                    'semester' => $request->semester,
                    'academic_year' => $request->academic_year,
                    'status' => 'enrolled',
                ]
            ]);
        }

        return redirect()->back()->with('success', 'Students enrolled successfully.');
    }

    /**
     * View course details
     */
    public function show($id)
    {
        $course = Course::with([
                'department', 
                'teacher.user', 
                'students.user',
                'prerequisites'
            ])
            ->findOrFail($id);

        $enrolledStudents = $course->students()
            ->with(['user', 'department'])
            ->wherePivot('status', 'enrolled')
            ->get();

        $results = $course->results()
            ->with(['student.user'])
            ->latest()
            ->get();

        $attendance = $course->attendance()
            ->with(['student.user'])
            ->latest()
            ->limit(20)
            ->get();

        return view('admin.course_details', compact(
            'course',
            'enrolledStudents',
            'results',
            'attendance'
        ));
    }
}
