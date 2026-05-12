@extends('layouts.resident')

@section('title', 'Barangay Officials')
@section('header_title', 'Barangay Officials')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-normal text-gray-800">Our Barangay Officials</h1>
        <div class="text-sm text-gray-500">
            <span class="text-blue-500">Home</span> / Officials
        </div>
    </div>

    <div class="bg-white rounded border-t-2 border-blue-500 shadow-sm p-6">
        <div class="mb-4">
            <h3 class="font-bold text-gray-700 text-lg flex items-center">
                <i class="fa-solid fa-id-card text-blue-500 mr-2"></i> BARANGAY COUNCIL
            </h3>
            <p class="text-xs text-gray-500">The active community leaders serving our Barangay.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($officials as $official)
                <div class="bg-gray-50 border rounded-lg p-5 flex flex-col items-center text-center hover:shadow-md transition-shadow">
                    
                    @if($official->image_path)
                        <img src="{{ asset($official->image_path) }}" alt="Official image" class="h-28 w-28 rounded-full object-cover border-4 border-white shadow-sm mb-3">
                    @else
                        <div class="h-28 w-28 rounded-full bg-slate-200 border-4 border-white shadow-sm flex items-center justify-center text-slate-500 mb-3">
                            <i class="fa-solid fa-user text-5xl"></i>
                        </div>
                    @endif

                    <h4 class="font-bold text-gray-800 text-base leading-snug">{{ $official->name }}</h4>
                    
                    <span class="px-2.5 py-0.5 mt-1 mb-3 text-[10px] font-bold rounded bg-blue-100 text-blue-800 uppercase">
                        {{ $official->position }}
                    </span>

                    <p class="text-xs text-gray-600 mt-auto flex items-center">
                        <i class="fa-solid fa-phone text-blue-400 mr-1.5"></i>
                        {{ $official->contact ?? 'N/A' }}
                    </p>
                </div>
            @empty
                <div class="col-span-full text-center py-12 text-gray-500 italic">
                    <i class="fa-solid fa-users text-5xl mb-3 text-gray-300 block"></i>
                    No barangay officials listed at the moment.
                </div>
            @endforelse
        </div>
    </div>
@endsection