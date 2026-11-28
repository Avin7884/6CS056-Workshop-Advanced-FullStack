@extends('layouts.app')
@section('title', 'Courses | Training Institute')
@section('content')
    <div class="page-heading"><div><p class="eyebrow">Course management</p><h1>Courses</h1><p class="muted">Manage the courses offered by your institute.</p></div><a class="button" href="{{ route('courses.create') }}">Add course</a></div>
    @if ($courses->isEmpty())
        <section class="empty-state"><h2>No courses yet</h2><p>Add a course to build your institute catalogue.</p><a class="button" href="{{ route('courses.create') }}">Add course</a></section>
    @else
        <div class="table-wrap"><table><thead><tr><th>Course</th><th>Duration</th><th>Fee</th><th>Level</th><th>Actions</th></tr></thead><tbody>
            @foreach ($courses as $course)
                <tr><td><strong>{{ $course->name }}</strong></td><td>{{ $course->duration }} weeks</td><td>Rs. {{ number_format($course->fee, 2) }}</td><td><span class="badge">{{ $course->difficulty }}</span></td><td class="actions"><a href="{{ route('courses.show', $course) }}">View</a><a href="{{ route('courses.edit', $course) }}">Edit</a><form action="{{ route('courses.destroy', $course) }}" method="POST">@csrf @method('DELETE')<button class="link-button danger" onclick="return confirm('Delete this course?')">Delete</button></form></td></tr>
            @endforeach
        </tbody></table></div>
    @endif
@endsection
