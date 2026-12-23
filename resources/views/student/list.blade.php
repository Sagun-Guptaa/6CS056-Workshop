@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">Students</h1>
                <p class="mt-1 text-sm text-gray-600">Browse, search, and manage student records.</p>
            </div>
            <a href="{{ route('students.create') }}"
               class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-300">
                Add Student
            </a>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
            <div class="max-w-md">
                <label for="student-search" class="mb-1 block text-sm font-medium text-gray-700">Search Students</label>
                <input type="search" id="student-search" placeholder="Search students..."
                       class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            </div>

            <p id="student-error" class="mt-3 hidden rounded-md border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700"></p>

            <div class="mt-4 overflow-x-auto">
                <table class="min-w-[640px] w-full border-collapse text-left text-sm">
                    <thead class="bg-gray-50 text-gray-700">
                        <tr>
                            <th class="border-b border-gray-200 px-4 py-3 font-semibold">ID</th>
                            <th class="border-b border-gray-200 px-4 py-3 font-semibold">Name</th>
                            <th class="border-b border-gray-200 px-4 py-3 font-semibold">Email</th>
                            <th class="border-b border-gray-200 px-4 py-3 font-semibold">Phone</th>
                            <th class="border-b border-gray-200 px-4 py-3 font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="student-table-body" class="divide-y divide-gray-100">
                        {{-- Students will be loaded using Fetch API --}}
                    </tbody>
                </table>
            </div>

            <div id="student-pagination" class="mt-4 flex flex-col gap-3 border-t border-gray-100 pt-4 sm:flex-row sm:items-center sm:justify-between">
                <span id="student-page" class="text-sm text-gray-600">Page 1</span>
                <div class="flex items-center gap-2">
                    <button type="button" id="student-previous" disabled
                            class="inline-flex cursor-pointer items-center justify-center rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">
                        Previous
                    </button>
                    <button type="button" id="student-next"
                            class="inline-flex cursor-pointer items-center justify-center rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">
                        Next
                    </button>
                </div>
            </div>
        </div>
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
                        <td colspan="5" class="px-4 py-8 text-center text-sm text-gray-500">No students found.</td>
                    </tr>
                `;
                return;
            }

            let studentTableRows = '';
            data.students.forEach(student => {
                studentTableRows += `
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-700">${student.id}</td>
                        <td class="px-4 py-3 font-medium text-gray-900">${escapeHtml(student.name)}</td>
                        <td class="px-4 py-3 text-gray-700">${escapeHtml(student.email)}</td>
                        <td class="px-4 py-3 text-gray-700 whitespace-nowrap">${escapeHtml(student.phone ?? '')}</td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="/students/${student.id}" class="text-sm font-medium text-blue-600 hover:text-blue-700 hover:underline">View</a>
                                <a href="/students/${student.id}/edit" class="text-sm font-medium text-amber-600 hover:text-amber-700 hover:underline">Edit</a>
                                <form action="/students/${student.id}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                                    <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? ''}" autocomplete="off">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="cursor-pointer rounded-md bg-red-50 px-2.5 py-1.5 text-sm font-medium text-red-600 transition hover:bg-red-100">Delete</button>
                                </form>
                            </div>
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
            errorEl.classList.add('hidden');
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
                errorEl.classList.remove('hidden');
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
