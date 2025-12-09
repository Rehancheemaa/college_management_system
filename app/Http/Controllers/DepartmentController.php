<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Department;
use App\Models\Teacher;

class DepartmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    /**
     * Display a listing of departments
     */
    public function index()
    {
        $departments = Department::with(['head.user', 'teachers', 'students'])
            ->latest()
            ->paginate(15);

        $teachers = Teacher::where('status', 'active')
            ->with('user')
            ->get();

        return view('admin.manage_departments', compact('departments', 'teachers'));
    }

    /**
     * Show the form for creating a new department
     */
    public function create()
    {
        $teachers = Teacher::where('status', 'active')
            ->with('user')
            ->get()
            ->map(function($teacher) {
                return [
                    'id' => $teacher->id,
                    'name' => $teacher->user->name
                ];
            });

        return view('admin.departments.create', compact('teachers'));
    }

    /**
     * Store a newly created department
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:departments',
            'description' => 'nullable|string|max:1000',
            'head_id' => 'nullable|exists:teachers,id',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:20',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        Department::create($request->all());

        return redirect()->back()->with('success', 'Department created successfully.');
    }

    /**
     * Update the specified department
     */
    public function update(Request $request, $id)
    {
        $department = Department::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:departments,code,' . $id,
            'description' => 'nullable|string|max:1000',
            'head_id' => 'nullable|exists:teachers,id',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:20',
            'is_active' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $department->update($request->all());

        return redirect()->back()->with('success', 'Department updated successfully.');
    }

    /**
     * Remove the specified department
     */
    public function destroy($id)
    {
        $department = Department::findOrFail($id);
        
        // Check if department has students or teachers
        if ($department->students()->count() > 0 || $department->teachers()->count() > 0) {
            return redirect()->back()->with('error', 'Cannot delete department with existing students or teachers.');
        }

        $department->delete();

        return redirect()->back()->with('success', 'Department deleted successfully.');
    }

    /**
     * View department details
     */
    public function show($id)
    {
        $department = Department::with(['head.user', 'teachers.user', 'students.user', 'courses'])
            ->findOrFail($id);

        $stats = [
            'total_teachers' => $department->teachers()->count(),
            'active_teachers' => $department->teachers()->where('status', 'active')->count(),
            'total_students' => $department->students()->count(),
            'active_students' => $department->students()->where('status', 'active')->count(),
            'total_courses' => $department->courses()->count(),
            'active_courses' => $department->courses()->where('is_active', true)->count(),
        ];

        $recent_teachers = $department->teachers()
            ->with('user')
            ->latest()
            ->limit(5)
            ->get();

        $recent_students = $department->students()
            ->with('user')
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.department_details', compact(
            'department',
            'stats',
            'recent_teachers',
            'recent_students'
        ));
    }
}
