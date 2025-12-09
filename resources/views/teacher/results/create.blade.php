@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Add New Result</h5>
                    <a href="{{ route('teacher.results.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Results
                    </a>
                </div>

                <div class="card-body">
                    <form action="{{ route('teacher.results.store') }}" method="POST">
                        @csrf
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="course_id">Select Course</label>
                                    <select name="course_id" id="course_id" class="form-control @error('course_id') is-invalid @enderror" required>
                                        <option value="">-- Select Course --</option>
                                        @foreach($courses as $courseOption)
                                            <option value="{{ $courseOption->id }}" {{ old('course_id', $course->id ?? '') == $courseOption->id ? 'selected' : '' }}>
                                                {{ $courseOption->code }} - {{ $courseOption->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('course_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="student_id">Select Student</label>
                                    <select name="results[0][student_id]" id="student_id" class="form-control @error('results.0.student_id') is-invalid @enderror" required>
                                        <option value="">-- Select Student --</option>
                                        @if(isset($course) && $students->count() > 0)
                                            @foreach($students as $student)
                                                <option value="{{ $student->id }}" {{ old('results.0.student_id') == $student->id ? 'selected' : '' }}>
                                                    {{ $student->user->name }} ({{ $student->roll_number ?? 'N/A' }})
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                    @error('results.0.student_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="midterm_marks">Midterm Marks</label>
                                    <input type="number" name="results[0][midterm_marks]" id="midterm_marks" 
                                           class="form-control @error('results.0.midterm_marks') is-invalid @enderror" 
                                           value="{{ old('results.0.midterm_marks') }}" min="0" max="100" step="0.01">
                                    @error('results.0.midterm_marks')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="final_marks">Final Marks</label>
                                    <input type="number" name="results[0][final_marks]" id="final_marks" 
                                           class="form-control @error('results.0.final_marks') is-invalid @enderror" 
                                           value="{{ old('results.0.final_marks') }}" min="0" max="100" step="0.01">
                                    @error('results.0.final_marks')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="quiz_marks">Quiz Marks</label>
                                    <input type="number" name="results[0][quiz_marks]" id="quiz_marks" 
                                           class="form-control @error('results.0.quiz_marks') is-invalid @enderror" 
                                           value="{{ old('results.0.quiz_marks') }}" min="0" max="100" step="0.01">
                                    @error('results.0.quiz_marks')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="assignment_marks">Assignment Marks</label>
                                    <input type="number" name="results[0][assignment_marks]" id="assignment_marks" 
                                           class="form-control @error('results.0.assignment_marks') is-invalid @enderror" 
                                           value="{{ old('results.0.assignment_marks') }}" min="0" max="100" step="0.01">
                                    @error('results.0.assignment_marks')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group mt-4">
                            <label for="remarks">Remarks</label>
                            <textarea name="results[0][remarks]" id="remarks" rows="2" 
                                      class="form-control @error('results.0.remarks') is-invalid @enderror">{{ old('results.0.remarks') }}</textarea>
                            @error('results.0.remarks')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Save Result
                            </button>
                            <a href="{{ route('teacher.results.index') }}" class="btn btn-light">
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
        // Update students dropdown when course changes
        const courseSelect = document.getElementById('course_id');
        if (courseSelect) {
            courseSelect.addEventListener('change', function() {
                const courseId = this.value;
                if (courseId) {
                    window.location.href = `{{ route('teacher.results.create') }}?course_id=${courseId}`;
                }
            });
        }
    });
</script>
@endpush
@endsection
