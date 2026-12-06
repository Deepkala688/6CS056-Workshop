
@extends('layouts.app')
@section('title', 'Courses')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h1 class="h3 mb-0">Courses</h1>

        <a href="{{ route('courses.create') }}"
           class="btn btn-primary">
            + Add Course
        </a>

    </div>

    <!-- Course Search -->
    <div class="mb-3">

        <label for="course-search" class="form-label">
            Search Courses
        </label>

        <input
            type="search"
            id="course-search"
            class="form-control"
            placeholder="Search by course name..."
        >

    </div>

    <!-- Course Table -->
    <div class="table-responsive">

        <table class="table table-striped align-middle">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Duration</th>
                    <th>Fee</th>
                    <th>Difficulty</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>

            <tbody id="course-results">

                @forelse ($courses as $course)

                    <tr>

                        <td>{{ $course->id }}</td>

                        <td>{{ $course->name }}</td>

                        <td>{{ $course->duration }} wks</td>

                        <td>Rs. {{ number_format($course->fee, 2) }}</td>

                        <td>{{ $course->difficulty }}</td>

                        <td>

                            <span class="badge {{ $course->is_active ? 'bg-success' : 'bg-secondary' }}">

                                {{ $course->is_active ? 'Active' : 'Inactive' }}

                            </span>

                        </td>

                        <td class="text-end">

                            <a href="{{ route('courses.show', $course) }}"
                               class="btn btn-sm btn-info">
                                View
                            </a>

                            <a href="{{ route('courses.edit', $course) }}"
                               class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <form
                                action="{{ route('courses.destroy', $course) }}"
                                method="POST"
                                class="d-inline"
                                onsubmit="return confirm('Delete this course?');"
                            >

                                @csrf
                                @method('DELETE')

                                <button class="btn btn-sm btn-danger">
                                    Delete
                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7"
                            class="text-center text-muted">
                            No courses found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{ $courses->links() }}

@endsection

@section('scripts')

<script>

    const searchInput = document.querySelector('#course-search');

    const courseResults = document.querySelector('#course-results');

    let searchTimeout;

    let courseController = null;


    // Escape HTML before inserting server data into HTML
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


    // Search courses using Fetch API
    async function searchCourses(search) {

        // Cancel previous request
        if (courseController) {
            courseController.abort();
        }

        // Create new controller
        courseController = new AbortController();

        // Build URL parameters
        const params = new URLSearchParams();

        params.append('search', search);

        try {

            // Send Fetch request
            const response = await fetch(
                `{{ route('courses.search') }}?${params.toString()}`,
                {
                    headers: {
                        'Accept': 'application/json'
                    },
                    signal: courseController.signal
                }
            );

            // Check response status
            if (!response.ok) {
                throw new Error('Failed to search courses.');
            }

            // Convert response to JSON
            const courses = await response.json();

            // Clear previous results
            courseResults.innerHTML = '';

            // Display no-results message
            if (courses.length === 0) {

                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7"
                            class="text-center text-muted">
                            No courses found.
                        </td>
                    </tr>
                `;

                return;
            }

            // Build table rows
            courses.forEach(course => {

                courseResults.insertAdjacentHTML(
                    'beforeend',
                    buildTableRow(course)
                );

            });

        } catch (error) {

            if (error.name === 'AbortError') {
                return;
            }

            console.error('Course search error:', error);

            courseResults.innerHTML = `
                <tr>
                    <td colspan="7"
                        class="text-center text-danger">
                        Unable to load courses. Please try again.
                    </td>
                </tr>
            `;

        }

    }


    // Build individual course table row
    function buildTableRow(course) {

        const csrfToken = document.querySelector(
            'meta[name="csrf-token"]'
        )?.getAttribute('content');

        const id = escapeHTML(course.id);

        const name = escapeHTML(course.name);

        const duration = escapeHTML(course.duration);

        const fee = Number(course.fee).toFixed(2);

        const difficulty = escapeHTML(course.difficulty);

        const status = course.is_active
            ? '<span class="badge bg-success">Active</span>'
            : '<span class="badge bg-secondary">Inactive</span>';

        return `

            <tr>

                <td>${id}</td>

                <td>${name}</td>

                <td>${duration} wks</td>

                <td>Rs. ${fee}</td>

                <td>${difficulty}</td>

                <td>${status}</td>

                <td class="text-end">

                    <a href="/courses/${id}"
                       class="btn btn-sm btn-info">
                        View
                    </a>

                    <a href="/courses/${id}/edit"
                       class="btn btn-sm btn-warning">
                        Edit
                    </a>

                    <form
                        action="/courses/${id}"
                        method="POST"
                        class="d-inline"
                        onsubmit="return confirm('Delete this course?');"
                    >

                        <input
                            type="hidden"
                            name="_token"
                            value="${csrfToken}"
                        >

                        <input
                            type="hidden"
                            name="_method"
                            value="DELETE"
                        >

                        <button class="btn btn-sm btn-danger">
                            Delete
                        </button>

                    </form>

                </td>

            </tr>

        `;

    }


    // Debounced search
    searchInput.addEventListener('input', function() {

        // Clear previous timeout
        clearTimeout(searchTimeout);

        // Start a new timeout
        searchTimeout = setTimeout(() => {

            searchCourses(this.value);

        }, 300);

    });

</script>

@endsection
