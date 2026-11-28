@extends('layouts.app')
@section('title', $student->name . ' | Training Institute')
@section('content')
    <div class="page-heading"><div><p class="eyebrow">Student profile</p><h1>{{ $student->name }}</h1></div><a class="button" href="{{ route('students.edit', $student) }}">Edit student</a></div>
    <section class="card details"><dl><dt>Email</dt><dd>{{ $student->email }}</dd><dt>Phone</dt><dd>{{ $student->phone }}</dd><dt>Address</dt><dd>{{ $student->address }}</dd><dt>Date of birth</dt><dd>{{ $student->date_of_birth->format('d M Y') }} ({{ $student->age }} years old)</dd></dl></section>
    <a href="{{ route('students.index') }}">← Back to students</a>
@endsection
