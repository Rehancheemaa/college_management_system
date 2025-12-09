<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Result;
use App\Models\Student;
use App\Models\Course;
use App\Models\Teacher;

class ResultController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    /**
     * Display a listing of results
     */
    public function index(Request $request)
    {
        $query = Result::with(['student.user', 'course', 'teacher.user']);

        // Apply filters
        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
        }

        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }

        if ($request->filled('academic_year')) {
            $query->where('academic_year', $request->academic_year);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $results = $query->latest()->paginate(20);

        $students = Student::with('user')->get();
        $courses = Course::where('is_active', true)->get();
        $teachers = Teacher::where('status', 'active')->with('user')->get();

        return view('admin.manage_results', compact(
            'results',
            'students',
            'courses',
            'teachers'
        ));
    }

    /**
     * Store a newly created result
     */
    public function store(Request $request)
    {
        try {
            // Log the incoming request for debugging
            \Log::info('Result creation request:', $request->all());
            
            $validator = Validator::make($request->all(), [
                'student_id' => 'required|exists:students,id',
                'course_id' => 'required|exists:courses,id',
                'teacher_id' => 'required|exists:teachers,id',
                'midterm_marks' => 'nullable|numeric|min:0|max:100',
                'final_marks' => 'nullable|numeric|min:0|max:100',
                'assignment_marks' => 'nullable|numeric|min:0|max:100',
                'quiz_marks' => 'nullable|numeric|min:0|max:100',
                'remarks' => 'nullable|string|max:255',
                'semester' => 'required|string|in:Fall,Spring,Summer',
                'academic_year' => 'required|integer|min:2000|max:' . (date('Y') + 5),
            ]);

            if ($validator->fails()) {
                \Log::error('Validation failed:', $validator->errors()->toArray());
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            // Calculate total marks with null checks
            $midterm = $request->midterm_marks !== null ? (float)$request->midterm_marks : 0;
            $final = $request->final_marks !== null ? (float)$request->final_marks : 0;
            $assignment = $request->assignment_marks !== null ? (float)$request->assignment_marks : 0;
            $quiz = $request->quiz_marks !== null ? (float)$request->quiz_marks : 0;
            
            $totalMarks = $midterm + $final + $assignment + $quiz;
            \Log::info('Calculated total marks:', ['total' => $totalMarks]);

            // Calculate GPA and grade
            $gpa = Result::calculateGPA($totalMarks);
            $grade = Result::calculateGrade($totalMarks);
            $status = ($totalMarks >= 50) ? 'pass' : 'fail';

            // Create the result with all required fields
            $resultData = [
                'student_id' => $request->student_id,
                'course_id' => $request->course_id,
                'teacher_id' => $request->teacher_id,
                'midterm_marks' => $request->midterm_marks,
                'final_marks' => $request->final_marks,
                'assignment_marks' => $request->assignment_marks,
                'quiz_marks' => $request->quiz_marks,
                'total_marks' => $totalMarks,
                'gpa' => $gpa,
                'grade' => $grade,
                'status' => $status,
                'remarks' => $request->remarks,
                'semester' => $request->semester,
                'academic_year' => (int)$request->academic_year,
            ];

            \Log::info('Attempting to create result with data:', $resultData);
            
            $result = Result::create($resultData);
            \Log::info('Result created successfully', ['result_id' => $result->id]);

            return redirect()->back()->with('success', 'Result created successfully.');
            
        } catch (\Exception $e) {
            \Log::error('Error creating result: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request' => $request->all()
            ]);
            
            return redirect()->back()
                ->with('error', 'An error occurred while saving the result. Please try again.')
                ->withInput();
        }
    }

    /**
     * Update the specified result
     */
    public function update(Request $request, $id)
    {
        $result = Result::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id',
            'teacher_id' => 'required|exists:teachers,id',
            'midterm_marks' => 'nullable|numeric|min:0|max:100',
            'final_marks' => 'nullable|numeric|min:0|max:100',
            'assignment_marks' => 'nullable|numeric|min:0|max:100',
            'quiz_marks' => 'nullable|numeric|min:0|max:100',
            'remarks' => 'nullable|string|max:255',
            'semester' => 'required|string',
            'academic_year' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $totalMarks = ($request->midterm_marks ?? 0) + 
                     ($request->final_marks ?? 0) + 
                     ($request->assignment_marks ?? 0) + 
                     ($request->quiz_marks ?? 0);

        $result->update([
            'student_id' => $request->student_id,
            'course_id' => $request->course_id,
            'teacher_id' => $request->teacher_id,
            'midterm_marks' => $request->midterm_marks,
            'final_marks' => $request->final_marks,
            'assignment_marks' => $request->assignment_marks,
            'quiz_marks' => $request->quiz_marks,
            'total_marks' => $totalMarks,
            'remarks' => $request->remarks,
            'semester' => $request->semester,
            'academic_year' => $request->academic_year,
        ]);

        return redirect()->back()->with('success', 'Result updated successfully.');
    }

    /**
     * Remove the specified result
     */
    public function destroy($id)
    {
        $result = Result::findOrFail($id);
        $result->delete();

        return redirect()->back()->with('success', 'Result deleted successfully.');
    }

    /**
     * Generate result report
     */
    public function generateReport(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'semester' => 'required|string',
            'academic_year' => 'required|integer',
            'department_id' => 'nullable|exists:departments,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $query = Result::with(['student.user', 'course', 'teacher.user'])
            ->where('semester', $request->semester)
            ->where('academic_year', $request->academic_year);

        if ($request->filled('department_id')) {
            $query->whereHas('student', function ($q) use ($request) {
                $q->where('department_id', $request->department_id);
            });
        }

        $results = $query->get()->groupBy('student_id');

        $stats = [
            'total_students' => $results->count(),
            'total_courses' => $query->distinct('course_id')->count(),
            'average_marks' => $query->avg('total_marks'),
            'pass_rate' => $query->where('status', 'pass')->count() / $query->count() * 100,
        ];

        return view('admin.result_report', compact('results', 'stats'));
    }
}
