<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>HIKERHELP</title>

        <!-- Tailwind CSS CDN -->
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="bg-stone-100 flex items-center justify-center min-h-screen text-stone-800 antialiased">
        
        <div class="max-w-md w-full p-10 bg-white shadow-lg rounded-2xl border border-stone-200 text-center mx-4">
            
            <!-- Mountain Icon -->
            <div class="flex justify-center mb-6">
                <svg class="w-16 h-16 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14 5l7 7m0 0l-7 7m7-7H3m10-7L3 12l10 7"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 17l6-6 4 4 8-8"></path>
                </svg>
            </div>

            <!-- Title & Subtitle -->
            <h1 class="text-4xl font-extrabold text-stone-900 mb-2 tracking-tight">HIKERHELP</h1>
            <p class="text-emerald-700 font-medium mb-8 text-sm">Real-Time Mountain Weather Alert & SOS Mapping System</p>

            <!-- Buttons -->
            @if (Route::has('login'))
                <div class="flex flex-col gap-3 mt-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-4 py-3 bg-emerald-600 text-white text-sm font-semibold rounded-xl hover:bg-emerald-700 transition-colors shadow-sm">
                            Masuk ke Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-3 bg-emerald-600 text-white text-sm font-semibold rounded-xl hover:bg-emerald-700 transition-colors shadow-sm">
                            Log Masuk
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-4 py-3 bg-stone-50 text-stone-700 text-sm font-semibold rounded-xl border border-stone-200 hover:bg-stone-100 transition-colors">
                                Daftar Akaun
                            </a>
                        @endif
                    @endauth
                </div>
            @endif
            
            <!-- Footer -->
            <div class="mt-10 text-xs text-stone-400 font-medium">
                Laravel v{{ app()->version() }}
            </div>
            
        </div>

    </body>
</html>