<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Panel')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f1f5f9;
            font-family: 'Poppins', sans-serif;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #fff;
            box-shadow: 2px 0 8px rgba(0, 0, 0, 0.05);
            position: fixed;
            top: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: all 0.3s ease;
        }
    </style>
</head>

<body class="flex">
    <!-- Sidebar -->
    <div class="sidebar flex flex-col">
        <div class="text-center py-4 border-b">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="mx-auto mb-2"
                style="max-height: 80px;">
        </div>

        <div class="flex-1 overflow-y-auto">
            <p class="text-gray-500 uppercase text-xs font-semibold px-3 mt-4 mb-2">Menu Utama</p>
            <ul class="px-2 space-y-1">
                <li>
                    <a href="{{ route('admin.dashboard') }}"
                        class="flex items-center py-2 px-3 rounded hover:bg-blue-50 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-100 text-blue-600' : 'text-gray-700' }}">
                        <i class="bi bi-house-door me-2"></i> Dasbor
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.kategori.index') }}"
                        class="flex items-center py-2 px-3 rounded hover:bg-blue-50 {{ request()->routeIs('admin.kategori.*') ? 'bg-blue-100 text-blue-600' : 'text-gray-700' }}">
                        <i class="bi bi-diagram-3 me-2"></i> Kategori
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.template.index') }}"
                        class="flex items-center py-2 px-3 rounded hover:bg-blue-50 {{ request()->routeIs('admin.template.*') ? 'bg-blue-100 text-blue-600' : 'text-gray-700' }}">
                        <i class="bi bi-layout-text-window me-2"></i> Template
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.pelanggan.index') }}"
                        class="flex items-center py-2 px-3 rounded hover:bg-blue-50 {{ request()->routeIs('admin.pelanggan.*') ? 'bg-blue-100 text-blue-600' : 'text-gray-700' }}">
                        <i class="bi bi-people me-2"></i> Pelanggan
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.reviews.index') }}"
                        class="flex items-center py-2 px-3 rounded hover:bg-blue-50 {{ request()->routeIs('admin.reviews.*') ? 'bg-blue-100 text-blue-600' : 'text-gray-700' }}">
                        <i class="bi bi-people me-2"></i> Ulasan
                    </a>
                </li>


            </ul>

            <p class="text-gray-500 uppercase text-xs font-semibold px-3 mt-4 mb-2">Akun</p>
            <ul class="px-2 space-y-1">
                <li>
                    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                        class="flex items-center py-2 px-3 text-red-600 font-semibold hover:bg-red-50 rounded">
                        <i class="bi bi-box-arrow-right me-2"></i> Keluar
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                        @csrf
                    </form>
                </li>
            </ul>
        </div>
    </div>

    <!-- Konten Utama -->
    <div class="flex-1 ml-[250px] p-6">
        @yield('content')
    </div>
</body>

</html>
