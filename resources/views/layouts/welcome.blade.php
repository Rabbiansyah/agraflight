<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    @yield('linkcss')
    <title>@yield('judul') - AgraFlight</title>
</head>
<body class="bg-gradient-to-br from-cyan-50 via-teal-50 to-blue-100 min-h-screen">

    <!-- Navigation Header -->
    <header class="bg-white shadow-lg sticky top-0 z-50">
        <nav class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <!-- Logo -->
                <div class="flex items-center space-x-2">
                    <div class="bg-teal-100 rounded-full p-2">
                        <i class="fas fa-plane text-teal-600 text-xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-800">
                        Agra<span class="text-red-500">Flight</span>
                    </h2>
                </div>

                <!-- Navigation Menu -->
                <div class="flex items-center space-x-1">
                    @if (Auth::check())
                        <a href="{{ route('home.index') }}" 
                           class="px-4 py-2 rounded-lg font-medium transition {{ Request::is('home*') ? 'bg-teal-600 text-white' : 'text-gray-700 hover:bg-teal-50' }}">
                            <i class="fas fa-home mr-1"></i> Home
                        </a>

                        @if ( Auth::user()->role == 'admin' or Auth::user()->role == 'maskapai' )
                            <a href="{{ route('penerbangan.index') }}" 
                               class="px-4 py-2 rounded-lg font-medium transition {{ Request::is('penerbangan*') ? 'bg-teal-600 text-white' : 'text-gray-700 hover:bg-teal-50' }}">
                                <i class="fas fa-plane-departure mr-1"></i> Penerbangan
                            </a>
                            <a href="{{ route('bandara.index') }}" 
                               class="px-4 py-2 rounded-lg font-medium transition {{ Request::is('bandara*') ? 'bg-teal-600 text-white' : 'text-gray-700 hover:bg-teal-50' }}">
                                <i class="fas fa-building mr-1"></i> Bandara
                            </a>
                            <a href="{{ route('dakun.index') }}" 
                               class="px-4 py-2 rounded-lg font-medium transition {{ Request::is('dakun*') ? 'bg-teal-600 text-white' : 'text-gray-700 hover:bg-teal-50' }}">
                                <i class="fas fa-users mr-1"></i> Daftar Akun
                            </a>
                        @endif

                        @if (Auth::user()->role == 'admin')
                            <a href="{{ route('conf.index') }}" 
                               class="px-4 py-2 rounded-lg font-medium transition {{ Request::is('confirmation*') ? 'bg-teal-600 text-white' : 'text-gray-700 hover:bg-teal-50' }}">
                                <i class="fas fa-check-circle mr-1"></i> Confirmation
                            </a>
                        @endif

                        @if (Auth::user()->role == 'user')
                            <a href="{{ route('transaksi.index') }}" 
                               class="px-4 py-2 rounded-lg font-medium transition {{ Request::is('transaksi*') ? 'bg-teal-600 text-white' : 'text-gray-700 hover:bg-teal-50' }}">
                                <i class="fas fa-shopping-cart mr-1"></i> Transaksi
                            </a>
                            <a href="{{ route('cekot.index') }}" 
                               class="px-4 py-2 rounded-lg font-medium transition {{ Request::is('checkout*') ? 'bg-teal-600 text-white' : 'text-gray-700 hover:bg-teal-50' }}">
                                <i class="fas fa-credit-card mr-1"></i> Checkout
                            </a>
                        @endif

                        <a href="{{ route('history.index') }}" 
                           class="px-4 py-2 rounded-lg font-medium transition {{ Request::is('history*') ? 'bg-teal-600 text-white' : 'text-gray-700 hover:bg-teal-50' }}">
                            <i class="fas fa-history mr-1"></i> History
                        </a>

                        <!-- User Dropdown -->
                        <button onclick="logout()" 
                                class="ml-4 px-4 py-2 bg-gradient-to-r from-teal-600 to-cyan-600 text-white rounded-lg font-semibold hover:from-teal-700 hover:to-cyan-700 transition shadow-lg">
                            <i class="fas fa-user mr-1"></i> {{ Auth::user()->name }}
                        </button>

                    @else
                        <a href="{{ route('regis.index') }}" 
                           class="px-6 py-2 bg-gradient-to-r from-teal-600 to-cyan-600 text-white rounded-lg font-semibold hover:from-teal-700 hover:to-cyan-700 transition shadow-lg">
                            <i class="fas fa-sign-in-alt mr-1"></i> Join
                        </a>
                    @endif
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8">
        @yield('main-content')
    </main>

    <!-- Decorative airplane -->
    <div class="fixed bottom-8 right-8 opacity-10 pointer-events-none">
        <i class="fas fa-plane text-teal-600 text-7xl transform rotate-45"></i>
    </div>

<script>
    function login()
    {
        window.location.href = "{{ route('regis.index') }}";
    }

    function logout()
    {
        Swal.fire({
        title: "Yakin Ingin Logout?",
        text: "",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Ya!"
        }).then((result) => {
        if (result.isConfirmed) {
            window.location.href="{{ route('logout') }}";
        }
        });
    }
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>
