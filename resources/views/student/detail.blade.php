<x-layouts.app title="Student Details">
    <h1 class="mb-4 text-2xl font-bold">Student Details</h1>

    <div class="grid grid-cols-1 gap-4 p-4 md:grid-cols-2 md:p-6 rounded-lg border border-gray-200 bg-white shadow-sm">
        <div>
            <p class="text-sm text-gray-500">ID</p>
            <p class="font-medium text-gray-900">{{ $student->id }}</p>
        </div>
        <div>
            <p class="text-sm text-gray-500">Name</p>
            <p class="font-medium text-gray-900">{{ $student->name }}</p>
        </div>
        <div>
            <p class="text-sm text-gray-500">Email</p>
            <p class="font-medium text-gray-900">{{ $student->email }}</p>
        </div>
        <div>
            <p class="text-sm text-gray-500">Phone</p>
            <p class="font-medium text-gray-900">{{ $student->phone }}</p>
        </div>
        <div class="md:col-span-2">
            <p class="text-sm text-gray-500">Address</p>
            <p class="font-medium text-gray-900">{{ $student->address }}</p>
        </div>
        <div>
            <p class="text-sm text-gray-500">Date of Birth</p>
            <p class="font-medium text-gray-900">{{ $student->date_of_birth?->format('d M Y') }}</p>
        </div>
        <div>
            <p class="text-sm text-gray-500">Age</p>
            <p class="font-medium text-gray-900">{{ $student->age ?? 'Not available' }}</p>
        </div>
    </div>

    <div class="mt-4 flex flex-col gap-3 sm:flex-row">
        <a href="{{ route('students.edit', $student) }}" class="inline-block cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 text-center">Edit Student</a>
        <a href="{{ route('students.index') }}" class="inline-block rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 text-center">Back to Students</a>
    </div>
</x-layouts.app>
