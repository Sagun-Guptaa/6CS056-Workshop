@extends('layouts.app')

@section('title', 'Training Institute')

@section('content')
    <div class="mx-auto flex w-full max-w-3xl flex-1 items-center">
        <div class="w-full rounded-lg border border-gray-200 bg-white p-6 shadow-sm sm:p-10">
            <p class="mb-2 text-sm font-medium uppercase tracking-wide text-blue-600">Training Institute Management System</p>
            <h1 class="text-3xl font-bold text-gray-900 sm:text-4xl">Manage courses and students in one place.</h1>
            <p class="mt-4 max-w-2xl text-base text-gray-600">
                Use the system to create courses, register students, and keep training records organized.
            </p>

            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                @auth
                    <a href="{{ route('courses.index') }}"
                       class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">
                        View Courses
                    </a>
                    <a href="{{ route('students.index') }}"
                       class="inline-flex cursor-pointer items-center justify-center rounded-md border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50">
                        View Students
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">
                        Log in
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                           class="inline-flex cursor-pointer items-center justify-center rounded-md border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50">
                            Register
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </div>
@endsection
