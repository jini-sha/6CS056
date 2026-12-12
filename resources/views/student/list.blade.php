<x-layouts.app title="Students">
    <header class="page-heading page-heading-row">
        <div>
            <h1>Students</h1>
            <p class="muted">Keep student contact details in one place.</p>
        </div>
        <div class="page-heading-actions">
            <div class="form-group search-group">
                <label for="student-search">Search students</label>
                <input type="search" id="student-search" placeholder="Search students...">
            </div>
            <a href="{{ route('students.create') }}" class="btn btn-primary">+ Add student</a>
        </div>
    </header>
    <div class="table-wrap"><table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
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
                <tr>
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
                <tr>
                    <td colspan="5">No students found.</td>
                </tr>
            `;
        }

        data.students.forEach(student => {
            studentTableRows += `
                <tr>
                    <td>${student.id}</td>
                    <td>${student.name}</td>
                    <td>${student.email}</td>
                    <td>${student.phone}</td>
                    <td>
                        <a class="btn" href="/students/${student.id}">View</a>
                        <a class="btn" href="/students/${student.id}/edit">Edit</a>
                        <form action="/students/${student.id}" method="POST" class="inline-form" onsubmit="return confirm('Delete this student?')">
                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn btn-danger">Delete</button>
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
