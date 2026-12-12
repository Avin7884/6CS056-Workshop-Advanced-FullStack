@extends('layouts.app')
@section('title', 'Students | Training Institute')
@section('content')
    <div class="page-heading"><div><p class="eyebrow">Student management</p><h1>Students</h1><p class="muted">Keep your training institute's student records organised.</p></div><a class="button" href="{{ route('students.create') }}">Add student</a></div>
    <div class="search-field"><label for="student-search">Search students</label><input type="search" id="student-search" placeholder="Search students..."></div>
    <div class="table-wrap"><table><thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Actions</th></tr></thead><tbody id="student-table-body"><tr><td colspan="4">Loading students...</td></tr></tbody></table></div>
    <div id="student-pagination" class="pagination"><button type="button" id="student-previous" disabled>Previous</button><span id="student-page">Page 1</span><button type="button" id="student-next" disabled>Next</button></div>
@endsection
@push('scripts')
<script>
const studentSearch = document.querySelector('#student-search');
const studentTableBody = document.querySelector('#student-table-body');
let currentStudentPage = 1, lastStudentPage = 1, studentController = null, studentSearchTimeout;
async function loadStudents(page = 1) {
    if (studentController) studentController.abort();
    studentController = new AbortController();
    try {
        const response = await fetch(`{{ route('students.data') }}?${new URLSearchParams({ search: studentSearch.value, page })}`, { signal: studentController.signal, headers: { Accept: 'application/json' } });
        if (!response.ok) throw new Error('Unable to load students.');
        const data = await response.json();
        studentTableBody.innerHTML = renderStudents(data);
        currentStudentPage = data.current_page; lastStudentPage = data.last_page;
        updateStudentPagination(currentStudentPage, lastStudentPage);
    } catch (error) {
        if (error.name === 'AbortError') return;
        studentTableBody.innerHTML = '<tr><td colspan="4">Unable to load students. Please try again.</td></tr>';
    }
}
function renderStudents(data) { if (!data.students.length) return '<tr><td colspan="4">No students found.</td></tr>'; return data.students.map(student => `<tr><td><strong>${escapeHtml(student.name)}</strong></td><td>${escapeHtml(student.email)}</td><td>${escapeHtml(student.phone)}</td><td class="actions"><a href="/students/${student.id}">View</a><a href="/students/${student.id}/edit">Edit</a></td></tr>`).join(''); }
function updateStudentPagination(currentPage, lastPage) { document.querySelector('#student-previous').disabled = currentPage === 1; document.querySelector('#student-next').disabled = currentPage === lastPage; document.querySelector('#student-page').textContent = `Page ${currentPage}`; }
function escapeHtml(value) { const element = document.createElement('div'); element.textContent = value ?? ''; return element.innerHTML; }
document.querySelector('#student-next').addEventListener('click', () => { if (currentStudentPage < lastStudentPage) loadStudents(currentStudentPage + 1); });
document.querySelector('#student-previous').addEventListener('click', () => { if (currentStudentPage > 1) loadStudents(currentStudentPage - 1); });
studentSearch.addEventListener('input', function () { clearTimeout(studentSearchTimeout); studentSearchTimeout = setTimeout(() => loadStudents(1), 300); });
document.addEventListener('DOMContentLoaded', () => loadStudents(1));
</script>
@endpush
