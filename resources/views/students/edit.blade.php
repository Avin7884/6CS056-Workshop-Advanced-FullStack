@extends('layouts.app')
@section('title', 'Edit Student | Training Institute')
@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between"><div><p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Students</p><h1 class="mt-1 text-3xl font-bold tracking-tight">Edit {{ $student->name }}</h1></div><a class="font-medium text-blue-700 hover:text-blue-900 hover:underline" href="{{ route('students.index') }}">Back to students</a></div>
    <form class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8 max-w-3xl" action="{{ route('students.update', $student) }}" method="POST">@csrf @method('PUT') @include('students.form')<button class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 cursor-pointer mt-6 w-full sm:w-auto">Update student</button></form>
@endsection
