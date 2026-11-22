<!-- Modal Add Classroom -->
<div id="defaultModal" tabindex="-1" aria-hidden="true"
    class="hidden fixed inset-0 z-50 flex justify-center items-center w-full h-full bg-black/60 p-4">

    <!-- Modal Container -->
    <div class="relative w-full max-w-xl">

        <div class="relative p-8 bg-gray-800 rounded-xl shadow-2xl">

            <!-- Header -->
            <div class="flex justify-between items-center pb-5 mb-6 border-b border-gray-600">

                <h3 class="text-xl font-semibold text-white">
                    Add Classroom
                </h3>

                <button type="button" data-modal-hide="defaultModal" class="text-gray-400 hover:text-white text-2xl">
                    &times;
                </button>

            </div>

            <!-- Form -->
            <form action="{{ route('admin.classroom.store') }}" method="POST" class="p-4">
                @csrf

                <div class="grid grid-cols-1 gap-5">

                    <!-- Name -->
                    <div>
                        <label class="block mb-2 text-sm font-medium text-white">Name</label>
                        <input type="text" name="name"
                            class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            placeholder="Enter classroom name" required>
                    </div>

                    <!-- Major -->
                    <div>
                        <label class="block mb-2 text-sm font-medium text-white">Major</label>
                        <select name="major" required
                            class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            <option value="">-- Pilih Jurusan --</option>
                            <option value="PPLG">PPLG</option>
                            <option value="DKV">DKV</option>
                            <option value="ANIMASI">ANIMASI</option>
                        </select>
                    </div>

                </div>

                <!-- Buttons -->
                <div class="flex gap-3 mt-7">

                    <button type="submit"
                        class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">
                        + Add Classroom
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