<x-layouts.app title="Students">
    <section class="space-y-6">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-gray-900">Students</h1>
                <p class="mt-1 text-sm text-gray-600">Browse and manage student records.</p>
            </div>
            <a href="{{ route('students.create') }}" class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">Add Student</a>
        </header>

        <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 p-4">
                <label for="student-search" class="mb-1 block text-sm font-medium text-gray-700">Search Students</label>
                <input type="search" id="student-search" placeholder="Search students..."
                       class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 sm:max-w-md">
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[600px] text-left text-sm text-gray-700">
                    <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wide text-gray-500">
                        <tr>
                            <th class="px-4 py-3">ID</th>
                            <th class="px-4 py-3">Name</th>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">Phone</th>
                            <th class="px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="student-table-body" class="divide-y divide-gray-100">
                        <tr><td colspan="5" class="px-4 py-8 text-center text-sm text-gray-500">Loading students...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div id="student-pagination" class="flex items-center justify-center gap-4">
            <button type="button" id="student-previous" disabled class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">Previous</button>
            <span id="student-page" class="text-sm text-gray-600">Page 1</span>
            <button type="button" id="student-next" disabled class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">Next</button>
        </div>
    </section>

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

            try {
                const search = document.querySelector('#student-search').value.trim();
                const params = new URLSearchParams({ page, search });
                const response = await fetch(`{{ route('students.data') }}?${params}`, {
                    signal: studentController.signal,
                    headers: { 'Accept': 'application/json' },
                });

                if (!response.ok) {
                    throw new Error(`Student request failed with status ${response.status}`);
                }

                const data = await response.json();
                document.querySelector('#student-table-body').innerHTML = renderStudents(data);
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                document.querySelector('#student-table-body').innerHTML =
                    '<tr><td colspan="5" class="px-4 py-8 text-center text-sm text-red-600">Unable to load students. Please try again.</td></tr>';
            }
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                return '<tr><td colspan="5" class="px-4 py-8 text-center text-sm text-gray-500">No students found.</td></tr>';
            }

            return data.students.map(student => `
                <tr class="transition hover:bg-gray-50">
                    <td class="whitespace-nowrap px-4 py-3">${escapeHtml(student.id)}</td>
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">${escapeHtml(student.name)}</td>
                    <td class="whitespace-nowrap px-4 py-3">${escapeHtml(student.email)}</td>
                    <td class="whitespace-nowrap px-4 py-3">${escapeHtml(student.phone)}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3 whitespace-nowrap">
                        <a href="/students/${student.id}" class="font-medium text-blue-700 hover:text-blue-800 hover:underline">View</a>
                        <a href="/students/${student.id}/edit" class="font-medium text-blue-700 hover:text-blue-800 hover:underline">Edit</a>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        function updateStudentPagination(currentPage, lastPage) {
            document.querySelector('#student-previous').disabled = currentPage === 1;
            document.querySelector('#student-next').disabled = currentPage === lastPage;
            document.querySelector('#student-page').textContent = `Page ${currentPage}`;
        }

        function escapeHtml(value) {
            const element = document.createElement('div');
            element.textContent = value == null ? '' : String(value);
            return element.innerHTML;
        }

        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        document.querySelector('#student-next').addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        document.querySelector('#student-previous').addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        document.querySelector('#student-search').addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);
            studentSearchTimeout = setTimeout(() => loadStudents(1), 300);
        });
    </script>
</x-layouts.app>