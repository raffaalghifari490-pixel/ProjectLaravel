<!-- Modal Add Teacher -->
<div id="defaultModal" tabindex="-1" aria-hidden="true"
    class="hidden fixed inset-0 z-50 flex justify-center items-center w-full h-full bg-black/60 p-4">

    <!-- Modal Container -->
    <div class="relative w-full max-w-xl">

        <div class="relative p-8 bg-gray-800 rounded-xl shadow-2xl">

            <!-- Header -->
            <div class="flex justify-between items-center pb-5 mb-6 border-b border-gray-600">

                <h3 class="text-xl font-semibold text-white">
                    Add Teacher
                </h3>

                <button type="button" data-modal-hide="defaultModal" class="text-gray-400 hover:text-white text-2xl">
                    &times;
                </button>

            </div>

            <!-- Form -->
            <form action="{{ route('admin.teachers.store') }}" method="POST" class="p-4">
                @csrf

                <div class="grid grid-cols-1 gap-5">

                    <!-- Name -->
                    <div>
                        <label class="block mb-2 text-sm font-medium text-white">Name</label>
                        <input type="text" name="name" value="{{ old('name') }}"
                            class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            placeholder="Enter teacher name" required>

                        @error('name')
                        <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- NIY -->
                    <div>
                        <label class="block mb-2 text-sm font-medium text-white">NIY</label>
                        <input type="text" name="niy" value="{{ old('niy') }}"
                            maxlength="10" inputmode="numeric"
                            class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            placeholder="Enter 10 digit NIY" required>

                        @error('niy')
                        <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Subjects -->
                    <div>
                        <label for="subject_id" class="block mb-2 text-sm font-medium text-white">
                            Subjects
                        </label>

                        <select name="subject_id" id="subject_id" required
                            class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white focus:ring-2 focus:ring-blue-500 focus:outline-none">

                            <option value="">-- Pilih Mata Pelajaran --</option>

                            @foreach ($subjects as $subject)
                            <option value="{{ $subject->id }}"
                                {{ $subject->teachers()->exists() ? 'disabled' : '' }}
                                {{ old('subject_id') == $subject->id ? 'selected' : '' }}>

                                {{ $subject->name }}
                                {{ $subject->teachers()->exists() ? '(Sudah ada guru)' : '' }}

                            </option>
                            @endforeach

                        </select>

                        @error('subject_id')
                        <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Start Date -->
                    <div>
                        <label class="block mb-2 text-sm font-medium text-white">Start Date</label>
                        <input type="date" name="start_date" value="{{ old('start_date') }}"
                            class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            required>

                        @error('start_date')
                        <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <!-- Buttons -->
                <div class="flex gap-3 mt-7">

                    <button type="submit"
                        class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">
                        + Add Teacher
                    </button>

                    <button type="button" data-modal-hide="defaultModal"
                        class="px-6 py-3 bg-gray-600 hover:bg-gray-700 text-white rounded-lg transition">
                        Cancel
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>