@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <h1 class="h3 mb-4">
            <i class="fas fa-chart-line me-2"></i>Manage Results
        </h1>
    </div>
</div>

<!-- Course Selection -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Select Course</h6>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('teacher.results.index') }}">
                    <div class="row">
                        <div class="col-md-8">
                            <select class="form-select" name="course_id" onchange="this.form.submit()">
                                <option value="">Select a course to manage results</option>
                                @foreach($courses as $courseOption)
                                    <option value="{{ $courseOption->id }}" 
                                            {{ $courseId == $courseOption->id ? 'selected' : '' }}>
                                        {{ $courseOption->name }} ({{ $courseOption->code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search me-2"></i>View Results
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@if($course && $results->count() > 0)
<!-- Course Information -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-left-primary">
            <div class="card-body">
                <h5 class="text-primary">{{ $course->name }} ({{ $course->code }})</h5>
                <p class="text-muted mb-0">
                    <strong>Department:</strong> {{ $course->department->name }} | 
                    <strong>Credits:</strong> {{ $course->credits }} | 
                    <strong>Semester:</strong> {{ $course->semester }} | 
                    <strong>Total Results:</strong> {{ $results->count() }}
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Results Management Form -->
<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Student Results</h6>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('teacher.results.store') }}">
            @csrf
            <input type="hidden" name="course_id" value="{{ $course->id }}">
            
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Student ID</th>
                            <th>Midterm</th>
                            <th>Final</th>
                            <th>Assignment</th>
                            <th>Quiz</th>
                            <th>Total</th>
                            <th>Grade</th>
                            <th>GPA</th>
                            <th>Status</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($results as $result)
                            <tr>
                                <td>{{ $result->student->user->name }}</td>
                                <td>{{ $result->student->student_id }}</td>
                                <td>
                                    <input type="number" class="form-control form-control-sm" 
                                           name="results[{{ $result->student->id }}][midterm_marks]" 
                                           value="{{ $result->midterm_marks }}" 
                                           min="0" max="100" step="0.01">
                                </td>
                                <td>
                                    <input type="number" class="form-control form-control-sm" 
                                           name="results[{{ $result->student->id }}][final_marks]" 
                                           value="{{ $result->final_marks }}" 
                                           min="0" max="100" step="0.01">
                                </td>
                                <td>
                                    <input type="number" class="form-control form-control-sm" 
                                           name="results[{{ $result->student->id }}][assignment_marks]" 
                                           value="{{ $result->assignment_marks }}" 
                                           min="0" max="100" step="0.01">
                                </td>
                                <td>
                                    <input type="number" class="form-control form-control-sm" 
                                           name="results[{{ $result->student->id }}][quiz_marks]" 
                                           value="{{ $result->quiz_marks }}" 
                                           min="0" max="100" step="0.01">
                                </td>
                                <td>
                                    <strong id="total_{{ $result->student->id }}">{{ $result->total_marks }}</strong>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $result->grade == 'F' ? 'danger' : ($result->grade == 'A+' ? 'success' : 'primary') }}">
                                        {{ $result->grade }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $result->gpa >= 3.5 ? 'success' : ($result->gpa >= 3.0 ? 'warning' : 'danger') }}">
                                        {{ number_format($result->gpa, 2) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $result->status == 'pass' ? 'success' : 'danger' }}">
                                        {{ ucfirst($result->status) }}
                                    </span>
                                </td>
                                <td>
                                    <input type="text" class="form-control form-control-sm" 
                                           name="results[{{ $result->student->id }}][remarks]" 
                                           value="{{ $result->remarks }}" 
                                           placeholder="Remarks">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="text-end mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Update Results
                </button>
            </div>
        </form>
    </div>
</div>

@elseif($course && $results->count() == 0)
<!-- No Results Message -->
<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-body text-center py-5">
                <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No Results Found</h5>
                <p class="text-muted">No results have been entered for {{ $course->name }} yet.</p>
                <a href="{{ route('teacher.students', ['course_id' => $course->id]) }}" class="btn btn-primary">
                    <i class="fas fa-users me-2"></i>View Students
                </a>
            </div>
        </div>
    </div>
</div>

@else
<!-- Select Course Message -->
<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-body text-center py-5">
                <i class="fas fa-book fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Select a Course</h5>
                <p class="text-muted">Please select a course from the dropdown above to manage results.</p>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
// Auto-calculate total marks when individual marks are entered
document.addEventListener('DOMContentLoaded', function() {
    const inputs = document.querySelectorAll('input[type="number"]');
    
    inputs.forEach(input => {
        input.addEventListener('input', function() {
            const studentId = this.name.match(/\[(\d+)\]/)[1];
            const midterm = parseFloat(document.querySelector(`input[name="results[${studentId}][midterm_marks]"]`)?.value) || 0;
            const final = parseFloat(document.querySelector(`input[name="results[${studentId}][final_marks]"]`)?.value) || 0;
            const assignment = parseFloat(document.querySelector(`input[name="results[${studentId}][assignment_marks]"]`)?.value) || 0;
            const quiz = parseFloat(document.querySelector(`input[name="results[${studentId}][quiz_marks]"]`)?.value) || 0;
            
            const total = midterm + final + assignment + quiz;
            const totalElement = document.getElementById(`total_${studentId}`);
            if (totalElement) {
                totalElement.textContent = total.toFixed(2);
            }
        });
    });
});
</script>
@endpush
