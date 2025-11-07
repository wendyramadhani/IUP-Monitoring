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
                    <h2 class="py-5 text-xl font-semibold text-gray-800 mb-1">Data User</h2>

                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th
                                        class="py-2 px-4 border-b text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Name</th>
                                    <th
                                        class="py-2 px-4 border-b text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Role</th>
                                    <th
                                        class="py-2 px-4 border-b text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Password</th>
                                    <th
                                        class="py-2 px-4 border-b text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Created At</th>
                                    <th
                                        class="py-2 px-4 border-b text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Updated At</th>
                                    <th
                                        class="py-2 px-4 border-b text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Opsi</th>

                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach ($users as $user)
                                    <tr class="hover:bg-gray-50">
                                        <td class="py-3 px-4 text-sm text-gray-900">{{ $user->name }}</td>
                                        <td class="py-3 px-4 text-sm text-gray-900">{{ $user->role }}</td>
                                        <td class="py-3 px-4 text-sm text-gray-900">{{ $user->password }}</td>
                                        <td class="py-3 px-4 text-sm text-gray-900">{{ $user->created_at }}</td>
                                        <td class="py-3 px-4 text-sm text-gray-900">{{ $user->updated_at }}</td>
                                        <td class="py-3 px-4 text-sm text-gray-900">
                                            <div class="flex space-x-2">
                                                <a href="{{ route('rekap.view', $user->id) }}"
                                                    class="px-3 py-1 bg-blue-500 text-white text-xs rounded hover:bg-blue-600">
                                                    View
                                                </a>
                                                <a href="{{ route('rekap.edit', $user->id) }}"
                                                    class="px-3 py-1 bg-green-500 text-white text-xs rounded hover:bg-green-600">
                                                    Edit
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach

                                @if ($users->isEmpty())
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
