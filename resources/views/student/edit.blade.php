<x-layouts.app title="Edit Student">
    <section class="mx-auto w-full max-w-3xl rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
        <h1 class="text-2xl font-bold tracking-tight text-gray-900">Edit Student</h1>

        <form action="{{ route('students.update', $student) }}" method="POST" class="mt-6 space-y-5">
            @csrf
            @method('PUT')
            <x-students.form :student="$student" />
            <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:items-center">
                <button type="submit" class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">Update Student</button>
                <a href="{{ route('students.show', $student) }}" class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">Cancel</a>
            </div>
        </form>
    </section>
</x-layouts.app>