<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>StockSense</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 font-sans antialiased">

    <div class="min-h-screen md:flex">

        <!-- Sidebar -->
        <aside class="w-full md:w-64 bg-[#132B49] text-white p-5 flex flex-col">

            <div class="text-2xl font-bold mb-10">
                Stock<span class="text-blue-400">Sense</span>
            </div>

            @php
                $links = [
                    'Dashboard' => 'dashboard',
                    'Products' => 'products.index',
                    'Stock In / Out' => 'stock-transactions.index',
                ];

                if (auth()->user()->role === 'admin') {
                    $links['Low Stock Alerts'] = 'alerts.index';
                    $links['Reports & Prediction'] = 'reports.index';
                }
            @endphp

            <nav class="space-y-2 flex-1">
                @foreach ($links as $label => $routeName)

                    @if (Route::has($routeName))
                        <a href="{{ route($routeName) }}"
                           class="block rounded-lg px-4 py-3
                           {{ request()->routeIs($routeName)
                               ? 'bg-blue-600'
                               : 'hover:bg-slate-700' }}">
                            {{ $label }}
                        </a>
                    @else
                        <span class="block rounded-lg px-4 py-3 opacity-50"
                              aria-disabled="true">
                            {{ $label }}
                        </span>
                    @endif

                @endforeach
            </nav>

            <form method="POST" action="{{ route('logout') }}" class="mt-8">
                @csrf

                <button type="submit"
                        class="w-full text-left px-4 py-3 rounded-lg hover:bg-slate-700">
                    Log out
                </button>
            </form>

        </aside>

        <!-- Main Section -->
        <div class="flex-1 min-w-0">

            <header class="bg-white border-b px-6 py-4 flex justify-between items-center gap-4">

                <div>
                    @isset($header)
                        {{ $header }}
                    @endisset
                </div>

                <div class="text-right">
                    <p class="font-semibold text-slate-800">
                        {{ auth()->user()->name }}
                    </p>

                    <p class="text-sm text-slate-500">
                        {{ ucfirst(auth()->user()->role) }}
                    </p>

                    <a href="{{ route('profile.edit') }}"
                       class="text-sm text-blue-600">
                        Profile
                    </a>
                </div>

            </header>

            <main class="p-6">
                {{ $slot }}
            </main>

        </div>

    </div>

</body>
</html>