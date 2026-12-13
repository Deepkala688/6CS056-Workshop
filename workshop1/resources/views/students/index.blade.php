
@extends('layouts.app')

@section('title', 'Students')

@section('content')
<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Students</h1>
        <p class="mt-1 text-sm text-gray-500">Manage and search student records.</p>
    </div>

    <a href="{{ route('students.create') }}"
       class="inline-flex items-center justify-center rounded-md bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
        + Add Student
    </a>
</div>

<div class="mb-5">
    <label for="student-search" class="mb-1 block text-sm font-medium text-gray-700">Search Students</label>
    <input type="search" id="student-search"
           class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 sm:max-w-md"
           placeholder="Search by name, email or phone...">
</div>

<div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">
    <table class="w-full min-w-[750px] text-left text-sm">
        <thead class="bg-gray-100 text-xs uppercase text-gray-600">
            <tr>
                <th class="px-4 py-3">#</th>
                <th class="px-4 py-3">Name</th>
                <th class="px-4 py-3">Email</th>
                <th class="px-4 py-3">Phone</th>
                <th class="px-4 py-3">Date of Birth</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body" class="divide-y divide-gray-200">
            <tr>
                <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                    Loading students...
                </td>
            </tr>
        </tbody>
    </table>
</div>

<div id="student-pagination" class="mt-4 flex items-center justify-between gap-3">
    <button type="button" id="student-previous"
            class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-50"
            disabled>
        Previous
    </button>

    <span id="student-page" class="text-sm text-gray-600">Page 1</span>

    <button type="button" id="student-next"
            class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-50"
            disabled>
        Next
    </button>
</div>
@endsection

@section('scripts')
<script>
    let currentStudentPage = 1;
    let lastStudentPage = 1;
    let studentController = null;
    let studentSearchTimeout;

    const studentSearch = document.querySelector('#student-search');
    const studentTableBody = document.querySelector('#student-table-body');
    const previousButton = document.querySelector('#student-previous');
    const nextButton = document.querySelector('#student-next');

    function escapeStudentHTML(value) {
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

    async function loadStudents(page = 1) {
        if (studentController) {
            studentController.abort();
        }

        studentController = new AbortController();

        const search = studentSearch.value;
        const params = new URLSearchParams();
        params.append('search', search);
        params.append('page', page);

        const url = `{{ route('students.data') }}?${params.toString()}`;

        try {
            const response = await fetch(url, {
                headers: { 'Accept': 'application/json' },
                signal: studentController.signal
            });

            if (!response.ok) {
                throw new Error('Failed to load students.');
            }

            const data = await response.json();

            studentTableBody.innerHTML = renderStudents(data);

            currentStudentPage = data.current_page;
            lastStudentPage = data.last_page;

            updateStudentPagination(currentStudentPage, lastStudentPage);

        } catch (error) {
            if (error.name === 'AbortError') return;

            console.error('Student loading error:', error);

            studentTableBody.innerHTML = `
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-red-600">
                        Unable to load students. Please try again.
                    </td>
                </tr>`;
        }
    }

    function renderStudents(data) {
        let studentTableRows = '';

        if (data.students.length === 0) {
            return `
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                        No students found.
                    </td>
                </tr>`;
        }

        data.students.forEach(student => {
            const id = escapeStudentHTML(student.id);
            const name = escapeStudentHTML(student.name);
            const email = escapeStudentHTML(student.email);
            const phone = escapeStudentHTML(student.phone);

            const rawDate = student.date_of_birth
                ? String(student.date_of_birth).substring(0, 10)
                : '';

            let formattedDate = '';

            if (rawDate) {
                const dateParts = rawDate.split('-');
                const date = new Date(
                    Number(dateParts[0]),
                    Number(dateParts[1]) - 1,
                    Number(dateParts[2])
                );

                formattedDate = date.toLocaleDateString('en-GB', {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric'
                });
            }

            studentTableRows += `
                <tr class="hover:bg-gray-50">
                    <td class="whitespace-nowrap px-4 py-3">${id}</td>
                    <td class="px-4 py-3 font-medium text-gray-900">${name}</td>
                    <td class="px-4 py-3">${email}</td>
                    <td class="px-4 py-3">${phone}</td>
                    <td class="whitespace-nowrap px-4 py-3">${escapeStudentHTML(formattedDate)}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-right">
                        <div class="flex justify-end gap-2">
                            <a href="/students/${id}" class="rounded-md border border-gray-300 px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-100">View</a>
                            <a href="/students/${id}/edit" class="rounded-md bg-blue-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-blue-700">Edit</a>
                            <form action="/students/${id}" method="POST" onsubmit="return confirm('Delete this student?');">
                                <input type="hidden" name="_token" value="${document.querySelector('meta[name=csrf-token]').content}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="cursor-pointer rounded-md bg-red-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-red-700">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>`;
        });

        return studentTableRows;
    }

    function updateStudentPagination(currentStudentPage, lastStudentPage) {
        previousButton.disabled = currentStudentPage === 1;
        nextButton.disabled = currentStudentPage === lastStudentPage;

        document.querySelector('#student-page').textContent =
            `Page ${currentStudentPage} of ${lastStudentPage}`;
    }

    // Load first page when the page opens.
    loadStudents(1);

    nextButton.addEventListener('click', function() {
        if (currentStudentPage < lastStudentPage) {
            loadStudents(currentStudentPage + 1);
        }
    });

    previousButton.addEventListener('click', function() {
        if (currentStudentPage > 1) {
            loadStudents(currentStudentPage - 1);
        }
    });

    studentSearch.addEventListener('input', function() {
        clearTimeout(studentSearchTimeout);

        studentSearchTimeout = setTimeout(function() {
            loadStudents(1);
        }, 300);
    });
</script>
@endsection
