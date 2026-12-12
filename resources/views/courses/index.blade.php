@extends('layouts.app')
@section('title', 'Courses | Training Institute')
@section('content')
    <div class="page-heading"><div><p class="eyebrow">Course management</p><h1>Courses</h1><p class="muted">Manage the courses offered by your institute.</p></div><a class="button" href="{{ route('courses.create') }}">Add course</a></div>
    <div class="search-field"><label for="course-search">Search courses</label><input type="search" id="course-search" placeholder="Search by course name..."></div>
    <div class="table-wrap"><table><thead><tr><th>Course</th><th>Duration</th><th>Fee</th><th>Level</th><th>Actions</th></tr></thead><tbody id="course-results">
        @forelse ($courses as $course)
            <tr><td><strong>{{ $course->name }}</strong></td><td>{{ $course->duration }} weeks</td><td>Rs. {{ number_format($course->fee, 2) }}</td><td><span class="badge">{{ $course->difficulty }}</span></td><td class="actions"><a href="{{ route('courses.show', $course) }}">View</a><a href="{{ route('courses.edit', $course) }}">Edit</a><x-delete-form :action="route('courses.destroy', $course)" message="Delete this course?" /></td></tr>
        @empty
            <tr><td colspan="5">No courses found.</td></tr>
        @endforelse
    </tbody></table></div>
@endsection
@push('scripts')
<script>
const searchInput = document.querySelector('#course-search');
const courseResults = document.querySelector('#course-results');
let courseSearchTimeout;
let courseSearchController;
async function searchCourses(search) {
    if (courseSearchController) courseSearchController.abort();
    courseSearchController = new AbortController();
    try {
        const response = await fetch(`{{ route('courses.search') }}?${new URLSearchParams({ search })}`, { signal: courseSearchController.signal, headers: { Accept: 'application/json' } });
        if (!response.ok) throw new Error('Unable to search courses.');
        const courses = await response.json();
        courseResults.innerHTML = courses.length ? courses.map(buildTableRow).join('') : '<tr><td colspan="5">No courses found.</td></tr>';
    } catch (error) {
        if (error.name === 'AbortError') return;
        courseResults.innerHTML = '<tr><td colspan="5">Unable to load courses. Please try again.</td></tr>';
    }
}
searchInput.addEventListener('input', function () { clearTimeout(courseSearchTimeout); courseSearchTimeout = setTimeout(() => searchCourses(this.value), 300); });
function escapeHtml(value) { const element = document.createElement('div'); element.textContent = value ?? ''; return element.innerHTML; }
function buildTableRow(course) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    return `<tr><td><strong>${escapeHtml(course.name)}</strong></td><td>${course.duration} weeks</td><td>Rs. ${Number(course.fee).toFixed(2)}</td><td><span class="badge">${escapeHtml(course.difficulty)}</span></td><td class="actions"><a href="/courses/${course.id}">View</a><a href="/courses/${course.id}/edit">Edit</a><form action="/courses/${course.id}" method="POST"><input type="hidden" name="_token" value="${csrfToken}"><input type="hidden" name="_method" value="DELETE"><button class="link-button danger" onclick="return confirm('Delete this course?')">Delete</button></form></td></tr>`;
}
</script>
@endpush
