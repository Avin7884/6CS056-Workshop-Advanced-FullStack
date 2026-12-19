<x-layouts.app title="Students">
    <div class="mb-4 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold">Students</h1>
            <p class="text-gray-500">View, search and manage the students of the institute.</p>
        </div>
        <a href="{{ route('students.create') }}" class="inline-block cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 text-center">Create Student</a>
    </div>

    <div class="p-4 rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="mb-4 md:max-w-sm">
            <label for="student-search" class="mb-1 block text-sm font-medium text-gray-700">Search Students</label>
            <input type="search" id="student-search" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200" placeholder="Search students...">
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] text-left text-sm">
                <thead class="border-b border-gray-200 bg-gray-100 text-gray-600">
                    <tr>
                        <th class="px-2 py-3 font-semibold">ID</th>
                        <th class="px-2 py-3 font-semibold">Name</th>
                        <th class="px-2 py-3 font-semibold">Email</th>
                        <th class="px-2 py-3 font-semibold">Phone</th>
                        <th class="px-2 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body" class="divide-y divide-gray-200">
                    {{-- Students will be loaded using Fetch API --}}
                </tbody>
            </table>
        </div>

        <div id="student-pagination" class="mt-4 flex items-center justify-center gap-3 md:justify-end">
            <button type="button" id="student-previous" class="inline-block cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-40" disabled>Previous</button>
            <span id="student-page" class="text-sm text-gray-600">Page 1</span>
            <button type="button" id="student-next" class="inline-block cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-40">Next</button>
        </div>
    </div>

    <script>
    let currentStudentPage = 1;
    let lastStudentPage = 1;
    let studentController = null;
    let studentSearchTimeout;

    async function loadStudents(page = 1) {
        const search = document.querySelector('#student-search').value;
        const params = new URLSearchParams({ page });

        if (search) {
            params.set('search', search);
        }

        // Cancel the previous request before starting a new one.
        studentController?.abort();
        studentController = new AbortController();

        const tableBody = document.querySelector('#student-table-body');

        try {
            const response = await fetch(`{{ route('students.data') }}?${params}`, {
                headers: { 'Accept': 'application/json' },
                signal: studentController.signal,
            });

            if (!response.ok) {
                throw new Error(`Server responded with ${response.status}`);
            }

            const data = await response.json();

            tableBody.innerHTML = renderStudents(data);
            currentStudentPage = data.current_page;
            lastStudentPage = data.last_page;
            updateStudentPagination(currentStudentPage, lastStudentPage);
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }

            tableBody.innerHTML = '<tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">Could not load students. Please try again.</td></tr>';
        }
    }

    function renderStudents(data) {
        if (data.students.length === 0) {
            return '<tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">No students found.</td></tr>';
        }

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        let studentTableRows = '';

        data.students.forEach(student => {
            studentTableRows += `
                <tr class="hover:bg-gray-50">
                    <td class="px-2 py-3 whitespace-nowrap">${student.id}</td>
                    <td class="px-2 py-3">${escapeHtml(student.name)}</td>
                    <td class="px-2 py-3 whitespace-nowrap">${escapeHtml(student.email)}</td>
                    <td class="px-2 py-3 whitespace-nowrap">${escapeHtml(student.phone)}</td>
                    <td class="px-2 py-3 whitespace-nowrap">
                        <a href="/students/${student.id}" class="rounded-md border border-gray-300 px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-100">View</a>
                        <a href="/students/${student.id}/edit" class="rounded-md border border-gray-300 px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-100">Edit</a>
                        <form action="/students/${student.id}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="cursor-pointer rounded-md bg-blue-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-blue-700">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        });

        return studentTableRows;
    }

    function updateStudentPagination(currentStudentPage, lastStudentPage) {
        document.querySelector('#student-previous').disabled = currentStudentPage === 1;
        document.querySelector('#student-next').disabled = currentStudentPage === lastStudentPage;
        document.querySelector('#student-page').textContent = `Page ${currentStudentPage}`;
    }

    // Names come from user input, so escape them before adding them as HTML.
    function escapeHtml(value) {
        const div = document.createElement('div');
        div.textContent = value ?? '';
        return div.innerHTML;
    }

    document.querySelector('#student-next').addEventListener('click', function () {
        if (currentStudentPage < lastStudentPage) {
            loadStudents(currentStudentPage + 1);
        }
    });

    document.querySelector('#student-previous').addEventListener('click', function () {
        if (currentStudentPage > 1) {
            loadStudents(currentStudentPage - 1);
        }
    });

    document.querySelector('#student-search').addEventListener('input', function () {
        clearTimeout(studentSearchTimeout);
        studentSearchTimeout = setTimeout(() => loadStudents(1), 400);
    });

    document.addEventListener('DOMContentLoaded', function () {
        loadStudents(1);
    });
    </script>
</x-layouts.app>
