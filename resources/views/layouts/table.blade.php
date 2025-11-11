@extends('layouts.welcome')

@section('judul')
    @yield('judul')
@endsection

@section('main-content')

<div class="w-full max-w-7xl mx-auto">
    <div class="bg-white rounded-3xl shadow-2xl p-6 md:p-8">
        <div class="mb-6">

            @if (session('sukses'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4 flex items-center">
                    <i class="fas fa-check-circle mr-2"></i>
                    <span>{{ session('sukses') }}</span>
                </div>
            @endif
            @if (session('gagal'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4 flex items-center">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    <span>{{ session('gagal') }}</span>
                </div>
            @endif

            @yield('tombol-tombolan')

        </div>
        <div class="overflow-x-auto">

                @yield('table-bos')

        </div>
    </div>
</div>

@endsection
