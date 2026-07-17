@extends('layouts.app')

@section('title', 'Tambah Item Barang Proposal')

@section('content')
<div class="flex flex-col gap-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('proposal.create') }}" class="text-primary-400 hover:text-primary-600 dark:hover:text-white transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-primary-900 dark:text-white tracking-tight">Item Barang Proposal</h1>
            <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">Langkah 2: Tambahkan barang, harga, dan simpan. WO: {{ $proposal->workOrderSurvei->nomor_wo ?? '-' }}</p>
        </div>
    </div>

    <form id="barangForm" class="space-y-6">
        @csrf

        <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-primary-900 dark:text-white">Daftar Barang</h3>
                <button type="button" onclick="addBarangRow()" class="px-3 py-1.5 bg-accent hover:bg-opacity-90 text-white rounded-lg text-sm font-semibold transition-colors flex items-center gap-1 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                    Tambah
                </button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left" id="barangTable">
                    <thead>
                        <tr class="text-xs font-bold text-primary-400 dark:text-primary-500 uppercase tracking-wider border-b border-primary-100 dark:border-primary-800">
                            <th class="py-3 px-4 w-16">No</th>
                            <th class="py-3 px-4">Nama Barang</th>
                            <th class="py-3 px-4 w-32 text-center">Jumlah</th>
                            <th class="py-3 px-4 w-40 text-right">Harga</th>
                            <th class="py-3 px-4 w-40 text-right">Subtotal</th>
                            <th class="py-3 px-4 w-10"></th>
                        </tr>
                    </thead>
                    <tbody class="text-[14px] text-primary-700 dark:text-primary-300" id="barangBody">
                        @if($proposal->itemCosts->count() > 0)
                            @foreach($proposal->itemCosts as $index => $item)
                                <tr class="barang-row border-b border-primary-50 dark:border-primary-800">
                                    <td class="py-3 px-4 font-semibold">{{ $index + 1 }}</td>
                                    <td class="py-3 px-4">
                                        <select name="barang_id[]" class="w-full px-3 py-2 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-[13px] text-primary-900 dark:text-white focus:outline-none focus:border-accent barang-select">
                                            <option value="">-- Pilih Barang --</option>
                                            @foreach($barangs as $b)
                                                <option value="{{ $b->id }}" {{ $b->id == $item->barang_id ? 'selected' : '' }}>{{ $b->nama_barang }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="py-3 px-4">
                                        <input type="number" name="jumlah[]" value="{{ $item->jumlah }}" min="0" class="w-full px-3 py-2 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-[13px] text-center text-primary-900 dark:text-white focus:outline-none focus:border-accent barang-jumlah">
                                    </td>
                                    <td class="py-3 px-4">
                                        <input type="number" name="harga[]" value="{{ $item->harga }}" min="0" step="0.01" class="w-full px-3 py-2 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-[13px] text-right text-primary-900 dark:text-white focus:outline-none focus:border-accent barang-harga">
                                    </td>
                                    <td class="py-3 px-4 text-right font-semibold">
                                        <span class="barang-subtotal">{{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                    </td>
                                    <td class="py-3 px-4">
                                        <button type="button" onclick="removeBarangRow(this)" class="text-red-500 hover:text-red-700 transition-colors cursor-pointer">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            @if($proposal->workOrderSurvei->barangs->count() > 0)
                                @foreach($proposal->workOrderSurvei->barangs as $barangItem)
                                    <tr class="barang-row border-b border-primary-50 dark:border-primary-800">
                                        <td class="py-3 px-4 font-semibold">1</td>
                                        <td class="py-3 px-4">
                                            <select name="barang_id[]" class="w-full px-3 py-2 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-[13px] text-primary-900 dark:text-white focus:outline-none focus:border-accent barang-select">
                                                <option value="">-- Pilih Barang --</option>
                                                @foreach($barangs as $b)
                                                    <option value="{{ $b->id }}" {{ $b->id == $barangItem->barang_id ? 'selected' : '' }}>{{ $b->nama_barang }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td class="py-3 px-4">
                                            <input type="number" name="jumlah[]" value="{{ $barangItem->jumlah }}" min="0" class="w-full px-3 py-2 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-[13px] text-center text-primary-900 dark:text-white focus:outline-none focus:border-accent barang-jumlah">
                                        </td>
                                        <td class="py-3 px-4">
                                            <input type="number" name="harga[]" value="0" min="0" step="0.01" class="w-full px-3 py-2 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-[13px] text-right text-primary-900 dark:text-white focus:outline-none focus:border-accent barang-harga">
                                        </td>
                                        <td class="py-3 px-4 text-right font-semibold">
                                            <span class="barang-subtotal">0</span>
                                        </td>
                                        <td class="py-3 px-4">
                                            <button type="button" onclick="removeBarangRow(this)" class="text-red-500 hover:text-red-700 transition-colors cursor-pointer">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr class="barang-row border-b border-primary-50 dark:border-primary-800">
                                    <td class="py-3 px-4 font-semibold">1</td>
                                    <td class="py-3 px-4">
                                        <select name="barang_id[]" class="w-full px-3 py-2 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-[13px] text-primary-900 dark:text-white focus:outline-none focus:border-accent barang-select">
                                            <option value="">-- Pilih Barang --</option>
                                            @foreach($barangs as $b)
                                                <option value="{{ $b->id }}">{{ $b->nama_barang }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="py-3 px-4">
                                        <input type="number" name="jumlah[]" value="0" min="0" class="w-full px-3 py-2 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-[13px] text-center text-primary-900 dark:text-white focus:outline-none focus:border-accent barang-jumlah">
                                    </td>
                                    <td class="py-3 px-4">
                                        <input type="number" name="harga[]" value="0" min="0" step="0.01" class="w-full px-3 py-2 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-[13px] text-right text-primary-900 dark:text-white focus:outline-none focus:border-accent barang-harga">
                                    </td>
                                    <td class="py-3 px-4 text-right font-semibold">
                                        <span class="barang-subtotal">0</span>
                                    </td>
                                    <td class="py-3 px-4">
                                        <button type="button" onclick="removeBarangRow(this)" class="text-red-500 hover:text-red-700 transition-colors cursor-pointer">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </td>
                                </tr>
                            @endif
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('proposal.create') }}" class="px-6 py-2.5 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors">Kembali</a>
            <button type="button" onclick="submitBarang()" id="btnSubmitBarang" class="px-6 py-2.5 text-[14px] font-bold text-white bg-accent hover:bg-opacity-90 rounded-lg shadow-md transition-colors cursor-pointer">Simpan</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const barangs = @json($barangs);

    $(document).ready(function() {
        initSubtotalCalc();
    });

    function initSubtotalCalc() {
        $(document).off('input', '.barang-jumlah, .barang-harga');
        $(document).on('input', '.barang-jumlah, .barang-harga', function() {
            const row = $(this).closest('.barang-row');
            calcSubtotal(row);
        });
    }

    function calcSubtotal(row) {
        const jumlah = parseFloat(row.find('.barang-jumlah').val()) || 0;
        const harga = parseFloat(row.find('.barang-harga').val()) || 0;
        const subtotal = jumlah * harga;
        row.find('.barang-subtotal').text(subtotal.toLocaleString('id-ID'));
    }

    function addBarangRow() {
        const tbody = document.getElementById('barangBody');
        const rowCount = tbody.querySelectorAll('.barang-row').length + 1;

        let optionsHtml = '<option value="">-- Pilih Barang --</option>';
        barangs.forEach(function(b) {
            optionsHtml += `<option value="${b.id}">${b.nama_barang}</option>`;
        });

        const row = document.createElement('tr');
        row.className = 'barang-row border-b border-primary-50 dark:border-primary-800';
        row.innerHTML = `
            <td class="py-3 px-4 font-semibold">${rowCount}</td>
            <td class="py-3 px-4">
                <select name="barang_id[]" class="w-full px-3 py-2 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-[13px] text-primary-900 dark:text-white focus:outline-none focus:border-accent barang-select">${optionsHtml}</select>
            </td>
            <td class="py-3 px-4">
                <input type="number" name="jumlah[]" value="0" min="0" class="w-full px-3 py-2 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-[13px] text-center text-primary-900 dark:text-white focus:outline-none focus:border-accent barang-jumlah">
            </td>
            <td class="py-3 px-4">
                <input type="number" name="harga[]" value="0" min="0" step="0.01" class="w-full px-3 py-2 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-[13px] text-right text-primary-900 dark:text-white focus:outline-none focus:border-accent barang-harga">
            </td>
            <td class="py-3 px-4 text-right font-semibold">
                <span class="barang-subtotal">0</span>
            </td>
            <td class="py-3 px-4">
                <button type="button" onclick="removeBarangRow(this)" class="text-red-500 hover:text-red-700 transition-colors cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                </button>
            </td>
        `;
        tbody.appendChild(row);
        renumberRows();
    }

    function removeBarangRow(btn) {
        const rows = document.querySelectorAll('.barang-row');
        if (rows.length > 1) {
            btn.closest('.barang-row').remove();
            renumberRows();
        }
    }

    function renumberRows() {
        const rows = document.querySelectorAll('.barang-row');
        rows.forEach(function(row, index) {
            row.querySelector('td:first-child').textContent = index + 1;
        });
    }

    function submitBarang() {
        const form = document.getElementById('barangForm');
        
        // Frontend validation
        const rows = form.querySelectorAll('.barang-row');
        let valid = true;
        let selectedCount = 0;
        
        rows.forEach(row => {
            const barangSelect = row.querySelector('.barang-select');
            const jumlahInput = row.querySelector('.barang-jumlah');
            
            const barangVal = barangSelect.value;
            const jumlahVal = jumlahInput ? jumlahInput.value.trim() : '';
            
            if (barangVal) {
                selectedCount++;
                if (!jumlahVal || parseInt(jumlahVal) <= 0) {
                    valid = false;
                    Swal.fire({
                        icon: 'warning',
                        title: 'Peringatan',
                        text: 'Jumlah barang harus lebih besar dari 0!',
                        confirmButtonColor: '#f59e0b',
                        confirmButtonText: 'OK'
                    });
                }
            } else {
                valid = false;
                Swal.fire({
                    icon: 'warning',
                    title: 'Peringatan',
                    text: 'Harap pilih barang terlebih dahulu!',
                    confirmButtonColor: '#f59e0b',
                    confirmButtonText: 'OK'
                });
            }
        });
        
        if (!valid) {
            return;
        }
        
        if (selectedCount === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Peringatan',
                text: 'Harap pilih minimal satu barang!',
                confirmButtonColor: '#f59e0b',
                confirmButtonText: 'OK'
            });
            return;
        }

        const btnSubmit = document.getElementById('btnSubmitBarang');
        const formData = new FormData(form);

        btnSubmit.disabled = true;
        btnSubmit.textContent = 'Menyimpan...';

        $.ajax({
            url: "{{ route('proposal.store_barang', $proposal->id) }}",
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.message,
                        confirmButtonColor: '#10b981',
                        confirmButtonText: 'OK',
                        timer: 3000,
                        timerProgressBar: true
                    }).then(() => {
                        if (response.redirect) {
                            window.location.href = response.redirect;
                        } else {
                            window.location.href = "{{ route('proposal.show', $proposal->id) }}";
                        }
                    });
                }
            },
            error: function(xhr) {
                let message = 'Terjadi kesalahan saat menyimpan data';
                if (xhr.responseJSON?.errors) {
                    const errors = xhr.responseJSON.errors;
                    message = Object.values(errors).map(err => err.join('<br>')).join('<br>');
                } else if (xhr.responseJSON?.message) {
                    message = xhr.responseJSON.message;
                }
                Swal.fire({ 
                    icon: 'error', 
                    title: 'Validasi Gagal', 
                    html: message, 
                    confirmButtonColor: '#ef4444', 
                    confirmButtonText: 'OK' 
                });
            },
            complete: function() {
                btnSubmit.disabled = false;
                btnSubmit.textContent = 'Simpan';
            }
        });
    }
</script>
@endpush
