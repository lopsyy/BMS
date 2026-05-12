@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('header_title', 'Dashboard')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-normal text-gray-800">Dashboard</h1>
        <div class="text-sm text-gray-500">
            <span class="text-blue-500">Home</span> / Dashboard v1
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        
        <div class="bg-cyan-500 rounded text-white shadow-sm overflow-hidden relative">
            <div class="p-4 flex justify-between items-start">
                <div>
                    <h3 class="text-3xl font-bold">{{ $residents->count() ?? '0' }}</h3>
                    <p class="text-sm mt-1">Total Residents</p>
                </div>
                <i class="fa-solid fa-user-plus text-4xl opacity-50"></i>
            </div>
            <a href="{{ route('admin.residents') }}" class="block bg-black/10 text-center py-1 text-sm hover:bg-black/20 transition">More info <i class="fa-solid fa-circle-arrow-right text-xs ml-1"></i></a>
        </div>

        <div class="bg-green-500 rounded text-white shadow-sm overflow-hidden relative">
            <div class="p-4 flex justify-between items-start">
                <div>
                    <h3 class="text-3xl font-bold">{{ $incidents->count() ?? '0' }}</h3>
                    <p class="text-sm mt-1">Total Blotter</p>
                </div>
                <i class="fa-solid fa-chart-simple text-4xl opacity-50"></i>
            </div>
            <a href="{{ route('admin.blotter') }}" class="block bg-black/10 text-center py-1 text-sm hover:bg-black/20 transition">More info <i class="fa-solid fa-circle-arrow-right text-xs ml-1"></i></a>
        </div>

        <div class="bg-amber-400 rounded text-white shadow-sm overflow-hidden relative">
            <div class="p-4 flex justify-between items-start">
                <div>
                    <h3 class="text-3xl font-bold">{{ $documentRequests->count() ?? '0' }}</h3>
                    <p class="text-sm mt-1">Certificates</p>
                </div>
                <i class="fa-solid fa-folder-open text-4xl opacity-50"></i>
            </div>
            <a href="{{ route('admin.certificates') }}" class="block bg-black/10 text-center py-1 text-sm hover:bg-black/20 transition">More info <i class="fa-solid fa-circle-arrow-right text-xs ml-1"></i></a>
        </div>

        <div class="bg-red-500 rounded text-white shadow-sm overflow-hidden relative">
            <div class="p-4 flex justify-between items-start">
                <div>
                    <h3 class="text-3xl font-bold">{{ isset($officials) ? $officials->count() : '0' }}</h3>
                    <p class="text-sm mt-1">Barangay Officials</p>
                </div>
                <i class="fa-solid fa-chart-pie text-4xl opacity-50"></i>
            </div>
            <a href="{{ route('admin.officials') }}" class="block bg-black/10 text-center py-1 text-sm hover:bg-black/20 transition">More info <i class="fa-solid fa-circle-arrow-right text-xs ml-1"></i></a>
        </div>
    </div>

    <div class="bg-white rounded border-t-2 border-sky-400 shadow-sm mb-6">
        <div class="border-b px-4 py-3 bg-gray-50 flex items-center justify-between">
            <div class="flex items-center">
                <i class="fa-solid fa-cloud-sun text-gray-500 mr-2"></i>
                <h3 class="font-semibold text-gray-700">LOCAL WEATHER</h3>
            </div>
            <span class="text-[10px] text-gray-400">Dingras, PH</span>
        </div>
        <div class="p-4" id="adminWeatherWidget">
            <div class="flex justify-center items-center space-x-2 py-2">
                <i class="fa-solid fa-spinner fa-spin text-sky-500"></i>
                <span class="text-xs text-gray-500">Fetching weather...</span>
            </div>
        </div>
    </div>

    <div class="mt-6 bg-white rounded border-t-2 border-indigo-500 shadow-sm p-5">
        <div class="flex items-center justify-between border-b pb-3 mb-4">
            <h3 class="font-bold text-gray-700 flex items-center">
                <i class="fa-solid fa-users text-indigo-500 mr-2"></i> CURRENT BARANGAY OFFICIALS
            </h3>
            <a href="{{ route('admin.officials') }}" class="text-xs text-blue-600 hover:underline">Manage All →</a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
            @forelse($officials as $official)
                <div class="flex items-center space-x-3 p-3 bg-gray-50 border rounded hover:shadow-sm transition">
                    @if($official->image_path)
                        <img src="{{ asset($official->image_path) }}" alt="Official" class="h-12 w-12 rounded-full object-cover border">
                    @else
                        <div class="h-12 w-12 rounded-full bg-slate-300 border flex items-center justify-center text-slate-600">
                            <i class="fa-solid fa-user text-xl"></i>
                        </div>
                    @endif
                    <div class="min-w-0">
                        <h4 class="font-bold text-gray-800 text-sm truncate">{{ $official->name }}</h4>
                        <span class="text-[10px] font-bold text-indigo-700 uppercase block leading-tight">{{ $official->position }}</span>
                        <p class="text-[10px] text-gray-500 mt-0.5"><i class="fa-solid fa-phone mr-1"></i>{{ $official->contact ?? 'N/A' }}</p>
                    </div>
                </div>
            @empty
                <p class="text-sm text-gray-500 italic col-span-full text-center py-4">No officials added yet.</p>
            @endforelse
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const widget = document.getElementById('adminWeatherWidget');
            if (!widget) return;

            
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