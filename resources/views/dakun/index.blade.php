@extends('layouts.table')

@section('judul')
    Daftar Akun
@endsection

@if (Auth::user()->role == 'admin')
    @section('tombol-tombolan')
        <div class="flex items-center justify-between">
            <h4 class="text-2xl font-bold text-gray-800 flex items-center">
                <i class="fas fa-users text-teal-600 mr-2"></i>
                Daftar Akun
            </h4>
            <a href="{{ route('dakun.create') }}" 
               class="px-6 py-3 bg-gradient-to-r from-teal-600 to-cyan-600 text-white rounded-lg font-semibold hover:from-teal-700 hover:to-cyan-700 transition shadow-lg">
                <i class="fas fa-plus mr-2"></i>Tambah Akun
            </a>
        </div>
    @endsection
@endif

@section('table-bos')
    <table class="min-w-full divide-y divide-gray-200" id="tablesigma">
        <thead class="bg-gradient-to-r from-teal-600 to-cyan-600">
            <tr>
                <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-white uppercase tracking-wider">#</th>
                <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-white uppercase tracking-wider">Nama User</th>
                <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-white uppercase tracking-wider">Email</th>
                <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-white uppercase tracking-wider">Role</th>
                @if ( Auth::user()->role == 'admin' )
                    <th class="px-6 py-3 text-center text-xs font-medium text-white uppercase tracking-wider">Action</th>
                @endif
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            <?php $page = $user->firstItem(); ?>

            @if ($user->isEmpty())
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                        <i class="fas fa-inbox text-4xl mb-2"></i>
                        <p>Data Akun Kosong</p>
                    </td>
                </tr>
            @endif

            @foreach ($user as $i)
                <tr class="hover:bg-teal-50 transition">
                    <td class="px-6 py-4 text-center text-sm text-gray-900">{{ $page }}</td>
                    <td class="px-6 py-4 text-center text-sm font-medium text-gray-900">{{ $i->name }}</td>
                    <td class="px-6 py-4 text-center text-sm text-gray-700">{{ $i->email }}</td>
                    <td class="px-6 py-4 text-center">
                        <span class="px-3 py-1 bg-teal-100 text-teal-800 rounded-full text-sm font-medium">
                            {{ $i->role }}
                        </span>
                    </td>

                    @if ( Auth::user()->role != 'maskapai' )
                        <td class="px-6 py-4 text-center">
                            <div class="flex gap-2 justify-center">
                                <a href="{{ route('dakun.edit', $i->id) }}" 
                                   class="px-3 py-2 bg-amber-500 text-white rounded-lg hover:bg-amber-600 transition">
                                    <i class='bx bx-edit-alt'></i>
                                </a>

                                @if ($i->id != Auth::user()->id )
                                    <button onclick="del({{ $i->id }})" 
                                            class="px-3 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition">
                                        <i class='bx bx-trash'></i>
                                    </button>
                                @endif

                                <a href="{{ route('dakun.ganti', $i->id) }}" 
                                   class="px-3 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
                                    <i class="fas fa-key mr-1"></i>Ganti Pw
                                </a>
                            </div>
                        </td>
                    @endif
                </tr>
                <?php $page++; ?>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $user->links() }}
    </div>

@endsection

<script>
    function del($id)
    {
        Swal.fire({
        title: "Yakin Ingin Hapus Akun ??",
        text: "Akun yang di hapus tak bisa di kembalikan",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Ya, Hapus Saja!"
        }).then((result) => {
        if (result.isConfirmed) {
            window.location.href="{{ url('dakun/del') }}/" + $id
            Swal.fire({
            title: "Deleted!",
            text: "Your account has been deleted.",
            icon: "success"
            });
        }
        });
    }
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
