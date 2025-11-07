<x-navbar title="Edit Pengguna - IUP Monitoring">
    <div class="flex">
        <!-- Left Sidebar -->
        <div class="w-[180px] flex-shrink-0">
            <x-sidebar />
        </div>

        <!-- Main Content -->
        <div class="flex-grow">
            <div class="bg-white p-6 m-5 rounded-lg shadow-sm">
                <div class="mb-6">
                    <h2 class="text-xl font-semibold text-gray-800">Edit Pengguna</h2>
                    <nav class="text-sm text-gray-600 mt-2">
                        <a href="{{ route('users.index') }}" class="text-blue-600 hover:text-blue-800">Manajemen
                            Pengguna</a>
                        <span class="mx-2">›</span>
                        <span>Edit: {{ $user->name }}</span>
                    </nav>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6">
                    <form method="POST" action="{{ route('users.update', $user) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                Nama Lengkap <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('name') border-red-500 @enderror"
                                placeholder="Masukkan nama lengkap" required>
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="role" class="block text-sm font-medium text-gray-700 mb-2">
                                Role <span class="text-red-500">*</span>
                            </label>
                            <select id="role" name="role"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('role') border-red-500 @enderror"
                                required onchange="toggleDepartmentField()">
                                <option value="">Pilih Role</option>
                                @foreach ($roles as $value => $label)
                                    <option value="{{ $value }}"
                                        {{ old('role', $user->role) == $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('role')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4" id="department-field">
                            <label for="department_id" class="block text-sm font-medium text-gray-700 mb-2">
                                Departemen <span class="text-red-500" id="department-required">*</span>
                            </label>
                            <select id="department_id" name="department_id"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('department_id') border-red-500 @enderror">
                                <option value="">Pilih Departemen</option>
                                @foreach ($departments as $department)
                                    <option value="{{ $department->id }}"
                                        {{ old('department_id', $user->department_id) == $department->id ? 'selected' : '' }}>
                                        {{ $department->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('department_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="bg-gray-50 p-4 rounded-md mb-6">
                            <h3 class="text-sm font-medium text-gray-700 mb-2">Ubah Password (Opsional)</h3>
                            <p class="text-xs text-gray-600 mb-3">Kosongkan jika tidak ingin mengubah password</p>

                            <div class="mb-4">
                                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                                    Password Baru
                                </label>
                                <input type="password" id="password" name="password"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('password') border-red-500 @enderror"
                                    placeholder="Masukkan password baru">
                                @error('password')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-1 text-sm text-gray-500">Minimal 8 karakter</p>
                            </div>

                            <div class="mb-0">
                                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                                    Konfirmasi Password Baru
                                </label>
                                <input type="password" id="password_confirmation" name="password_confirmation"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    placeholder="Ulangi password baru">
                            </div>
                        </div>

                        <div class="flex justify-end space-x-4 mt-8">
                            <a href="{{ route('users.index') }}"
                                class="px-4 py-2 text-gray-700 bg-gray-200 hover:bg-gray-300 rounded-lg border border-gray-300 transition-colors duration-200">
                                Batal
                            </a>
                            <button type="submit"
                                class="px-4 py-2 text-white bg-blue-600 hover:bg-blue-700 rounded-lg border border-blue-600 transition-colors duration-200">
                                Update Pengguna
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleDepartmentField() {
            const roleSelect = document.getElementById('role');
            const departmentField = document.getElementById('department-field');
            const departmentSelect = document.getElementById('department_id');
            const departmentRequired = document.getElementById('department-required');
            
            // Define which roles require department (could be made dynamic from backend)
            const rolesThatRequireDepartment = ['admin_prodi'];
            
            if (roleSelect.value === 'super_admin') {
                departmentField.style.opacity = '0.5';
                departmentSelect.disabled = true;
                departmentSelect.required = false;
                departmentRequired.style.display = 'none';
                departmentSelect.value = '';
            } else if (rolesThatRequireDepartment.includes(roleSelect.value)) {
                departmentField.style.opacity = '1';
                departmentSelect.disabled = false;
                departmentSelect.required = true;
                departmentRequired.style.display = 'inline';
            } else {
                // Default behavior for new roles
                departmentField.style.opacity = '1';
                departmentSelect.disabled = false;
                departmentSelect.required = false;
                departmentRequired.style.display = 'none';
            }
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            toggleDepartmentField();
        });
    </script>
</x-navbar>
