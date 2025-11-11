@extends('layouts.welcome')

@section('judul')
    Penerbangan
@endsection

@section('main-content')

<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-3xl shadow-2xl p-8 md:p-10">

        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-teal-100 rounded-full mb-4">
                <i class="fas fa-plane-departure text-teal-600 text-2xl"></i>
            </div>
            <h2 class="text-3xl font-bold text-gray-800">Edit Penerbangan</h2>
            <p class="text-gray-500 mt-2">Perbarui data penerbangan</p>
        </div>

        <div>
            <form action="{{ route('penerbangan.update') }}" method="post" enctype="multipart/form-data" class="space-y-6">
                @method("PUT")
                @csrf

                <input type="text" name="id" value="{{ $penerbangan->id }}" hidden>

                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700 mb-2">Nama Penerbangan</label>
                    <div class="relative">
                        <i class="fas fa-plane absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="text" placeholder="Nama Penerbangan" name="nama" 
                               class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none transition @error('nama') border-red-500 @enderror" 
                               value="{{ $penerbangan->nama }}" required autofocus>
                    </div>
                    @error('nama')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="bandara" class="block text-sm font-medium text-gray-700 mb-2">Bandara</label>
                        <div class="relative">
                            <i class="fas fa-building absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 z-10"></i>
                            <select name="bandara" 
                                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none transition appearance-none" 
                                    required>
                                @foreach ($bandara as $i)
                                    <option value="{{ $i->id }}" <?php if( $i->id == $penerbangan->id_bandara ) echo 'selected' ?>>{{ $i->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="Takhir" class="block text-sm font-medium text-gray-700 mb-2">Tujuan Akhir</label>
                        <div class="relative">
                            <i class="fas fa-map-marker-alt absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            <input type="text" placeholder="Tujuan Akhir" name="Takhir" 
                                   class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none transition @error('Takhir') border-red-500 @enderror" 
                                   value="{{ $penerbangan->tujuan_akhir }}" required>
                        </div>
                        @error('Takhir')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="seat" class="block text-sm font-medium text-gray-700 mb-2">Jumlah Seat</label>
                        <div class="relative">
                            <i class="fas fa-chair absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            <input type="number" name="seat" placeholder="Jumlah Seat" 
                                   class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none transition @error('seat') border-red-500 @enderror" 
                                   value="{{ $penerbangan->seat }}" required>
                        </div>
                        @error('seat')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="harga" class="block text-sm font-medium text-gray-700 mb-2">Harga</label>
                        <div class="relative">
                            <i class="fas fa-money-bill-wave absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            <input type="number" placeholder="Harga" name="harga" 
                                   class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none transition @error('harga') border-red-500 @enderror" 
                                   value="{{ $penerbangan->harga }}" required>
                        </div>
                        @error('harga')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="berangkat" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Keberangkatan</label>
                    <div class="relative">
                        <i class="fas fa-calendar absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="date" name="berangkat" 
                               class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none transition @error('berangkat') border-red-500 @enderror" 
                               value="{{ $penerbangan->berangkat }}" required>
                    </div>
                    @error('berangkat')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="foto" class="block text-sm font-medium text-gray-700 mb-2">Foto Penerbangan (Opsional)</label>
                    <div class="relative">
                        <input type="file" id="imageInput" onchange="previewImage(event)" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none transition @error('foto') border-red-500 @enderror" 
                               name="foto" accept="image/*">
                    </div>
                    @error('foto')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- preview --}}
                <div class="flex justify-center p-4 bg-gray-50 rounded-lg">
                    @if ($penerbangan->foto)
                        <img src="{{ asset('storage/' . $penerbangan->foto ) }}" id="preview" alt="Image Preview" class="w-32 h-32 object-cover rounded-lg shadow">
                    @else
                        <img src="" id="preview" alt="Image Preview" class="w-32 h-32 object-cover rounded-lg shadow hidden">
                    @endif
                </div>
                {{-- end preview --}}

                <div class="flex gap-3 justify-center pt-4">
                    <a href="{{ route('penerbangan.index') }}" 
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
</div>

@endsection

<script>
    function previewImage(event) {
    var input = event.target;
    var reader = new FileReader();
    reader.onload = function () {
        var img = document.getElementById("preview");
        img.src = reader.result;
        img.classList.remove("hidden");
    };
    reader.readAsDataURL(input.files[0]);
    }

</script>
