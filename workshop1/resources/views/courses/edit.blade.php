
@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
<div class="mx-auto max-w-3xl">
    <h1 class="mb-6 text-2xl font-bold text-gray-900">Edit Course</h1>

    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
        <form action="{{ route('courses.update', $course->id) }}" method="POST">
            @method('PUT')
            @include('courses._form')
        </form>
    </div>
</div>
@endsection
