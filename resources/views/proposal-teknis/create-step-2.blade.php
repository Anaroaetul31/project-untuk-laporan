@extends('layouts.app')

@section('title', 'Rincian Material Proposal')

@section('content')
<div class="flex flex-col gap-8 w-full max-w-full px-6 mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Rincian Material Proposal</h1>
            <p class="text-sm text-gray-500 mt-1">Lengkapi List Data Barang untuk proposal ini.</p>
        </div>
        <form action="{{ route('proposal-teknis.destroy', $proposal->id) }}" method="POST" id="form-cancel">
            @csrf
            @method('DELETE')
            <input type="hidden" name="redirect_to" id="redirect_to_input" value="create">
            <div class="flex items-center gap-3">
                <button type="button" onclick="cancelProposal('kembali')" class="px-4 py-2 bg-gray-100 border border-gray-200 text-gray-700 hover:bg-gray-200 rounded-lg text-sm font-semibold transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                    Kembali
                </button>
                <button type="button" onclick="cancelProposal('batal')" class="px-4 py-2 bg-red-50 border border-red-200 text-red-600 hover:bg-red-100 rounded-lg text-sm font-semibold transition-colors">
                    Batal
                </button>
            </div>
        </form>
    </div>

    @if($errors->any())
        <div class="p-4 bg-red-50 text-red-700 border border-red-200 rounded-lg mb-6">
            <ul class="list-disc pl-5 text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-gray-50 border border-gray-200 rounded-xl p-6 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-y-6 gap-x-8">
            <div>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wide mb-1">SURVEY ID</p>
                <p class="font-bold text-gray-900 text-base">{{ $proposal->pelangganCorporate->kode_pelanggan_corporate ?? '-' }}</p>
            </div>
            <div>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wide mb-1">NAMA PELANGGAN</p>
                <p class="font-bold text-gray-900 text-base">{{ $proposal->pelangganCorporate->nama_corporate ?? '-' }}</p>
            </div>
            <div>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wide mb-1">EST. INSTALLASI</p>
                <p class="font-bold text-gray-900 text-base">{{ $proposal->estimasi_installasi ?? 0 }} Hari</p>
            </div>
            <div>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wide mb-1">TANGGAL DIBUAT</p>
                @php
                    $bulanIndo = [
                        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
                        5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
                        9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
                    ];
                    $tanggal = \Carbon\Carbon::parse($proposal->tanggal_dibuat);
                    $tanggalIndo = $tanggal->format('d') . ' ' . $bulanIndo[(int)$tanggal->format('m')] . ' ' . $tanggal->format('Y');
                @endphp
                <p class="font-bold text-gray-900 text-base">{{ $tanggalIndo }}</p>
            </div>
            <div>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wide mb-1">MASA BERLAKU</p>
                <p class="font-bold text-gray-900 text-base">{{ $proposal->masa_berlaku }} Hari</p>
            </div>
        </div>
    </div>

    <div class="bg-white p-8 rounded-lg border border-gray-200 shadow-sm">
        <form action="{{ route('proposal-teknis.storeStep2', $proposal->id) }}" method="POST">
            @csrf
            
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-gray-900">
                    Rincian Layanan (Services)
                </h3>
                <button type="button" id="btn-add-service" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 border border-gray-200 text-gray-700 rounded-lg text-sm font-semibold transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                    Tambah Service
                </button>
            </div>

            <div class="border border-gray-200 rounded-lg overflow-x-auto mb-8">
                <table class="w-full text-left text-sm" id="service-table">
                    <thead class="bg-gray-50 text-gray-600 font-bold uppercase text-[11px] tracking-wide border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-4 min-w-[200px]">NAMA SERVICE</th>
                            <th class="px-6 py-4 min-w-[200px]">VENDOR</th>
                            <th class="px-6 py-4 w-48">HARGA (RP)</th>
                            <th class="px-6 py-4 w-32">PPN</th>
                            <th class="px-6 py-4 w-40">SATUAN</th>
                            <th class="px-6 py-4 w-40">PEMBAYARAN</th>
                            <th class="px-6 py-4 w-20 text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody id="service-list" class="divide-y divide-gray-200 text-gray-800">
                        @forelse($surveyServices as $index => $srv)
                            <tr class="service-row bg-white hover:bg-gray-50 transition-colors">
                                <td class="p-3">
                                    <input type="hidden" name="services[{{ $index }}][corporate_service_id]" value="{{ $srv->corporate_service_id }}">
                                    <input type="text" name="services[{{ $index }}][nama_service]" value="{{ $srv->nama_service }}" class="w-full bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-1 focus:ring-gray-400 block p-2.5" placeholder="Nama Service" required>
                                </td>
                                <td class="p-3">
                                    <select name="services[{{ $index }}][vendor]" class="w-full bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-1 focus:ring-gray-400 block p-2.5">
                                        <option value="">Pilih Vendor...</option>
                                        @foreach($vendors as $vendor)
                                            <option value="{{ $vendor->nama_vendor }}" {{ ($srv->vendor ?? '') == $vendor->nama_vendor ? 'selected' : '' }}>
                                                {{ $vendor->nama_vendor }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="p-3">
                                    <input type="number" name="services[{{ $index }}][harga]" value="{{ $srv->harga ?? 0 }}" min="0" class="w-full bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-1 focus:ring-gray-400 block p-2.5">
                                </td>
                                <td class="p-3">
                                    <select name="services[{{ $index }}][ppn]" class="w-full bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-1 focus:ring-gray-400 block p-2.5">
                                        <option value="11" {{ ($srv->ppn ?? 0) > 0 ? 'selected' : '' }}>Ya</option>
                                        <option value="0" {{ ($srv->ppn ?? 0) == 0 ? 'selected' : '' }}>Tidak</option>
                                    </select>
                                </td>
                                <td class="p-3">
                                    <input type="text" name="services[{{ $index }}][satuan]" value="{{ $srv->unit ?? 'Bulan' }}" class="w-full bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-1 focus:ring-gray-400 block p-2.5" placeholder="Bulan">
                                </td>
                                <td class="p-3">
                                    <select name="services[{{ $index }}][pembayaran]" class="w-full bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-1 focus:ring-gray-400 block p-2.5">
                                        <option value="O" {{ ($srv->pembayaran ?? 'C') == 'O' ? 'selected' : '' }}>One Time</option>
                                        <option value="C" {{ ($srv->pembayaran ?? 'C') == 'C' ? 'selected' : '' }}>Continue</option>
                                    </select>
                                </td>
                                <td class="p-3 text-center">
                                    <button type="button" class="btn-remove-service text-red-500 hover:bg-red-50 p-2 rounded-lg transition-colors tooltip" data-tip="Hapus Baris">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr class="service-row bg-white hover:bg-gray-50 transition-colors">
                                <td class="p-3">
                                    <input type="hidden" name="services[0][corporate_service_id]" value="">
                                    <input type="text" name="services[0][nama_service]" class="w-full bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-1 focus:ring-gray-400 block p-2.5" placeholder="Nama Service" required>
                                </td>
                                <td class="p-3">
                                    <select name="services[0][vendor]" class="w-full bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-1 focus:ring-gray-400 block p-2.5">
                                        <option value="">Pilih Vendor...</option>
                                        @foreach($vendors as $vendor)
                                            <option value="{{ $vendor->nama_vendor }}">
                                                {{ $vendor->nama_vendor }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="p-3">
                                    <input type="number" name="services[0][harga]" value="0" min="0" class="w-full bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-1 focus:ring-gray-400 block p-2.5">
                                </td>
                                <td class="p-3">
                                    <select name="services[0][ppn]" class="w-full bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-1 focus:ring-gray-400 block p-2.5">
                                        <option value="11">Ya</option>
                                        <option value="0" selected>Tidak</option>
                                    </select>
                                </td>
                                <td class="p-3">
                                    <input type="text" name="services[0][satuan]" value="Bulan" class="w-full bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-1 focus:ring-gray-400 block p-2.5" placeholder="Bulan">
                                </td>
                                <td class="p-3">
                                    <select name="services[0][pembayaran]" class="w-full bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-1 focus:ring-gray-400 block p-2.5">
                                        <option value="O">One Time</option>
                                        <option value="C" selected>Continue</option>
                                    </select>
                                </td>
                                <td class="p-3 text-center">
                                    <button type="button" class="btn-remove-service text-red-500 hover:bg-red-50 p-2 rounded-lg transition-colors tooltip" data-tip="Hapus Baris">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                    </button>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Tombol Aksi -->
            <div class="flex items-center justify-end mt-8 pt-4 border-t border-gray-200">
                <button type="submit" class="px-6 py-2.5 bg-[#e91e63] hover:bg-[#c2185b] text-white rounded-lg font-bold shadow-sm transition-colors flex items-center gap-2">
                    Selesai & Simpan Proposal
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    let rowIdx = {{ count($surveyServices) > 0 ? count($surveyServices) : 1 }};
    const vendors = @json($vendors);

    let vendorOptions = '<option value="">Pilih Vendor...</option>';
    vendors.forEach(v => {
        vendorOptions += `<option value="${v.nama_vendor}">${v.nama_vendor}</option>`;
    });

    // Tambah Baris Service
    $('#btn-add-service').click(function() {
        let newRow = `
            <tr class="service-row bg-white hover:bg-gray-50 transition-colors">
                <td class="p-3">
                    <input type="hidden" name="services[${rowIdx}][corporate_service_id]" value="">
                    <input type="text" name="services[${rowIdx}][nama_service]" class="w-full bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-1 focus:ring-gray-400 block p-2.5" placeholder="Nama Service" required>
                </td>
                <td class="p-3">
                    <select name="services[${rowIdx}][vendor]" class="w-full bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-1 focus:ring-gray-400 block p-2.5">
                        ${vendorOptions}
                    </select>
                </td>
                <td class="p-3">
                    <input type="number" name="services[${rowIdx}][harga]" value="0" min="0" class="w-full bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-1 focus:ring-gray-400 block p-2.5">
                </td>
                <td class="p-3">
                    <select name="services[${rowIdx}][ppn]" class="w-full bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-1 focus:ring-gray-400 block p-2.5">
                        <option value="11">Ya</option>
                        <option value="0" selected>Tidak</option>
                    </select>
                </td>
                <td class="p-3">
                    <input type="text" name="services[${rowIdx}][satuan]" value="Bulan" class="w-full bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-1 focus:ring-gray-400 block p-2.5" placeholder="Bulan">
                </td>
                <td class="p-3">
                    <select name="services[${rowIdx}][pembayaran]" class="w-full bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-1 focus:ring-gray-400 block p-2.5">
                        <option value="O">One Time</option>
                        <option value="C" selected>Continue</option>
                    </select>
                </td>
                <td class="p-3 text-center">
                    <button type="button" class="btn-remove-service text-red-500 hover:bg-red-50 p-2 rounded-lg transition-colors tooltip" data-tip="Hapus Baris">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                    </button>
                </td>
            </tr>
        `;
        $('#service-list').append(newRow);
        rowIdx++;
    });

    // Hapus Baris Service
    $(document).on('click', '.btn-remove-service', function() {
        if($('.service-row').length > 1) {
            $(this).closest('tr').remove();
        } else {
            Swal.fire({
                icon: 'warning',
                title: 'Tidak Bisa Dihapus',
                text: 'Minimal harus ada 1 baris layanan!',
                confirmButtonColor: '#00BFA6'
            });
        }
    });
});

function cancelProposal(actionType) {
    let title = '';
    let text = '';
    let confirmText = '';
    
    if (actionType === 'kembali') {
        title = 'Kembali ke Formulir Awal?';
        text = 'Data material yang diinput akan dibuang dan Anda akan mengulang pengisian formulir awal.';
        confirmText = 'Ya, Kembali!';
        $('#redirect_to_input').val('create');
    } else {
        title = 'Batalkan Penyusunan Proposal?';
        text = 'Seluruh data proposal ini akan dihapus secara permanen dan Anda akan dialihkan ke Halaman Utama.';
        confirmText = 'Ya, Batalkan!';
        $('#redirect_to_input').val('index');
    }

    Swal.fire({
        title: title,
        text: text,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: confirmText,
        cancelButtonText: 'Tutup',
    }).then((result) => {
        if (result.isConfirmed) {
            $('#form-cancel').submit();
        }
    });
}
</script>
@endpush
