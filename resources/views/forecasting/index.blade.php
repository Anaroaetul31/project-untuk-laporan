<link rel="stylesheet" href="https://cdn.datatables.net/2.0.3/css/dataTables.tailwindcss.css">

<style>

.dark .dt-search input,
.dark .dt-length select{
    background-color:var(--color-primary-950)!important;
    border-color:var(--color-primary-800)!important;
    color:white!important;
}

.dt-search input:focus,
.dt-length select:focus{
    border-color:var(--color-accent)!important;
    outline:none!important;
    box-shadow:0 0 0 1px var(--color-accent)!important;
}

div.dt-container .dt-paging .dt-paging-button.current{
    background-color:var(--color-accent)!important;
    color:white!important;
    border-color:var(--color-accent)!important;
    font-weight:bold;
}

.dark div.dt-container .dt-info,
.dark div.dt-container .dt-length label,
.dark div.dt-container .dt-search label{
    color:var(--color-primary-400)!important;
}

.dark table.dataTable thead th,
.dark table.dataTable thead td{
    color:var(--color-primary-300)!important;
}

.dark table.dataTable thead th:hover{
    color:white!important;
}

div.dt-container>div.grid:first-of-type,
div.dt-container>div.grid:last-of-type{
    display:flex!important;
    flex-direction:column!important;
    gap:1rem!important;
    width:100%!important;
}

div.dt-container>div.grid:nth-of-type(2){
    display:block!important;
    width:100%!important;
    overflow-x:auto!important;
}

div.dt-container>div.grid:first-of-type>div,
div.dt-container>div.grid:last-of-type>div{
    display:flex!important;
    flex-direction:column!important;
    width:100%!important;
    align-items:center!important;
    justify-content:center!important;
    gap:.75rem!important;
}

div.dt-container>div.grid:last-of-type{
    margin-top:1rem!important;
    padding-top:1.5rem!important;
    border-top:1px solid var(--color-primary-100)!important;
}

.dark div.dt-container>div.grid:last-of-type{
    border-top-color:var(--color-primary-800)!important;
}

.dt-search{
    display:flex!important;
    flex-direction:column!important;
    width:100%!important;
    align-items:stretch!important;
    gap:.75rem!important;
}

.dt-search input{
    width:100%!important;
}

.dt-search label{
    display:none!important;
}

@media(min-width:640px){

div.dt-container>div.grid:first-of-type,
div.dt-container>div.grid:last-of-type{
    flex-direction:row!important;
    justify-content:space-between!important;
}

div.dt-container>div.grid:first-of-type>div,
div.dt-container>div.grid:last-of-type>div{
    width:auto!important;
    flex-direction:row!important;
}

div.dt-container>div.grid:last-of-type>div:first-child{
    justify-content:flex-start!important;
    margin-right:auto!important;
    gap:1.5rem!important;
}

div.dt-container>div.grid:last-of-type>div:last-child{
    justify-content:flex-end!important;
    margin-left:auto!important;
}

.dt-search{
    flex-direction:row!important;
    align-items:center!important;
    width:auto!important;
}

.dt-search input{
    width:auto!important;
}

}

.dt-info{
    padding-top:0!important;
    margin-top:0!important;
}

div.dt-processing {
    display: none;
}

div.dt-processing.processing {
    display: block;
}

.custom-select {
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;

    width: 100%;
    padding: 10px 42px 10px 14px;

    border: 1px solid #d1d5db;
    border-radius: 8px;
    background-color: #fff;
    color: #374151;
    font-size: 14px;

    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236b7280' stroke-width='2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
    background-size: 16px;

    outline: none;
}

.custom-select:focus {
    border-color: var(--color-accent);
    box-shadow: 0 0 0 1px var(--color-accent);
}

.custom-textarea{
    width:100%;
    padding:12px 14px;
    border:1px solid #d1d5db;
    border-radius:8px;
    background:#fff;
    color:#374151;
    font-size:14px;
    resize:none;
    outline:none;
}

.custom-textarea:focus{
    border-color:var(--color-accent);
    box-shadow:0 0 0 1px var(--color-accent);
}
</style>

<div class="flex flex-col gap-4">

    <div class="flex justify-end">

        <a href="{{ route('forecasting.create', $pelanggan->id) }}"
            class="px-4 py-2.5 bg-primary-900 dark:bg-white text-white dark:text-primary-900 rounded-xl font-semibold shadow-md hover:bg-primary-800 dark:hover:bg-gray-100 transition-all flex items-center gap-2 text-[14px]">
                    
            <svg class="w-4 h-4"
                 fill="none"
                 stroke="currentColor"
                 viewBox="0 0 24 24"
                 stroke-width="2.5">

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M12 4v16m8-8H4"/>

            </svg>

            Buat Forecasting

        </a>

    </div>

    <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">

        <div class="overflow-x-auto">

            <table id="forecastingTable"
                class="w-full max-w-[1200px] mx-auto text-left border-collapse">

                <thead>

                <tr class="border-b border-primary-50 dark:border-primary-800 text-xs font-bold uppercase tracking-wider">

                    <th class="py-4 px-4 w-16">
                        No
                    </th>

                    <th class="py-4 px-4">
                        Kode
                    </th>

                    <th class="py-4 px-4">
                        Tanggal
                    </th>

                    <th class="py-4 px-4 w-[320px]">
                        Service / Layanan
                    </th>

                    <th class="py-4 px-4">
                        Masa Kontrak
                    </th>

                    <th class="py-4 px-4 text-center">
                        Status
                    </th>

                    <th class="py-4 px-4 text-center w-44">
                        Aksi
                    </th>

                </tr>

                </thead>

                <tbody>

                </tbody>

            </table>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.datatables.net/2.0.3/js/dataTables.min.js"></script>

