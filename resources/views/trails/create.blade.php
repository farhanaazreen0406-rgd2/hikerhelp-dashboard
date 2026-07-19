<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            ➕ Add New Trail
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

                <form action="{{ route('trails.store') }}" method="POST">

                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div>
                            <label class="block font-medium mb-2">
                                Trail Name
                            </label>

                            <input type="text"
                                   name="name"
                                   class="w-full border rounded-lg p-3"
                                   placeholder="Gunung Ledang">
                        </div>

                        <div>
                            <label class="block font-medium mb-2">
                                District
                            </label>

                            <input type="text"
                                   name="district"
                                   class="w-full border rounded-lg p-3"
                                   placeholder="Tangkak">
                        </div>

                        <div>
                            <label class="block font-medium mb-2">
                                Difficulty
                            </label>

                            <select name="difficulty"
                                    class="w-full border rounded-lg p-3">

                                <option value="">Select Difficulty</option>

                                <option value="Easy">
                                    Easy
                                </option>

                                <option value="Moderate">
                                    Moderate
                                </option>

                                <option value="Extreme">
                                    Extreme
                                </option>

                            </select>

                        </div>

                        <div>
                            <label class="block font-medium mb-2">
                                Length (KM)
                            </label>

                            <input type="number"
                                   step="0.01"
                                   name="length_km"
                                   class="w-full border rounded-lg p-3">
                        </div>

                        <div>
                            <label class="block font-medium mb-2">
                                Elevation Gain (m)
                            </label>

                            <input type="number"
                                   name="elevation_gain"
                                   class="w-full border rounded-lg p-3">
                        </div>

                        <div>
                            <label class="block font-medium mb-2">
                                Risk Factors
                            </label>

                            <input type="text"
                                   name="risk_factors"
                                   class="w-full border rounded-lg p-3"
                                   placeholder="Slippery trail">
                        </div>

                        <div>
                            <label class="block font-medium mb-2">
                                Latitude
                            </label>

                            <input type="number"
                                   step="0.0000001"
                                   name="latitude"
                                   class="w-full border rounded-lg p-3">
                        </div>

                        <div>
                            <label class="block font-medium mb-2">
                                Longitude
                            </label>

                            <input type="number"
                                   step="0.0000001"
                                   name="longitude"
                                   class="w-full border rounded-lg p-3">
                        </div>

                    </div>

                    <div class="mt-8 flex gap-4">

                        <button type="submit"
                                class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg">

                            💾 Save Trail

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