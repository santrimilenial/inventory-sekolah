<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - Admin Inventory</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-blue-800 text-white">
            <div class="p-4">
                <h1 class="text-2xl font-bold">Admin Panel</h1>
                <p class="text-blue-200 text-sm">{{ auth()->user()->name }}</p>
            </div>
            
            <nav class="mt-6">
                <a href="{{ route('admin.dashboard') }}" class="block py-2.5 px-4 hover:bg-blue-700 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-700' : '' }}">
                    <i class="fas fa-chart-line mr-2"></i> Dashboard
                </a>
                <a href="{{ route('admin.barang.index') }}" class="block py-2.5 px-4 hover:bg-blue-700 {{ request()->routeIs('admin.barang.*') ? 'bg-blue-700' : '' }}">
                    <i class="fas fa-box mr-2"></i> Data Barang
                </a>
                <a href="{{ route('admin.staf.index') }}" class="block py-2.5 px-4 hover:bg-blue-700 {{ request()->routeIs('admin.staf.*') ? 'bg-blue-700' : '' }}">
                    <i class="fas fa-users mr-2"></i> Data Staf
                </a>
                <a href="{{ route('admin.riwayat.index') }}" class="block py-2.5 px-4 hover:bg-blue-700 {{ request()->routeIs('admin.riwayat.*') ? 'bg-blue-700' : '' }}">
                    <i class="fas fa-history mr-2"></i> Riwayat Scan
                </a>
                
                <form method="POST" action="{{ route('logout') }}" class="mt-6">
                    @csrf
                    <button type="submit" class="w-full text-left py-2.5 px-4 hover:bg-red-700">
                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                    </button>
                </form>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-8">
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>