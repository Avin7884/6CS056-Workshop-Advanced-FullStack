@extends('layouts.app')
@section('title', 'Edit Student | Training Institute')
@section('content')
    <div class="page-heading"><div><p class="eyebrow">Students</p><h1>Edit {{ $student->name }}</h1></div><a href="{{ route('students.index') }}">Back to students</a></div>
    @include('partials.errors')
    <form class="card form-card" action="{{ route('students.update', $student) }}" method="POST">@csrf @method('PUT') @include('students.form')<button class="button">Update student</button></form>
@endsection
