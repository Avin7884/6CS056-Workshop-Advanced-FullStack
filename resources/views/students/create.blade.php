@extends('layouts.app')
@section('title', 'Add Student | Training Institute')
@section('content')
    <div class="page-heading"><div><p class="eyebrow">Students</p><h1>Add student</h1></div><a href="{{ route('students.index') }}">Back to students</a></div>
    @include('partials.errors')
    <form class="card form-card" action="{{ route('students.store') }}" method="POST">@csrf @include('students.form')<button class="button">Save student</button></form>
@endsection
