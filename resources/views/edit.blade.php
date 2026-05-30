@extends('layout')

@section('content')

<div class="page-header">
    <h1>Edit Student</h1>
</div>

<div class="card">
    <form action="/students/{{ $student->id }}" method="POST" onsubmit="return validateStudentForm()">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">Student Name</label>
            <input type="text" id="name" name="name" value="{{ $student->name }}">
        </div>

        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" value="{{ $student->email }}">
        </div>

        <div class="form-group">
            <label for="course">Course</label>
            <input type="text" id="course" name="course" value="{{ $student->course }}">
        </div>

        <div class="form-buttons">
            <a href="/" class="btn btn-secondary">Back</a>
            <button type="submit" class="btn btn-success">Update Student</button>
        </div>
    </form>
</div>

@endsection