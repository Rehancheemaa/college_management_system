@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Result Details</h5>
                    <div class="btn-group">
                        <a href="{{ route('teacher.results.edit', $result->id) }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('teacher.results.index') }}" class="btn btn-sm btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6>Student Information</h6>
                            <table class="table table-bordered">
                                <tr>
                                    <th>Name</th>
                                    <td>{{ $result->student->user->name }}</td>
                                </tr>
                                <tr>
                                    <th>Roll Number</th>
                                    <td>{{ $result->student->roll_number ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Department</th>
                                    <td>{{ $result->student->department->name ?? 'N/A' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6>Course Information</h6>
                            <table class="table table-bordered">
                                <tr>
                                    <th>Course Code</th>
                                    <td>{{ $result->course->code }}</td>
                                </tr>
                                <tr>
                                    <th>Course Name</th>
                                    <td>{{ $result->course->name }}</td>
                                </tr>
                                <tr>
                                    <th>Credits</th>
                                    <td>{{ $result->course->credits }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">Marks Breakdown</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <table class="table">
                                        <tr>
                                            <th>Midterm Marks:</th>
                                            <td>{{ $result->midterm_marks ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Final Marks:</th>
                                            <td>{{ $result->final_marks ?? 'N/A' }}</td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <table class="table">
                                        <tr>
                                            <th>Quiz Marks:</th>
                                            <td>{{ $result->quiz_marks ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Assignment Marks:</th>
                                            <td>{{ $result->assignment_marks ?? 'N/A' }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-6">
                                    <h5>Total Marks: {{ $result->total_marks }}</h5>
                                </div>
                                <div class="col-md-6 text-end">
                                    <span class="badge bg-{{ $result->status == 'pass' ? 'success' : 'danger' }} p-2">
                                        <strong>Grade:</strong> {{ $result->grade }} | 
                                        <strong>Status:</strong> {{ ucfirst($result->status) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($result->remarks)
                        <div class="card">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">Remarks</h6>
                            </div>
                            <div class="card-body">
                                {{ $result->remarks }}
                            </div>
                        </div>
                    @endif
                </div>

                <div class="card-footer text-muted">
                    <small>
                        Created: {{ $result->created_at->format('M d, Y h:i A') }} | 
                        Last Updated: {{ $result->updated_at->format('M d, Y h:i A') }}
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
