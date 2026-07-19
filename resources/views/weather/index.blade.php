<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            🌦 Weather Monitoring
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                @foreach($weatherData as $item)

                    <div class="bg-white shadow rounded-lg p-6">

                        <h3 class="text-lg font-bold mb-4">
                            🏔 {{ $item['trail'] }}
                        </h3>

                        <p>
                            🌡 Temperature:
                            {{ $item['weather']['main']['temp'] ?? '-' }} °C
                        </p>

                        <p>
                            💧 Humidity:
                            {{ $item['weather']['main']['humidity'] ?? '-' }} %
                        </p>

                        <p>
                            🌬 Wind:
                            {{ $item['weather']['wind']['speed'] ?? '-' }} m/s
                        </p>

                        <p>
                            ☁ Weather:
                            {{ $item['weather']['weather'][0]['description'] ?? '-' }}
                        </p>

                    </div>

                @endforeach

            </div>

        </div>
    </div>

</x-app-layout>