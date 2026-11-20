@extends('layouts.app-master')

@section('title', 'Edit Instruksi Kerja - ' . $doc->document_number)

@section('content')
<style>
    .ik-edit-sheet {
        background-color: #ffffff;
        border: 1px solid #cbd5e1;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
        border-radius: 8px;
        padding: 24px;
        margin-bottom: 24px;
    }
    .ik-section-header {
        font-weight: 700;
        font-size: 13.5px;
        color: #1e293b;
        background-color: #f1f5f9;
        padding: 8px 12px;
        border-left: 4px solid #1ab394;
        margin-top: 20px;
        margin-bottom: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-radius: 2px;
    }
    .ik-table-edit th {
        background-color: #f8fafc;
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        color: #475569;
        border: 1px solid #cbd5e1;
        padding: 8px 10px;
        vertical-align: middle;
    }
    .ik-table-edit td {
        border: 1px solid #cbd5e1;
        padding: 6px 8px;
        vertical-align: top;
        background-color: #ffffff;
    }
    .btn-back-sidebar {
        background-color: #2f4050 !important;
        border: 1px solid #2f4050 !important;
        color: #ffffff !important;
        transition: all 0.2s ease;
    }
    .btn-back-sidebar:hover {
        background-color: #24303c !important;
        border-color: #24303c !important;
        color: #ffffff !important;
    }
</style>

