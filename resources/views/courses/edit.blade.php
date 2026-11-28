@extends('layouts.app')
@section('title', 'Edit Course | Training Institute')
@section('content')
    <div class="page-heading"><div><p class="eyebrow">Courses</p><h1>Edit {{ $course->name }}</h1></div><a href="{{ route('courses.index') }}">Back to courses</a></div>
    @include('partials.errors')
    <form class="card form-card" action="{{ route('courses.update', $course) }}" method="POST">@csrf @method('PUT') @include('courses.form')<button class="button">Update course</button></form>
@endsection
