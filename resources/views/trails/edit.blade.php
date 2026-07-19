<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            ✏️ Edit Trail
        </h2>
    </x-slot>

    <div class="py-6">

        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-lg p-8">

                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                        <ul class="list-disc ml-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('trails.update', $trail) }}" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <!-- Trail Name -->
                        <div>
                            <label class="block font-medium mb-2">
                                Trail Name
                            </label>

                            <input type="text"
                                   name="name"
                                   value="{{ old('name', $trail->name) }}"
                                   class="w-full border rounded-lg p-3">
                        </div>

                        <!-- District -->
                        <div>
                            <label class="block font-medium mb-2">
                                District
                            </label>

                            <input type="text"
                                   name="district"
                                   value="{{ old('district', $trail->district) }}"
                                   class="w-full border rounded-lg p-3">
                        </div>

                        <!-- Difficulty -->
                        <div>
                            <label class="block font-medium mb-2">
                                Difficulty
                            </label>

                            <select name="difficulty"
                                    class="w-full border rounded-lg p-3">

                                <option value="">Select Difficulty</option>

                                <option value="Easy"
                                    {{ old('difficulty', $trail->difficulty) == 'Easy' ? 'selected' : '' }}>
                                    Easy
                                </option>

                                <option value="Moderate"
                                    {{ old('difficulty', $trail->difficulty) == 'Moderate' ? 'selected' : '' }}>
                                    Moderate
                                </option>

                                <option value="Extreme"
                                    {{ old('difficulty', $trail->difficulty) == 'Extreme' ? 'selected' : '' }}>
                                    Extreme
                                </option>

                            </select>

                        </div>

                        <!-- Length -->
                        <div>
                            <label class="block font-medium mb-2">
                                Length (KM)
                            </label>

                            <input type="number"
                                   step="0.01"
                                   name="length_km"
                                   value="{{ old('length_km', $trail->length_km) }}"
                                   class="w-full border rounded-lg p-3">
                        </div>

                        <!-- Elevation -->
                        <div>
                            <label class="block font-medium mb-2">
                                Elevation Gain (m)
                            </label>

                            <input type="number"
                                   name="elevation_gain"
                                   value="{{ old('elevation_gain', $trail->elevation_gain) }}"
                                   class="w-full border rounded-lg p-3">
                        </div>

                        <!-- Risk Factors -->
                        <div>
                            <label class="block font-medium mb-2">
                                Risk Factors
                            </label>

                            <input type="text"
                                   name="risk_factors"
                                   value="{{ old('risk_factors', $trail->risk_factors) }}"
                                   class="w-full border rounded-lg p-3">
                        </div>

                        <!-- Latitude -->
                        <div>
                            <label class="block font-medium mb-2">
                                Latitude
                            </label>

                            <input type="number"
                                   step="0.0000001"
                                   name="latitude"
                                   value="{{ old('latitude', $trail->latitude) }}"
                                   class="w-full border rounded-lg p-3">
                        </div>

                        <!-- Longitude -->
                        <div>
                            <label class="block font-medium mb-2">
                                Longitude
                            </label>

                            <input type="number"
                                   step="0.0000001"
                                   name="longitude"
                                   value="{{ old('longitude', $trail->longitude) }}"
                                   class="w-full border rounded-lg p-3">
                        </div>

                    </div>

                    <div class="mt-8 flex gap-4">

                        <button type="submit"
                                class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-3 rounded-lg">

                            💾 Update Trail

                        </button>

                        <a href="{{ route('trails.index') }}"
                           class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg">

                            Cancel

                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>