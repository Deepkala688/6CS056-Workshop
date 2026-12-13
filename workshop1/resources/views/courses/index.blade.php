
@extends('layouts.app')

@section('title', 'Courses')

@section('content')
<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
        <p class="mt-1 text-sm text-gray-500">Manage and search available courses.</p>
    </div>

    <a href="{{ route('courses.create') }}"
       class="inline-flex items-center justify-center rounded-md bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
        + Add Course
    </a>
</div>

<div class="mb-5">
    <label for="course-search" class="mb-1 block text-sm font-medium text-gray-700">Search Courses</label>
    <input type="search" id="course-search"
           class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 sm:max-w-md"
           placeholder="Search by course name...">
</div>

<div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">
    <table class="w-full min-w-[750px] text-left text-sm">
        <thead class="bg-gray-100 text-xs uppercase text-gray-600">
            <tr>
                <th class="px-4 py-3">#</th>
                <th class="px-4 py-3">Name</th>
                <th class="px-4 py-3">Duration</th>
                <th class="px-4 py-3">Fee</th>
                <th class="px-4 py-3">Difficulty</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>

        <tbody id="course-results" class="divide-y divide-gray-200">
            @forelse ($courses as $course)
                <tr class="hover:bg-gray-50">
                    <td class="whitespace-nowrap px-4 py-3">{{ $course->id }}</td>
                    <td class="px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                    <td class="whitespace-nowrap px-4 py-3">{{ $course->duration }} wks</td>
                    <td class="whitespace-nowrap px-4 py-3">Rs. {{ number_format($course->fee, 2) }}</td>
                    <td class="px-4 py-3">{{ $course->difficulty }}</td>
                    <td class="px-4 py-3">
                        <span class="{{ $course->is_active ? 'rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-800' : 'rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700' }}">
                            {{ $course->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-right">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('courses.show', $course) }}"
                               class="rounded-md border border-gray-300 px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-100">View</a>
                            <a href="{{ route('courses.edit', $course) }}"
                               class="rounded-md bg-blue-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-blue-700">Edit</a>
                            <form action="{{ route('courses.destroy', $course) }}" method="POST"
                                  onsubmit="return confirm('Delete this course?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="cursor-pointer rounded-md bg-red-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-red-700">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-gray-500">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $courses->links() }}
</div>
@endsection

@section('scripts')
<script>
    const searchInput = document.querySelector('#course-search');
    const courseResults = document.querySelector('#course-results');

    let searchTimeout;
    let courseController = null;

    function escapeHTML(value) {
        return String(value ?? '').replace(/[&<>"']/g, function(character) {
            const entities = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };
            return entities[character];
        });
    }

    async function searchCourses(search) {
        if (courseController) {
            courseController.abort();
        }

        courseController = new AbortController();

        const params = new URLSearchParams();
        params.append('search', search);

        try {
            const response = await fetch(
                `{{ route('courses.search') }}?${params.toString()}`,
                {
                    headers: { 'Accept': 'application/json' },
                    signal: courseController.signal
                }
            );

            if (!response.ok) {
                throw new Error('Failed to search courses.');
            }

            const courses = await response.json();
            courseResults.innerHTML = '';

            if (courses.length === 0) {
                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                            No courses found.
                        </td>
                    </tr>`;
                return;
            }

            courses.forEach(course => {
                courseResults.insertAdjacentHTML('beforeend', buildTableRow(course));
            });

        } catch (error) {
            if (error.name === 'AbortError') return;

            console.error('Course search error:', error);
            courseResults.innerHTML = `
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-red-600">
                        Unable to load courses. Please try again.
                    </td>
                </tr>`;
        }
    }

    function buildTableRow(course) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        const id = escapeHTML(course.id);
        const name = escapeHTML(course.name);
        const duration = escapeHTML(course.duration);
        const fee = Number(course.fee).toFixed(2);
        const difficulty = escapeHTML(course.difficulty);

        const status = course.is_active
            ? '<span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-800">Active</span>'
            : '<span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">Inactive</span>';

        return `
            <tr class="hover:bg-gray-50">
                <td class="whitespace-nowrap px-4 py-3">${id}</td>
                <td class="px-4 py-3 font-medium text-gray-900">${name}</td>
                <td class="whitespace-nowrap px-4 py-3">${duration} wks</td>
                <td class="whitespace-nowrap px-4 py-3">Rs. ${fee}</td>
                <td class="px-4 py-3">${difficulty}</td>
                <td class="px-4 py-3">${status}</td>
                <td class="whitespace-nowrap px-4 py-3 text-right">
                    <div class="flex justify-end gap-2">
                        <a href="/courses/${id}" class="rounded-md border border-gray-300 px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-100">View</a>
                        <a href="/courses/${id}/edit" class="rounded-md bg-blue-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-blue-700">Edit</a>
                        <form action="/courses/${id}" method="POST" onsubmit="return confirm('Delete this course?');">
                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="cursor-pointer rounded-md bg-red-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-red-700">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>`;
    }

    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            searchCourses(this.value);
        }, 300);
    });
</script>
@endsection
