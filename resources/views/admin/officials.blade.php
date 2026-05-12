@extends('layouts.admin')

@section('title', 'Barangay Officials')
@section('header_title', 'Barangay Officials')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-normal text-gray-800">Manage Barangay Officials</h1>
        <div class="text-sm text-gray-500"><span class="text-blue-500">Home</span> / Officials</div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-1">
            <div class="bg-white rounded border-t-2 border-green-600 shadow-sm p-5">
                <h3 class="font-bold text-gray-700 mb-4 flex items-center">
                    <i class="fa-solid fa-user-plus text-green-600 mr-2"></i> NEW OFFICIAL
                </h3>

                <form action="{{ route('admin.officials.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Full Name</label>
                        <input type="text" name="name" required class="w-full border border-gray-300 p-2 rounded text-sm focus:ring-1 focus:ring-green-500 focus:border-green-500 outline-none">
                    </div>

                    <div class="mb-3">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Position</label>
                        <select name="position" required class="w-full border border-gray-300 p-2 rounded text-sm focus:ring-1 focus:ring-green-500 focus:border-green-500 outline-none">
                            <option value="" disabled selected>Select Position...</option>
                            <option value="Punong Barangay">Punong Barangay (Captain)</option>
                            <option value="Barangay Kagawad">Barangay Kagawad</option>
                            <option value="SK Chairperson">SK Chairperson</option>
                            <option value="Barangay Secretary">Barangay Secretary</option>
                            <option value="Barangay Treasurer">Barangay Treasurer</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Contact Number</label>
                        <input type="text" name="contact" class="w-full border border-gray-300 p-2 rounded text-sm focus:ring-1 focus:ring-green-500 focus:border-green-500 outline-none" placeholder="e.g. 09123456789">
                    </div>

                    <div class="mb-3">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Sorting Order</label>
                        <input type="number" name="order" value="1" class="w-full border border-gray-300 p-2 rounded text-sm focus:ring-1 focus:ring-green-500 focus:border-green-500 outline-none">
                        <p class="text-[10px] text-gray-400 mt-0.5">Lower numbers appear first (e.g., Captain = 1).</p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Upload Photo</label>
                        <input type="file" name="image" accept="image/*" class="w-full text-sm border border-gray-300 p-1 bg-gray-50 rounded cursor-pointer">
                    </div>

                    <button type="submit" class="w-full bg-green-600 text-white font-bold py-2 px-4 rounded hover:bg-green-700 transition duration-150">
                        <i class="fa-solid fa-check mr-1"></i> Add Official
                    </button>
                </form>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="bg-white rounded border-t-2 border-blue-500 shadow-sm p-5 h-full">
                <h3 class="font-bold text-gray-700 mb-4 flex items-center">
                    <i class="fa-solid fa-users text-blue-500 mr-2"></i> CURRENT OFFICIALS
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @forelse($officials as $official)
                        <div class="flex items-center space-x-4 border rounded p-3 bg-gray-50 hover:shadow-sm transition duration-150">
                            @if($official->image_path)
                                <img src="{{ asset($official->image_path) }}" alt="Official image" class="h-16 w-16 rounded-full object-cover border-2 border-gray-200">
                            @else
                                <div class="h-16 w-16 rounded-full bg-slate-300 border-2 border-gray-200 flex items-center justify-center text-slate-600">
                                    <i class="fa-solid fa-user text-2xl"></i>
                                </div>
                            @endif
                            
                            <div class="flex-1 min-w-0">
                                <h4 class="font-bold text-gray-800 text-sm truncate">{{ $official->name }}</h4>
                                <span class="px-2 py-0.5 text-[10px] font-bold rounded bg-blue-100 text-blue-800 uppercase block w-fit mt-0.5">
                                    {{ $official->position }}
                                </span>
                                <p class="text-xs text-gray-500 mt-1"><i class="fa-solid fa-phone text-[10px] mr-1"></i> {{ $official->contact ?? 'N/A' }}</p>
                            </div>

                            <form action="{{ route('admin.officials.destroy', $official->id) }}" method="POST" onsubmit="return confirm('Remove this official from the system?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-600 p-2 rounded transition">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </div>
                    @empty
                        <div class="col-span-2 text-center py-8 text-gray-500 italic">
                            No barangay officials listed yet.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
@endsection