<div class="container-fluid py-2">

    <form action="{{ route('internal-doc.ik.update', $doc) }}" method="POST" id="formEditIk">
        @csrf
        @method('PUT')

        <!-- Top Action Toolbar -->
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-3" style="gap: 10px;">
            <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
                <a href="{{ route('internal-doc.ik.show', $doc) }}" class="btn btn-back-sidebar btn-sm fw-semibold" style="border-radius: 6px; padding: 6px 14px; font-size: 12.5px;">
                    <i class="fa fa-arrow-left mr-1 me-1"></i> Batal & Kembali
                </a>
                <h5 class="fw-bold mb-0 text-primary ms-2 me-2" style="font-size: 16px;">
                    <i class="fa fa-pencil-square-o mr-1 me-1"></i> Edit Dokumen Instruksi Kerja (IK)
                </h5>
                <span class="badge font-monospace" style="background-color: #f1f5f9; color: #1e293b; border: 1px solid #cbd5e1; font-weight: 600; padding: 7px 12px; border-radius: 6px; font-size: 13px;">
                    {{ $doc->document_number }}
                </span>
            </div>

            <div class="d-flex align-items-center" style="gap: 8px;">
                <button type="submit" class="btn btn-primary btn-sm fw-semibold shadow-sm px-4 py-2" style="border-radius: 6px; font-size: 13px;">
                    <i class="fa fa-save mr-1 me-1"></i> Simpan Perubahan
                </button>
            </div>
        </div>

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                <ul class="mb-0">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- ========================================================================= -->
        <!-- CARD IDENTITAS KOP RESMI (READ-ONLY PREVIEW DENGAN EDIT METADATA)         -->
        <!-- ========================================================================= -->
        <div class="ik-edit-sheet">
            <div class="d-flex justify-content-between align-items-center pb-2 mb-3 border-bottom">
                <span class="fw-bold text-dark" style="font-size: 14px;">
                    <i class="fa fa-lock text-muted mr-1 me-1"></i> IDENTITAS KOP RESMI (QMS ASTRA JUOKU INDONESIA)
                </span>
                <span class="badge bg-light text-muted border" style="font-size: 11px;">
                    Header Identitas Pokok Terkunci
                </span>
            </div>

            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label fw-bold text-muted" style="font-size: 11.5px;">Perusahaan</label>
                    <input type="text" class="form-control form-control-sm bg-light text-muted fw-bold" value="PT. Astra Juoku Indonesia" readonly>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold text-muted" style="font-size: 11.5px;">Nomor Dokumen (Doc No.)</label>
                    <input type="text" class="form-control form-control-sm bg-light text-muted fw-bold font-monospace" value="{{ $doc->document_number }}" readonly>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold text-muted" style="font-size: 11.5px;">Judul Dokumen (Title)</label>
                    <input type="text" class="form-control form-control-sm bg-light text-muted fw-bold" value="{{ $doc->title }}" readonly>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-bold text-muted" style="font-size: 11.5px;">Revisi Saat Ini</label>
                    <input type="text" class="form-control form-control-sm bg-light text-muted fw-bold text-center" value="Rev {{ $doc->revision ?: '01' }}" readonly>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-bold" style="font-size: 12px;">Process Name</label>
                    <input type="text" name="process_name" class="form-control form-control-sm" value="{{ old('process_name', $doc->process_name) }}" placeholder="Contoh: Document Control / Support Process">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold" style="font-size: 12px;">Disetujui Oleh (Approved By)</label>
                    <input type="text" name="approved_by" class="form-control form-control-sm" value="{{ old('approved_by', $doc->approved_by) }}" placeholder="Contoh: Dept Head">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold" style="font-size: 12px;">Diperiksa Oleh (Checked By)</label>
                    <input type="text" name="checked_by" class="form-control form-control-sm" value="{{ old('checked_by', $doc->checked_by) }}" placeholder="Contoh: QMS">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold" style="font-size: 12px;">Disiapkan Oleh (Prepared By)</label>
                    <input type="text" name="prepared_by" class="form-control form-control-sm" value="{{ old('prepared_by', $doc->prepared_by) }}" placeholder="Contoh: Process Owner / RND">
                </div>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- HALAMAN 1: TUJUAN, RUANG LINGKUP, ISTILAH, DAN REFERENSI                  -->
        <!-- ========================================================================= -->
        <div class="ik-edit-sheet">
            <h6 class="fw-bold text-primary mb-3">
                <i class="fa fa-file-text-o mr-1 me-1"></i> HALAMAN 1: DOKUMEN POKOK
            </h6>

            <!-- A. TUJUAN (PURPOSE) -->
            <div class="ik-section-header">
                <span>A. TUJUAN (PURPOSE)</span>
            </div>
            <div class="mb-3">
                <textarea name="purpose" class="form-control" rows="3" placeholder="Uraikan tujuan diterbitkannya instruksi kerja ini...">{{ old('purpose', $doc->purpose) }}</textarea>
            </div>

            <!-- B. RUANG LINGKUP (SCOPE) -->
            <div class="ik-section-header">
                <span>B. RUANG LINGKUP (SCOPE)</span>
            </div>
            <div class="mb-3">
                <textarea name="scope" class="form-control" rows="3" placeholder="Uraikan ruang lingkup pelaksanaan instruksi kerja...">{{ old('scope', $doc->scope) }}</textarea>
            </div>

            <!-- C. ISTILAH DAN DEFINISI (DYNAMIC REPEATER) -->
            <div class="ik-section-header">
                <span>C. ISTILAH DAN DEFINISI</span>
                <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2 fw-semibold" onclick="addDefinitionRow()">
                    <i class="fa fa-plus mr-1"></i> Tambah Istilah
                </button>
            </div>
            <div class="table-responsive mb-3">
                <table class="table ik-table-edit" id="tableDefinitions">
                    <thead>
                        <tr>
                            <th style="width: 40px; text-align: center;">No</th>
                            <th style="width: 25%;">Istilah (Term)</th>
                            <th>Definisi (Definition)</th>
                            <th style="width: 50px; text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyDefinitions">
                        @forelse($doc->definitions ?? [] as $dIdx => $def)
                            <tr class="row-definition">
                                <td class="text-center def-num text-muted" style="vertical-align: middle;">{{ $dIdx + 1 }}</td>
                                <td>
                                    <input type="text" name="definitions[{{ $dIdx }}][term]" class="form-control form-control-sm fw-bold" value="{{ $def['term'] ?? '' }}" placeholder="Nama istilah...">
                                </td>
                                <td>
                                    <input type="text" name="definitions[{{ $dIdx }}][definition]" class="form-control form-control-sm" value="{{ $def['definition'] ?? '' }}" placeholder="Penjelasan / definisi...">
                                </td>
                                <td class="text-center" style="vertical-align: middle;">
                                    <button type="button" class="btn btn-sm btn-outline-danger py-1 px-2" onclick="removeRow(this, 'def-num')" title="Hapus istilah">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr class="row-definition">
                                <td class="text-center def-num text-muted" style="vertical-align: middle;">1</td>
                                <td>
                                    <input type="text" name="definitions[0][term]" class="form-control form-control-sm fw-bold" placeholder="Nama istilah...">
                                </td>
                                <td>
                                    <input type="text" name="definitions[0][definition]" class="form-control form-control-sm" placeholder="Penjelasan / definisi...">
                                </td>
                                <td class="text-center" style="vertical-align: middle;">
                                    <button type="button" class="btn btn-sm btn-outline-danger py-1 px-2" onclick="removeRow(this, 'def-num')" title="Hapus istilah">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- D. DOKUMEN REFERENSI (DYNAMIC REPEATER) -->
            <div class="ik-section-header">
                <span>D. DOKUMEN REFERENSI</span>
                <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2 fw-semibold" onclick="addReferenceRow()">
                    <i class="fa fa-plus mr-1"></i> Tambah Dokumen Referensi
                </button>
            </div>
            <div class="table-responsive mb-2">
                <table class="table ik-table-edit" id="tableReferences">
                    <thead>
                        <tr>
                            <th style="width: 40px; text-align: center;">No</th>
                            <th style="width: 35%;">Nama Dokumen</th>
                            <th style="width: 25%;">Nomor Dokumen</th>
                            <th>Persyaratan IATF 16949: 2016</th>
                            <th style="width: 50px; text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyReferences">
                        @forelse($doc->reference_documents ?? [] as $rIdx => $ref)
                            <tr class="row-reference">
                                <td class="text-center ref-num text-muted" style="vertical-align: middle;">{{ $rIdx + 1 }}</td>
                                <td>
                                    <input type="text" name="reference_documents[{{ $rIdx }}][name]" class="form-control form-control-sm" value="{{ $ref['name'] ?? '' }}" placeholder="Nama dokumen referensi...">
                                </td>
                                <td>
                                    <input type="text" name="reference_documents[{{ $rIdx }}][number]" class="form-control form-control-sm font-monospace" value="{{ $ref['number'] ?? '' }}" placeholder="Contoh: AJI/SOP/01/...">
                                </td>
                                <td>
                                    <input type="text" name="reference_documents[{{ $rIdx }}][standard]" class="form-control form-control-sm" value="{{ $ref['standard'] ?? '' }}" placeholder="Contoh: Klausul 7.5.3.2">
                                </td>
                                <td class="text-center" style="vertical-align: middle;">
                                    <button type="button" class="btn btn-sm btn-outline-danger py-1 px-2" onclick="removeRow(this, 'ref-num')" title="Hapus referensi">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr class="row-reference">
                                <td class="text-center ref-num text-muted" style="vertical-align: middle;">1</td>
                                <td>
                                    <input type="text" name="reference_documents[0][name]" class="form-control form-control-sm" placeholder="Nama dokumen referensi...">
                                </td>
                                <td>
                                    <input type="text" name="reference_documents[0][number]" class="form-control form-control-sm font-monospace" placeholder="Nomor dokumen...">
                                </td>
                                <td>
                                    <input type="text" name="reference_documents[0][standard]" class="form-control form-control-sm" placeholder="Persyaratan IATF...">
                                </td>
                                <td class="text-center" style="vertical-align: middle;">
                                    <button type="button" class="btn btn-sm btn-outline-danger py-1 px-2" onclick="removeRow(this, 'ref-num')" title="Hapus referensi">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

        <!-- ========================================================================= -->
        <!-- HALAMAN 2: ALUR PROSES & RINCIAN LANGKAH KERJA (DYNAMIC REPEATER)         -->
        <!-- ========================================================================= -->
        <div class="ik-edit-sheet">
            <div class="d-flex justify-content-between align-items-center pb-2 mb-3 border-bottom">
                <div>
                    <h6 class="fw-bold text-primary mb-0">
                        <i class="fa fa-sitemap mr-1 me-1"></i> HALAMAN 2: ALUR PROSES & RINCIAN LANGKAH KERJA
                    </h6>
                    <small class="text-muted" style="font-size: 11.5px;">
                        Perubahan langkah kerja di bawah ini otomatis tersinkronisasi ke Diagram Visual Flowchart dan Tabel Resmi.
                    </small>
                </div>
                <button type="button" class="btn btn-sm btn-primary fw-semibold px-3 py-1" onclick="addStepRow()">
                    <i class="fa fa-plus mr-1"></i> Tambah Langkah Kerja
                </button>
            </div>

            <div class="table-responsive">
                <table class="table ik-table-edit" id="tableSteps">
                    <thead>
                        <tr>
                            <th style="width: 45px; text-align: center;">No</th>
                            <th style="width: 24%;">Kegiatan (Alur Proses)</th>
                            <th style="width: 17%;">Bentuk / Tipe Simbol</th>
                            <th style="width: 18%;">Dokumen Terkait</th>
                            <th>Uraian Rincian Langkah Kerja</th>
                            <th style="width: 14%;">PIC</th>
                            <th style="width: 45px; text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tbodySteps">
                        @forelse($doc->steps ?? [] as $sIdx => $step)
                            @php
                                $sNum = $sIdx + 1;
                                $isDecision = !empty($step['is_decision']);
                            @endphp
                            <tr class="row-step">
                                <td class="text-center step-num fw-bold text-primary" style="vertical-align: middle;">{{ $sNum }}</td>
                                <td>
                                    <input type="text" name="steps[{{ $sIdx }}][title]" class="form-control form-control-sm fw-bold mb-1" value="{{ $step['title'] ?? '' }}" placeholder="Judul alur proses..." required>
                                    <small class="text-muted" style="font-size: 10.5px;">Label pada kotak/diamond diagram.</small>
                                </td>
                                <td>
                                    <select name="steps[{{ $sIdx }}][is_decision]" class="form-select form-control form-control-sm" style="font-size: 11.5px;">
                                        <option value="0" {{ !$isDecision ? 'selected' : '' }}>Proses Biasa (Kotak)</option>
                                        <option value="1" {{ $isDecision ? 'selected' : '' }}>Titik Keputusan (Belah Ketupat)</option>
                                    </select>
                                </td>
                                <td>
                                    <input type="text" name="steps[{{ $sIdx }}][related_documents]" class="form-control form-control-sm" value="{{ $step['related_documents'] ?? '-' }}" placeholder="Dokumen terkait...">
                                    <small class="text-muted" style="font-size: 10px;">Pisahkan dengan koma jika lebih dari 1.</small>
                                </td>
                                <td>
                                    <textarea name="steps[{{ $sIdx }}][description]" class="form-control form-control-sm" rows="3" placeholder="Uraikan detail langkah kerja..." required>{{ $step['description'] ?? '' }}</textarea>
                                </td>
                                <td>
                                    <input type="text" name="steps[{{ $sIdx }}][pic]" class="form-control form-control-sm" value="{{ $step['pic'] ?? '' }}" placeholder="Contoh: RND / Purchasing">
                                </td>
                                <td class="text-center" style="vertical-align: middle;">
                                    <button type="button" class="btn btn-sm btn-outline-danger py-1 px-2" onclick="removeRow(this, 'step-num')" title="Hapus langkah">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr class="row-step">
                                <td class="text-center step-num fw-bold text-primary" style="vertical-align: middle;">1</td>
                                <td>
                                    <input type="text" name="steps[0][title]" class="form-control form-control-sm fw-bold mb-1" placeholder="Judul alur..." required>
                                </td>
                                <td>
                                    <select name="steps[0][is_decision]" class="form-select form-control form-control-sm" style="font-size: 11.5px;">
                                        <option value="0">Proses Biasa (Kotak)</option>
                                        <option value="1">Titik Keputusan (Belah Ketupat)</option>
                                    </select>
                                </td>
                                <td>
                                    <input type="text" name="steps[0][related_documents]" class="form-control form-control-sm" value="-" placeholder="Dokumen terkait...">
                                </td>
                                <td>
                                    <textarea name="steps[0][description]" class="form-control form-control-sm" rows="3" placeholder="Uraian langkah kerja..." required></textarea>
                                </td>
                                <td>
                                    <input type="text" name="steps[0][pic]" class="form-control form-control-sm" placeholder="PIC...">
                                </td>
                                <td class="text-center" style="vertical-align: middle;">
                                    <button type="button" class="btn btn-sm btn-outline-danger py-1 px-2" onclick="removeRow(this, 'step-num')" title="Hapus langkah">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- TRIGGER REVISI DOKUMEN OTOMATIS (STANDAR TECHNICAL DOCUMENT)              -->
        <!-- ========================================================================= -->
        @php
            $currentRevDigits = (int) preg_replace('/[^0-9]/', '', (string)$doc->revision);
            $nextRevNum = $currentRevDigits + 1;
            $suggestedNextRev = 'Rev ' . str_pad((string)$nextRevNum, 2, '0', STR_PAD_LEFT);
        @endphp

        <div class="ik-edit-sheet border-primary" style="background-color: #f8fafc; border-left: 4px solid #1d4ed8;">
            <div class="d-flex align-items-center justify-content-between flex-wrap" style="gap: 12px;">
                <div class="d-flex align-items-center" style="gap: 12px;">
                    <div class="form-check form-switch mb-0">
                        <input class="form-check-input" type="checkbox" role="switch" name="is_revision" id="checkIsRevision" value="1" onchange="toggleRevisionSection(this.checked)" style="width: 44px; height: 22px; cursor: pointer;">
                    </div>
                    <div>
                        <label class="form-check-label fw-bold text-dark mb-0" for="checkIsRevision" style="font-size: 14px; cursor: pointer;">
                            Tandai Perubahan ini sebagai Revisi Baru? (Official Revision Trigger)
                        </label>
                        <small class="text-muted d-block" style="font-size: 11.5px;">
                            Jika dicentang, nomor revisi akan otomatis dinaikkan dan entri baru akan dicatat pada tabel <strong>E. CATATAN RIWAYAT PERUBAHAN</strong>.
                        </small>
                    </div>
                </div>
                <span class="badge" style="background-color: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; font-size: 11px; padding: 6px 10px;">
                    Revisi Saat Ini: Rev {{ $doc->revision ?: '01' }}
                </span>
            </div>

            <!-- Panel Isian Revisi (Muncul saat Switch ON) -->
            <div id="sectionRevisionDetails" style="display: none; margin-top: 18px; padding-top: 16px; border-top: 1px dashed #cbd5e1;">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-bold" style="font-size: 12px;">Nomor Revisi Baru <span class="text-danger">*</span></label>
                        <input type="text" name="new_revision" id="inputNewRevision" class="form-control form-control-sm font-monospace fw-bold" value="{{ $suggestedNextRev }}" placeholder="Contoh: Rev 02 atau 02">
                        <small class="text-muted" style="font-size: 10.5px;">Saran otomatis: {{ $suggestedNextRev }}</small>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold" style="font-size: 12px;">Tanggal Revisi Berlaku <span class="text-danger">*</span></label>
                        <input type="date" name="revision_date" id="inputRevisionDate" class="form-control form-control-sm" value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-bold" style="font-size: 12px;">Uraian / Detail Catatan Perubahan <span class="text-danger">*</span></label>
                        <textarea name="revision_details" id="inputRevisionDetails" class="form-control form-control-sm" rows="2" placeholder="Contoh: Pembaruan alur proses penarikan langkah 3 dan penyesuaian tanggung jawab PIC Purchasing..."></textarea>
                        <small class="text-muted" style="font-size: 10.5px;">Uraian ini akan langsung tercantum pada tabel Halaman 1 (E. Catatan Riwayat Perubahan).</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Action Toolbar -->
        <div class="d-flex justify-content-between align-items-center flex-wrap mt-3 mb-5" style="gap: 12px;">
            <a href="{{ route('internal-doc.ik.show', $doc) }}" class="btn btn-secondary px-4 py-2 fw-semibold" style="border-radius: 6px;">
                <i class="fa fa-times mr-1 me-1"></i> Batal
            </a>
            <button type="submit" class="btn btn-primary px-5 py-2 fw-semibold shadow-sm" style="border-radius: 6px; font-size: 14px;">
                <i class="fa fa-save mr-1 me-1"></i> Simpan Seluruh Perubahan
            </button>
        </div>

    </form>
