@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <h1>Students</h1>

    <a href="{{ route('students.create') }}">Create Student</a>

    <div>
        <label for="student-search">Search Students</label>
        <input type="search" id="student-search" placeholder="Search students...">
    </div>
    <br>

    <p id="student-error" style="display:none; color:red;"></p>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="student-table-body">
            {{-- Students will be loaded using Fetch API --}}
        </tbody>
    </table>

    <div id="student-pagination">
        <button type="button" id="student-previous" disabled>Previous</button>
        <span id="student-page">Page 1</span>
        <button type="button" id="student-next">Next</button>
    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout = null;

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function renderStudents(data) {
            const tbody = document.querySelector('#student-table-body');

            if (!data.students || data.students.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="5">No students found.</td>
                    </tr>
                `;
                return;
            }

            let studentTableRows = '';
            data.students.forEach(student => {
                studentTableRows += `
                    <tr>
                        <td>${student.id}</td>
                        <td>${escapeHtml(student.name)}</td>
                        <td>${escapeHtml(student.email)}</td>
                        <td>${escapeHtml(student.phone ?? '')}</td>
                        <td>
                            <a href="/students/${student.id}">View</a>
                            <a href="/students/${student.id}/edit">Edit</a>
                            <form action="/students/${student.id}" method="POST" style="display:inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? ''}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                `;
            });

            tbody.innerHTML = studentTableRows;
        }

        function updateStudentPagination(currentPage, lastPage) {
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            previousButton.disabled = currentPage === 1;
            nextButton.disabled = currentPage === lastPage;
            pageLabel.textContent = `Page ${currentPage}`;
        }

        async function loadStudents(page = 1) {
            const search = document.querySelector('#student-search').value;
            const errorEl = document.querySelector('#student-error');
            errorEl.style.display = 'none';
            errorEl.textContent = '';

            if (studentController) {
                studentController.abort();
            }
            studentController = new AbortController();

            const params = new URLSearchParams();
            params.set('search', search);
            params.set('page', String(page));

            try {
                const response = await fetch(`{{ route('students.data') }}?${params.toString()}`, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    signal: studentController.signal
                });

                if (!response.ok) {
                    throw new Error(`Server error: ${response.status}`);
                }

                const data = await response.json();
                renderStudents(data);

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                errorEl.textContent = 'Could not load students. Please try again.';
                errorEl.style.display = 'block';
                console.error(error);
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);

            document.querySelector('#student-next').addEventListener('click', function () {
                if (currentStudentPage >= lastStudentPage) {
                    return;
                }
                loadStudents(currentStudentPage + 1);
            });

            document.querySelector('#student-previous').addEventListener('click', function () {
                if (currentStudentPage <= 1) {
                    return;
                }
                loadStudents(currentStudentPage - 1);
            });

            document.querySelector('#student-search').addEventListener('input', function () {
                clearTimeout(studentSearchTimeout);
                studentSearchTimeout = setTimeout(() => {
                    loadStudents(1);
                }, 300);
            });
        });
    </script>
@endsection
