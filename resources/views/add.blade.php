@extends('layout')

@section('content')

<div class="page-header">
    <h1>Add Student</h1>
</div>

<div class="card">
    <form action="/students" method="POST" onsubmit="return validateStudentForm()">
        @csrf

        <div class="form-group">
            <label for="name">Student Name</label>
            <input type="text" id="name" name="name" placeholder="Enter student name">
        </div>

        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" placeholder="Enter email address">
        </div>

        <div class="form-group">
            <label for="course">Course</label>
            <input type="text" id="course" name="course" placeholder="Enter course name">
        </div>

        <div class="form-buttons">
            <a href="/" class="btn btn-secondary">Back</a>
            <button type="submit" class="btn btn-success">Save Student</button>
        </div>
    </form>
</div>

@endsection