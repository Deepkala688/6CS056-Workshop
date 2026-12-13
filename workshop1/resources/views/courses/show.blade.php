
@extends('layouts.app')

@section('title', $course->name)

@section('content')
<div class="mx-auto max-w-3xl">
    <h1 class="mb-6 text-2xl font-bold text-gray-900">{{ $course->name }}</h1>

    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
        <dl class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <dt class="text-sm font-medium text-gray-500">Description</dt>
                <dd class="mt-1 text-gray-900">{{ $course->description }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Duration</dt>
                <dd class="mt-1 text-gray-900">{{ $course->duration }} weeks</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Fee</dt>
                <dd class="mt-1 text-gray-900">Rs. {{ number_format($course->fee, 2) }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Difficulty</dt>
                <dd class="mt-1 text-gray-900">{{ $course->difficulty }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Status</dt>
                <dd class="mt-1">
                    <span class="{{ $course->is_active ? 'rounded-full bg-green-100 px-3 py-1 text-sm font-medium text-green-800' : 'rounded-full bg-gray-100 px-3 py-1 text-sm font-medium text-gray-700' }}">
                        {{ $course->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Created</dt>
                <dd class="mt-1 text-gray-900">{{ $course->created_at }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Updated</dt>
                <dd class="mt-1 text-gray-900">{{ $course->updated_at }}</dd>
            </div>
        </dl>

        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('courses.edit', $course) }}"
               class="rounded-md bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                Edit
            </a>
            <a href="{{ route('courses.index') }}"
               class="rounded-md border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-100">
                Back
            </a>
        </div>
    </div>
</div>
@endsection
