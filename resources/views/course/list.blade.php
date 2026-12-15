<x-layouts.app title="Courses">
    <section class="space-y-6">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-gray-900">Courses</h1>
                <p class="mt-1 text-sm text-gray-600">Browse and manage the courses offered by the institute.</p>
            </div>
            <a href="{{ route('courses.create') }}" class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">Add Course</a>
        </header>

        <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 p-4">
                <label for="course-search" class="mb-1 block text-sm font-medium text-gray-700">Search Courses</label>
                <input type="search" id="course-search" placeholder="Search by course name..."
                       class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 sm:max-w-md">
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left text-sm text-gray-700">
                    <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wide text-gray-500">
                        <tr>
                            <th class="px-4 py-3">ID</th>
                            <th class="px-4 py-3">Name</th>
                            <th class="px-4 py-3">Duration</th>
                            <th class="px-4 py-3">Fee</th>
                            <th class="px-4 py-3">Difficulty</th>
                            <th class="px-4 py-3">Active</th>
                            <th class="px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="course-results" class="divide-y divide-gray-100">
                        @forelse($courses as $course)
                            <tr class="transition hover:bg-gray-50">
                                <td class="whitespace-nowrap px-4 py-3">{{ $course->id }}</td>
                                <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                                <td class="whitespace-nowrap px-4 py-3">{{ $course->duration }} weeks</td>
                                <td class="whitespace-nowrap px-4 py-3">{{ number_format($course->fee, 2) }}</td>
                                <td class="whitespace-nowrap px-4 py-3">{{ $course->difficulty }}</td>
                                <td class="whitespace-nowrap px-4 py-3">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3 whitespace-nowrap">
                                        <a href="{{ route('courses.show', $course) }}" class="font-medium text-blue-700 hover:text-blue-800 hover:underline">View</a>
                                        <a href="{{ route('courses.edit', $course) }}" class="font-medium text-blue-700 hover:text-blue-800 hover:underline">Edit</a>
                                        <x-delete-form :action="route('courses.destroy', $course)" />
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-8 text-center text-sm text-gray-500">No courses found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        let searchTimeout;
        let courseController = null;

        async function searchCourses(search) {
            if (courseController) {
                courseController.abort();
            }
            courseController = new AbortController();

            try {
                const params = new URLSearchParams({ search });
                const response = await fetch(`{{ route('courses.search') }}?${params}`, {
                    signal: courseController.signal,
                    headers: { 'Accept': 'application/json' },
                });

                if (!response.ok) {
                    throw new Error(`Search failed with status ${response.status}`);
                }

                const courses = await response.json();
                courseResults.innerHTML = courses.length
                    ? courses.map(buildTableRow).join('')
                    : '<tr><td colspan="7" class="px-4 py-8 text-center text-sm text-gray-500">No courses found.</td></tr>';
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                courseResults.innerHTML = '<tr><td colspan="7" class="px-4 py-8 text-center text-sm text-red-600">Unable to load courses. Please try again.</td></tr>';
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => searchCourses(this.value.trim()), 300);
        });

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            return `
                <tr class="transition hover:bg-gray-50">
                    <td class="whitespace-nowrap px-4 py-3">${escapeHtml(course.id)}</td>
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">${escapeHtml(course.name)}</td>
                    <td class="whitespace-nowrap px-4 py-3">${escapeHtml(course.duration)} weeks</td>
                    <td class="whitespace-nowrap px-4 py-3">Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td class="whitespace-nowrap px-4 py-3">${escapeHtml(course.difficulty)}</td>
                    <td class="whitespace-nowrap px-4 py-3">${course.is_active ? 'Yes' : 'No'}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3 whitespace-nowrap">
                        <a href="/courses/${course.id}" class="font-medium text-blue-700 hover:text-blue-800 hover:underline">View</a>
                        <a href="/courses/${course.id}/edit" class="font-medium text-blue-700 hover:text-blue-800 hover:underline">Edit</a>
                        <form action="/courses/${course.id}" method="POST" class="inline-flex" onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="rounded-md bg-red-600 px-3 py-2 text-sm font-medium text-white transition hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">Delete</button>
                        </form>
                        </div>
                    </td>
                </tr>
            `;
        }

        function escapeHtml(value) {
            const element = document.createElement('div');
            element.textContent = value == null ? '' : String(value);
            return element.innerHTML;
        }
    </script>
</x-layouts.app>