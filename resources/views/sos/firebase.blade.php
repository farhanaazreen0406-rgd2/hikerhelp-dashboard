<x-app-layout>

    <x-slot name="header">

        <h2 class="font-semibold text-xl text-gray-800 leading-tight">

            🚨 SOS Monitoring

        </h2>

    </x-slot>

    <div class="py-6">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-lg p-6">

                <table class="w-full border">

                    <thead class="bg-red-100">

                        <tr>

                            <th class="border px-4 py-2">Hiker</th>

                            <th class="border px-4 py-2">Mountain</th>

                            <th class="border px-4 py-2">Location</th>

                            <th class="border px-4 py-2">Emergency Contact</th>

                            <th class="border px-4 py-2">Time</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($sosEvents as $sos)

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

                                </td>

                                <td class="border px-4 py-2">

                                    {{ $sos['emergency_contact_name'] }}

                                    <br>

                                    {{ $sos['emergency_contact_phone'] }}

                                </td>

                                <td class="border px-4 py-2">

                                    {{ $sos['created_at'] }}

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5"
                                    class="text-center py-4">

                                    Tiada SOS aktif.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</x-app-layout>