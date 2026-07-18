@extends('layouts.app')

@section('title', 'Manajemen Pegawai')

@section('content')
<link rel="stylesheet" href="https://cdn.datatables.net/2.0.3/css/dataTables.tailwindcss.css">

<style>
    /* Similar styles as marketing/user index */
    .dark .dt-search input, .dark .dt-length select {
        background-color: var(--color-primary-950) !important;
        border-color: var(--color-primary-800) !important;
        color: white !important;
    }
    .dt-search input:focus, .dt-length select:focus {
        border-color: var(--color-accent) !important;
        outline: none !important;
        box-shadow: 0 0 0 1px var(--color-accent) !important;
    }
    div.dt-container .dt-paging .dt-paging-button.current {
        background-color: var(--color-accent) !important;
        color: white !important;
        border-color: var(--color-accent) !important;
        font-weight: bold;
    }
    .dark div.dt-container .dt-info, .dark div.dt-container .dt-length label, .dark div.dt-container .dt-search label {
        color: var(--color-primary-400) !important;
    }

    .dark table.dataTable thead th,
    .dark table.dataTable thead td {
        color: var(--color-primary-300) !important;
    }

    .dark table.dataTable thead th:hover {
        color: white !important;
    }

    div.dt-container > div.grid:first-of-type,
    div.dt-container > div.grid:last-of-type {
        display: flex !important;
        flex-direction: column !important;
        gap: 1rem !important;
        width: 100% !important;
    }

    div.dt-container > div.grid:nth-of-type(2) {
        display: block !important;
        width: 100% !important;
        overflow-x: auto !important;
    }

    div.dt-container > div.grid:first-of-type > div,
    div.dt-container > div.grid:last-of-type > div {
        display: flex !important;
        flex-direction: column !important;
        width: 100% !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 0.75rem !important;
    }

    div.dt-container > div.grid:last-of-type {
        margin-top: 1rem !important;
        padding-top: 1.5rem !important;
        border-top: 1px solid var(--color-primary-100) !important;
    }
    .dark div.dt-container > div.grid:last-of-type {
        border-top-color: var(--color-primary-800) !important;
    }

    .dt-search {
        display: flex !important;
        flex-direction: column !important;
        width: 100% !important;
        align-items: stretch !important;
        gap: 0.75rem !important;
    }
    .dt-search input { width: 100% !important; }
    .dt-search label { display: none !important; }

    @media (min-width: 640px) {
        div.dt-container > div.grid:first-of-type,
        div.dt-container > div.grid:last-of-type {
            flex-direction: row !important;
            justify-content: space-between !important;
        }

        div.dt-container > div.grid:first-of-type > div,
        div.dt-container > div.grid:last-of-type > div {
            width: auto !important;
            flex-direction: row !important;
        }

        div.dt-container > div.grid:last-of-type > div:first-child {
            justify-content: flex-start !important;
            margin-right: auto !important;
            gap: 1.5rem !important;
        }

        div.dt-container > div.grid:last-of-type > div:last-child {
            justify-content: flex-end !important;
            margin-left: auto !important;
        }

        div.dt-container > div.grid:first-of-type > div#customFilterWrapper {
            justify-content: flex-end !important;
            margin-left: auto !important;
        }

        .dt-search {
            flex-direction: row !important;
            align-items: center !important;
            width: auto !important;
        }
        .dt-search input { width: auto !important; }
    }

    .dt-info { padding-top: 0 !important; margin-top: 0 !important; }
</style>

