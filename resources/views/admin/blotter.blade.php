@extends('layouts.admin')

@section('title', 'Blotter Records')
@section('header_title', 'Blotter')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-normal text-gray-800">Incident Blotter</h1>
        <div class="text-sm text-gray-500"><span class="text-blue-500">Home</span> / Blotter</div>
    </div>

    <div class="bg-white rounded border-t-2 border-green-500 shadow-sm">
        <div class="border-b px-4 py-3 bg-gray-50 flex justify-between items-center">
            <div class="flex items-center">
                <i class="fa-solid fa-book-open text-gray-500 mr-2"></i>
                <h3 class="font-semibold text-gray-700">REPORTED INCIDENTS</h3>
            </div>
            <span class="bg-green-100 text-green-800 text-xs font-bold px-3 py-1 rounded-full">Total: {{ $incidents->count() }}</span>
        </div>
        
        <div class="p-4 overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 border">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider border-b">Type</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider border-b">Description</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider border-b">Location</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider border-b">Status</th>
                    </tr>
                </thead>
             <tbody class="bg-white divide-y divide-gray-200">
    @forelse($incidents as $incident)
        <tr class="hover:bg-gray-50 transition-colors">
            <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $incident->type }}</td>
            <td class="px-4 py-3 text-sm text-gray-500 max-w-xs truncate" title="{{ $incident->description }}">
                {{ $incident->description }}
            </td>
            <td class="px-4 py-3 text-sm text-gray-700">
                <span class="block font-medium">{{ $incident->location}}</span>
                @if($incident->latitude && $incident->longitude)
                <a href="https://www.google.com/maps/search/?api=1&query={{ $incident->latitude }},{{ $incident->longitude }}" target="_blank" class="text-blue-500 hover:text-blue-700 hover:underline text-xs flex items-center mt-1">
                    <i class="fa-solid fa-map-location-dot mr-1"></i> View on Map
                </a>
                @endif
            </td>
            
            <td class="px-4 py-3 text-sm flex items-center space-x-3">
                @php
                    $status = strtolower($incident->status);
                    if ($status === 'resolved') {
                        $badgeColor = 'bg-emerald-100 text-emerald-800 border border-emerald-300';
                    } elseif ($status === 'otw' || $status === 'on the way') {
                        $badgeColor = 'bg-blue-100 text-blue-800 border border-blue-300';
                    } else {
                        $badgeColor = 'bg-amber-100 text-amber-800 border border-amber-300'; // Default pending color
                    }
                @endphp
                <span class="px-3 py-1 text-xs font-semibold rounded-full min-w-[85px] text-center {{ $badgeColor }}">
                    @if($status === 'resolved')
                        <i class="fa-solid fa-check mr-1"></i> Resolved
                    @elseif($status === 'otw' || $status === 'on the way')
                        <i class="fa-solid fa-motorcycle mr-1"></i> On the Way
                    @else
                        <i class="fa-solid fa-clock mr-1"></i> Pending
                    @endif
                </span>

                <form action="{{ route('admin.blotter.update-status', $incident->id) }}" method="POST" class="flex items-center space-x-2">
                    @csrf
                    <select name="status" onchange="this.form.submit()" class="text-xs border border-gray-300 p-1.5 rounded bg-white shadow-sm focus:outline-none focus:ring-1 focus:ring-blue-500">
                        <option value="" disabled selected>Update Status...</option>
                        <option value="Pending">Pending</option>
                        <option value="OTW">On the Way</option>
                        <option value="Resolved">Resolved</option>
                    </select>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="4" class="px-4 py-8 text-center text-gray-500">No incidents reported yet.</td>
        </tr>
    @endforelse
</tbody>
            </table>
        </div>
    </div>
@endsection