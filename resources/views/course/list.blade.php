@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">Courses</h1>
                <p class="mt-1 text-sm text-gray-600">Manage course offerings, fees, and availability.</p>
            </div>
            <a href="{{ route('courses.create') }}"
               class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-300">
                Add Course
            </a>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
            <div class="max-w-md">
                <label for="course-search" class="mb-1 block text-sm font-medium text-gray-700">Search Courses</label>
                <input type="search" id="course-search" placeholder="Search by course name..."
                       class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            </div>

            <p id="course-search-error" class="mt-3 hidden rounded-md border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700"></p>

            <div class="mt-4 overflow-x-auto">
                <table class="min-w-[760px] w-full border-collapse text-left text-sm">
                    <thead class="bg-gray-50 text-gray-700">
                        <tr>
                            <th class="border-b border-gray-200 px-4 py-3 font-semibold">ID</th>
                            <th class="border-b border-gray-200 px-4 py-3 font-semibold">Name</th>
                            <th class="border-b border-gray-200 px-4 py-3 font-semibold whitespace-nowrap">Duration (weeks)</th>
                            <th class="border-b border-gray-200 px-4 py-3 font-semibold">Fee</th>
                            <th class="border-b border-gray-200 px-4 py-3 font-semibold">Difficulty</th>
                            <th class="border-b border-gray-200 px-4 py-3 font-semibold">Active</th>
                            <th class="border-b border-gray-200 px-4 py-3 font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="course-results" class="divide-y divide-gray-100">
                        @forelse($courses as $course)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 text-gray-700">{{ $course->id }}</td>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                                <td class="px-4 py-3 text-gray-700">{{ $course->duration }}</td>
                                <td class="px-4 py-3 text-gray-700 whitespace-nowrap">{{ number_format($course->fee, 2) }}</td>
                                <td class="px-4 py-3 text-gray-700">{{ $course->difficulty }}</td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium {{ $course->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                        {{ $course->is_active ? 'Yes' : 'No' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <a href="{{ route('courses.show', $course) }}" class="text-sm font-medium text-blue-600 hover:text-blue-700 hover:underline">View</a>
                                        <a href="{{ route('courses.edit', $course) }}" class="text-sm font-medium text-amber-600 hover:text-amber-700 hover:underline">Edit</a>
                                        <form action="{{ route('courses.destroy', $course) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="cursor-pointer rounded-md bg-red-50 px-2.5 py-1.5 text-sm font-medium text-red-600 transition hover:bg-red-100">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-sm text-gray-500">No courses found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const searchError = document.querySelector('#course-search-error');
        let searchTimeout = null;
        let courseController = null;

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
            const isActive = course.is_active ? 'Yes' : 'No';
            const fee = Number(course.fee).toFixed(2);
            const activeClass = course.is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600';

            return `
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-gray-700">${course.id}</td>
                    <td class="px-4 py-3 font-medium text-gray-900">${escapeHtml(course.name)}</td>
                    <td class="px-4 py-3 text-gray-700">${course.duration}</td>
                    <td class="px-4 py-3 text-gray-700 whitespace-nowrap">${fee}</td>
                    <td class="px-4 py-3 text-gray-700">${escapeHtml(course.difficulty)}</td>
                    <td class="px-4 py-3">
                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium ${activeClass}">${isActive}</span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex flex-wrap items-center gap-2">
                            <a href="/courses/${course.id}" class="text-sm font-medium text-blue-600 hover:text-blue-700 hover:underline">View</a>
                            <a href="/courses/${course.id}/edit" class="text-sm font-medium text-amber-600 hover:text-amber-700 hover:underline">Edit</a>
                            <form action="/courses/${course.id}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="cursor-pointer rounded-md bg-red-50 px-2.5 py-1.5 text-sm font-medium text-red-600 transition hover:bg-red-100">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        }

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        async function searchCourses(search) {
            if (courseController) {
                courseController.abort();
            }

            courseController = new AbortController();
            searchError.classList.add('hidden');
            searchError.textContent = '';

            try {
                const params = new URLSearchParams();
                params.set('search', search);

                const response = await fetch(`{{ route('courses.search') }}?${params.toString()}`, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    signal: courseController.signal
                });

                if (!response.ok) {
                    throw new Error(`Server error: ${response.status}`);
                }

                const courses = await response.json();

                if (!Array.isArray(courses) || courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-sm text-gray-500">No courses found.</td>
                        </tr>
                    `;
                    return;
                }

                courseResults.innerHTML = courses.map(buildTableRow).join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                searchError.textContent = 'Could not load courses. Please try again.';
                searchError.classList.remove('hidden');
                console.error(error);
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(() => {
                searchCourses(this.value);
            }, 300);
        });
    </script>
@endsection
