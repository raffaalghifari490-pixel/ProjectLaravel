<x-admin.layout>

    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-white">
            Classroom
        </h1>
        <p class="text-gray-400">
            Daftar data kelas
        </p>
    </div>

    <!-- Add Classroom -->
    <div class="mb-4">
        <button type="button" data-modal-target="defaultModal" data-modal-toggle="defaultModal"
            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">
            + Add Classroom
        </button>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto bg-gray-800 rounded-xl shadow-lg">
        <table class="w-full text-sm text-left text-gray-300">

            <!-- Table Header -->
            <thead class="text-xs text-gray-300 uppercase bg-gray-700">
                <tr>
                    <th class="px-6 py-4">No</th>
                    <th class="px-6 py-4">Name</th>
                    <th class="px-6 py-4">Major</th>
                    <th class="px-6 py-4">Students</th>
                </tr>
            </thead>

            <!-- Table Body -->
            <tbody>
                @foreach ($classrooms as $classroom)
                <tr class="border-b border-gray-700 hover:bg-gray-700 transition">

                    <!-- No -->
                    <td class="px-6 py-4">
                        {{ $loop->iteration }}
                    </td>

                    <!-- Name -->
                    <td class="px-6 py-4 font-medium text-white">
                        {{ $classroom->name }}
                    </td>

                    <!-- Major -->
                    <td class="px-6 py-4">
                        {{ $classroom->major }}
                    </td>

                    <!-- Students -->
                    <td class="px-6 py-4">
                        @foreach ($classroom->students as $student)
                            {{ $student->name }}<br>
                        @endforeach
                    </td>

                </tr>
                @endforeach
            </tbody>

        </table>
    </div>

    <!-- Modal Add Classroom -->
    @include('admin.classroom.create')

</x-admin.layout>