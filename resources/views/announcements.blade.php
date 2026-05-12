<!-- Change 'layouts.app' to whatever your layout file is named -->
@extends('layouts.resident') 

@section('title', 'Announcements')
@section('header_title', 'Barangay Announcements')

@section('content')
<div class="max-w-5xl mx-auto">
    
    <div class="mb-6 flex justify-between items-end">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Latest Updates</h2>
            <p class="text-gray-500 text-sm mt-1">Stay informed with the latest news from Brgy. Medina</p>
        </div>
    </div>

    <div class="space-y-4">
        @forelse($announcements as $announcement)
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                <div class="flex justify-between items-start mb-4">
                    <div>

                    <span class="px-3 py-1 text-xs font-semibold rounded-full 
                            {{ $announcement->category == 'Emergency' ? 'bg-red-100 text-red-700' : 
                               ($announcement->category == 'Event' ? 'bg-blue-100 text-blue-700' : 'bg-emerald-100 text-emerald-700') }}">
                            {{ $announcement->category ?? 'General' }}
                        </span>
                        
                        <h3 class="text-xl font-bold text-gray-800 mt-2">{{ $announcement->title }}</h3>
                    </div>
                    
                    <div class="text-right text-sm text-gray-500">
                        <i class="fa-regular fa-calendar mr-1"></i> 
                        {{ $announcement->created_at->format('M d, Y') }}
                        <div class="text-xs mt-1">{{ $announcement->created_at->diffForHumans() }}</div>
                    </div>
                </div>

                <div class="text-gray-600 prose max-w-none">
                    {{ $announcement->content }}
                </div>
            </div>
        @empty

        <div class="bg-white p-10 rounded-lg shadow-sm border border-gray-100 text-center text-gray-500">
                <i class="fa-solid fa-bell-slash text-4xl mb-3 text-gray-300"></i>
                <h3 class="text-lg font-semibold text-gray-700">No Announcements Yet</h3>
                <p>Check back later for updates from the barangay officials.</p>
            </div>
        @endforelse
    </div>

</div>
@endsection