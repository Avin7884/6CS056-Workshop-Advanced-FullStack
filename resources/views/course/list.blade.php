@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="mb-4 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold">Courses</h1>
            <p class="text-gray-500">View, search and manage the courses offered by the institute.</p>
        </div>
        <a href="{{ route('courses.create') }}" class="inline-block cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 text-center">Create Course</a>
    </div>

    <div class="p-4 rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="mb-4 md:max-w-sm">
            <label for="course-search" class="mb-1 block text-sm font-medium text-gray-700">Search Courses</label>
            <input type="search" id="course-search" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200" placeholder="Search by course name...">
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] text-left text-sm">
                <thead class="border-b border-gray-200 bg-gray-100 text-gray-600">
                    <tr>
                        <th class="px-2 py-3 font-semibold">ID</th>
                        <th class="px-2 py-3 font-semibold">Name</th>
                        <th class="px-2 py-3 font-semibold">Duration</th>
                        <th class="px-2 py-3 font-semibold">Fee</th>
                        <th class="px-2 py-3 font-semibold">Difficulty</th>
                        <th class="px-2 py-3 font-semibold">Active</th>
                        <th class="px-2 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results" class="divide-y divide-gray-200">
                    @forelse($courses as $course)
                        <tr class="hover:bg-gray-50">
                            <td class="px-2 py-3 whitespace-nowrap">{{ $course->id }}</td>
                            <td class="px-2 py-3">{{ $course->name }}</td>
                            <td class="px-2 py-3 whitespace-nowrap">{{ $course->duration }} weeks</td>
                            <td class="px-2 py-3 whitespace-nowrap">{{ number_format($course->fee, 2) }}</td>
                            <td class="px-2 py-3 whitespace-nowrap">{{ $course->difficulty }}</td>
                            <td class="px-2 py-3 whitespace-nowrap">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                            <td class="px-2 py-3 whitespace-nowrap">
                                <a href="{{ route('courses.show', $course) }}" class="rounded-md border border-gray-300 px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-100">View</a>
                                <a href="{{ route('courses.edit', $course) }}" class="rounded-md border border-gray-300 px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-100">Edit</a>
                                <x-delete-form :action="route('courses.destroy', $course)" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
    const searchInput = document.querySelector('#course-search');
    const courseResults = document.querySelector('#course-results');
    let searchTimeout;
    let courseController = null;

    async function searchCourses(search) {
        // Cancel the previous request so an older response cannot overwrite a newer one.
        courseController?.abort();
        courseController = new AbortController();

        const params = new URLSearchParams({ search });

        try {
            const response = await fetch(`{{ route('courses.search') }}?${params}`, {
                headers: { 'Accept': 'application/json' },
                signal: courseController.signal,
            });

            if (!response.ok) {
                throw new Error(`Server responded with ${response.status}`);
            }

            const courses = await response.json();

            courseResults.innerHTML = courses.length
                ? courses.map(buildTableRow).join('')
                : '<tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td></tr>';
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }

            courseResults.innerHTML = '<tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">Could not load courses. Please try again.</td></tr>';
        }
    }

    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => searchCourses(this.value), 400);
    });

    function buildTableRow(course) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        return `
            <tr class="hover:bg-gray-50">
                <td class="px-2 py-3 whitespace-nowrap">${course.id}</td>
                <td class="px-2 py-3">${escapeHtml(course.name)}</td>
                <td class="px-2 py-3 whitespace-nowrap">${course.duration} weeks</td>
                <td class="px-2 py-3 whitespace-nowrap">${Number(course.fee).toLocaleString('en-US', { minimumFractionDigits: 2 })}</td>
                <td class="px-2 py-3 whitespace-nowrap">${escapeHtml(course.difficulty)}</td>
                <td class="px-2 py-3 whitespace-nowrap">${course.is_active ? 'Yes' : 'No'}</td>
                <td class="px-2 py-3 whitespace-nowrap">
                    <a href="/courses/${course.id}" class="rounded-md border border-gray-300 px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-100">View</a>
                    <a href="/courses/${course.id}/edit" class="rounded-md border border-gray-300 px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-100">Edit</a>
                    <form action="/courses/${course.id}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                        <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="cursor-pointer rounded-md bg-blue-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-blue-700">Delete</button>
                    </form>
                </td>
            </tr>
        `;
    }

    // Names come from user input, so escape them before adding them as HTML.
    function escapeHtml(value) {
        const div = document.createElement('div');
        div.textContent = value ?? '';
        return div.innerHTML;
    }
    </script>
@endsection
