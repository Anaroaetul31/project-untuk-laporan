@extends('layouts.app')

@section('title', isset($proposal) ? 'Edit Proposal' : 'Tambah Proposal Teknisi')

@section('content')
<div class="flex flex-col gap-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('proposal.index') }}" class="text-primary-400 hover:text-primary-600 dark:hover:text-white transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-primary-900 dark:text-white tracking-tight">{{ isset($proposal) ? 'Edit Proposal' : 'Tambah Proposal Teknisi' }}</h1>
            <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">Langkah 1: Pilih survey dan data service.</p>
        </div>
    </div>

    <form id="proposalForm" method="POST" class="space-y-6">
        @csrf

        <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
            <h3 class="text-lg font-bold text-primary-900 dark:text-white mb-4">Informasi Proposal</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="wo_survei_id" class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Survey WO <span class="text-red-500">*</span></label>
                    <select name="wo_survei_id" id="wo_survei_id" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]" required>
                        <option value="">-- Pilih Survey WO --</option>
                        @foreach($surveis as $survey)
                            <option value="{{ $survey->id }}" {{ (isset($proposal) && $proposal->wo_survei_id == $survey->id) ? 'selected' : '' }}>
                                {{ $survey->nomor_wo }} - {{ $survey->pelanggan->nama_corporate ?? '-' }}
                            </option>
                        @endforeach
                    </select>
                    <p id="error_wo_survei_id" class="mt-1 text-[12px] text-red-500 hidden"></p>
                </div>
                <div class="flex flex-col justify-end">
                    <div class="space-y-1">
                        <div class="flex justify-between">
                            <span class="text-sm text-primary-500 dark:text-primary-400">Nama Pelanggan</span>
                            <span id="pelanggan_nama" class="text-sm font-semibold text-primary-900 dark:text-white">-</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-primary-500 dark:text-primary-400">Email</span>
                            <span id="pelanggan_email" class="text-sm font-semibold text-primary-900 dark:text-white">-</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
            <h3 class="text-lg font-bold text-primary-900 dark:text-white mb-4">Data Service</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left" id="serviceTable">
                    <thead>
                        <tr class="text-xs font-bold text-primary-400 dark:text-primary-500 uppercase tracking-wider border-b border-primary-100 dark:border-primary-800">
                            <th class="py-3 px-4">No</th>
                            <th class="py-3 px-4">Deskripsi</th>
                            <th class="py-3 px-4">Vendor</th>
                            <th class="py-3 px-4 text-right">Harga</th>
                            <th class="py-3 px-4">Unit</th>
                            <th class="py-3 px-4 text-center">PPN</th>
                            <th class="py-3 px-4 text-right">Total</th>
                            <th class="py-3 px-4 w-10"></th>
                        </tr>
                    </thead>
                    <tbody class="text-[14px] text-primary-700 dark:text-primary-300">
                        <tr id="emptyServiceRow">
                            <td colspan="8" class="py-8 px-4 text-center text-primary-400">Pilih survey WO terlebih dahulu</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
            <h3 class="text-lg font-bold text-primary-900 dark:text-white mb-4">Detail Proposal</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="tanggal_dibuat" class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Tanggal Dibuat <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_dibuat" id="tanggal_dibuat" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]" value="{{ isset($proposal) ? $proposal->tanggal_dibuat->format('Y-m-d') : date('Y-m-d') }}" required>
                    <p id="error_tanggal_dibuat" class="mt-1 text-[12px] text-red-500 hidden"></p>
                </div>
                <div>
                    <label for="masa_berlaku" class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Masa Berlaku <span class="text-red-500">*</span></label>
                    <input type="date" name="masa_berlaku" id="masa_berlaku" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]" value="{{ isset($proposal) ? $proposal->masa_berlaku->format('Y-m-d') : '' }}" required>
                    <p id="error_masa_berlaku" class="mt-1 text-[12px] text-red-500 hidden"></p>
                </div>
            </div>
            <div class="mt-4">
                <label for="catatan" class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Catatan</label>
                <textarea name="catatan" id="catatan" rows="3" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]" placeholder="Tulis catatan proposal...">{{ isset($proposal) ? $proposal->catatan : '' }}</textarea>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('proposal.index') }}" class="px-6 py-2.5 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors">Kembali</a>
            <button type="button" onclick="submitProposal()" id="btnSubmit" class="px-6 py-2.5 text-[14px] font-bold text-white bg-accent hover:bg-opacity-90 rounded-lg shadow-md transition-colors cursor-pointer">Simpan & Next</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    let serviceData = [];
    let selectedSurveyId = '{{ isset($proposal) ? $proposal->wo_survei_id : '' }}';

    $(document).ready(function() {
        if (selectedSurveyId) {
            loadSurveyData(selectedSurveyId);
        }

        $('#wo_survei_id').on('change', function() {
            const id = $(this).val();
            if (id) {
                loadSurveyData(id);
            } else {
                $('#pelanggan_nama').text('-');
                $('#pelanggan_email').text('-');
                serviceData = [];
                renderServiceTable();
            }
        });
    });

    function loadSurveyData(id) {
        $.ajax({
            url: `/proposal/get-survey-data/${id}`,
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    $('#pelanggan_nama').text(response.data.pelanggan_nama);
                    $('#pelanggan_email').text(response.data.pelanggan_email);
                    serviceData = response.data.services;
                    renderServiceTable();
                }
            },
            error: function() {
                Swal.fire({ icon: 'error', title: 'Oops...', text: 'Gagal memuat data survey', confirmButtonColor: '#ef4444', confirmButtonText: 'OK' });
            }
        });
    }

    function renderServiceTable() {
        const tbody = $('#serviceTable tbody');
        tbody.empty();

        if (serviceData.length === 0) {
            tbody.append('<tr id="emptyServiceRow"><td colspan="8" class="py-8 px-4 text-center text-primary-400">Tidak ada data service</td></tr>');
            return;
        }

        serviceData.forEach(function(service, index) {
            const ppnBadge = service.ppn
                ? '<span class="px-2 py-1 bg-green-100 text-green-700 rounded-lg text-xs font-medium">Ya</span>'
                : '<span class="px-2 py-1 bg-gray-100 text-gray-700 rounded-lg text-xs font-medium">Tidak</span>';

            const row = `
                <tr class="border-b border-primary-50 dark:border-primary-800 service-row">
                    <td class="py-3 px-4 font-semibold">${index + 1}</td>
                    <td class="py-3 px-4">
                        <input type="hidden" name="service_pelanggan_id[]" value="${service.id}">
                        ${service.deskripsi}
                    </td>
                    <td class="py-3 px-4">${service.vendor}</td>
                    <td class="py-3 px-4 text-right">
                        <input type="number" name="service_harga[]" value="${service.harga}" min="0" step="0.01" class="w-28 px-2 py-1 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-[13px] text-right text-primary-900 dark:text-white focus:outline-none focus:border-accent service-harga" data-index="${index}">
                    </td>
                    <td class="py-3 px-4">${service.unit}</td>
                    <td class="py-3 px-4 text-center">${ppnBadge}</td>
                    <td class="py-3 px-4 text-right font-semibold">
                        <input type="number" name="service_total[]" value="${service.total_harga}" min="0" step="0.01" class="w-28 px-2 py-1 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-[13px] text-right text-primary-900 dark:text-white focus:outline-none focus:border-accent font-semibold service-total" data-index="${index}">
                    </td>
                    <td class="py-3 px-4"></td>
                </tr>
            `;
            tbody.append(row);
        });
    }

    function submitProposal() {
        const btnSubmit = document.getElementById('btnSubmit');
        const formData = $('#proposalForm').serialize();

        ['error_wo_survei_id', 'error_tanggal_dibuat', 'error_masa_berlaku'].forEach(function(id) {
            const el = document.getElementById(id);
            if (el) el.classList.add('hidden');
        });

        btnSubmit.disabled = true;
        btnSubmit.textContent = 'Menyimpan...';

        $.ajax({
            url: "{{ isset($proposal) ? route('proposal.update', $proposal->id) : route('proposal.store') }}",
            type: "{{ isset($proposal) ? 'PUT' : 'POST' }}",
            data: formData + ({{ isset($proposal) ? 'true' : 'false' }} ? '&_method=PUT' : ''),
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
                            window.location.href = "{{ route('proposal.index') }}";
                        }
                    });
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    Object.keys(errors).forEach(function(key) {
                        const errorEl = document.getElementById('error_' + key);
                        if (errorEl) {
                            errorEl.textContent = errors[key][0];
                            errorEl.classList.remove('hidden');
                        }
                    });
                } else {
                    const message = xhr.responseJSON?.message || 'Terjadi kesalahan saat menyimpan data';
                    Swal.fire({ icon: 'error', title: 'Oops...', text: message, confirmButtonColor: '#ef4444', confirmButtonText: 'OK' });
                }
            },
            complete: function() {
                btnSubmit.disabled = false;
                btnSubmit.textContent = 'Simpan & Next';
            }
        });
    }
</script>
@endpush
