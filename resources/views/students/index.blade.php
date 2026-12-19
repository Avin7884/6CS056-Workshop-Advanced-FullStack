@extends('layouts.app')
@section('title', 'Students | Training Institute')
@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between"><div><p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Student management</p><h1 class="mt-1 text-3xl font-bold tracking-tight">Students</h1><p class="mt-2 text-gray-600">Keep your training institute's student records organised.</p></div><a class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 cursor-pointer" href="{{ route('students.create') }}">Add student</a></div>
    <div class="mb-4 max-w-md text-sm font-medium text-gray-700"><label for="student-search">Search students</label><input class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200" type="search" id="student-search" placeholder="Search students..."></div>
    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm"><table class="w-full min-w-[650px] text-left text-sm [&_tbody_td]:border-t [&_tbody_td]:border-gray-100 [&_tbody_td]:px-4 [&_tbody_td]:py-4 [&_tbody_tr:hover]:bg-gray-50 [&_tbody_a]:mr-3 [&_tbody_a]:font-medium [&_tbody_a]:text-blue-700 [&_tbody_a:hover]:underline [&_tbody_form]:inline"><thead class="bg-gray-100 text-xs uppercase tracking-wide text-gray-600"><tr class="hover:bg-gray-50"><th class="px-4 py-3 font-semibold">Name</th><th class="px-4 py-3 font-semibold">Email</th><th class="px-4 py-3 font-semibold">Phone</th><th class="px-4 py-3 font-semibold">Actions</th></tr></thead><tbody id="student-table-body"></tbody></table></div>
    <div id="student-pagination" class="mt-4 flex flex-wrap items-center gap-4 text-sm [&_button]:rounded-md [&_button]:border [&_button]:border-gray-300 [&_button]:bg-white [&_button]:px-3 [&_button]:py-2 [&_button:disabled]:opacity-50"><button type="button" id="student-previous" disabled>Previous</button><span id="student-page">Page 1</span><button type="button" id="student-next" disabled>Next</button></div>
@endsection
@push('scripts')
<script>
    const studentSearch = document.querySelector('#student-search');
    const studentTableBody = document.querySelector('#student-table-body');
    let currentStudentPage = 1;
    let lastStudentPage = 1;
    let studentController = null;
    let studentSearchTimeout;

    async function loadStudents(page = 1) {
        // Abort the previous request
        if (studentController) {
            studentController.abort();
        }
        studentController = new AbortController();

        try {
            const response = await fetch(
                `{{ route('students.data') }}?${new URLSearchParams({ search: studentSearch.value, page })}`,
                {
                    signal: studentController.signal,
                    headers: { Accept: 'application/json' },
                }
            );

            if (!response.ok) {
                throw new Error('Unable to load students.');
            }

            const data = await response.json();
            studentTableBody.innerHTML = renderStudents(data);
            currentStudentPage = data.current_page;
            lastStudentPage = data.last_page;
            updateStudentPagination(currentStudentPage, lastStudentPage);
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }
            studentTableBody.innerHTML =
                '<tr class="hover:bg-gray-50"><td colspan="4">Unable to load students. Please try again.</td></tr>';
        }
    }

    function renderStudents(data) {
        if (!data.students.length) {
            return '<tr class="hover:bg-gray-50"><td colspan="4">No students found.</td></tr>';
        }

        return data.students.map(student => `<tr class="hover:bg-gray-50">
            <td class="border-t border-gray-100 px-4 py-4"><strong>${escapeHtml(student.name)}</strong></td>
            <td class="border-t border-gray-100 px-4 py-4">${escapeHtml(student.email)}</td>
            <td class="border-t border-gray-100 px-4 py-4">${escapeHtml(student.phone)}</td>
            <td class="whitespace-nowrap border-t border-gray-100 px-4 py-4 text-blue-700 [&_a]:mr-3 [&_a]:font-medium [&_a:hover]:underline [&_form]:inline">
                <a href="/students/${student.id}">View</a>
                <a href="/students/${student.id}/edit">Edit</a>
            </td>
        </tr>`).join('');
    }

    function updateStudentPagination(currentPage, lastPage) {
        document.querySelector('#student-previous').disabled = currentPage === 1;
        document.querySelector('#student-next').disabled = currentPage === lastPage;
        document.querySelector('#student-page').textContent = `Page ${currentPage}`;
    }

    function escapeHtml(value) {
        const element = document.createElement('div');
        element.textContent = value ?? '';
        return element.innerHTML;
    }

    document.querySelector('#student-next').addEventListener('click', () => {
        if (currentStudentPage < lastStudentPage) {
            loadStudents(currentStudentPage + 1);
        }
    });

    document.querySelector('#student-previous').addEventListener('click', () => {
        if (currentStudentPage > 1) {
            loadStudents(currentStudentPage - 1);
        }
    });

    // Debounce: wait 300 ms after the last keystroke, then search from page 1
    studentSearch.addEventListener('input', function () {
        clearTimeout(studentSearchTimeout);
        studentSearchTimeout = setTimeout(() => loadStudents(1), 300);
    });

    document.addEventListener('DOMContentLoaded', () => loadStudents(1));
</script>
@endpush
