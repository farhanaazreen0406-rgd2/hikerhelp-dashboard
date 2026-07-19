@php
    $trails = \App\Models\Trail::all();
@endphp

<x-app-layout>

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                🏔️ HikerHelp Ranger Dashboard
            </h2>

            <span class="text-sm text-gray-600">
                Welcome, {{ auth()->user()->name }}
            </span>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">

                <div class="bg-green-100 rounded-xl p-6 shadow">
                    <h3 class="text-gray-600">🥾 Active Hikers</h3>
                    <p class="text-3xl font-bold mt-2">0</p>
                </div>

                <div class="bg-red-100 rounded-xl p-6 shadow">
                    <h3 class="text-gray-600">🚨 Active SOS</h3>
                    <p class="text-3xl font-bold mt-2">0</p>
                </div>

                <div class="bg-blue-100 rounded-xl p-6 shadow">
                    <h3 class="text-gray-600">🏔️ Trails</h3>
                    <p class="text-3xl font-bold mt-2">
                        {{ \App\Models\Trail::count() }}
                    </p>
                </div>

                <div class="bg-yellow-100 rounded-xl p-6 shadow">
                    <h3 class="text-gray-600">🌦️ Weather Alerts</h3>
                    <p class="text-3xl font-bold mt-2">0</p>
                </div>

            </div>

            <!-- Main Dashboard -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- Map Area -->
                <div class="lg:col-span-2 bg-white rounded-xl shadow p-6">

                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-xl font-bold">
                            🗺️ Live Map Monitoring
                        </h3>

                        <button class="bg-blue-500 text-white px-4 py-2 rounded-lg">
                            Johor Map
                        </button>
                    </div>

                    <!-- MAP -->
                    <div id="map"
     style="height: 500px; width: 100%; border: 2px solid red;">
</div>

                <!-- SOS Panel -->
                <div class="bg-white rounded-xl shadow p-6">


                    <div class="space-y-4">

                        <div class="border rounded-lg p-4">
                            <p class="font-semibold">
                               @forelse($activeSos as $sos)

    <div class="border rounded-lg p-4 mb-3">

        <p class="font-semibold">
            🚨 {{ $sos->hiker_name }}
        </p>

        <p class="text-sm">
            🏔 {{ $sos->trail->name }}
        </p>

        <p class="text-sm">
            🕒 {{ $sos->triggered_at }}
        </p>

        <form action="{{ route('sos.resolve', $sos) }}"
              method="POST"
              class="mt-3">

            @csrf

            <button class="bg-green-500 text-white px-3 py-2 rounded">

                Resolve SOS

            </button>

        </form>

    </div>

@empty


@endforelse
                            
<!-- Telegram SOS Monitoring -->
<div class="bg-white rounded-xl shadow p-6 mt-6">

    <h3 class="text-xl font-bold mb-4">
        🚨 Telegram SOS Monitoring
    </h3>

    <div class="overflow-x-auto">

        <table class="min-w-full border">

            <thead class="bg-red-100">

                <tr>

                    <th class="border px-4 py-2">Hiker</th>

                    <th class="border px-4 py-2">Mountain</th>

                    <th class="border px-4 py-2">Location</th>

                    <th class="border px-4 py-2">Emergency Contact</th>

                    <th class="border px-4 py-2">Status</th>
                    <th class="border px-4 py-2">Action</th>

                </tr>

            </thead>

            <tbody>

                @forelse($firebaseSos as $sos)

                    <tr>

                        <td class="border px-4 py-2">

                            {{ $sos['hiker_name'] }}

                        </td>

                        <td class="border px-4 py-2">

                            {{ $sos['mountain'] }}

                        </td>

                        <td class="border px-4 py-2">

                            {{ $sos['latitude'] }},
                            {{ $sos['longitude'] }}


                              <button
    onclick="focusSosLocation(
        {{ $sos['latitude'] }},
        {{ $sos['longitude'] }},
        '{{ $sos['hiker_name'] }}',
        '{{ $sos['mountain'] }}',
        '{{ $sos['emergency_contact_name'] }}',
        '{{ $sos['emergency_contact_phone'] }}'
    )"

    class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded">

    🚨 View on Map

