<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Halcon Admin')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-indigo-50 to-blue-50 min-h-screen">
    <!-- Sidebar -->
    <div class="fixed left-0 top-0 h-full w-64 bg-white shadow-2xl z-40 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out" id="sidebar">
        <div class="p-6">
            <div class="flex items-center mb-8">
                <div class="w-12 h-12 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center mr-4 shadow-lg">
                    <i class="fas fa-hawk text-white text-2xl"></i>
                </div>
                <h1 class="text-2xl font-bold bg-gradient-to-r from-gray-800 to-gray-600 bg-clip-text text-transparent">Halcón Admin</h1>
            </div>
            
            <nav class="space-y-2">
                <a href="{{ route('admin.clientes.index') }}" class="flex items-center p-3 rounded-xl hover:bg-indigo-50 hover:text-indigo-600 transition-all duration-200 {{ request()->routeIs('admin.clientes.*') ? 'bg-indigo-100 text-indigo-700 border-r-4 border-indigo-500' : '' }}">
                    <i class="fas fa-users w-6 mr-3"></i>
                    <span>Clientes</span>
                </a>
                <a href="{{ route('admin.pedidos.index') }}" class="flex items-center p-3 rounded-xl hover:bg-indigo-50 hover:text-indigo-600 transition-all duration-200 {{ request()->routeIs('admin.pedidos.*') ? 'bg-indigo-100 text-indigo-700 border-r-4 border-indigo-500' : '' }}">
                    <i class="fas fa-shopping-cart w-6 mr-3"></i>
                    <span>Pedidos</span>
                </a>
            </nav>
        </div>
    </div>

    <!-- Overlay para mobile -->
    <div class="lg:hidden fixed inset-0 bg-black bg-opacity-50 z-30 hidden" id="overlay"></div>

    <!-- Contenido principal -->
    <div class="lg:ml-64">
        <!-- Header -->
        <header class="bg-white shadow-lg border-b-2 border-indigo-100">
            <div class="px-6 py-4 flex items-center justify-between">
                <div class="flex items-center">
                    <button id="toggleSidebar" class="lg:hidden p-2 rounded-lg hover:bg-gray-100 mr-4">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <h2 class="text-3xl font-bold text-gray-800">@yield('page-title')</h2>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-gray-500">Bienvenido, {{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="flex items-center px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-xl shadow-lg transition-all duration-200">
                            <i class="fas fa-sign-out-alt mr-2"></i>
                            Salir
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <!-- Contenido -->
        <main class="p-8">
            @if(session('success'))
                <div class="mb-8 p-6 bg-green-100 border-2 border-green-300 rounded-2xl shadow-xl">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-2xl text-green-600 mr-4"></i>
                        <span class="text-lg font-semibold text-green-800">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        document.getElementById('toggleSidebar').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('-translate-x-full');
            document.getElementById('overlay').classList.toggle('hidden');
        });

        document.getElementById('overlay').addEventListener('click', function() {
            document.getElementById('sidebar').classList.add('-translate-x-full');
            this.classList.add('hidden');
        });
    </script>
</body>
</html>
