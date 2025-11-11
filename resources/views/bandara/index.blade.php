@extends('layouts.table')

@section('judul')
    Bandara
@endsection

@section('tombol-tombolan')
    <div class="flex items-center justify-between">
        <h4 class="text-2xl font-bold text-gray-800 flex items-center">
            <i class="fas fa-building text-teal-600 mr-2"></i>
            Daftar Bandara
        </h4>
        <a href="{{ route('bandara.create') }}" 
           class="px-6 py-3 bg-gradient-to-r from-teal-600 to-cyan-600 text-white rounded-lg font-semibold hover:from-teal-700 hover:to-cyan-700 transition shadow-lg">
            <i class="fas fa-plus mr-2"></i>Tambah Bandara
        </a>
    </div>
@endsection

@section('table-bos')
<table class="min-w-full divide-y divide-gray-200" id="tablesigma">
    <thead class="bg-gradient-to-r from-teal-600 to-cyan-600">
        <tr>
            <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-white uppercase tracking-wider">#</th>
            <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-white uppercase tracking-wider">Nama Bandara</th>
            <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-white uppercase tracking-wider">Lokasi</th>
            <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-white uppercase tracking-wider">Contact</th>
            <th class="px-6 py-3 text-center text-xs font-medium text-white uppercase tracking-wider">Action</th>
        </tr>
    </thead>
    <tbody class="bg-white divide-y divide-gray-200">
        <?php $page = $bandara->firstItem(); ?>

        @if ($bandara->isEmpty())
            <tr>
                <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                    <i class="fas fa-inbox text-4xl mb-2"></i>
                    <p>Data Bandara Kosong</p>
                </td>
            </tr>
        @endif

        @foreach ($bandara as $i)
            <tr class="hover:bg-teal-50 transition">
                <td class="px-6 py-4 text-center text-sm text-gray-900">{{ $page }}</td>
                <td class="px-6 py-4 text-center text-sm font-medium text-gray-900">{{ $i->nama }}</td>
                <td class="px-6 py-4 text-center text-sm text-gray-700">{{ $i->lokasi }}</td>
                <td class="px-6 py-4 text-center text-sm text-gray-700">{{ $i->contact }}</td>
                <td class="px-6 py-4 text-center">
                    <div class="flex gap-2 justify-center">
                        <a href="{{ route('bandara.edit', $i->id) }}" 
                           class="px-3 py-2 bg-amber-500 text-white rounded-lg hover:bg-amber-600 transition">
                            <i class='bx bx-edit-alt'></i>
                        </a>
                        <button onclick="del({{ $i->id }})" 
                                class="px-3 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition">
                            <i class='bx bx-trash'></i>
                        </button>
                    </div>
                </td>
            </tr>
            <?php $page++; ?>
        @endforeach
    </tbody>
</table>
<div class="mt-4">
    {{ $bandara->links() }}
</div>
@endsection


<script>
    function del($id)
    {
        Swal.fire({
        title: "Yakin menghapus bandara ?",
        text: "Bandara tidak akan bisa kembali",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, delete it!"
        }).then((result) => {
        if (result.isConfirmed) {
            window.location.href="{{ url('bandara/del') }}/" + $id
            Swal.fire({
            title: "Deleted!",
            text: "Your file has been deleted.",
            icon: "success"
            });
        }
        });
    }
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
