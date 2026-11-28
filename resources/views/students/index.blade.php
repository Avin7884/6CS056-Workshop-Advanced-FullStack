@extends('layouts.app')

@section('title', 'Students | Training Institute')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">Student management</p>
            <h1>Students</h1>
            <p class="muted">Keep your training institute's student records organised.</p>
        </div>
        <a class="button" href="{{ route('students.create') }}">Add student</a>
    </div>

    @if ($students->isEmpty())
        <section class="empty-state">
            <h2>No students yet</h2>
            <p>Add the first student to start building your class list.</p>
            <a class="button" href="{{ route('students.create') }}">Add student</a>
        </section>
    @else
        <div class="table-wrap">
            <table>
                <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Actions</th></tr></thead>
                <tbody>
                    @foreach ($students as $student)
                        <tr>
                            <td><strong>{{ $student->name }}</strong></td>
                            <td>{{ $student->email }}</td>
                            <td>{{ $student->phone }}</td>
                            <td class="actions">
                                <a href="{{ route('students.show', $student) }}">View</a>
                                <a href="{{ route('students.edit', $student) }}">Edit</a>
                                <form action="{{ route('students.destroy', $student) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button class="link-button danger" onclick="return confirm('Delete this student?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
