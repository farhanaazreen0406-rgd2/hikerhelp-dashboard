<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Trail Management
        </h2>
    </x-slot>

    <div class="py-6">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-lg p-6">

                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="flex justify-between items-center mb-6">

                    <h3 class="text-2xl font-bold">
                        🏔️ Johor Trails
                    </h3>

                    <a href="{{ route('trails.create') }}"
                       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">

                        Add Trail

                    </a>

                </div>

                <div class="overflow-x-auto">

                    <table class="min-w-full border border-gray-300">

                        <thead class="bg-gray-100">

                            <tr>
                                <th class="border px-4 py-3 text-left">Name</th>
                                <th class="border px-4 py-3 text-left">District</th>
                                <th class="border px-4 py-3 text-left">Difficulty</th>
                                <th class="border px-4 py-3 text-left">Length (KM)</th>
                                <th class="border px-4 py-3 text-center">Actions</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse($trails as $trail)

                                <tr class="hover:bg-gray-50">

                                    <td class="border px-4 py-3">
                                        {{ $trail->name }}
                                    </td>

                                    <td class="border px-4 py-3">
                                        {{ $trail->district }}
                                    </td>

                                    <td class="border px-4 py-3">
                                        {{ $trail->difficulty }}
                                    </td>

                                    <td class="border px-4 py-3">
                                        {{ number_format($trail->length_km, 2) }}
                                    </td>

                                    <td class="border px-4 py-3">

                                        <div class="flex justify-center space-x-2">

                                            <a href="{{ route('trails.edit', $trail) }}"
                                               class="bg-yellow-500 hover:bg-yellow-600 text-black px-4 py-2 rounded text-sm">

                                                Edit

                                            </a>

                                            <form action="{{ route('trails.destroy', $trail) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Are you sure you want to delete this trail?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="bg-red-500 hover:bg-red-600 text-black px-4 py-2 rounded text-sm">

                                                    Delete

                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="5"
                                        class="border px-4 py-6 text-center text-gray-500">

                                        No trails found.

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>