<div class="flex flex-col gap-6">

    <div class="flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-primary-900 dark:text-white tracking-tight">Manajemen Pegawai</h1>
            <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">Kelola data profil, jabatan, dan akses sistem pegawai.</p>
        </div>
        <a href="{{ route('pegawai.create') }}" class="inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-accent hover:bg-accent-600 text-white text-sm font-medium rounded-lg transition-all shadow-sm shadow-accent/20">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
            </svg>
            <span>Tambah Pegawai</span>
        </a>
    </div>

    <div id="customFilterWrapper" class="hidden flex-col sm:flex-row gap-3 w-full sm:w-auto">
        <select id="dtFilterJabatan" class="w-full sm:w-auto px-3 py-2 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[13px] font-medium cursor-pointer transition-colors">
            <option value="">Semua Jabatan</option>
            @foreach($jabatans as $jabatan)
                <option value="{{ $jabatan }}">{{ $jabatan }}</option>
            @endforeach
        </select>
        
        <select id="dtFilterStatus" class="w-full sm:w-auto px-3 py-2 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[13px] font-medium cursor-pointer transition-colors">
            <option value="">Semua Status</option>
            <option value="1">Aktif</option>
            <option value="0">Nonaktif</option>
        </select>
    </div>

    <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm !overflow-visible transition-colors duration-300">
        <div class="overflow-x-auto w-full pb-2">
            <table id="pegawaiTable" class="w-full text-left border-collapse !border-b-0 min-w-[700px]">
                <thead>
                    <tr class="text-xs font-bold text-primary-400 dark:text-primary-500 uppercase tracking-wider">
                        <th class="py-4 px-4 w-16">No</th>
                        <th class="py-4 px-4">Profil</th>
                        <th class="py-4 px-4">Jabatan</th>
                        <th class="py-4 px-4">Kontak</th>
                        <th class="py-4 px-4">Status</th>
                        <th class="py-4 px-4 w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-[14px] text-primary-700 dark:text-primary-300">
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.0.3/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.0.3/js/dataTables.tailwindcss.js"></script>

<script>
    $(document).ready(function() {
        var table = $('#pegawaiTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{ route("pegawai.getData") }}',
                type: 'GET'
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'py-4 px-4  font-bold text-primary-900 dark:text-white' },
                { data: 'profil', name: 'nama', className: 'py-4 px-4  font-bold text-primary-900 dark:text-white' },
                { data: 'jabatan', name: 'jabatan.name', className: 'py-4 px-4  font-bold text-primary-900 dark:text-white' },
                { data: 'kontak', name: 'no_hp', className: 'py-4 px-4  font-bold text-primary-900 dark:text-white' },
                { data: 'status', name: 'is_active', className: 'py-4 px-4  font-bold text-primary-900 dark:text-white' },
                { data: 'aksi', name: 'aksi', orderable: false, searchable: false, className: 'py-4 px-4  font-bold text-primary-900 dark:text-white' }
            ],
            responsive: true,
            language: {
                search: "", 
                searchPlaceholder: "Cari data pegawai...",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                processing: '<div class="flex items-center justify-center gap-2 text-primary-600 dark:text-primary-400"><svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Memuat data...</div>'
            },
            layout: {
                topStart: 'search',
                topEnd: null,
                bottomStart: ['pageLength', 'info'],
                bottomEnd: 'paging'
            },
            createdRow: function(row, data, dataIndex) {
                $(row).addClass('hover:bg-primary-50/30 dark:hover:bg-primary-950/20 transition-colors');
            }
        });

        $('#customFilterWrapper')
            .removeClass('hidden')
            .css('display', 'flex')
            .appendTo('div.dt-container > div.grid:first-of-type');

        $('#dtFilterJabatan').on('change', function() {
            table.column(2).search(this.value).draw();
        });
        
        $('#dtFilterStatus').on('change', function() {
            table.column(4).search(this.value).draw();
        });
    });
</script>
@endsection

