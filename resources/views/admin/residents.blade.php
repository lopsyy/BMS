@extends('layouts.admin')

@section('title', 'Manage Residents')
@section('header_title', 'Residents')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-normal text-gray-800">Manage Residents</h1>
        <div class="text-sm text-gray-500"><span class="text-blue-500">Home</span> / Residents</div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-1">
            <div class="bg-white rounded border-t-2 border-cyan-500 shadow-sm p-5">
                <h3 class="font-bold text-gray-700 mb-4 flex items-center">
                    <i class="fa-solid fa-user-plus text-cyan-500 mr-2"></i> ADD NEW RESIDENT
                </h3>

                <form action="{{ route('admin.residents.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Full Name</label>
                        <input type="text" name="name" required class="w-full border border-gray-300 p-2 rounded text-sm focus:ring-1 focus:ring-cyan-500 outline-none">
                    </div>

                    <div class="mb-3">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Email Address</label>
                        <input type="email" name="email" required class="w-full border border-gray-300 p-2 rounded text-sm focus:ring-1 focus:ring-cyan-500 outline-none">
                        @error('email') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Temporary Password</label>
                        <input type="password" name="password" required class="w-full border border-gray-300 p-2 rounded text-sm focus:ring-1 focus:ring-cyan-500 outline-none">
                    </div>

                    <button type="submit" class="w-full bg-cyan-600 text-white font-bold py-2 px-4 rounded hover:bg-cyan-700 transition duration-150">
                        Register Resident
                    </button>
                </form>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="bg-white rounded border-t-2 border-blue-500 shadow-sm overflow-hidden h-full">
                <div class="p-4 border-b bg-gray-50 flex justify-between items-center">
                    <h3 class="font-bold text-gray-700 flex items-center">
                        <i class="fa-solid fa-users text-blue-500 mr-2"></i> REGISTERED RESIDENTS
                    </h3>
                    <span class="bg-blue-100 text-blue-800 text-xs font-bold px-2.5 py-0.5 rounded-full">{{ $residents->count() }} Total</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-gray-600">
                        <thead class="bg-gray-50 border-b text-gray-700">
                            <tr>
                                <th class="px-4 py-3">Name</th>
                                <th class="px-4 py-3">Age</th>
                                <th class="px-4 py-3">Sex</th>
                                <th class="px-4 py-3">Sitio</th>
                                <th class="px-4 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($residents as $resident)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-4 py-3 font-medium text-gray-900 flex items-center space-x-2">
                                        <div class="h-6 w-6 rounded-full bg-blue-500 flex items-center justify-center text-white text-[10px] font-bold">
                                            {{ substr($resident->name, 0, 1) }}
                                        </div>
                                        <span>{{ $resident->name }}</span>
                                    </td>
                                    
                                    <td class="px-4 py-3">
                                        {{ $resident->age ?? 'N/A' }}
                                    </td>
                                    <td class="px-4 py-3">
                                        {{ $resident->sex ?? 'N/A' }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded border border-gray-200">
                                            {{ $resident->sitio ?? 'N/A' }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-3 flex justify-end space-x-2">
                                        <button onclick="openEditModal({{ $resident->id }}, '{{ addslashes($resident->name) }}', '{{ addslashes($resident->email) }}')" class="text-blue-500 hover:text-blue-700 p-1 border border-transparent hover:border-blue-200 rounded transition">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>

                                        <form action="{{ route('admin.residents.destroy', $resident->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to completely remove this resident?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700 p-1 border border-transparent hover:border-red-200 rounded transition">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-8 text-center text-gray-500 italic">No residents found in the system.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div id="editModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 border-t-4 border-blue-500">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-bold text-lg text-gray-800">Edit Resident</h3>
                <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600"><i class="fa-solid fa-xmark text-xl"></i></button>
            </div>

            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label class="block text-sm font-bold text-gray-700 mb-1">Full Name</label>
                    <input type="text" id="edit_name" name="name" required class="w-full border border-gray-300 p-2 rounded text-sm focus:ring-1 focus:ring-blue-500 outline-none">
                </div>

                <div class="mb-3">
                    <label class="block text-sm font-bold text-gray-700 mb-1">Email Address</label>
                    <input type="email" id="edit_email" name="email" required class="w-full border border-gray-300 p-2 rounded text-sm focus:ring-1 focus:ring-blue-500 outline-none">
                </div>

                <div class="mb-5">
                    <label class="block text-sm font-bold text-gray-700 mb-1">New Password <span class="text-xs font-normal text-gray-400">(Leave blank to keep current)</span></label>
                    <input type="password" name="password" class="w-full border border-gray-300 p-2 rounded text-sm focus:ring-1 focus:ring-blue-500 outline-none" placeholder="••••••••">
                </div>

                <div class="flex justify-end space-x-2">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300 transition text-sm font-bold">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition text-sm font-bold">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditModal(id, name, email) {
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_email').value = email;
            document.getElementById('editForm').action = '/admin/residents/' + id;
            document.getElementById('editModal').classList.remove('hidden');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }
    </script>
@endsection