@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <h1 class="h3 mb-4">
            <i class="fas fa-chart-line me-2"></i>My Results
        </h1>
    </div>
</div>

<!-- CGPA Summary -->
@if($cgpa_history->count() > 0)
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-graduation-cap me-2"></i>CGPA History
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Academic Year</th>
                                <th>Semester</th>
                                <th>Average GPA</th>
                                <th>Total Courses</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cgpa_history as $cgpa)
                                <tr>
                                    <td>{{ $cgpa->academic_year }}</td>
                                    <td>{{ $cgpa->semester }}</td>
                                    <td>
                                        <span class="badge bg-{{ $cgpa->avg_gpa >= 3.5 ? 'success' : ($cgpa->avg_gpa >= 3.0 ? 'warning' : 'danger') }}">
                                            {{ number_format($cgpa->avg_gpa, 2) }}
                                        </span>
                                    </td>
                                    <td>{{ $cgpa->total_courses }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Results by Semester -->
@if($results->count() > 0)
    @foreach($results as $academicYear => $yearResults)
        @foreach($yearResults as $semester => $semesterResults)
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card shadow">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">
                                <i class="fas fa-calendar me-2"></i>{{ $semester }} {{ $academicYear }}
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Course Code</th>
                                            <th>Course Name</th>
                                            <th>Teacher</th>
                                            <th>Midterm</th>
                                            <th>Final</th>
                                            <th>Assignment</th>
                                            <th>Quiz</th>
                                            <th>Total</th>
                                            <th>Grade</th>
                                            <th>GPA</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($semesterResults as $result)
                                            <tr>
                                                <td>{{ $result->course->code }}</td>
                                                <td>{{ $result->course->name }}</td>
                                                <td>{{ $result->teacher->user->name }}</td>
                                                <td>{{ $result->midterm_marks ?? '-' }}</td>
                                                <td>{{ $result->final_marks ?? '-' }}</td>
                                                <td>{{ $result->assignment_marks ?? '-' }}</td>
                                                <td>{{ $result->quiz_marks ?? '-' }}</td>
                                                <td>
                                                    <strong>{{ $result->total_marks }}</strong>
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
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            
                            <!-- Semester Summary -->
                            <div class="row mt-3">
                                <div class="col-md-4">
                                    <div class="card border-left-primary">
                                        <div class="card-body text-center">
                                            <h6 class="text-primary">Semester GPA</h6>
                                            <h4 class="text-primary">
                                                {{ number_format($semesterResults->avg('gpa'), 2) }}
                                            </h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card border-left-success">
                                        <div class="card-body text-center">
                                            <h6 class="text-success">Total Credits</h6>
                                            <h4 class="text-success">
                                                {{ $semesterResults->sum(function($result) { return $result->course->credits; }) }}
                                            </h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card border-left-info">
                                        <div class="card-body text-center">
                                            <h6 class="text-info">Passed Courses</h6>
                                            <h4 class="text-info">
                                                {{ $semesterResults->where('status', 'pass')->count() }}/{{ $semesterResults->count() }}
                                            </h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @endforeach
@else
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-body text-center py-5">
                    <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No Results Found</h5>
                    <p class="text-muted">Your results will appear here once they are published by your teachers.</p>
                </div>
            </div>
        </div>
    </div>
@endif

<!-- Print Button -->
@if($results->count() > 0)
<div class="row">
    <div class="col-12">
        <div class="text-center">
            <button class="btn btn-primary" onclick="window.print()">
                <i class="fas fa-print me-2"></i>Print Results
            </button>
        </div>
    </div>
</div>
@endif
@endsection

@push('styles')
<style>
@media print {
    .navbar, .btn, .card-header {
        display: none !important;
    }
    
    .card {
        border: 1px solid #dee2e6 !important;
        box-shadow: none !important;
    }
    
    .table {
        font-size: 12px;
    }
}
</style>
@endpush