</button>

                            </a>

                        </td>

                        <td class="border px-4 py-2">

                            {{ $sos['emergency_contact_name'] }}

                            <br>

                            {{ $sos['emergency_contact_phone'] }}

                        </td>

                        <td class="border px-4 py-2">

    @if($sos['status'] == 'Active')

        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full">

            {{ $sos['status'] }}

        </span>

    @else

        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">

            {{ $sos['status'] }}

        </span>

    @endif

</td>

<td class="border px-4 py-2">

    @if($sos['status'] == 'Active')

        <form action="{{ route('sos.firebase.resolve', $sos['id']) }}"
              method="POST">

            @csrf

            <button
                class="bg-green-500 hover:bg-green-600 text-white px-3 py-2 rounded">

                ✅ Resolve

            </button>

        </form>

    @else

        <span class="text-gray-500">

            ✔ Completed

        </span>

    @endif

</td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6"
                            class="border px-4 py-4 text-center">

                            Tiada SOS daripada Telegram.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>
            <!-- Bottom Section -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">

                <div class="bg-white rounded-xl shadow p-6">

                    <h3 class="text-xl font-bold mb-4">
                        🌦️ Weather Alerts
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">

    @foreach($weatherData as $weather)

        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 shadow-sm">

            <p class="font-semibold">
                🏔 {{ $weather['name'] }}
            </p>

            <p>
                🌡 {{ $weather['temp'] }} °C
            </p>

            <p>
                ☁ {{ ucfirst($weather['description']) }}
            </p>

        </div>

    @endforeach

</div>

                </div>

                <div class="bg-white rounded-xl shadow p-6">

                    <h3 class="text-xl font-bold mb-4">
                        ⚡ Quick Actions
                    </h3>

                    <div class="grid grid-cols-2 gap-4">

                        <a href="{{ route('trails.index') }}"
                           class="bg-green-100 p-4 rounded-lg text-center hover:bg-green-200">
                            🏔️ Manage Trails
                        </a>

                        <button class="bg-yellow-100 p-4 rounded-lg hover:bg-yellow-200">
                            📢 Send Alert
                        </button>

                        <button class="bg-blue-100 p-4 rounded-lg hover:bg-blue-200">
                            👥 View Hikers
                        </button>

                        <button class="bg-red-100 p-4 rounded-lg hover:bg-red-200">
                            <form action="{{ route('sos.simulate') }}"
      method="POST">

    @csrf

    <button class="bg-red-100 p-4 rounded-lg hover:bg-red-200 w-full">

        🚨 Simulate SOS

    </button>

</form>
                        </button>

                    </div>

                </div>

            </div>

        </div>
    </div>

    <!-- Leaflet CSS -->
    <link rel="stylesheet"
          href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

  <!-- OpenStreetMap -->
<script>

    document.addEventListener('DOMContentLoaded', function () {

        // Johor Center
        window.map = L.map('map').setView([1.4927, 103.7414], 8);

        // OSM Tiles
        L.tileLayer(
            'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
            {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap'
            }
        ).addTo(window.map);

        // Marker merah untuk SOS
        window.redIcon = new L.Icon({

            iconUrl:
                'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-red.png',

            shadowUrl:
                'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',

            iconSize: [25, 41],

            iconAnchor: [12, 41],

            popupAnchor: [1, -34],

            shadowSize: [41, 41]

        });

        // Trails from Laravel
        const trails = @json($trails);

        trails.forEach(trail => {

            if (trail.latitude && trail.longitude) {

                L.marker([trail.latitude, trail.longitude])

                    .addTo(window.map)

                    .bindPopup(`
                        <strong>${trail.name}</strong><br>
                        ${trail.district}<br>
                        Difficulty: ${trail.difficulty}<br>
                        Length: ${trail.length_km} KM
                    `);

            }

        });

    });

    let sosMarker = null;

    function focusSosLocation(
        latitude,
        longitude,
        hiker,
        mountain,
        contact,
        phone
    ) {

        window.map.setView(
            [latitude, longitude],
            14
        );

        if (sosMarker) {

            window.map.removeLayer(
                sosMarker
            );

        }

        sosMarker = L.marker(
            [latitude, longitude],
            {
                icon: window.redIcon
            }
        )

        .addTo(window.map)

        .bindPopup(`
            <strong>🚨 SOS ACTIVE</strong><br>
            👤 ${hiker}<br>
            🏔️ ${mountain}<br>
            📞 ${contact}<br>
            ☎️ ${phone}
        `)

        .openPopup();
    }

</script>

</x-app-layout>