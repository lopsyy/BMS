@extends('layouts.resident')

@section('title', 'Barangay Information')
@section('header_title', 'Information')

@section('content')

    <div class="max-w-3xl mx-auto bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-red-600 px-6 py-4">
            <h2 class="text-white text-xl font-bold">Report an Incident</h2>
            <p class="text-red-100 text-sm">Help keep Barangay Medina safe by reporting issues.</p>
        </div>

        <form action="/incidents" method="POST" class="p-6">
            @csrf <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Type of Incident</label>
                <select name="type" class="w-full border border-gray-300 p-2 rounded focus:ring-red-500 focus:border-red-500 outline-none" required>
                    <option value="" disabled selected>Select an issue...</option>
                    <option value="Streetlight Broken">Streetlight Broken</option>
                    <option value="Road Damage / Pothole">Road Damage / Pothole</option>
                    <option value="Noise Complaint">Noise Complaint</option>
                    <option value="Stray Animals">Stray Animals</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Description</label>
                <textarea name="description" rows="3" class="w-full border border-gray-300 p-2 rounded focus:ring-red-500 outline-none" placeholder="Please describe what happened..." required></textarea>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Specific Location / Landmark</label>
                <input type="text" name="location" class="w-full border border-gray-300 p-2 rounded focus:ring-red-500 outline-none" placeholder="e.g. Near the barangay hall..." required>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Pinpoint the Location</label>
                <p class="text-xs text-gray-500 mb-2">Drag the red pin to the exact location of the incident.</p>
                
                <div id="map" class="w-full h-80 rounded border-2 border-gray-300"></div>
                
                <input type="hidden" id="latitude" name="latitude" value="18.0871">
                <input type="hidden" id="longitude" name="longitude" value="120.7060">
            </div>

            <div class="flex justify-end space-x-3">
                <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-red-600 text-white font-bold rounded hover:bg-red-700">Submit Report</button>
            </div>
        </form>
    </div>

    <script>
        maptilersdk.config.apiKey = '{{ env("MAPTILER_API_KEY") }}';
        
        const startLng = 120.7060;
        const startLat = 18.0871;

        const map = new maptilersdk.Map({
            container: 'map',
            style: maptilersdk.MapStyle.STREETS,
            center: [startLng, startLat],
            zoom: 16 
        });

        const marker = new maptilersdk.Marker({ 
            color: "#ef4444", 
            draggable: true 
        })
        .setLngLat([startLng, startLat])
        .addTo(map);

        marker.on('dragend', function() {
            const lngLat = marker.getLngLat();
            
         
            document.getElementById('longitude').value = lngLat.lng;
            document.getElementById('latitude').value = lngLat.lat;
        });
    </script>
</body>
</html>
@endsection 