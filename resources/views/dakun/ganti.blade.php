@extends('layouts.welcome')

@section('judul')
    Ganti Password
@endsection

@section('main-content')

<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-3xl shadow-2xl p-8 md:p-10">

        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-teal-100 rounded-full mb-4">
                <i class="fas fa-key text-teal-600 text-2xl"></i>
            </div>
            <h2 class="text-3xl font-bold text-gray-800">Ganti Password</h2>
            <p class="text-gray-500 mt-2">Perbarui password akun pengguna</p>
        </div>

        @if (session('gagal'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6 flex items-center">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <span>{{ session('gagal') }}</span>
            </div>
        @endif

        <form action="{{ route('dakun.change') }}" method="post" class="space-y-6">
            @method("POST")
            @csrf

            <input type="text" name="id" hidden value="{{ $user->id }}">

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Sebelumnya</label>
                <div class="relative">
                    <i class="fas fa-envelope absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input type="email" name="email" 
                           class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none transition @error('email') border-red-500 @enderror" 
                           value="{{ old('emailnew') }}" placeholder="Masukkan email untuk verifikasi" required>
                </div>
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="pw" class="block text-sm font-medium text-gray-700 mb-2">Password Baru</label>
                <div class="relative">
                    <i class="fas fa-lock absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input type="password" name="pw" 
                           class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none transition @error('pw') border-red-500 @enderror" 
                           placeholder="Enter new password" required>
                </div>
                @error('pw')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="cpw" class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password Baru</label>
                <div class="relative">
                    <i class="fas fa-lock absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input type="password" name="cpw" 
                           class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none transition @error('cpw') border-red-500 @enderror" 
                           placeholder="Confirm new password" required>
                </div>
                @error('cpw')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-3 justify-center pt-4">
                <a href="{{ route('dakun.index') }}" 
                   class="px-6 py-3 bg-gray-500 text-white rounded-lg font-semibold hover:bg-gray-600 transition shadow-lg">
                    <i class="fas fa-arrow-left mr-2"></i>Back
                </a>
                <button type="submit" 
                        class="px-6 py-3 bg-gradient-to-r from-teal-600 to-cyan-600 text-white rounded-lg font-semibold hover:from-teal-700 hover:to-cyan-700 transition shadow-lg">
                    <i class="fas fa-save mr-2"></i>Ganti Password
                </button>
            </div>
        </form>

    </div>
</div>

@endsection
