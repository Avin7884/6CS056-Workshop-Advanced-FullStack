@extends('layouts.app')
@section('title', 'Add Course | Training Institute')
@section('content')
    <div class="page-heading"><div><p class="eyebrow">Courses</p><h1>Add course</h1></div><a href="{{ route('courses.index') }}">Back to courses</a></div>
    @include('partials.errors')
    <form class="card form-card" action="{{ route('courses.store') }}" method="POST">@csrf @include('courses.form')<button class="button">Save course</button></form>
@endsection