</div>

@push('scripts')
<script>
    let defIndex = {{ count($doc->definitions ?? []) + 10 }};
    let refIndex = {{ count($doc->reference_documents ?? []) + 10 }};
    let stepIndex = {{ count($doc->steps ?? []) + 10 }};

    function addDefinitionRow() {
        defIndex++;
        const tbody = document.getElementById('tbodyDefinitions');
        const tr = document.createElement('tr');
        tr.className = 'row-definition';
        tr.innerHTML = `
            <td class="text-center def-num text-muted" style="vertical-align: middle;"></td>
            <td>
                <input type="text" name="definitions[${defIndex}][term]" class="form-control form-control-sm fw-bold" placeholder="Nama istilah...">
            </td>
            <td>
                <input type="text" name="definitions[${defIndex}][definition]" class="form-control form-control-sm" placeholder="Penjelasan / definisi...">
            </td>
            <td class="text-center" style="vertical-align: middle;">
                <button type="button" class="btn btn-sm btn-outline-danger py-1 px-2" onclick="removeRow(this, 'def-num')" title="Hapus istilah">
                    <i class="fa fa-trash"></i>
                </button>
            </td>
        `;
        tbody.appendChild(tr);
        reindexNumbers('def-num');
    }

    function addReferenceRow() {
        refIndex++;
        const tbody = document.getElementById('tbodyReferences');
        const tr = document.createElement('tr');
        tr.className = 'row-reference';
        tr.innerHTML = `
            <td class="text-center ref-num text-muted" style="vertical-align: middle;"></td>
            <td>
                <input type="text" name="reference_documents[${refIndex}][name]" class="form-control form-control-sm" placeholder="Nama dokumen referensi...">
            </td>
            <td>
                <input type="text" name="reference_documents[${refIndex}][number]" class="form-control form-control-sm font-monospace" placeholder="Nomor dokumen...">
            </td>
            <td>
                <input type="text" name="reference_documents[${refIndex}][standard]" class="form-control form-control-sm" placeholder="Persyaratan IATF...">
            </td>
            <td class="text-center" style="vertical-align: middle;">
                <button type="button" class="btn btn-sm btn-outline-danger py-1 px-2" onclick="removeRow(this, 'ref-num')" title="Hapus referensi">
                    <i class="fa fa-trash"></i>
                </button>
            </td>
        `;
        tbody.appendChild(tr);
        reindexNumbers('ref-num');
    }

    function addStepRow() {
        stepIndex++;
        const tbody = document.getElementById('tbodySteps');
        const tr = document.createElement('tr');
        tr.className = 'row-step';
        tr.innerHTML = `
            <td class="text-center step-num fw-bold text-primary" style="vertical-align: middle;"></td>
            <td>
                <input type="text" name="steps[${stepIndex}][title]" class="form-control form-control-sm fw-bold mb-1" placeholder="Judul alur proses..." required>
                <small class="text-muted" style="font-size: 10.5px;">Label pada kotak/diamond diagram.</small>
            </td>
            <td>
                <select name="steps[${stepIndex}][is_decision]" class="form-select form-control form-control-sm" style="font-size: 11.5px;">
                    <option value="0">Proses Biasa (Kotak)</option>
                    <option value="1">Titik Keputusan (Belah Ketupat)</option>
                </select>
            </td>
            <td>
                <input type="text" name="steps[${stepIndex}][related_documents]" class="form-control form-control-sm" value="-" placeholder="Dokumen terkait...">
                <small class="text-muted" style="font-size: 10px;">Pisahkan dengan koma jika lebih dari 1.</small>
            </td>
            <td>
                <textarea name="steps[${stepIndex}][description]" class="form-control form-control-sm" rows="3" placeholder="Uraikan detail langkah kerja..." required></textarea>
            </td>
            <td>
                <input type="text" name="steps[${stepIndex}][pic]" class="form-control form-control-sm" placeholder="PIC...">
            </td>
            <td class="text-center" style="vertical-align: middle;">
                <button type="button" class="btn btn-sm btn-outline-danger py-1 px-2" onclick="removeRow(this, 'step-num')" title="Hapus langkah">
                    <i class="fa fa-trash"></i>
                </button>
            </td>
        `;
        tbody.appendChild(tr);
        reindexNumbers('step-num');
    }

    function removeRow(btn, classSelector) {
        const row = btn.closest('tr');
        const tbody = row.closest('tbody');
        if (tbody.querySelectorAll('tr').length <= 1) {
            alert('Minimal harus tersisa 1 baris.');
            return;
        }
        row.remove();
        reindexNumbers(classSelector);
    }

    function reindexNumbers(classSelector) {
        const cells = document.querySelectorAll('.' + classSelector);
        cells.forEach((cell, idx) => {
            cell.textContent = idx + 1;
        });
    }

    function toggleRevisionSection(isChecked) {
        const sec = document.getElementById('sectionRevisionDetails');
        const txtDetails = document.getElementById('inputRevisionDetails');
        if (isChecked) {
            sec.style.display = 'block';
            txtDetails.setAttribute('required', 'required');
        } else {
            sec.style.display = 'none';
            txtDetails.removeAttribute('required');
        }
    }
</script>
@endpush

@endsection
