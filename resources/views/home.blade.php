@extends('layouts.welcome')

@section('judul')
    Home
@endsection

@section('main-content')
    <div class="max-w-6xl mx-auto">
        <!-- Welcome Section -->
        <div class="bg-white rounded-3xl shadow-2xl p-8 md:p-12 mb-8">
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-teal-100 rounded-full mb-4">
                    <i class="fas fa-plane text-teal-600 text-3xl"></i>
                </div>
                <h2 class="text-4xl font-bold text-gray-800 mb-3">
                    Selamat Datang Di Agra<span class="text-red-500">Flight</span>
                </h2>
                <p class="text-gray-600 text-lg">Kami Menyediakan Layanan Terbaik Untuk Anda</p>
            </div>

            <!-- Menu Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @if ( Auth::user()->role == 'admin' or Auth::user()->role == 'maskapai' )
                    <!-- Penerbangan Card -->
                    <a href="{{ route('penerbangan.index') }}" 
                       class="group bg-gradient-to-br from-teal-500 to-cyan-600 rounded-2xl p-6 shadow-lg hover:shadow-2xl transition transform hover:-translate-y-1">
                        <div class="flex flex-col items-center text-center text-white">
                            <div class="bg-white bg-opacity-20 rounded-full p-4 mb-4">
                                <i class="fas fa-plane-departure text-4xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold mb-2">Penerbangan</h3>
                            <p class="text-teal-50">Kelola Data Penerbangan</p>
                        </div>
                    </a>

                    <!-- Bandara Card -->
                    <a href="{{ route('bandara.index') }}" 
                       class="group bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl p-6 shadow-lg hover:shadow-2xl transition transform hover:-translate-y-1">
                        <div class="flex flex-col items-center text-center text-white">
                            <div class="bg-white bg-opacity-20 rounded-full p-4 mb-4">
                                <i class="fas fa-building text-4xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold mb-2">Bandara</h3>
                            <p class="text-green-50">Kelola Data Bandara</p>
                        </div>
                    </a>
                @endif

                @if ( Auth::user()->role == 'user')
                    <!-- Transaksi Card -->
                    <a href="{{ route('transaksi.index') }}" 
                       class="group bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl p-6 shadow-lg hover:shadow-2xl transition transform hover:-translate-y-1">
                        <div class="flex flex-col items-center text-center text-white">
                            <div class="bg-white bg-opacity-20 rounded-full p-4 mb-4">
                                <i class="fas fa-shopping-cart text-4xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold mb-2">Transaksi</h3>
                            <p class="text-blue-50">Lihat Transaksi Anda</p>
                        </div>
                    </a>

                    <!-- Checkout Card -->
                    <a href="{{ route('cekot.index') }}" 
                       class="group bg-gradient-to-br from-amber-500 to-orange-600 rounded-2xl p-6 shadow-lg hover:shadow-2xl transition transform hover:-translate-y-1">
                        <div class="flex flex-col items-center text-center text-white">
                            <div class="bg-white bg-opacity-20 rounded-full p-4 mb-4">
                                <i class="fas fa-credit-card text-4xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold mb-2">Checkout</h3>
                            <p class="text-amber-50">Proses Pembayaran</p>
                        </div>
                    </a>
                @endif

                <!-- History Card -->
                <a href="{{ route('history.index') }}" 
                   class="group bg-gradient-to-br from-red-500 to-rose-600 rounded-2xl p-6 shadow-lg hover:shadow-2xl transition transform hover:-translate-y-1">
                    <div class="flex flex-col items-center text-center text-white">
                        <div class="bg-white bg-opacity-20 rounded-full p-4 mb-4">
                            <i class="fas fa-history text-4xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold mb-2">History</h3>
                        <p class="text-red-50">Riwayat Transaksi</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
@endsection
