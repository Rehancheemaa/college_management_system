@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Edit Result</h5>
                    <div class="btn-group">
                        <a href="{{ route('teacher.results.show', $result->id) }}" class="btn btn-sm btn-info">
                            <i class="fas fa-eye"></i> View
                        </a>
                        <a href="{{ route('teacher.results.index') }}" class="btn btn-sm btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <form action="{{ route('teacher.results.update', $result->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0">Student Information</h6>
                                    </div>
                                    <div class="card-body">
                                        <p><strong>Name:</strong> {{ $result->student->user->name }}</p>
                                        <p><strong>Roll Number:</strong> {{ $result->student->roll_number ?? 'N/A' }}</p>
                                        <p><strong>Department:</strong> {{ $result->student->department->name ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0">Course Information</h6>
                                    </div>
                                    <div class="card-body">
                                        <p><strong>Code:</strong> {{ $result->course->code }}</p>
                                        <p><strong>Name:</strong> {{ $result->course->name }}</p>
                                        <p><strong>Credits:</strong> {{ $result->course->credits }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">Update Marks</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="midterm_marks">Midterm Marks</label>
                                            <input type="number" name="midterm_marks" id="midterm_marks" 
                                                   class="form-control @error('midterm_marks') is-invalid @enderror" 
                                                   value="{{ old('midterm_marks', $result->midterm_marks) }}" 
                                                   min="0" max="100" step="0.01">
                                            @error('midterm_marks')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="final_marks">Final Marks</label>
                                            <input type="number" name="final_marks" id="final_marks" 
                                                   class="form-control @error('final_marks') is-invalid @enderror" 
                                                   value="{{ old('final_marks', $result->final_marks) }}" 
                                                   min="0" max="100" step="0.01">
                                            @error('final_marks')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="quiz_marks">Quiz Marks</label>
                                            <input type="number" name="quiz_marks" id="quiz_marks" 
                                                   class="form-control @error('quiz_marks') is-invalid @enderror" 
                                                   value="{{ old('quiz_marks', $result->quiz_marks) }}" 
                                                   min="0" max="100" step="0.01">
                                            @error('quiz_marks')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="assignment_marks">Assignment Marks</label>
                                            <input type="number" name="assignment_marks" id="assignment_marks" 
                                                   class="form-control @error('assignment_marks') is-invalid @enderror" 
                                                   value="{{ old('assignment_marks', $result->assignment_marks) }}" 
                                                   min="0" max="100" step="0.01">
                                            @error('assignment_marks')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group mt-3">
                                    <label for="remarks">Remarks</label>
                                    <textarea name="remarks" id="remarks" rows="3" 
                                              class="form-control @error('remarks') is-invalid @enderror">{{ old('remarks', $result->remarks) }}</textarea>
                                    @error('remarks')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="row mt-3">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="status">Status</label>
                                            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                                                <option value="pass" {{ old('status', $result->status) == 'pass' ? 'selected' : '' }}>Pass</option>
                                                <option value="fail" {{ old('status', $result->status) == 'fail' ? 'selected' : '' }}>Fail</option>
                                            </select>
                                            @error('status')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="grade">Grade</label>
                                            <input type="text" name="grade" id="grade" 
                                                   class="form-control @error('grade') is-invalid @enderror" 
                                                   value="{{ old('grade', $result->grade) }}">
                                            @error('grade')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Result
                            </button>
                            <a href="{{ route('teacher.results.show', $result->id) }}" class="btn btn-light">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-calculate total and grade when marks change
        const inputs = ['midterm_marks', 'final_marks', 'quiz_marks', 'assignment_marks'];
        
        inputs.forEach(inputId => {
            document.getElementById(inputId)?.addEventListener('change', calculateResult);
        });

        function calculateResult() {
            let total = 0;
            inputs.forEach(inputId => {
                const value = parseFloat(document.getElementById(inputId)?.value) || 0;
                total += value;
            });

            // Auto-calculate grade based on total
            let grade = 'F';
            if (total >= 90) grade = 'A+';
            else if (total >= 85) grade = 'A';
            else if (total >= 80) grade = 'A-';
            else if (total >= 75) grade = 'B+';
            else if (total >= 70) grade = 'B';
            else if (total >= 65) grade = 'B-';
            else if (total >= 60) grade = 'C+';
            else if (total >= 55) grade = 'C';
            else if (total >= 50) grade = 'C-';
            else if (total >= 45) grade = 'D';
            
            document.getElementById('grade').value = grade;
            
            // Auto-update status based on grade
            const statusSelect = document.getElementById('status');
            if (statusSelect) {
                statusSelect.value = (grade === 'F') ? 'fail' : 'pass';
            }
        }
    });
</script>
@endpush
@endsection
