@extends('layouts.app')
@section('title', $course->name . ' | Training Institute')
@section('content')
    <div class="page-heading"><div><p class="eyebrow">Course details</p><h1>{{ $course->name }}</h1></div><a class="button" href="{{ route('courses.edit', $course) }}">Edit course</a></div>
    <section class="card details"><dl><dt>Description</dt><dd>{{ $course->description }}</dd><dt>Duration</dt><dd>{{ $course->duration }} weeks</dd><dt>Fee</dt><dd>Rs. {{ number_format($course->fee, 2) }}</dd><dt>Difficulty</dt><dd><span class="badge">{{ $course->difficulty }}</span></dd></dl></section>
    <a href="{{ route('courses.index') }}">← Back to courses</a>
@endsection