@push('modals')
<x-modal id="modalTambahPegawai" title="Tambah Pegawai Baru" maxWidth="1000px">
    <form action="{{ route('pegawai.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8 max-h-[70vh] overflow-y-auto pr-2">
            <!-- Kolom Kiri: Informasi Akun & Dasar -->
            <div class="space-y-6">
                <h3 class="text-lg font-bold border-b border-primary-100 dark:border-primary-800 pb-2 text-primary-800 dark:text-primary-200">Informasi Akun User</h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-primary-900 dark:text-white mb-2">Username <span class="text-red-500">*</span></label>
                        <input type="text" name="username" required value="{{ old('username') }}"
                            class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all">
                        @error('username') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-primary-900 dark:text-white mb-2">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="email" required value="{{ old('email') }}"
                            class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all">
                        @error('email') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-primary-900 dark:text-white mb-2 whitespace-normal">
                        Password <span class="text-red-500">*</span>
                    </label>
                    <input type="password" name="password" required minlength="6"
                        class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all">
                    @error('password') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                </div>

                <h3 class="text-lg font-bold border-b border-primary-100 dark:border-primary-800 pb-2 text-primary-800 dark:text-primary-200 mt-8">Berkas Pegawai</h3>
                
                <div>
                    <label class="block text-sm font-semibold text-primary-900 dark:text-white mb-2">Foto Profil (Opsional)</label>
                    <input type="file" name="foto" accept="image/*"
                        class="w-full max-w-full overflow-hidden text-ellipsis px-4 py-2 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-accent/10 file:text-accent hover:file:bg-accent/20 transition-all">
                    @error('foto') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-primary-900 dark:text-white mb-2">Foto Tanda Tangan (Opsional)</label>
                    <input type="file" name="ttd" accept="image/*"
                        class="w-full max-w-full overflow-hidden text-ellipsis px-4 py-2 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-accent/10 file:text-accent hover:file:bg-accent/20 transition-all">
                    @error('ttd') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Kolom Kanan: Identitas Pegawai -->
            <div class="space-y-6">
                <h3 class="text-lg font-bold border-b border-primary-100 dark:border-primary-800 pb-2 text-primary-800 dark:text-primary-200">Identitas Pegawai</h3>

                <div>
                    <label class="block text-sm font-semibold text-primary-900 dark:text-white mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="nama" required value="{{ old('nama') }}"
                        class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all @error('nama') border-red-500 focus:ring-red-500 @enderror">
                    @error('nama') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-primary-900 dark:text-white mb-2">NIP / Nomor Pegawai</label>
                        <input type="text" name="nip" value="{{ old('nip') }}"
                            class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-primary-900 dark:text-white mb-2">Nomor HP</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp') }}"
                            class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-primary-900 dark:text-white mb-2">Wilayah Pelayanan</label>
                    <input type="text" name="wilayah_pelayanan" value="{{ old('wilayah_pelayanan') }}"
                        class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-primary-900 dark:text-white mb-2">Alamat Lengkap</label>
                    <textarea name="alamat" rows="2"
                        class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all">{{ old('alamat') }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-primary-900 dark:text-white mb-2">Jabatan (Role) <span class="text-red-500">*</span></label>
                    <input list="roleList" name="role_name" id="roleSelect" required value="{{ old('role_name') }}"
                        placeholder="Pilih atau ketik jabatan baru" autocomplete="off"
                        class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all">
                    <datalist id="roleList">
                        @foreach($roles as $role)
                            <option value="{{ $role->name }}"></option>
                        @endforeach
                    </datalist>
                    @error('role_name') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                </div>

                <div id="gradeContainer" class="hidden">
                    <label class="block text-sm font-semibold text-primary-900 dark:text-white mb-2">Grade Marketing <span class="text-red-500">*</span></label>
                    <select name="grade_id" id="gradeSelect"
                        class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all">
                        <option value="">Pilih Grade</option>
                        @foreach($grades as $grade)
                            <option value="{{ $grade->id }}" {{ old('grade_id') == $grade->id ? 'selected' : '' }}>
                                {{ $grade->nama_grade }}
                            </option>
                        @endforeach
                    </select>
                    <p class="mt-1.5 text-xs text-primary-400 whitespace-normal break-words">Pilihan ini wajib diisi jika jabatan adalah Marketing.</p>
                    @error('grade_id') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="mt-8 flex items-center justify-end gap-3 pt-6 border-t border-primary-100 dark:border-primary-800">
            <button type="button" onclick="closeModal('modalTambahPegawai')" class="px-5 py-2.5 text-[13px] font-semibold text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-xl transition-colors cursor-pointer">
                Batal
            </button>
            <button type="submit" class="px-8 py-2.5 bg-accent hover:bg-accent-600 text-white font-medium rounded-xl transition-colors shadow-sm shadow-accent/20 text-[13px]">
                Tambah Pegawai
            </button>
        </div>
    </form>
</x-modal>
@endpush

