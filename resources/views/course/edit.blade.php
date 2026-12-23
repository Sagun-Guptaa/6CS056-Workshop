@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    <div class="mx-auto w-full max-w-2xl">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">Edit Course</h1>
            <p class="mt-1 text-sm text-gray-600">Update the course details below.</p>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
            @include('partials.errors')

            <form action="{{ route('courses.update', $course) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="mb-1 block text-sm font-medium text-gray-700">Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $course->name) }}"
                           class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                </div>

                <div>
                    <label for="description" class="mb-1 block text-sm font-medium text-gray-700">Description</label>
                    <textarea id="description" name="description" rows="4"
                              class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">{{ old('description', $course->description) }}</textarea>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="duration" class="mb-1 block text-sm font-medium text-gray-700">Duration (weeks)</label>
                        <input type="number" id="duration" name="duration" value="{{ old('duration', $course->duration) }}" min="1"
                               class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                    </div>

                    <div>
                        <label for="fee" class="mb-1 block text-sm font-medium text-gray-700">Fee</label>
                        <input type="number" id="fee" name="fee" step="0.01" value="{{ old('fee', $course->fee) }}" min="0"
                               class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                    </div>
                </div>

                <div>
                    <label for="difficulty" class="mb-1 block text-sm font-medium text-gray-700">Difficulty</label>
                    <select id="difficulty" name="difficulty"
                            class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                        @foreach(['Easy', 'Medium', 'Hard'] as $level)
                            <option
                                value="{{ $level }}"
                                {{ old('difficulty', $course->difficulty ?? '') === $level ? 'selected' : '' }}
                            >
                                {{ $level }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="rounded-md border border-gray-200 bg-gray-50 px-4 py-3">
                    <label for="is_active" class="flex items-center gap-3 text-sm font-medium text-gray-700">
                        <input type="hidden" name="is_active" value="0">
                        <input
                            type="checkbox"
                            id="is_active"
                            name="is_active"
                            value="1"
                            {{ old('is_active', $course->is_active) ? 'checked' : '' }}
                            class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                        >
                        <span>Active</span>
                    </label>
                </div>

                <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:items-center">
                    <a href="{{ route('courses.index') }}"
                       class="inline-flex cursor-pointer items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50">
                        Back to Courses
                    </a>
                    <button type="submit"
                            class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-300">
                        Update Course
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
