@extends('layouts.welcome')

@section('judul')
    Bandara
@endsection

@section('main-content')

<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-3xl shadow-2xl p-8 md:p-10">

        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-teal-100 rounded-full mb-4">
                <i class="fas fa-building text-teal-600 text-2xl"></i>
            </div>
            <h2 class="text-3xl font-bold text-gray-800">Edit Bandara</h2>
            <p class="text-gray-500 mt-2">Perbarui data bandara</p>
        </div>

        <form action="{{ route('bandara.update') }}" method="post" enctype="multipart/form-data" class="space-y-6">
            @method("PUT")
            @csrf

            <input type="text" value="{{ $bandara->id }}" name="id" hidden>

            <div>
                <label for="nama" class="block text-sm font-medium text-gray-700 mb-2">Nama Bandara</label>
                <div class="relative">
                    <i class="fas fa-building absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input type="text" placeholder="Nama Bandara" name="nama" 
                           class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none transition @error('nama') border-red-500 @enderror" 
                           value="{{ $bandara->nama }}" required autofocus>
                </div>
                @error('nama')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="lokasi" class="block text-sm font-medium text-gray-700 mb-2">Lokasi Bandara</label>
                <div class="relative">
                    <i class="fas fa-map-marker-alt absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input type="text" placeholder="Lokasi Bandara" name="lokasi" 
                           class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none transition @error('lokasi') border-red-500 @enderror" 
                           value="{{ $bandara->lokasi }}" required>
                </div>
                @error('lokasi')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="contact" class="block text-sm font-medium text-gray-700 mb-2">Contact</label>
                <div class="relative">
                    <i class="fas fa-phone absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input type="text" placeholder="Contact" name="contact" 
                           class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none transition @error('contact') border-red-500 @enderror" 
                           value="{{ $bandara->contact }}" required>
                </div>
                @error('contact')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-3 justify-center pt-4">
                <a href="{{ route('bandara.index') }}" 
                   class="px-6 py-3 bg-gray-500 text-white rounded-lg font-semibold hover:bg-gray-600 transition shadow-lg">
                    <i class="fas fa-arrow-left mr-2"></i>Back
                </a>
                <button type="submit" 
                        class="px-6 py-3 bg-gradient-to-r from-teal-600 to-cyan-600 text-white rounded-lg font-semibold hover:from-teal-700 hover:to-cyan-700 transition shadow-lg">
                    <i class="fas fa-save mr-2"></i>Submit
                </button>
            </div>
        </form>

    </div>
</div>

@endsection
