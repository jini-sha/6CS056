<x-layouts.app title="Students">
    <header class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold">Students</h1>
            <p class="mt-1 text-gray-600">Keep student contact details in one place.</p>
        </div>
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end">
            <div class="w-full sm:w-auto">
                <label class="mb-1 block text-sm font-medium" for="student-search">Search students</label>
                <input class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-[#A3B18A] focus:outline-none focus:ring-2 focus:ring-[#A3B18A]/40" type="search" id="student-search" placeholder="Search students...">
            </div>
            <a href="{{ route('students.create') }}" class="rounded bg-[#A3B18A] px-4 py-2 text-center text-white hover:bg-[#89966F]">+ Add student</a>
        </div>
    </header>
    <div class="overflow-x-auto rounded-sm border bg-white shadow-sm"><table class="w-full min-w-[650px] text-left text-sm">
        <thead>
            <tr class="hover:bg-gray-50">
                <th class="border-b bg-gray-100 px-4 py-3 font-semibold">ID</th>
                <th class="border-b bg-gray-100 px-4 py-3 font-semibold">Name</th>
                <th class="border-b bg-gray-100 px-4 py-3 font-semibold">Email</th>
                <th class="border-b bg-gray-100 px-4 py-3 font-semibold">Phone</th>
                <th class="border-b bg-gray-100 px-4 py-3 font-semibold">Actions</th>
            </tr>
        </thead>
      <tbody id="student-table-body">
</tbody>
    </table></div>
    <div id="student-pagination">
    <button
        type="button"
        id="student-previous"
        disabled
    >
        Previous
    </button>

    <span id="student-page">Page 1</span>

    <button
        type="button"
        id="student-next"
    >
        Next
    </button>
</div>
</x-layouts.app>
<script>
    let currentStudentPage = 1;
    let lastStudentPage = 1;
    let studentController = null;
    let studentSearchTimeout;

    async function loadStudents(page = 1) {
        if (studentController) {
            studentController.abort();
        }

        studentController = new AbortController();

        const search = document.querySelector('#student-search').value;

        const params = new URLSearchParams({
            search: search,
            page: page
        });

        try {
            const response = await fetch(`/students/data?${params}`, {
                signal: studentController.signal
            });

            if (!response.ok) {
                throw new Error('Failed to load students');
            }

            const data = await response.json();

            document.querySelector('#student-table-body').innerHTML =
                renderStudents(data);

            currentStudentPage = data.current_page;
            lastStudentPage = data.last_page;

            updateStudentPagination(currentStudentPage, lastStudentPage);

        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }

            console.error(error);

            document.querySelector('#student-table-body').innerHTML = `
                <tr class="hover:bg-gray-50">
                    <td colspan="5">Something went wrong. Please try again.</td>
                </tr>
            `;
        }
    }

    function renderStudents(data) {
        let studentTableRows = '';
        const csrfToken = @json(csrf_token());

        if (data.students.length === 0) {
            return `
                <tr class="hover:bg-gray-50">
                    <td colspan="5">No students found.</td>
                </tr>
            `;
        }

        data.students.forEach(student => {
            studentTableRows += `
                <tr class="hover:bg-gray-50">
                    <td class="whitespace-nowrap border-b px-4 py-3">${student.id}</td>
                    <td class="whitespace-nowrap border-b px-4 py-3">${student.name}</td>
                    <td class="whitespace-nowrap border-b px-4 py-3">${student.email}</td>
                    <td class="whitespace-nowrap border-b px-4 py-3">${student.phone}</td>
                    <td class="whitespace-nowrap border-b px-4 py-3">
                        <a class="mr-2 text-[#68764F] hover:underline" href="/students/${student.id}">View</a>
                        <a class="mr-2 text-[#68764F] hover:underline" href="/students/${student.id}/edit">Edit</a>
                        <form action="/students/${student.id}" method="POST" class="inline-block" onsubmit="return confirm('Delete this student?')">
                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="rounded bg-red-100 px-3 py-2 text-sm text-red-700 hover:bg-red-200">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        });

        return studentTableRows;
    }

    function updateStudentPagination(currentStudentPage, lastStudentPage) {
        const previousButton = document.querySelector('#student-previous');
        const nextButton = document.querySelector('#student-next');
        const pageLabel = document.querySelector('#student-page');

        previousButton.disabled = currentStudentPage === 1;
        nextButton.disabled = currentStudentPage === lastStudentPage;

        pageLabel.textContent = `Page ${currentStudentPage}`;
    }

    document.addEventListener('DOMContentLoaded', function () {
        loadStudents(1);
    });

    document.querySelector('#student-next')
        .addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

    document.querySelector('#student-previous')
        .addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

    document.querySelector('#student-search')
        .addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);

            studentSearchTimeout = setTimeout(() => {
                loadStudents(1);
            }, 500);
        });
</script>
