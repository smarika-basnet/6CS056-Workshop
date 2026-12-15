<x-layouts.app title="Student Details">
    <section class="mx-auto w-full max-w-4xl space-y-6">
        <h1 class="text-2xl font-bold tracking-tight text-gray-900">Student Details</h1>
        <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            <dl class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div class="space-y-1">
                    <dt class="text-sm font-medium text-gray-500">ID</dt>
                    <dd class="font-semibold text-gray-900">{{ $student->id }}</dd>
                </div>
                <div class="space-y-1">
                    <dt class="text-sm font-medium text-gray-500">Name</dt>
                    <dd class="font-semibold text-gray-900">{{ $student->name }}</dd>
                </div>
                <div class="space-y-1">
                    <dt class="text-sm font-medium text-gray-500">Email</dt>
                    <dd class="break-words font-semibold text-gray-900">{{ $student->email }}</dd>
                </div>
                <div class="space-y-1">
                    <dt class="text-sm font-medium text-gray-500">Phone</dt>
                    <dd class="font-semibold text-gray-900">{{ $student->phone }}</dd>
                </div>
                <div class="space-y-1">
                    <dt class="text-sm font-medium text-gray-500">Address</dt>
                    <dd class="text-gray-900">{{ $student->address }}</dd>
                </div>
                <div class="space-y-1">
                    <dt class="text-sm font-medium text-gray-500">Date of Birth</dt>
                    <dd class="font-semibold text-gray-900">{{ $student->date_of_birth?->format('d M Y') }}</dd>
                </div>
                <div class="space-y-1">
                    <dt class="text-sm font-medium text-gray-500">Age</dt>
                    <dd class="font-semibold text-gray-900">{{ $student->age ?? 'Not available' }}</dd>
                </div>
            </dl>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('students.edit', $student) }}" class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">Edit Student</a>
            <a href="{{ route('students.index') }}" class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">Back to Students</a>
        </div>
    </section>
</x-layouts.app>