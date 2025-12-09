<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Department;
use App\Models\Course;
use App\Models\Result;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    /**
     * Admin Dashboard
     */
    public function dashboard()
    {
        $dataService = new \App\Services\DataService();
        $stats = $dataService::getAdminDashboardStats();

        // Get recent students and teachers
        $recent_students = Student::with('user')
            ->latest()
            ->take(5)
            ->get();

        $recent_teachers = Teacher::with('user')
            ->latest()
            ->take(5)
            ->get();

        // Get department-wise student count
        $department_stats = Department::withCount('students')
            ->orderBy('students_count', 'desc')
            ->take(5)
            ->get();

        // Get upcoming events (you can replace this with your actual events logic)
        $upcoming_events = [];
        
        // Get all active departments for the departments overview
        $departments = Department::withCount(['students', 'teachers', 'courses'])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'recent_students',
            'recent_teachers',
            'department_stats',
            'upcoming_events',
            'departments'
        ));
    }

    /**
     * Manage Students
     */
    /**
     * Show the form for creating a new student
     */
    public function createStudent()
    {
        $departments = Department::where('is_active', true)->get();
        return view('admin.students.create', compact('departments'));
    }
    
    /**
     * Show the form for creating a new teacher
     */
    public function createTeacher()
    {
        $departments = Department::where('is_active', true)->orderBy('name')->get();
        \Log::info('Departments being passed to view:', $departments->toArray());
        return view('admin.teachers.create', [
            'departments' => $departments
        ]);
    }
    /**
     * Display the specified student
     */
    public function showStudent($id)
    {
        $student = Student::with(['user', 'department', 'courses'])->findOrFail($id);
        return view('admin.students.show', compact('student'));
    }

    /**
     * Display the specified teacher
     */
    public function showTeacher($id)
    {
        $teacher = Teacher::with(['user', 'department'])->findOrFail($id);
        return view('admin.teachers.show', compact('teacher'));
    }

    /**
     * Show the form for editing the specified student
     */
    public function editStudent($id)
    {
        $student = Student::with('user')->findOrFail($id);
        $departments = Department::where('is_active', true)->get();
        return view('admin.students.edit', compact('student', 'departments'));
    }

    /**
     * Show student's enrolled courses
     */
    public function studentCourses($id)
    {
        $student = Student::with(['courses', 'courses.teacher.user'])->findOrFail($id);
        return view('admin.students.courses', compact('student'));
    }

    /**
     * Show student's results
     */
    public function studentResults($id)
    {
        $student = Student::with(['results.course'])->findOrFail($id);
        return view('admin.students.results', compact('student'));
    }

    /**
     * Display a listing of the students
     */
    public function manageStudents()
    {
        $students = Student::with(['user', 'department'])
            ->latest()
            ->paginate(15);

        $departments = Department::where('is_active', true)->get();

        return view('admin.students.index', compact('students', 'departments'));
    }

    public function storeStudent(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'student_id' => 'required|string|unique:students',
            'department_id' => 'required|exists:departments,id',
            'admission_date' => 'required|date',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'gender' => 'required|in:male,female,other',
            'address' => 'nullable|string|max:500',
            'guardian_name' => 'nullable|string|max:255',
            'guardian_phone' => 'nullable|string|max:20',
            'guardian_address' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Combine first and last name
        $fullName = trim($request->first_name . ' ' . $request->last_name);

        $user = User::create([
            'name' => $fullName,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'student',
            'phone' => $request->phone,
            'date_of_birth' => $request->date_of_birth,
            'gender' => $request->gender,
            'address' => $request->address,
        ]);

        Student::create([
            'user_id' => $user->id,
            'student_id' => $request->student_id,
            'department_id' => $request->department_id,
            'admission_date' => $request->admission_date,
            'guardian_name' => $request->guardian_name,
            'guardian_phone' => $request->guardian_phone,
            'guardian_address' => $request->guardian_address,
            'status' => 'active', // Set default status
            'is_active' => true,  // Set default active status
        ]);

        return redirect()->route('admin.students.index')->with('success', 'Student created successfully.');
    }

    public function updateStudent(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $student->user_id,
            'student_id' => 'required|string|unique:students,student_id,' . $id,
            'department_id' => 'required|exists:departments,id',
            'admission_date' => 'required|date',
            'status' => 'required|in:active,inactive,graduated,suspended',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'address' => 'nullable|string|max:500',
            'guardian_name' => 'nullable|string|max:255',
            'guardian_phone' => 'nullable|string|max:20',
            'guardian_address' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $student->user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'date_of_birth' => $request->date_of_birth,
            'gender' => $request->gender,
            'address' => $request->address,
        ]);

        $student->update([
            'student_id' => $request->student_id,
            'department_id' => $request->department_id,
            'admission_date' => $request->admission_date,
            'status' => $request->status,
            'guardian_name' => $request->guardian_name,
            'guardian_phone' => $request->guardian_phone,
            'guardian_address' => $request->guardian_address,
        ]);

        return redirect()->back()->with('success', 'Student updated successfully.');
    }

    public function deleteStudent($id)
    {
        $student = Student::findOrFail($id);
        $student->user->delete(); // This will cascade delete the student record
        
        return redirect()->back()->with('success', 'Student deleted successfully.');
    }

    /**
     * Manage Teachers
     */
    public function manageTeachers()
    {
        $teachers = Teacher::with(['user', 'department'])
            ->latest()
            ->paginate(15);

        $departments = Department::where('is_active', true)->get();

        return view('admin.manage_teachers', compact('teachers', 'departments'));
    }

