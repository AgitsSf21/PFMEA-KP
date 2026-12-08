<!doctype html>
  <html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Document Management') }}</title>
    <!-- bootstrap -->
    <link href="{{asset('css/bootstrap.min.css')}}" rel="stylesheet">
    <!-- font awesome -->
    <link href="{{asset('font-awesome/css/font-awesome.css')}}" rel="stylesheet">
    <!-- Morris -->
    <link href="{{asset('css/plugins/morris/morris-0.4.3.min.css')}}" rel="stylesheet">
    <!-- CSS -->
    <link href="{{asset('css/animate.css')}}" rel="stylesheet">
    <link href="{{asset('css/style.css')}}" rel="stylesheet">
    <!-- Select2 -->
    <link href="{{asset('css/plugins/select2/select2.min.css')}}" rel="stylesheet">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="{{ asset('css/jquery.dataTables.min.css') }}">
    @stack('stylesheets')
    <style>
      /* Global UI Scaling to fit more content */
      html {
        font-size: 14px; /* Scales down all rem-based Bootstrap classes globally */
      }
      body {
        font-size: 0.85rem; /* Ensures standard text is slightly smaller too */
      }

      /* Global Reset for Table Checkboxes (prevent Bootstrap absolute positioning bug in tables) */
      table .form-check-input,
      .fmea-table .form-check-input,
      .dfmea-table .form-check-input,
      .qcpc-table .form-check-input,
      .select-all-checkbox,
      .pfmea-row-checkbox,
      .dfmea-row-checkbox,
      .qcpc-row-checkbox {
        position: static !important;
        margin: 0 !important;
        vertical-align: middle !important;
        float: none !important;
      }

      /* FMEA / QCPC / DFMEA Table Header Clean Alignment */
      .fmea-table th,
      .dfmea-table th,
      .qcpc-table th {
        white-space: nowrap !important;
        vertical-align: middle !important;
        padding: 6px 8px !important;
      }

      /* Modern Select2 Multiple Choice Badges */
      .select2-container--default .select2-selection--multiple {
        border: 1px solid #ced4da;
        border-radius: 4px;
        min-height: 31px;
        padding: 1px 4px;
      }
      .select2-container--default.select2-container--focus .select2-selection--multiple {
        border-color: #86b7fe;
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
      }
      .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background-color: #e0f2fe;
        border: 1px solid #7dd3fc;
        color: #0369a1;
        font-size: 11px;
        font-weight: 600;
        padding: 2px 7px;
        border-radius: 4px;
        margin-top: 3px;
        margin-right: 4px;
      }
      .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
        color: #0284c7;
        margin-right: 5px;
        font-weight: bold;
      }
      .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
        color: #b91c1c;
      }

      /* Action button groups spacing in tables */
      .btn-group[style*="gap"],
      .col-action .btn-group,
      td .btn-group {
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
      }
      .col-action .btn-group > .btn,
      .col-action .btn-group > form > .btn,
      td .btn-group > .btn,
      td .btn-group > form > .btn {
        margin: 0 !important;
        border-radius: 4px !important;
      }

      /* Icon & text spacing fixes across app */
      .page-heading h1 i,
      .page-heading h2 i,
      .page-heading h3 i,
      .page-heading h4 i,
      .page-heading h5 i {
        margin-right: 14px !important;
        display: inline-block !important;
        vertical-align: middle !important;
      }
      .nav.metismenu > li > a > i {
        margin-right: 12px !important;
        width: 18px !important;
        text-align: center !important;
        display: inline-block !important;
      }
      .nav-second-level li a i {
        margin-right: 10px !important;
        width: 14px !important;
        text-align: center !important;
        display: inline-block !important;
      }
      .btn > i:not(:only-child) {
        margin-right: 8px !important;
      }
      .me-1 { margin-right: 6px !important; }
      .me-2 { margin-right: 10px !important; }
      .me-3 { margin-right: 16px !important; }
      .ms-1 { margin-left: 6px !important; }
      .ms-2 { margin-left: 10px !important; }
      .ms-3 { margin-left: 16px !important; }



      /* Layout wrapper & sidebar sizing */
      #wrapper {
        display: flex !important;
        width: 100% !important;
        min-height: 100vh !important;
        overflow-x: hidden !important;
      }
      .navbar-static-side {
        width: 220px !important;
        flex: 0 0 220px !important;
        min-width: 220px !important;
        max-width: 220px !important;
        transition: all 0.25s ease !important;
      }
      #page-wrapper {
        width: calc(100% - 220px) !important;
        flex: 1 1 auto !important;
        margin: 0 !important;
        padding: 0 15px !important;
        transition: all 0.25s ease !important;
      }

      /* COLLAPSED / MINI-NAVBAR STATE */
      body.mini-navbar .navbar-static-side {
        width: 70px !important;
        flex: 0 0 70px !important;
        min-width: 70px !important;
        max-width: 70px !important;
      }
      body.mini-navbar #page-wrapper {
        width: calc(100% - 70px) !important;
        flex: 1 1 auto !important;
        margin: 0 !important;
      }
      body.mini-navbar .profile-element {
        display: none !important;
      }
      body.mini-navbar .nav-header {
        padding: 18px 0 !important;
        background-color: #2f4050 !important;
        text-align: center !important;
      }
      body.mini-navbar .logo-element {
        display: block !important;
        text-align: center !important;
        font-size: 18px !important;
        font-weight: 700 !important;
        color: #ffffff !important;
        background: transparent !important;
        padding: 0 !important;
        letter-spacing: 1px !important;
      }
      body.mini-navbar .nav-label,
      body.mini-navbar .arrow {
        display: none !important;
      }
      body.mini-navbar .nav > li > a {
        text-align: center !important;
        padding: 14px 0 !important;
        display: block !important;
      }
      body.mini-navbar .nav > li > a i {
        font-size: 18px !important;
        margin: 0 auto !important;
      }

      /* Matikan pop-up melayang di luar sidebar saat mini-navbar / collapsed */
      body.mini-navbar #side-menu > li > ul.nav-second-level,
      body.mini-navbar #side-menu > li:hover > ul.nav-second-level {
        display: none !important;
      }

      /* Style Sidebar Navigasi yang Bersih & Rapi */
      .navbar-static-side ul.nav-second-level {
        background: transparent !important;
        padding: 0 !important;
        margin: 0 !important;
      }
      .navbar-static-side .nav-second-level > li,
      .navbar-static-side .nav-second-level > li.active {
        background: transparent !important;
        border: none !important;
      }
      .navbar-static-side .nav-second-level > li > a {
        background: transparent !important;
        padding: 9px 20px 9px 38px !important;
        font-size: 13px !important;
        font-weight: 500 !important;
        color: #a7b5c6 !important;
        display: flex !important;
        align-items: center !important;
        gap: 10px !important;
        transition: all 0.2s ease !important;
      }
      /* Hanya menjadi gelap saat kursor mengarah ke menu (Hover) */
      .navbar-static-side .nav-second-level > li > a:hover,
      .navbar-static-side .nav-second-level > li.active > a:hover {
        color: #ffffff !important;
        background-color: #24303c !important;
      }
      /* State Menu Sedang Aktif (Tanpa kotak gelap, hanya teks putih & icon tosca) */
      .navbar-static-side .nav-second-level > li.active > a {
        color: #ffffff !important;
        background: transparent !important;
        font-weight: 600 !important;
      }
      .navbar-static-side .nav-second-level > li.active > a i.fa-circle-o {
        color: #1ab394 !important;
      }

      /* Global Flexbox Gap Utilities (Bootstrap 5 gap support for Bootstrap 4) */
      .gap-1 { gap: 0.25rem !important; }
      .gap-2 { gap: 0.5rem !important; }
      .gap-3 { gap: 1rem !important; }
      .gap-4 { gap: 1.5rem !important; }

      /* Global Back Button Style matching Sidebar Navy (#2f4050) */
      .btn-back-sidebar {
        background-color: #2f4050 !important;
        border-color: #2f4050 !important;
        color: #ffffff !important;
        transition: all 0.2s ease !important;
      }
      .btn-back-sidebar:hover,
      .btn-back-sidebar:focus {
        background-color: #24303c !important;
        border-color: #24303c !important;
        color: #ffffff !important;
      }

      /* Global DataTables Controls Polish (Tampil [ 25 v ] baris & Search) */
      div.dataTables_wrapper div.dataTables_length {
        margin-bottom: 12px;
      }
      div.dataTables_wrapper div.dataTables_length label {
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
        font-size: 12.5px !important;
        color: #475569 !important;
        font-weight: 500 !important;
        margin-bottom: 0 !important;
      }
      div.dataTables_wrapper div.dataTables_length select {
        display: inline-block !important;
        width: auto !important;
        min-width: 62px !important;
        height: 31px !important;
        line-height: 1.4 !important;
        padding: 3px 26px 3px 10px !important;
        font-size: 12.5px !important;
        font-weight: 500 !important;
        color: #1e293b !important;
        background-color: #ffffff !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 6px !important;
        -webkit-appearance: none !important;
        -moz-appearance: none !important;
        appearance: none !important;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke-width='2' stroke='%2364748b'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19.5 8.25l-7.5 7.5-7.5-7.5' /%3E%3C/svg%3E") !important;
        background-repeat: no-repeat !important;
        background-position: right 8px center !important;
        background-size: 13px 13px !important;
        cursor: pointer !important;
        margin: 0 4px !important;
        box-shadow: none !important;
        vertical-align: middle !important;
        transition: border-color 0.15s ease, box-shadow 0.15s ease !important;
      }
      div.dataTables_wrapper div.dataTables_length select:focus {
        border-color: #2563eb !important;
        outline: none !important;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15) !important;
      }
      div.dataTables_wrapper div.dataTables_filter {
        margin-bottom: 12px;
      }
      div.dataTables_wrapper div.dataTables_filter label {
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
        font-size: 12.5px !important;
        color: #475569 !important;
        font-weight: 500 !important;
        margin-bottom: 0 !important;
      }
      div.dataTables_wrapper div.dataTables_filter input {
        display: inline-block !important;
        height: 31px !important;
        padding: 3px 10px !important;
        font-size: 12.5px !important;
        font-weight: 500 !important;
        color: #1e293b !important;
        background-color: #ffffff !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 6px !important;
        box-shadow: none !important;
        outline: none !important;
        margin-left: 6px !important;
        transition: border-color 0.15s ease, box-shadow 0.15s ease !important;
      }
      div.dataTables_wrapper div.dataTables_filter input:focus {
        border-color: #2563eb !important;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15) !important;
      }

      /* Bootstrap 5 to Bootstrap 4 compatibility: .btn-close */
      .btn-close {
        background: transparent !important;
        border: 0 !important;
        font-size: 1.5rem !important;
        font-weight: 300 !important;
        line-height: 1 !important;
        color: #64748b !important;
        opacity: 0.75 !important;
        cursor: pointer !important;
        padding: 0.25rem 0.5rem !important;
        text-shadow: none !important;
        box-sizing: content-box !important;
      }
      .btn-close:hover {
        color: #1e293b !important;
        opacity: 1 !important;
      }
      .btn-close-white, .modal-header.bg-dark .btn-close, .modal-header.bg-primary .btn-close {
        color: #ffffff !important;
      }
      .btn-close:empty::before {
        content: "×" !important;
        font-family: Arial, sans-serif !important;
        display: inline-block !important;
        line-height: 1 !important;
      }
      /* Fix clipped bottom letters (g, y, p, q) on select.form-control dropdowns */
      select.form-control:not([size]):not([multiple]),
      select.form-select:not([size]):not([multiple]) {
        height: auto !important;
        min-height: 38px !important;
        padding-top: 6px !important;
        padding-bottom: 6px !important;
        line-height: 1.5 !important;
      }
      select.form-control.form-control-sm:not([size]):not([multiple]),
      select.form-select.form-select-sm:not([size]):not([multiple]) {
        height: auto !important;
        min-height: 32px !important;
        padding-top: 4px !important;
        padding-bottom: 4px !important;
        line-height: 1.45 !important;
      }
      /* Ensure SweetAlert2 popups always sit above Inspinia Bootstrap modals (z-index: 2050) */
      .swal2-container {
        z-index: 9999 !important;
      }
    </style>
  </head>
  <body>
    <div id="wrapper">
      <!-- navbar -->
      @auth
        @include('layouts.nav-master')
      @endauth
      <div id="page-wrapper" class="gray-bg">
        <!-- top navbar -->
        @include('layouts.nav-top-master')
        <!-- content -->
        <div class="wrapper wrapper-content">
          @yield('content')
        </div>
        <!-- footer -->
        <div class="footer">
          <div class="float-right">
          </div>
          <div>
            <strong>Copyright</strong> PT X &copy; 2026
          </div>
        </div>
      </div>
    </div>

    <!-- ========================= -->
    <!-- CORE -->
    <!-- Core & Mainly scripts -->
    <script src="{{ asset('js/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('js/popper.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.js') }}"></script>
    <script src="{{ asset('js/metisMenu.min.js') }}"></script>
    <script src="{{ asset('js/plugins/slimscroll/jquery.slimscroll.min.js') }}"></script>

    <!-- DataTables JS -->
    <script src="{{ asset('js/jquery.dataTables.min.js') }}"></script>

    <!-- Custom and plugin javascript -->
    <script src="{{ asset('js/inspinia.js') }}"></script>
    <script src="{{ asset('js/plugins/pace/pace.min.js') }}"></script>

    <!-- jQuery UI -->
    <script src="{{ asset('js/plugins/jquery-ui/jquery-ui.min.js') }}"></script>

    <!-- Select2 -->
    <script src="{{ asset('js/plugins/select2/select2.full.min.js') }}"></script>

    {{-- SweetAlert2 loaded before stack scripts so page scripts can use Swal --}}
    <script src="{{ asset('js/sweetalert2.all.min.js') }}"></script>
    <script>
        // Shared confirmation handler for adding a new document revision across PFMEA, DFMEA, and QCPC
        window.bindRevisionSaveConfirm = function({ formId, revSelectId, catSelectId, submitBtnId, invalidCatMessage }) {
            const form = document.getElementById(formId);
            if (!form) return;

            form.addEventListener('submit', function(e) {
                if (form.dataset.swalConfirmed === 'true') {
                    return;
                }

                const revSelect = document.getElementById(revSelectId);
                let revText = 'baru';
                if (revSelect) {
                    const opt = revSelect.options[revSelect.selectedIndex];
                    if (!opt || opt.disabled || !opt.value) {
                        e.preventDefault();
                        const msg = 'Nomor revisi yang dipilih tidak valid atau sudah terdaftar. Silakan pilih nomor revisi lain.';
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({ icon: 'warning', title: 'Nomor Revisi Tidak Valid', text: msg, confirmButtonColor: '#1ab394' });
                        } else {
                            alert(msg);
                        }
                        return false;
                    }
                    revText = opt.text || opt.value;
                }

                const catSelect = document.getElementById(catSelectId);
                let catText = '';
                if (catSelect) {
                    const catOpt = catSelect.options[catSelect.selectedIndex];
                    if (!catOpt || catOpt.disabled || !catOpt.value) {
                        e.preventDefault();
                        const msg = invalidCatMessage || 'Kategori revisi yang dipilih tidak valid. Silakan pilih kategori lain.';
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({ icon: 'warning', title: 'Kategori Revisi Tidak Valid', text: msg, confirmButtonColor: '#1ab394' });
                        } else {
                            alert(msg);
                        }
                        return false;
                    }
                    catText = catOpt.text || catOpt.value;
                }

                if (!form.checkValidity()) {
                    return;
                }

                e.preventDefault();
                e.stopImmediatePropagation();

                const detailLabel = catText ? `${revText} (${catText})` : revText;
                const confirmText = `Anda akan menyimpan revisi ${detailLabel}. Setelah disimpan, tabel analisis akan terbuka untuk pengeditan. Lanjutkan?`;

                const proceedSubmit = () => {
                    form.dataset.swalConfirmed = 'true';
                    const btn = document.getElementById(submitBtnId);
                    if (btn && !btn.disabled) {
                        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span><i class="fa fa-spinner fa-spin me-1"></i> Menyimpan Revisi...';
                        btn.disabled = true;
                    }
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            title: 'Menyimpan Revisi...',
                            text: 'Mohon tunggu sebentar.',
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });
                    }
                    form.submit();
                };

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Konfirmasi Simpan Revisi',
                        text: confirmText,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#1ab394',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: '<i class="fa fa-check"></i> Ya, Simpan Revisi',
                        cancelButtonText: '<i class="fa fa-times"></i> Batal',
                        reverseButtons: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            proceedSubmit();
                        }
                    });
                } else if (confirm(confirmText)) {
                    proceedSubmit();
                }
            });
        };

        // Warning dialog when user attempts to checklist a revision before editing & saving data
        window.alertPendingRevisionSave = function(revLabel) {
            const msg = `Anda belum menyimpan perubahan data pada tabel/dokumen untuk revisi ${revLabel || 'ini'}. Silakan edit, tambah, atau impor data terlebih dahulu lalu klik tombol Save Data sebelum melakukan ceklis revisi.`;
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Edit & Save Data Diperlukan',
                    text: msg,
                    confirmButtonColor: '#1ab394',
                    confirmButtonText: '<i class="fa fa-check"></i> Mengerti'
                });
            } else {
                alert(msg);
            }
        };

        // Shared client-side soft revert for inline table editing across PFMEA, DFMEA, and QCPC
        window.handleCancelTableEdit = function({
            replaceAllInputId = 'replace_all_details',
            tbodyId,
            existingRowSelector,
            newRowSelector,
            btnCancelId = 'btnCancelEditBottom',
            btnSaveId = 'btnSaveDataBottom',
            afterRevert = null
        }) {
            const replaceInput = document.getElementById(replaceAllInputId);
            const isReplaceAll = replaceInput && replaceInput.value === '1';
            const tbody = document.getElementById(tbodyId);

            const hasUnsavedInputs = () => {
                if (!tbody) return false;
                if (tbody.querySelectorAll(newRowSelector).length > 0) {
                    return true;
                }
                const dirtyRows = tbody.querySelectorAll(existingRowSelector);
                for (const tr of dirtyRows) {
                    const fields = tr.querySelectorAll('input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]), textarea, select');
                    for (const el of fields) {
                        if (el.tagName === 'SELECT') {
                            for (const opt of el.options) {
                                if (opt.selected !== opt.defaultSelected) return true;
                            }
                        } else if (el.value !== el.defaultValue) {
                            return true;
                        }
                    }
                }
                return false;
            };

            const performSoftRevert = () => {
                if (tbody) {
                    tbody.querySelectorAll(newRowSelector).forEach(tr => tr.remove());
                    tbody.querySelectorAll(existingRowSelector).forEach(tr => {
                        const fields = tr.querySelectorAll('input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]), textarea, select');
                        fields.forEach(el => {
                            if (el.tagName === 'SELECT') {
                                Array.from(el.options).forEach(opt => {
                                    opt.selected = opt.defaultSelected;
                                });
                            } else {
                                el.value = el.defaultValue;
                            }
                        });
                        tr.querySelectorAll('.cell-input').forEach(el => el.classList.add('d-none'));
                        tr.querySelectorAll('.cell-text').forEach(el => el.classList.remove('d-none'));
                        tr.querySelectorAll('.btn-edit-cell').forEach(el => el.classList.remove('d-none'));
                        tr.classList.remove('is-editing', 'is-dirty');
                    });
                }

                const btnCancel = document.getElementById(btnCancelId);
                const btnSave = document.getElementById(btnSaveId);
                if (btnCancel) btnCancel.classList.add('d-none');
                if (btnSave) {
                    btnSave.classList.add('d-none');
                    btnSave.disabled = false;
                }

                if (typeof afterRevert === 'function') {
                    afterRevert();
                }
            };

            const executeCancel = () => {
                if (isReplaceAll) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            title: 'Memuat Ulang Tabel...',
                            text: 'Mengembalikan data tabel sebelum impor.',
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            didOpen: () => Swal.showLoading()
                        });
                    }
                    window.location.reload();
                    return;
                }
                performSoftRevert();
            };

            if (!isReplaceAll && !hasUnsavedInputs()) {
                performSoftRevert();
                return;
            }

            const confirmTitle = isReplaceAll ? 'Batalkan Hasil Impor Excel?' : 'Batalkan Perubahan Tabel?';
            const confirmMsg = isReplaceAll
                ? 'Seluruh baris hasil impor yang belum disimpan (Save Data) akan dibatalkan dan tabel dimuat ulang.'
                : 'Semua perubahan ketikan atau baris baru yang belum disimpan (Save Data) akan dikembalikan ke kondisi semula.';

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: confirmTitle,
                    text: confirmMsg,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ed5565',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: '<i class="fa fa-times"></i> Ya, Batalkan',
                    cancelButtonText: 'Tetap Edit',
                    reverseButtons: true,
                    focusCancel: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        executeCancel();
                    }
                });
            } else if (confirm(confirmMsg)) {
                executeCancel();
            }
        };
    </script>

    @stack('scripts')
    <script>
        // Global SweetAlert2 Toast helper
        const SwalToast = (typeof Swal !== 'undefined') ? Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3500,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            }
        }) : null;

        window.showToast = function(icon = 'info', title = '') {
            if (SwalToast) {
                // Map bootstrap alert types to sweetalert icons if needed
                if (icon === 'danger') icon = 'error';
                SwalToast.fire({
                    icon: icon,
                    title: title
                });
            } else {
                console.log(`[Toast ${icon}] ${title}`);
            }
        };

        // Global Confirmation Dialog Helper
        window.confirmDialog = function({
            title = 'Konfirmasi Aksi',
            text = 'Apakah Anda yakin ingin melanjutkan?',
            icon = 'question',
            confirmButtonText = '<i class="fa fa-check"></i> Ya, Lanjutkan',
            cancelButtonText = '<i class="fa fa-times"></i> Batal',
            confirmButtonColor = '#1ab394',
            cancelButtonColor = '#6c757d',
            isDelete = false,
            onConfirm = null
        }) {
            if (typeof Swal === 'undefined') {
                if (window.confirm(text)) {
                    if (typeof onConfirm === 'function') onConfirm();
                }
                return;
            }

            if (isDelete) {
                icon = 'warning';
                confirmButtonColor = '#ed5565';
                confirmButtonText = '<i class="fa fa-trash"></i> Ya, Hapus';
            }

            Swal.fire({
                title: title,
                text: text,
                icon: icon,
                showCancelButton: true,
                confirmButtonColor: confirmButtonColor,
                cancelButtonColor: cancelButtonColor,
                confirmButtonText: confirmButtonText,
                cancelButtonText: cancelButtonText,
                reverseButtons: true,
                focusCancel: isDelete
            }).then((result) => {
                if (result.isConfirmed && typeof onConfirm === 'function') {
                    onConfirm();
                }
            });
        };

        // Auto-intercept forms with data-confirm or legacy onsubmit="return confirm(...)"
        document.addEventListener('submit', function(e) {
            const form = e.target;
            if (!form || form.tagName !== 'FORM') return;
            if (form.dataset.swalConfirmed === 'true') return;

            let confirmMsg = form.getAttribute('data-confirm');
            let isLegacyConfirm = false;

            if (!confirmMsg && form.getAttribute('onsubmit') && form.getAttribute('onsubmit').includes('confirm(')) {
                const match = form.getAttribute('onsubmit').match(/confirm\(['"](.*?)['"]\)/);
                if (match && match[1]) {
                    confirmMsg = match[1];
                    isLegacyConfirm = true;
                }
            }

            if (confirmMsg) {
                e.preventDefault();
                e.stopImmediatePropagation();

                const isDelete = confirmMsg.toLowerCase().includes('hapus') || 
                                 confirmMsg.toLowerCase().includes('delete') || 
                                 (form.querySelector('input[name="_method"]') && form.querySelector('input[name="_method"]').value === 'DELETE');

                const customTitle = form.getAttribute('data-confirm-title');
                const customConfirmText = form.getAttribute('data-confirm-ok');

                Swal.fire({
                    title: customTitle || (isDelete ? 'Konfirmasi Hapus' : 'Konfirmasi Aksi'),
                    text: confirmMsg,
                    icon: isDelete ? 'warning' : 'question',
                    showCancelButton: true,
                    confirmButtonColor: isDelete ? '#ed5565' : '#1ab394',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: customConfirmText || (isDelete ? '<i class="fa fa-trash"></i> Ya, Hapus' : '<i class="fa fa-check"></i> Ya, Lanjutkan'),
                    cancelButtonText: '<i class="fa fa-times"></i> Batal',
                    reverseButtons: true,
                    focusCancel: isDelete
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.dataset.swalConfirmed = 'true';
                        
                        // Temporarily bypass inline onsubmit if any
                        if (isLegacyConfirm) {
                            form.removeAttribute('onsubmit');
                        }

                        Swal.fire({
                            title: isDelete ? 'Menghapus Data...' : 'Memproses...',
                            text: 'Mohon tunggu sebentar.',
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });

                        form.submit();
                    }
                });
            }
        }, true);

        document.addEventListener('DOMContentLoaded', function() {
            // Check if user navigated using browser Back / Forward buttons (history navigation)
            let isBackForward = false;
            try {
                const navEntries = performance.getEntriesByType('navigation');
                if (navEntries && navEntries.length > 0) {
                    isBackForward = (navEntries[0].type === 'back_forward');
                } else if (window.performance && window.performance.navigation) {
                    isBackForward = (window.performance.navigation.type === 2);
                }
            } catch (e) {}

            if (isBackForward) {
                if (typeof Swal !== 'undefined' && Swal.isVisible()) {
                    Swal.close();
                }
                return;
            }

            @if(session('success'))
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: '{!! addslashes(session('success')) !!}',
                        confirmButtonColor: '#1ab394',
                        timer: 3000,
                        timerProgressBar: true
                    });
                }
            @endif

            @if(session('error'))
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: '{!! addslashes(session('error')) !!}',
                        confirmButtonColor: '#ed5565'
                    });
                }
            @endif

            @if(session('warning'))
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Perhatian!',
                        text: '{!! addslashes(session('warning')) !!}',
                        confirmButtonColor: '#f8ac59'
                    });
                }
            @endif

            @if(session('info'))
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'info',
                        title: 'Informasi',
                        text: '{!! addslashes(session('info')) !!}',
                        confirmButtonColor: '#23c6c8'
                    });
                }
            @endif
        });

        // Close any stale SweetAlert dialogs when restoring from back-forward cache (bfcache)
        window.addEventListener('pageshow', function(event) {
            if (event.persisted) {
                if (typeof Swal !== 'undefined' && Swal.isVisible()) {
                    Swal.close();
                }
            }
        });
    </script>
    @section("scripts")

    @show

    <script>
    $(document).ready(function () {
        // Toggle minimalize sidebar menu (tombol hijau di pojok kiri atas)
        $('.navbar-minimalize').off('click');
        $(document).off('click', '.navbar-minimalize');
        $(document).on('click', '.navbar-minimalize', function (e) {
            e.preventDefault();
            e.stopPropagation();
            $('body').toggleClass('mini-navbar');
            if (typeof SmoothlyMenu === 'function') {
                SmoothlyMenu();
            }
        });

        // ==============================================================
        // CLIENT-SIDE EXCEL FAST VALIDATOR & INSTANT FEEDBACK
        // ==============================================================
        $(document).on('change', 'input[type="file"]', function () {
            const input = this;
            const file = input.files && input.files[0];
            if (!file) return;

            const acceptAttr = (input.getAttribute('accept') || '').toLowerCase();
            const nameAttr   = (input.getAttribute('name') || '').toLowerCase();
            const isExcelExpected = acceptAttr.includes('xls') || acceptAttr.includes('csv') || nameAttr.includes('excel') || nameAttr === 'file';

            if (isExcelExpected) {
                const validExtensions = ['.xlsx', '.xls', '.csv'];
                const fileName = file.name.toLowerCase();
                const isValidExt = validExtensions.some(ext => fileName.endsWith(ext));

                // 1. Validasi Ekstensi File
                if (!isValidExt) {
                    input.value = '';
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Format File Tidak Sesuai',
                            text: 'Harap pilih file spreadsheet dengan format .xlsx, .xls, atau .csv!',
                            confirmButtonColor: '#1ab394'
                        });
                    } else {
                        alert('Harap pilih file spreadsheet dengan format .xlsx, .xls, atau .csv!');
                    }
                    return;
                }

                // 2. Validasi File Kosong (0 Byte)
                if (file.size === 0) {
                    input.value = '';
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'warning',
                            title: 'File Kosong',
                            text: 'File yang Anda pilih berukuran 0 Byte (kosong). Silakan pilih file yang berisi data.',
                            confirmButtonColor: '#1ab394'
                        });
                    } else {
                        alert('File yang Anda pilih berukuran 0 Byte (kosong).');
                    }
                    return;
                }

                // 3. Validasi Ukuran Maksimal (15 MB = 15 * 1024 * 1024 Bytes)
                const maxSizeBytes = 15 * 1024 * 1024;
                if (file.size > maxSizeBytes) {
                    const fileSizeMb = (file.size / (1024 * 1024)).toFixed(2);
                    input.value = '';
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Ukuran File Terlalu Besar',
                            html: `Ukuran file <b>${fileSizeMb} MB</b> melebihi batas maksimal sistem (<b>15 MB</b>).<br><small class="text-muted">Tips: Simpan ulang file Excel Anda ke format .xlsx standar untuk memperkecil ukuran file.</small>`,
                            confirmButtonColor: '#1ab394'
                        });
                    } else {
                        alert(`Ukuran file (${fileSizeMb} MB) melebihi batas maksimal 15 MB.`);
                    }
                    return;
                }

                // 4. File valid (nama & ukuran file sudah tertera langsung di elemen input)
                // Toast top-end dinonaktifkan agar tidak mengganggu tangkapan layar modal import
            }
        });

        // Loading Spinner otomatis saat form import file di-submit
        $(document).on('submit', 'form', function () {
            const form = this;
            const fileInput = form.querySelector('input[type="file"]');
            if (fileInput && fileInput.files && fileInput.files.length > 0) {
                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn && !submitBtn.disabled) {
                    submitBtn.disabled = true;
                    const originalText = submitBtn.innerHTML;
                    submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin me-1"></i> Memproses File...';
                    setTimeout(function () {
                        if (submitBtn) {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = originalText;
                        }
                    }, 20000);
                }
            }
        });

        // Feedback Loading Spinner Instan saat tombol Export PDF / Excel diklik
        $(document).on('click', 'a[href*="export_pdf"], a[href*="export_excel"], a[href*="export-pdf"], a[href*="export-excel"]', function () {
            const $btn = $(this);
            if ($btn.data('exporting')) return;

            $btn.data('exporting', true);
            const originalHtml = $btn.html();
            const originalWidth = $btn.outerWidth();
            const hasText = $btn.text().trim().length > 0;

            if (originalWidth > 0) {
                $btn.css('min-width', originalWidth + 'px');
            }

            if (hasText) {
                $btn.html('<i class="fa fa-spinner fa-spin m-r-xs me-1"></i> Mengunduh...');
            } else {
                $btn.html('<i class="fa fa-spinner fa-spin"></i>');
            }

            $btn.css({
                'pointer-events': 'none',
                'opacity': '0.75'
            });

            setTimeout(function () {
                $btn.html(originalHtml);
                $btn.css({
                    'pointer-events': '',
                    'opacity': '',
                    'min-width': ''
                });
                $btn.removeData('exporting');
            }, 3000);
        });

        // Universal Modal Dismiss Handler (Compatibility for Bootstrap 4 data-dismiss & Bootstrap 5 data-bs-dismiss)
        $(document).on('click', '[data-dismiss="modal"], [data-bs-dismiss="modal"]', function (e) {
            var $modal = $(this).closest('.modal');
            if ($modal.length && typeof $modal.modal === 'function') {
                $modal.modal('hide');
            }
        });
    });
    </script>
  </body>
  </html>