<script src="https://cdn.datatables.net/2.0.3/js/dataTables.tailwindcss.js"></script>

<script>

let table;

$(document).ready(function(){

    table = $('#forecastingTable').DataTable({

        processing: true,

        serverSide: true,

        responsive: false,

        autoWidth: false,

        search: {
            smart: false
        },

        ajax:{

            url:"{{ route('forecasting.getData', $pelanggan->id) }}",

            type:"GET"

        },

        columns: [

            {
                data: 'DT_RowIndex',
                name: 'DT_RowIndex',
                orderable: false,
                searchable: false,
                className: 'text-center'
            },

            {
                data: 'kode_forecasting',
                name: 'kode_forecasting'
            },

            {
                data: 'tanggal',
                name: 'tanggal'
            },

            {
                data: 'layanan',
                name: 'layanan'
            },

            {
                data: 'masa_kontrak',
                name: 'masa_kontrak',
                className: 'text-center'
            },

            {
                data: 'status_badge',
                name: 'status',
                searchable: true,
                orderable: true,
                className: 'text-center'
            },

            {
                data: 'action',
                name: 'action',
                searchable: false,
                orderable: false,
                className: 'text-center'
            }

        ],

        order: [

            [1,'desc']

        ],

        language: {

            search: "",

            searchPlaceholder: "Cari forecasting...",

            lengthMenu: "Tampilkan _MENU_ data",

            info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",

            processing: "Memuat data...",

            zeroRecords: "Data tidak ditemukan",

            emptyTable: "Belum ada forecasting"

        },

        layout: {

            topStart: 'search',

            topEnd: null,

            bottomStart: [

                'pageLength',

                'info'

            ],

            bottomEnd: 'paging'

        },

        drawCallback: function () {

        }

    });

        function reloadTable()
    {
        table.ajax.reload(null, false);
    }

    window.deleteForecasting = function(id)
    {
        Swal.fire({

            title: 'Hapus Forecasting?',

            text: 'Data forecasting yang dihapus tidak dapat dikembalikan.',

            icon: 'warning',

            showCancelButton: true,

            confirmButtonText: 'Ya, Hapus',

            cancelButtonText: 'Batal',

            confirmButtonColor: '#dc2626',

            cancelButtonColor: '#64748b'

        }).then((result) => {

            if (!result.isConfirmed) {
                return;
            }

            $.ajax({

                url: "{{ url('forecasting') }}/" + id,

                type: "DELETE",

                data: {

                    _token: "{{ csrf_token() }}"

                },

                success: function(res){

                    if(res.success){

                        reloadTable();

                        Swal.fire({

                            icon: 'success',

                            title: 'Berhasil',

                            text: res.message,

                            timer: 1800,

                            showConfirmButton: false

                        });

                    }else{

                        Swal.fire({

                            icon:'error',

                            title:'Gagal',

                            text:res.message

                        });

                    }

                },

                error:function(){

                    Swal.fire({

                        icon:'error',

                        title:'Oops...',

                        text:'Terjadi kesalahan pada server.'

                    });

                }

            });

        });

    }

});

// Aksi Finance: setujui forecasting (otomatis buat Proposal Teknis) atau
// kembalikan ke status Dibuat supaya Admin/Marketing bisa mengedit lagi.
window.openStatusModal = function(id)
{
    Swal.fire({
        title: 'Setujui atau Kembalikan?',
        html: `
        <div class="text-left">

            <label style="display:block;margin-bottom:8px;font-weight:600;">
                Pilih Tindakan
            </label>

            <select id="status" class="custom-select">
                <option value="disetujui">Setujui (buat Proposal Teknis otomatis)</option>
                <option value="dibuat">Kembalikan untuk Diedit</option>
            </select>

            <div id="catatanWrapper" style="display:none;margin-top:15px;">

                <label style="display:block;margin-bottom:8px;font-weight:600;">
                    Catatan (opsional)
                </label>

                <textarea
                    id="catatan"
                    rows="4"
                    class="custom-textarea"
                    style="resize:none;padding-top:12px;"
                    placeholder="Alasan dikembalikan..."></textarea>

            </div>

        </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'Lanjut',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#16a34a',

        didOpen: () => {

            $('#status').on('change', function () {
                $('#catatanWrapper').toggle($(this).val() === 'dibuat');
            });

        },

        preConfirm: () => {
            return {
                status: $('#status').val(),
                catatan: $('#catatan').val()?.trim() ?? ''
            };
        }
    }).then((result) => {

        if (!result.isConfirmed) {
            return;
        }

        const label = result.value.status === 'disetujui' ? 'menyetujui forecasting ini' : 'mengembalikan forecasting ini untuk diedit';

        Swal.fire({
            title: 'Konfirmasi',
            text: 'Apakah Anda yakin ingin ' + label + '?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Lanjutkan',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#16a34a'
        }).then((confirm) => {

            if (!confirm.isConfirmed) {
                return;
            }

            $.ajax({
                url: "{{ url('forecasting') }}/" + id + "/status",
                type: "PATCH",
                data: {
                    _token: "{{ csrf_token() }}",
                    status: result.value.status,
                    catatan: result.value.catatan
                },
                success: function(res){

                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: res.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        if (res.redirect) {
                            window.location.href = res.redirect;
                        } else {
                            table.ajax.reload(null, false);
                        }
                    });

                },
                error: function(xhr){

                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: xhr.responseJSON?.message ?? 'Terjadi kesalahan.'
                    });

                }
            });

        });

    });
}
</script>

