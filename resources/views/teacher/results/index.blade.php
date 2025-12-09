@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Results Management</h5>
                    <a href="{{ route('teacher.results.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Add New Result
                    </a>
                </div>

                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <form action="{{ route('teacher.results.index') }}" method="GET" class="mb-3">
                                <div class="input-group">
                                    <select name="course_id" class="form-select" onchange="this.form.submit()">
                                        <option value="">All Courses</option>
                                        @foreach($courses as $courseOption)
                                            <option value="{{ $courseOption->id }}" {{ request('course_id') == $courseOption->id ? 'selected' : '' }}>
                                                {{ $courseOption->code }} - {{ $courseOption->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </form>
                        </div>
                        <div class="col-md-4">
                            <form action="{{ route('teacher.results.index') }}" method="GET">
                                <div class="input-group">
                                    <input type="text" name="search" class="form-control" placeholder="Search by student name..." value="{{ request('search') }}">
                                    <button class="btn btn-outline-secondary" type="submit">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    @if($results->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Student</th>
                                        <th>Course</th>
                                        <th>Total Marks</th>
                                        <th>Grade</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($results as $result)
                                        <tr>
                                            <td>{{ $result->student->user->name }}</td>
                                            <td>{{ $result->course->code }}</td>
                                            <td>{{ $result->total_marks }}</td>
                                            <td>
                                                <span class="badge bg-{{ $result->status == 'pass' ? 'success' : 'danger' }}">
                                                    {{ $result->grade }}
                                                </span>
                                            </td>
                                            <td>{{ ucfirst($result->status) }}</td>
                                            <td>{{ $result->created_at->format('M d, Y') }}</td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('teacher.results.show', $result->id) }}" class="btn btn-info">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('teacher.results.edit', $result->id) }}" class="btn btn-primary">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('teacher.results.destroy', $result->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this result?')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="d-flex justify-content-center mt-4">
                            {{ $results->withQueryString()->links() }}
                        </div>
                    @else
                        <div class="alert alert-info text-center">
                            No results found. 
                            <a href="{{ route('teacher.results.create') }}">Add a new result</a> to get started.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
