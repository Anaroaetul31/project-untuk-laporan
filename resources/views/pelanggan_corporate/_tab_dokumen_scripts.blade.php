<script>
    function previewImage(url, filename) {
        $('#previewImageTab').attr('src', url);
        $('#imagePreviewModalTab').addClass('show').css('display', 'flex');
        $('body').css('overflow', 'hidden');
    }

    function closePreviewTab() {
        $('#imagePreviewModalTab').removeClass('show').css('display', '');
        $('body').css('overflow', '');
    }

    $(document).keydown(function(e) {
        if (e.key === 'Escape') closePreviewTab();
        if (e.key === 'Escape') $('#imagePreviewModalTab').removeClass('show').css('display', '');
    });

    var DOC_LIMIT = 10;
    var activeStatus = '';

    function applyFilterAndLimit() {
        $('.dokumen-card').each(function() {
            var card = $(this);
            if (!activeStatus || card.data('status') === activeStatus) {
                card.removeClass('hidden');
            } else {
                card.addClass('hidden');
            }
        });

        var visibleCount = 0;
        $('.dokumen-card').each(function() {
            var card = $(this);
            if (!card.hasClass('hidden')) {
                visibleCount++;
                if (visibleCount > DOC_LIMIT) {
                    card.addClass('hidden');
                }
            }
        });

        var remaining = visibleCount - DOC_LIMIT;
        if (remaining > 0) {
            $('#showMoreWrapper').removeClass('hidden');
            $('#showMoreCount').text(remaining);
        } else {
            $('#showMoreWrapper').addClass('hidden');
        }

        $('.dokumen-group').each(function() {
            var group = $(this);
            var hasVisible = group.find('.dokumen-card:not(.hidden)').length > 0;
            if (hasVisible) {
                group.removeClass('hidden');
            } else {
                group.addClass('hidden');
            }
        });
    }

    function showMoreDocs() {
        DOC_LIMIT += 10;
        applyFilterAndLimit();
    }

    function filterByStatus(status) {
        $('.filter-chip').removeClass('ring-2 ring-accent shadow-sm');
        $('.filter-chip[data-filter="' + status + '"]').addClass('ring-2 ring-accent shadow-sm');
        activeStatus = status;
        DOC_LIMIT = 10;
        applyFilterAndLimit();
    }

    function reloadDokumenTab() {
        var panel = document.querySelector('.tab-panel[data-panel="dokumen"]');
        if (!panel) return;
        var activeChip = document.querySelector('.filter-chip.ring-2');
        var savedFilter = activeChip ? activeChip.dataset.filter : '';
        panel.innerHTML = '<div class="flex justify-center items-center py-16"><svg class="animate-spin h-8 w-8 text-accent" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg></div>';
        fetch('{{ url("calon-pelanggan-corporate") }}/' + {{ $pelanggan->id }} + '/tab/dokumen')
            .then(function(res) { return res.json(); })
            .then(function(data) {
                panel.innerHTML = data.html;
                DOC_LIMIT = 10;
                filterByStatus(savedFilter);
            });
    }

    function updateFilterCounts() {
        var total = $('.dokumen-card').length;
        var draft = $('.dokumen-card[data-status="draft"]').length;
        var disetujui = $('.dokumen-card[data-status="disetujui"]').length;
        var revisi = $('.dokumen-card[data-status="revisi"]').length;
        $('.filter-chip[data-filter=""] .filter-count').text('(' + total + ')');
        $('.filter-chip[data-filter="draft"] .filter-count').text('(' + draft + ')');
        $('.filter-chip[data-filter="disetujui"] .filter-count').text('(' + disetujui + ')');
        $('.filter-chip[data-filter="revisi"] .filter-count').text('(' + revisi + ')');
    }

    function notif(type, message) {
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });
        Toast.fire({ icon: type, title: message });
    }

    function editDokumen(id) {
        $.ajax({
            url: "{{ url('dokumen-pelanggan/dokumen') }}/" + id,
            type: "GET",
            success: function(response) {
                if (response.success && response.data) {
                    var d = response.data;
                    $('#mdl_edit_id').val(d.id);
                    $('#mdl_edit_jenis_dokumen').val(d.jenis_dokumen);
                    $('#mdl_edit_nomor_dokumen').val(d.nomor_dokumen || '');
                    $('#mdl_edit_tanggal_dokumen').val(d.tanggal_dokumen || '');
                    $('#mdl_edit_keterangan').val(d.keterangan || '');
                    openModal('modalEditDokumen');
                }
            },
            error: function(xhr) {
                notif('error', xhr.responseJSON?.message || 'Gagal memuat data dokumen');
            }
        });
    }

    function submitEditDokumen() {
        var form = document.getElementById('formEditDokumen');
        if (!form.checkValidity()) { form.reportValidity(); return; }

        var formData = new FormData(form);
        var id = $('#mdl_edit_id').val();

        $.ajax({
            url: "{{ url('dokumen-pelanggan') }}/" + id + "/update",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    form.reset();
                    closeModal('modalEditDokumen');
                    reloadDokumenTab();
                    notif('success', response.message);
                }
            },
            error: function(xhr) {
                var message = xhr.responseJSON?.message || 'Terjadi kesalahan';
                notif('error', message);
            }
        });
    }

    function submitUploadDokumen() {
        let form = document.getElementById('formUploadDokumen');

        if (!form.checkValidity()) { form.reportValidity(); return; }

        let formData = new FormData(form);

        $.ajax({
            url: "{{ route('dokumen_pelanggan.store') }}",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    form.reset();
                    closeModal('modalUploadDokumen');
                    reloadDokumenTab();
                    notif('success', response.message);
                }
            },
            error: function(xhr) {
                let message = xhr.responseJSON?.message || 'Terjadi kesalahan';
                notif('error', message);
            }
        });
    }

    function hapusDokumen(id) {
        Swal.fire({
            title: 'Hapus Dokumen?',
            text: 'Dokumen dan file akan dihapus permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ url('dokumen-pelanggan') }}/" + id,
                    type: "DELETE",
                    data: { _token: "{{ csrf_token() }}" },
                    success: function(response) {
                        if (response.success) {
                            reloadDokumenTab();
                            notif('success', response.message);
                        }
                    },
                    error: function(xhr) {
                        let message = xhr.responseJSON?.message || 'Terjadi kesalahan';
                        notif('error', message);
                    }
                });
            }
        });
    }

    function setujuiDokumenTab(id) {
        Swal.fire({
            title: 'Setujui Dokumen?',
            text: 'Pastikan dokumen sudah lengkap dan valid.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#22c55e',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Setujui',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ url('dokumen-pelanggan') }}/" + id + "/status",
                    type: "PUT",
                    data: { _token: "{{ csrf_token() }}", status: "disetujui" },
                    success: function(response) {
                        if (response.success) {
                            var card = $('.dokumen-card[data-id="' + id + '"]');
                            card.data('status', 'disetujui').attr('data-status', 'disetujui');
                            card.find('.doc-status-badge').replaceWith(
                                '<span class="doc-status-badge inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-semibold rounded-lg shrink-0 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300 ring-1 ring-green-300/30 dark:ring-green-600/30">' +
                                '<svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>' +
                                '<span>Disetujui</span></span>'
                            );
                            card.find('.admin-action-wrap').remove();
                            card.find('.doc-catatan-revisi').remove();
                            filterByStatus(activeStatus);
                            updateFilterCounts();
                            notif('success', response.message);
                        }
                    },
                    error: function(xhr) {
                        notif('error', xhr.responseJSON?.message || 'Terjadi kesalahan');
                    }
                });
            }
        });
    }

    function revisiDokumenTab(id) {
        Swal.fire({
            title: 'Revisi Dokumen',
            html: '<p class="text-sm text-primary-600 dark:text-primary-400 mb-3">Jelaskan apa yang perlu diperbaiki oleh marketing:</p>' +
                  '<textarea id="swal-catatan-revisi" class="swal2-textarea" rows="3" placeholder="Contoh: Dokumen tidak terbaca, foto buram, data tidak lengkap..." style="resize:vertical;font-size:14px"></textarea>',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Kirim Revisi',
            cancelButtonText: 'Batal',
            preConfirm: function() {
                var catatan = $('#swal-catatan-revisi').val().trim();
                if (!catatan) {
                    Swal.showValidationMessage('Catatan revisi harus diisi');
                }
                return catatan;
            }
                }).then(function(result) {
            if (result.isConfirmed) {
                var catatan = result.value;
                $.ajax({
                    url: "{{ url('dokumen-pelanggan') }}/" + id + "/status",
                    type: "PUT",
                    data: { _token: "{{ csrf_token() }}", status: "revisi", catatan_revisi: catatan },
                    success: function(response) {
                        if (response.success) {
                            var card = $('.dokumen-card[data-id="' + id + '"]');
                            card.data('status', 'revisi').attr('data-status', 'revisi');
                            card.find('.doc-status-badge').replaceWith(
                                '<span class="doc-status-badge inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-semibold rounded-lg shrink-0 bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300 ring-1 ring-red-300/30 dark:ring-red-600/30">' +
                                '<svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>' +
                                '<span>Revisi</span></span>'
                            );
                            card.find('.admin-action-wrap').remove();
                            card.find('.doc-catatan-revisi').remove();
                            var catatanHtml = '<div class="doc-catatan-revisi flex items-start gap-2 mt-2 p-2.5 bg-red-50/80 dark:bg-red-900/10 rounded-lg border border-red-100 dark:border-red-900/30">' +
                                '<svg class="w-4 h-4 text-red-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>' +
                                '<div><p class="text-[11px] font-bold text-red-600 dark:text-red-400 uppercase tracking-wide">Catatan Revisi</p>' +
                                '<p class="text-xs text-red-700 dark:text-red-300 mt-0.5"></p></div></div>';
                            var $catatan = $(catatanHtml);
                            $catatan.find('.text-xs.text-red-700').text(catatan);
                            card.find('.flex-1.min-w-0').append($catatan);
                            filterByStatus(activeStatus);
                            updateFilterCounts();
                            notif('success', response.message);
                        }
                    },
                    error: function(xhr) {
                        notif('error', xhr.responseJSON?.message || 'Terjadi kesalahan');
                    }
                });
            }
        });
    }

    function openModalAksi(id) {
        $('#mdl_aksi_id').val(id);
        openModal('modalAksiDokumen');
    }

    function aksiSetujui() {
        var id = $('#mdl_aksi_id').val();
        closeModal('modalAksiDokumen');
        setujuiDokumenTab(id);
    }

    function aksiRevisi() {
        var id = $('#mdl_aksi_id').val();
        closeModal('modalAksiDokumen');
        revisiDokumenTab(id);
    }
</script>