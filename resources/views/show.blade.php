@extends('layout')

@section('content')

<div class="page-header">
    <h1>Student Details</h1>
</div>

<div class="card">
    <p><strong>ID:</strong> {{ $student->id }}</p>
    <p><strong>Name:</strong> {{ $student->name }}</p>
    <p><strong>Email:</strong> {{ $student->email }}</p>
    <p><strong>Course:</strong> {{ $student->course }}</p>

    <br>

    <a href="/" class="btn btn-secondary">Back</a>
</div>

@endsection