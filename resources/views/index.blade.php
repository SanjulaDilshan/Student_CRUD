@extends('layout')

@section('content')

<div class="page-header">
    <h1>Students List</h1>
    <a href="/students/create" class="btn btn-primary">+ Add Student</a>
</div>

@if(session('success'))
    <div class="alert">
        {{ session('success') }}
    </div>
@endif

<div class="card">
    <h2>Student Details</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Student Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($students as $student)
                <tr>
                    <td>{{ $student->id }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->course }}</td>
                    <td>
                        <div class="action-buttons">
                            <a href="/students/{{ $student->id }}" class="btn btn-info">View</a>

                            <a href="/students/{{ $student->id }}/edit" class="btn btn-warning">Edit</a>

                            <form action="/students/{{ $student->id }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger" onclick="return confirmDelete()">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;">No students found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection