<x-navbar title="Rekap - IUP Monitoring">
    <div class="flex">
        <!-- Left Sidebar -->
        <div class="w-[180px] flex-shrink-0">
            <x-sidebar />
        </div>

        <!-- Main Content -->
        <div class="flex-grow">
            <div class="bg-white p-6 m-5 rounded-lg shadow-sm">
                <div class="mb-6">
                    <h2 class="py-5 text-xl font-semibold text-gray-800 mb-1">Data Rekap Program</h2>
                    <div class="flex-1 min-w-[200px]">
                        <form method="GET" action="{{ route('rekap') }}" class="flex gap-4 mb-4">
                            {{-- Jenis Program --}}
                            <div class="flex-1 min-w-[200px]">
                                <label for="jenis_program" class="block text-sm font-medium text-gray-700 mb-1">Jenis
                                    Program</label>
                                <select id="jenis_program" name="jenis_program" onchange="this.form.submit()"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="">Semua Jenis Program</option>
                                    @foreach ($jenisProgramList as $program)
                                        <option value="{{ $program }}"
                                            {{ request('jenis_program') == $program ? 'selected' : '' }}>
                                            {{ $program }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Nama Program --}}
                            <div class="flex-1 min-w-[200px]">
                                <label for="nama_program" class="block text-sm font-medium text-gray-700 mb-1">Nama
                                    Program</label>
                                <select id="nama_program" name="nama_program" onchange="this.form.submit()"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="">Semua Nama Program</option>
                                    @foreach ($namaProgramList as $program)
                                        <option value="{{ $program }}"
                                            {{ request('nama_program') == $program ? 'selected' : '' }}>
                                            {{ $program }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Universitas Mitra --}}
                            <div class="flex-1 min-w-[200px]">
                                <label for="universitas_mitra"
                                    class="block text-sm font-medium text-gray-700 mb-1">Universitas Mitra</label>
                                <select id="universitas_mitra" name="universitas_mitra" onchange="this.form.submit()"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="">Semua Universitas Mitra</option>
                                    @foreach ($universitasMitraList as $mitra)
                                        <option value="{{ $mitra }}"
                                            {{ request('universitas_mitra') == $mitra ? 'selected' : '' }}>
                                            {{ $mitra }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="flex-1 min-w-[200px]">
                                <label for="departement"
                                    class="block text-sm font-medium text-gray-700 mb-1">Departement</label>
                                <select name="department_id" onchange="this.form.submit()"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="">Semua Departemen</option>
                                    @foreach ($departmentList as $id => $name)
                                        <option value="{{ $id }}"
                                            {{ request('department_id') == $id ? 'selected' : '' }}>
                                            {{ $name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </form>

                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th
                                        class="py-2 px-4 border-b text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        NRP</th>
                                    <th
                                        class="py-2 px-4 border-b text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Nama Program</th>
                                    <th
                                        class="py-2 px-4 border-b text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Jenis Program</th>
                                    <th
                                        class="py-2 px-4 border-b text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Universitas Mitra</th>
                                    <th
                                        class="py-2 px-4 border-b text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach ($rekapData as $data)
                                    <tr class="hover:bg-gray-50">
                                        <td class="py-3 px-4 text-sm text-gray-900">{{ $data->nrp }}</td>
                                        <td class="py-3 px-4 text-sm text-gray-900">{{ $data->nama_program }}</td>
                                        <td class="py-3 px-4 text-sm text-gray-900">{{ $data->jenis_program }}</td>
                                        <td class="py-3 px-4 text-sm text-gray-900">{{ $data->universitas_mitra }}</td>
                                        <td class="py-3 px-4 text-sm text-gray-900">
                                            <div class="flex space-x-2">
                                                <a href="{{ route('rekap.view', $data->id) }}"
                                                    class="px-3 py-1 bg-blue-500 text-white text-xs rounded hover:bg-blue-600">
                                                    View
                                                </a>
                                                <a href="{{ route('rekap.edit', $data->id) }}"
                                                    class="px-3 py-1 bg-green-500 text-white text-xs rounded hover:bg-green-600">
                                                    Edit
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach

                                @if ($rekapData->isEmpty())
                                    <tr>
                                        <td colspan="5" class="py-4 px-4 text-center text-gray-500">No data available
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-navbar>