public function storeTeacher(Request $request)
{
    // Validate the request data
    $validated = $request->validate([
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'phone' => 'nullable|string|max:20',
        'gender' => 'required|in:male,female,other',
        'date_of_birth' => 'nullable|date',
        'address' => 'nullable|string|max:500',
        'employee_id' => 'required|string|unique:teachers,employee_id',  // Updated from teacher_id to employee_id
        'department_id' => 'required|exists:departments,id',
        'qualification' => 'required|string|max:255',
        'joining_date' => 'required|date',
        'designation' => 'required|in:professor,associate_professor,assistant_professor,lecturer,visiting_faculty',
        'status' => 'required|in:active,inactive,on_leave,retired',
        'password' => 'required|string|min:8|confirmed',
        'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    try {
        // Start database transaction
        DB::beginTransaction();

        // Create user
        $user = new User();
        $user->name = $request->first_name . ' ' . $request->last_name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->role = 'teacher';
        $user->phone = $request->phone;
        $user->gender = $request->gender;
        $user->date_of_birth = $request->date_of_birth;
        $user->address = $request->address;
        $user->save();

        // Handle profile photo upload
        if ($request->hasFile('profile_photo')) {
            $path = $request->file('profile_photo')->store('profile-photos', 'public');
            $user->profile_photo = $path;
            $user->save();
        }

        // Create teacher
        $teacher = new Teacher();
        $teacher->user_id = $user->id;
        $teacher->employee_id = $request->employee_id;  // Updated from teacher_id to employee_id
        $teacher->department_id = $request->department_id;
        $teacher->qualification = $request->qualification;
        $teacher->joining_date = $request->joining_date;
        $teacher->designation = $request->designation;
        $teacher->status = $request->status;
        $teacher->save();

        // Commit the transaction
        DB::commit();

        // Redirect to the teacher's profile page
        return redirect()->route('admin.teachers.show', $teacher->id)
                        ->with('success', 'Teacher created successfully.');

    } catch (\Exception $e) {
        // Rollback the transaction on error
        DB::rollBack();
        return redirect()->back()
                        ->with('error', 'Failed to create teacher. ' . $e->getMessage())
                        ->withInput();
    }
}

    public function updateTeacher(Request $request, $id)
    {
        $teacher = Teacher::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $teacher->user_id,
            'employee_id' => 'required|string|unique:teachers,employee_id,' . $id,
            'department_id' => 'required|exists:departments,id',
            'qualification' => 'required|string|max:255',
            'specialization' => 'nullable|string|max:255',
            'experience_years' => 'required|integer|min:0',
            'salary' => 'nullable|numeric|min:0',
            'joining_date' => 'required|date',
            'status' => 'required|in:active,inactive,retired',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'address' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $teacher->user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'date_of_birth' => $request->date_of_birth,
            'gender' => $request->gender,
            'address' => $request->address,
        ]);

        $teacher->update([
            'employee_id' => $request->employee_id,
            'department_id' => $request->department_id,
            'qualification' => $request->qualification,
            'specialization' => $request->specialization,
            'experience_years' => $request->experience_years,
            'salary' => $request->salary,
            'joining_date' => $request->joining_date,
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Teacher updated successfully.');
    }

    public function deleteTeacher($id)
    {
        $teacher = Teacher::findOrFail($id);
        $teacher->user->delete(); // This will cascade delete the teacher record
        
        return redirect()->back()->with('success', 'Teacher deleted successfully.');
    }

    /**
     * Reports
     */
    public function reports()
    {
        $stats = [
            'total_students' => Student::count(),
            'active_students' => Student::where('status', 'active')->count(),
            'total_teachers' => Teacher::count(),
            'active_teachers' => Teacher::where('status', 'active')->count(),
            'total_courses' => Course::count(),
            'active_courses' => Course::where('is_active', true)->count(),
            'total_departments' => Department::count(),
            'active_departments' => Department::where('is_active', true)->count(),
        ];

        $department_stats = Department::withCount(['students', 'teachers', 'courses'])
            ->get();

        $recent_activities = [
            'new_students' => Student::where('created_at', '>=', now()->subDays(30))->count(),
            'new_teachers' => Teacher::where('created_at', '>=', now()->subDays(30))->count(),
            'new_courses' => Course::where('created_at', '>=', now()->subDays(30))->count(),
        ];

        return view('admin.reports', compact('stats', 'department_stats', 'recent_activities'));
    }
}
