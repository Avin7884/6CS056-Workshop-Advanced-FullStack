@extends('layouts.app')
@section('title', 'Courses | Training Institute')
@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between"><div><p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Course management</p><h1 class="mt-1 text-3xl font-bold tracking-tight">Courses</h1><p class="mt-2 text-gray-600">Manage the courses offered by your institute.</p></div><a class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 cursor-pointer" href="{{ route('courses.create') }}">Add course</a></div>
    <div class="mb-4 max-w-md text-sm font-medium text-gray-700"><label for="course-search">Search courses</label><input class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200" type="search" id="course-search" placeholder="Search by course name..."></div>
    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm"><table class="w-full min-w-[650px] text-left text-sm [&_tbody_td]:border-t [&_tbody_td]:border-gray-100 [&_tbody_td]:px-4 [&_tbody_td]:py-4 [&_tbody_tr:hover]:bg-gray-50 [&_tbody_a]:mr-3 [&_tbody_a]:font-medium [&_tbody_a]:text-blue-700 [&_tbody_a:hover]:underline [&_tbody_form]:inline"><thead class="bg-gray-100 text-xs uppercase tracking-wide text-gray-600"><tr class="hover:bg-gray-50"><th class="px-4 py-3 font-semibold">Course</th><th class="px-4 py-3 font-semibold">Duration</th><th class="px-4 py-3 font-semibold">Fee</th><th class="px-4 py-3 font-semibold">Level</th><th class="px-4 py-3 font-semibold">Actions</th></tr></thead><tbody id="course-results">
        @forelse ($courses as $course)
            <tr class="hover:bg-gray-50"><td class="border-t border-gray-100 px-4 py-4"><strong>{{ $course->name }}</strong></td><td class="border-t border-gray-100 px-4 py-4">{{ $course->duration }} weeks</td><td class="border-t border-gray-100 px-4 py-4">Rs. {{ number_format($course->fee, 2) }}</td><td class="border-t border-gray-100 px-4 py-4"><span class="rounded-full bg-blue-50 px-2 py-1 text-xs font-medium text-blue-700">{{ $course->difficulty }}</span></td><td class="whitespace-nowrap border-t border-gray-100 px-4 py-4 text-blue-700 [&_a]:mr-3 [&_a]:font-medium [&_a:hover]:underline [&_form]:inline"><a href="{{ route('courses.show', $course) }}">View</a><a href="{{ route('courses.edit', $course) }}">Edit</a><x-delete-form :action="route('courses.destroy', $course)" message="Delete this course?" /></td></tr>
        @empty
            <tr class="hover:bg-gray-50"><td colspan="5">No courses found.</td></tr>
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
