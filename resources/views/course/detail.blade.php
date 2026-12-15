<x-layouts.app title="Course Details">
    <section class="mx-auto w-full max-w-4xl space-y-6">
        <h1 class="text-2xl font-bold tracking-tight text-gray-900">Course Details</h1>
        <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            <dl class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div class="space-y-1">
                    <dt class="text-sm font-medium text-gray-500">ID</dt>
                    <dd class="font-semibold text-gray-900">{{ $course->id }}</dd>
                </div>
                <div class="space-y-1">
                    <dt class="text-sm font-medium text-gray-500">Name</dt>
                    <dd class="font-semibold text-gray-900">{{ $course->name }}</dd>
                </div>
                <div class="space-y-1 md:col-span-2">
                    <dt class="text-sm font-medium text-gray-500">Description</dt>
                    <dd class="text-gray-900">{{ $course->description }}</dd>
                </div>
                <div class="space-y-1">
                    <dt class="text-sm font-medium text-gray-500">Duration</dt>
                    <dd class="font-semibold text-gray-900">{{ $course->duration }} weeks</dd>
                </div>
                <div class="space-y-1">
                    <dt class="text-sm font-medium text-gray-500">Fee</dt>
                    <dd class="font-semibold text-gray-900">{{ number_format($course->fee, 2) }}</dd>
                </div>
                <div class="space-y-1">
                    <dt class="text-sm font-medium text-gray-500">Difficulty</dt>
                    <dd class="font-semibold text-gray-900">{{ $course->difficulty }}</dd>
                </div>
                <div class="space-y-1">
                    <dt class="text-sm font-medium text-gray-500">Active</dt>
                    <dd class="font-semibold text-gray-900">{{ $course->is_active ? 'Yes' : 'No' }}</dd>
                </div>
            </dl>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('courses.edit', $course) }}" class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">Edit Course</a>
            <a href="{{ route('courses.index') }}" class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">Back to Courses</a>
        </div>
    </section>
</x-layouts.app>