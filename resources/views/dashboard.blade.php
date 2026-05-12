@extends('layouts.resident')

@section('title', 'My Dashboard')
@section('header_title', 'Welcome back, ' . (Auth::user()->name ?? 'Resident') . '!')

@section('content') <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-normal text-gray-800">My Dashboard</h1>
        <div class="text-sm text-gray-500">
            <span class="text-blue-500">Home</span> / Dashboard
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-2">
            <div class="bg-white rounded border-t-2 border-blue-500 shadow-sm">
                <div class="border-b px-4 py-3 bg-gray-50 flex items-center">
                    <i class="fa-solid fa-clock-rotate-left text-gray-500 mr-2"></i>
                    <h3 class="font-semibold text-gray-700">MY RECENT ACTIVITY</h3>
                </div>
                <div class="p-4">
                    
                    <h4 class="font-bold text-gray-700 text-sm mb-2 border-b pb-1">My Document Requests</h4>
                    @if(isset($myRequests) && $myRequests->count() > 0)
                        @foreach($myRequests as $request)
                            <div class="flex justify-between items-center py-2 border-b last:border-0 hover:bg-gray-50 transition px-2 rounded">
                                <div>
                                    <p class="font-semibold text-sm text-gray-800">{{ $request->document_type }}</p>
                                    <p class="text-xs text-gray-500">Requested on: {{ $request->created_at->format('M d, Y') }}</p>
                                </div>
                                
                                @php
                                    $status = strtolower($request->status);
                                    if (str_contains($status, 'pending') || str_contains($status, 'awaiting')) {
                                        $colorClass = 'bg-amber-100 text-amber-800'; 
                                    } elseif (str_contains($status, 'approved') || str_contains($status, 'released') || str_contains($status, 'paid')) {
                                        $colorClass = 'bg-emerald-100 text-emerald-800'; 
                                    } else {
                                        $colorClass = 'bg-gray-100 text-gray-800'; 
                                    }
                                @endphp

                                <span class="px-2 py-1 text-[10px] font-bold rounded-full {{ $colorClass }}">
                                    {{ $request->status }}
                                </span>
                            </div>
                        @endforeach
                    @else
                        <p class="text-xs text-gray-500 italic py-2 px-2">You haven't requested any documents yet.</p>
                    @endif

                    <h4 class="font-bold text-gray-700 text-sm mt-6 mb-2 border-b pb-1">My Reported Incidents</h4>
                    @if(isset($recentIncidents) && $recentIncidents->count() > 0)
                        @foreach($recentIncidents as $incident)
                            <div class="flex justify-between items-center py-2 border-b last:border-0 hover:bg-gray-50 transition px-2 rounded">
                                <div>
                                    <p class="font-semibold text-sm text-gray-800">{{ $incident->type }}</p>
                                    <p class="text-xs text-gray-500 truncate max-w-[200px]">{{ $incident->description }}</p>
                                </div>
                                <span class="px-2 py-1 text-[10px] font-bold rounded-full
                                    {{ strtolower($incident->status) == 'resolved' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ ucfirst($incident->status) }}
                                </span>
                            </div>
                        @endforeach
                    @elseif(isset($myIncidents) && $myIncidents->count() > 0)
                        @foreach($myIncidents as $incident)
                            <div class="flex justify-between items-center py-2 border-b last:border-0 hover:bg-gray-50 transition px-2 rounded">
                                <div>
                                    <p class="font-semibold text-sm text-gray-800">{{ $incident->type }}</p>
                                    <p class="text-xs text-gray-500 truncate max-w-[200px]">{{ $incident->description }}</p>
                                </div>
                                <span class="px-2 py-1 text-[10px] font-bold rounded-full
                                    {{ strtolower($incident->status) == 'resolved' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ ucfirst($incident->status) }}
                                </span>
                            </div>
                        @endforeach
                    @else
                        <p class="text-xs text-gray-500 italic py-2 px-2">You haven't reported any incidents yet.</p>
                    @endif

                </div>
            </div>
        </div>

        <div class="lg:col-span-1">
            
            <div class="bg-white rounded border-t-2 border-sky-400 shadow-sm mb-6">
                <div class="border-b px-4 py-3 bg-gray-50 flex items-center justify-between">
                    <div class="flex items-center">
                        <i class="fa-solid fa-cloud-sun text-gray-500 mr-2"></i>
                        <h3 class="font-semibold text-gray-700">LOCAL WEATHER</h3>
                    </div>
                    <span class="text-[10px] text-gray-400">Dingras, PH</span>
                </div>
                <div class="p-4" id="weatherWidget">
                    <div class="flex justify-center items-center space-x-2 py-2">
                        <i class="fa-solid fa-spinner fa-spin text-sky-500"></i>
                        <span class="text-xs text-gray-500">Fetching weather...</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded border-t-2 border-indigo-500 shadow-sm">
                <div class="border-b px-4 py-3 bg-gray-50 flex items-center">
                    <i class="fa-solid fa-thumbtack text-gray-500 mr-2"></i>
                    <h3 id="announcements" class="font-semibold text-gray-700">BARANGAY UPDATES</h3>
                </div>
                <div class="p-0">
                    @forelse($announcements as $announcement)
                        <div class="border-b p-4 hover:bg-gray-50 last:border-0 transition-colors">
                            <span class="px-2 py-0.5 text-[10px] font-bold rounded bg-indigo-100 text-indigo-800 uppercase block w-fit mb-1">
                                {{ $announcement->category }}
                            </span>
                            <h4 class="font-bold text-gray-800 text-sm">{{ $announcement->title }}</h4>
                            <p class="text-xs text-gray-600 mt-1 leading-relaxed">{{ $announcement->content }}</p>
                            <span class="text-[10px] text-gray-400 block mt-2">Posted on {{ $announcement->created_at->format('M d, Y') }}</span>
                        </div>
                    @empty
                        <div class="text-center py-8 text-gray-500 italic text-sm">
                            <i class="fa-solid fa-bullhorn text-4xl mb-2 text-gray-300 block"></i>
                            No official announcements posted yet.
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const widget = document.getElementById('weatherWidget');
            if (!widget) return;

            // Coordinates for Dingras, Ilocos Norte
            const lat = 18.0871;
            const lon = 120.7060;

            const url = `https://api.open-meteo.com/v1/forecast?latitude=${lat}&longitude=${lon}&current=temperature_2m,relative_humidity_2m,weather_code,wind_speed_10m&timezone=Asia%2FManila`;

            fetch(url)
                .then(response => response.json())
                .then(data => {
                    if (data && data.current) {
                        const temp = Math.round(data.current.temperature_2m);
                        const humidity = Math.round(data.current.relative_humidity_2m);
                        const windSpeed = Math.round(data.current.wind_speed_10m);
                        const code = data.current.weather_code;

                        let condition = "Clear";
                        let iconClass = "fa-sun text-amber-500";

                        if (code === 0) { condition = "Clear sky"; iconClass = "fa-sun text-amber-500"; }
                        else if (code >= 1 && code <= 3) { condition = "Partly cloudy"; iconClass = "fa-cloud-sun text-gray-400"; }
                        else if (code >= 45 && code <= 48) { condition = "Foggy"; iconClass = "fa-smog text-gray-400"; }
                        else if (code >= 51 && code <= 67) { condition = "Rainy"; iconClass = "fa-cloud-showers-heavy text-blue-400"; }
                        else if (code >= 71 && code <= 77) { condition = "Snowy"; iconClass = "fa-snowflake text-sky-300"; }
                        else if (code >= 80 && code <= 82) { condition = "Rain showers"; iconClass = "fa-cloud-rain text-blue-500"; }
                        else if (code >= 95 && code <= 99) { condition = "Thunderstorm"; iconClass = "fa-cloud-bolt text-yellow-500"; }

                        widget.innerHTML = `
                            <div class="flex items-center justify-between px-2">
                                <div class="flex items-center space-x-3">
                                    <div class="w-12 h-12 bg-slate-50 rounded-full border shadow-sm flex items-center justify-center text-2xl">
                                        <i class="fa-solid ${iconClass}"></i>
                                    </div>
                                    <div>
                                        <h4 class="text-2xl font-bold text-gray-800">${temp}°C</h4>
                                        <p class="text-xs text-gray-500 font-medium">${condition}</p>
                                    </div>
                                </div>
                                <div class="text-right text-xs text-gray-400 space-y-0.5">
                                    <p><i class="fa-solid fa-droplet text-sky-400 mr-1"></i> ${humidity}%</p>
                                    <p><i class="fa-solid fa-wind text-gray-400 mr-1"></i> ${windSpeed} km/h</p>
                                </div>
                            </div>
                        `;
                    }
                })
                .catch(error => {
                    widget.innerHTML = `<div class="text-center py-2"><span class="text-xs text-red-400">Failed to load weather.</span></div>`;
                });
        });
    </script>
@endsection