@extends('layouts.app')

@section('title', 'Manajemen Grade')

@section('content')

<link rel="stylesheet" href="https://cdn.datatables.net/2.0.3/css/dataTables.tailwindcss.css">

<style>
    .dark .dt-search input, .dark .dt-length select {
        background-color: var(--color-primary-950) !important;
        border-color: var(--color-primary-800) !important;
        color: white !important;
    }

    .dt-search input:focus,
    .dt-length select:focus {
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

    .dark div.dt-container .dt-info,
    .dark div.dt-container .dt-length label,
    .dark div.dt-container .dt-search label {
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
        gap: .75rem !important;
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
        gap: .75rem !important;
    }

    .dt-search input {
        width: 100% !important;
    }

    .dt-search label {
        display: none !important;
    }

    @media (min-width:640px){

        div.dt-container > div.grid:first-of-type,
        div.dt-container > div.grid:last-of-type{
            flex-direction:row!important;
            justify-content:space-between!important;
        }

        div.dt-container > div.grid:first-of-type>div,
        div.dt-container > div.grid:last-of-type>div{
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
</style>

<div class="flex flex-col gap-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

        <div>
            <h1 class="text-2xl font-bold text-primary-900 dark:text-white tracking-tight">
                Manajemen Grade
            </h1>

            <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">
                Kelola data grade marketing.
            </p>
        </div>

        <button
            id="btnTambahGrade"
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

            Tambah Grade
        </button>

    </div>

    <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">

        <div class="overflow-x-auto">

            <table id="gradeTable"
                   class="w-full text-left border-collapse min-w-[700px]">

                <thead>

                <tr class="border-b border-primary-50 dark:border-primary-800 text-xs font-bold uppercase tracking-wider">

                    <th class="py-4 px-4 w-16">
                        No
                    </th>

                    <th class="py-4 px-4">
                        Code
                    </th>

                    <th class="py-4 px-4">
                        Nama Grade
                    </th>

                    <th class="py-4 px-4">
                        Rincian
                    </th>

                    <th class="py-4 px-4 text-center w-40">
                        Aksi
                    </th>

                </tr>

                </thead>

                <tbody></tbody>

            </table>

        </div>

    </div>

</div>

<x-modal id="modalGrade" title="Tambah Grade" maxWidth="sm:max-w-lg">

    <form id="formGrade">

        @csrf

        <input type="hidden" id="grade_id">

        <div class="space-y-5">

            <div>
                <label class="block text-sm font-semibold mb-2">
                    Code
                </label>

                <input
                    type="text"
                    id="code"
                    class="w-full rounded-xl border border-primary-200 dark:border-primary-700 bg-white dark:bg-primary-950 px-4 py-2.5 focus:ring-0 focus:border-primary-500"
                    maxlength="10"
                    required>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">
                    Nama Grade
                </label>

                <input
                    type="text"
                    id="name"
                    class="w-full rounded-xl border border-primary-200 dark:border-primary-700 bg-white dark:bg-primary-950 px-4 py-2.5 focus:ring-0 focus:border-primary-500"
                    maxlength="50"
                    required>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">
                    Rincian
                </label>

                <input
                    type="number"
                    id="rincian"
                    class="w-full rounded-xl border border-primary-200 dark:border-primary-700 bg-white dark:bg-primary-950 px-4 py-2.5 focus:ring-0 focus:border-primary-500">
            </div>

        </div>

    </form>

    <x-slot name="footer">

        <button
            type="button"
            onclick="closeModal('modalGrade')"
            class="px-4 py-2.5 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg">

            Batal

        </button>

        <button
            type="button"
            id="btnSimpanGrade"
            class="px-4 py-2.5 text-[14px] font-bold text-white bg-primary-900 hover:bg-primary-800 rounded-lg shadow">

            Simpan

        </button>

    </x-slot>

</x-modal>

<x-modal id="modalHapusGrade" title="Konfirmasi Hapus Grade" maxWidth="sm:max-w-sm">

    <form id="formDeleteGrade">

        @csrf

        @method('DELETE')

        <input type="hidden" id="delete_grade_id">

        <div class="flex flex-col items-center text-center gap-4 py-2">

            <div class="w-16 h-16 rounded-full bg-red-100 dark:bg-red-900/30 flex items-center justify-center">

                <svg class="w-8 h-8 text-red-600"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>

                </svg>

            </div>

            <h4 class="text-lg font-bold">
                Hapus Grade?
            </h4>

            <p class="text-sm">
                
                <strong id="delete_grade_name"></strong>
                akan dihapus.

            </p>

        </div>

    </form>

    <x-slot name="footer">

        <button
            type="button"
            onclick="closeModal('modalHapusGrade')"
            class="px-4 py-2.5 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg">

            Batal

        </button>

        <button
            type="button"
            id="btnDeleteGrade"
            class="px-4 py-2.5 text-[14px] font-bold text-white bg-red-600 hover:bg-red-700 rounded-lg shadow">

            Ya, Hapus

        </button>

    </x-slot>

</x-modal>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.0.3/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.0.3/js/dataTables.tailwindcss.js"></script>

<script>

let table;
let isSubmitting = false;
let isDeleting = false;

$(document).ready(function () {

    table = $('#gradeTable').DataTable({

        processing: true,
        serverSide: true,

        search: {
            smart: false
        },

        ajax: {
            url: "{{ route('data-master.grade.getData') }}",
            type: "GET"
        },

        columns: [

            {
                data: 'DT_RowIndex',
                name: 'DT_RowIndex',
                orderable: false,
                searchable: false
            },

            {
                data: 'code',
                name: 'code'
            },

            {
                data: 'name',
                name: 'name'
            },

            {
                data: 'rincian',
                name: 'rincian'
            },

            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            }

        ],

        language: {

            search: "",
            searchPlaceholder: "Cari grade...",

            lengthMenu: "Tampilkan _MENU_ data",

            info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",

            processing: "Memuat data..."

        },

        layout: {

            topStart: 'search',
            topEnd: null,

            bottomStart: ['pageLength','info'],
            bottomEnd: 'paging'

        }

    });

        $('#btnTambahGrade').click(function () {

        $('#formGrade')[0].reset();

        $('#grade_id').val('');

        $('#modalGrade-title').text('Tambah Grade');
        $('#btnSimpanGrade').html('Simpan');

        openModal('modalGrade');

    });

    $('#btnSimpanGrade').click(function(){

        if(isSubmitting){
            return;
        }

        isSubmitting = true;

        const btn = $('#btnSimpanGrade');

        btn.prop('disabled', true);

        btn.addClass('opacity-70 cursor-not-allowed pointer-events-none');

        btn.html(`
            <span class="inline-flex items-center gap-2">
                <svg
                    class="w-4 h-4 animate-spin"
                    fill="none"
                    viewBox="0 0 24 24">

                    <circle
                        class="opacity-25"
                        cx="12"
                        cy="12"
                        r="10"
                        stroke="currentColor"
                        stroke-width="4">
                    </circle>

                    <path
                        class="opacity-75"
                        fill="currentColor"
                        d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                    </path>

                </svg>

                <span>Menyimpan...</span>
            </span>
        `);

        let id = $('#grade_id').val();

        let url;
        let method;

        if(id == ''){

            url = "{{ route('data-master.grade.store') }}";
            method = "POST";

        }else{

            url = "{{ url('data-master/grade') }}/"+id;
            method = "PUT";

        }

        $.ajax({

            url : url,

            type : method,

            data : {

                _token : "{{ csrf_token() }}",

                code : $('#code').val(),

                name : $('#name').val(),

                rincian : $('#rincian').val()

            },

            success:function(res){

                if(res.success){

                    closeModal('modalGrade');

                    table.ajax.reload();

                    Swal.fire({
                        icon:'success',
                        title:'Berhasil',
                        text:res.message,
                        timer:2000,
                        showConfirmButton:false
                    });

                }else{

                    Swal.fire('Gagal',res.message,'error');

                }

            },

            complete:function(){

                isSubmitting = false;

                btn.prop('disabled', false);

                btn.removeClass('opacity-70 cursor-not-allowed pointer-events-none');

                btn.html('Simpan');

            }

        });

    });

    $('#btnDeleteGrade').click(function(){

        let id = $('#delete_grade_id').val();

        $.ajax({

            url: "{{ url('data-master/grade') }}/" + id,

            type: "DELETE",

            data: {
                _token: "{{ csrf_token() }}"
            },

            success:function(res){

                if(res.success){

                    closeModal('modalHapusGrade');

                    table.ajax.reload();

                    Swal.fire({
                        icon:'success',
                        title:'Berhasil',
                        text:res.message,
                        timer:2000,
                        showConfirmButton:false
                    });

                }else{

                    Swal.fire(
                        'Gagal',
                        res.message,
                        'error'
                    );

                }

            }

        });

    });
});

function editGrade(id){

    $.get("{{ url('data-master/grade') }}/" + id, function(res){

        $('#grade_id').val(res.id);
        $('#code').val(res.code);
        $('#name').val(res.name);
        $('#rincian').val(res.rincian);

        $('#modalGrade-title').text('Edit Grade');
        $('#btnSimpanGrade').html('Update');

        openModal('modalGrade');

    });

}

function deleteGrade(id, name){

    $('#delete_grade_id').val(id);
    $('#delete_grade_name').text(name);

    openModal('modalHapusGrade');

}
</script>

@endsection