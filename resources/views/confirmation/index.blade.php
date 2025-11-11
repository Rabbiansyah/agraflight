@extends('layouts.table')


@section('judul')
    Confirmation
@endsection

@section('tombol-tombolan')
    <div class="flex items-center justify-between">
        <h4 class="text-2xl font-bold text-gray-800 flex items-center">
            <i class="fas fa-check-circle text-teal-600 mr-2"></i>
            Konfirmasi Pembayaran
        </h4>
    </div>
@endsection

@section('table-bos')
    <table class="min-w-full divide-y divide-gray-200" id="tablesigma">
        <thead class="bg-gradient-to-r from-teal-600 to-cyan-600">
            <tr>
                <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-white uppercase tracking-wider">#</th>
                <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-white uppercase tracking-wider">Maskapai</th>
                <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-white uppercase tracking-wider">Keberangkatan</th>
                <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-white uppercase tracking-wider">Nama Pemesan</th>
                <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-white uppercase tracking-wider">Seat</th>
                <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-white uppercase tracking-wider">Class</th>
                <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-white uppercase tracking-wider">Destination</th>
                <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-white uppercase tracking-wider">Total</th>
                <th class="px-6 py-3 text-center text-xs font-medium text-white uppercase tracking-wider">Confirmation</th>
                <th class="px-6 py-3 text-center text-xs font-medium text-white uppercase tracking-wider">Action</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            <?php $page = $trx->firstItem(); ?>

            @if ($trx->isEmpty())
                <tr>
                    <td colspan="10" class="px-6 py-8 text-center text-gray-500">
                        <i class="fas fa-inbox text-4xl mb-2"></i>
                        <p>Data Konfirmasi Kosong</p>
                    </td>
                </tr>
            @endif

            @foreach ($trx as $i)
                <tr class="hover:bg-teal-50 transition">
                    <td class="px-6 py-4 text-center text-sm text-gray-900">{{ $page }}</td>
                    <td class="px-6 py-4 text-center text-sm font-medium text-gray-900">{{ $i->invoice }}</td>
                    <td class="px-6 py-4 text-center text-sm text-gray-700">{{ $i->keberangkatan }}</td>
                    <td class="px-6 py-4 text-center text-sm text-gray-700">{{ $i->nama_user }}</td>
                    <td class="px-6 py-4 text-center text-sm text-gray-700">{{ $i->seat }}</td>
                    <td class="px-6 py-4 text-center text-sm text-gray-700">{{ $i->class }}</td>
                    <td class="px-6 py-4 text-center text-sm text-gray-700">{{ $i->listBandara->lokasi }} - {{ $i->tujuan_akhir }}</td>
                    <td class="px-6 py-4 text-center text-sm font-semibold text-teal-600">Rp {{ number_format($i->total, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-center">
                        <span class="px-3 py-1 bg-amber-100 text-amber-800 rounded-full text-sm font-medium">
                            {{ $i->conf }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <button onclick="del({{ $i->id }})" 
                                class="px-4 py-2 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-lg font-semibold hover:from-green-600 hover:to-emerald-700 transition shadow">
                            <i class="fas fa-check mr-1"></i>Confirm
                        </button>
                    </td>
                </tr>
                <?php $page++; ?>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $trx->links() }}
    </div>

@endsection


<script>
    function del($id)
    {
        Swal.fire({
        title: "Yakin Ingin Konfirmasi Pembayaran ??",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Ya, Lanjutkan!"
        }).then((result) => {
        if (result.isConfirmed) {
            window.location.href="{{ url('confirmation/done') }}/" + $id
            Swal.fire({
            title: "Berhasil!",
            text: "Berhasil Mengkonfirmasi",
            icon: "success"
            });
        }
        });
    }
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
