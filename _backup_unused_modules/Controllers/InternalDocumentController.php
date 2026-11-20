<?php

namespace App\Http\Controllers;

use App\Models\InternalDocument;
use App\Services\InternalDocumentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InternalDocumentController extends Controller
{
    /**
     * Tampilan halaman SOP (Standard Operating Procedure)
     */
    public function sopIndex()
    {
        return view('internal_doc.sop');
    }

    /**
     * Tampilan halaman IK (Instruksi Kerja)
     */
    public function ikIndex(Request $request)
    {
        $query = InternalDocument::ik();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('document_number', 'like', "%{$search}%")
                  ->orWhere('title', 'like', "%{$search}%")
                  ->orWhere('process_name', 'like', "%{$search}%");
            });
        }

        if ($process = $request->input('process')) {
            $query->where('process_name', $process);
        }

        $documents = $query->orderBy('document_number')->get();

        $allIk = InternalDocument::ik()->get();
        $totalIk = $allIk->count();
        $totalActive = $allIk->where('status', 'Active')->count();
        $processList = $allIk->pluck('process_name')->unique()->filter()->values();

        return view('internal_doc.ik', compact('documents', 'totalIk', 'totalActive', 'processList'));
    }

    /**
     * Detail IK (Halaman detail seragam Technical Document atau JSON untuk API/AJAX)
     */
    public function ikShow(InternalDocument $document)
    {
        if (request()->wantsJson() || request()->ajax()) {
            return response()->json($document);
        }

        return view('internal_doc.show', ['doc' => $document]);
    }

    /**
     * Tampilan form edit isi dokumen IK
     */
    public function ikEdit(InternalDocument $document)
    {
        return view('internal_doc.edit', ['doc' => $document]);
    }

    /**
     * Simpan pembaruan isi dokumen IK & trigger revisi otomatis jika diaktifkan
     */
    public function ikUpdate(Request $request, InternalDocument $document)
    {
        $request->validate([
            'process_name' => 'nullable|string|max:255',
            'purpose'      => 'nullable|string',
            'scope'        => 'nullable|string',
            'approved_by'  => 'nullable|string|max:100',
            'checked_by'   => 'nullable|string|max:100',
            'prepared_by'  => 'nullable|string|max:100',
        ]);

        $document->process_name = $request->input('process_name', $document->process_name);
        $document->purpose      = $request->input('purpose', $document->purpose);
        $document->scope        = $request->input('scope', $document->scope);
        $document->approved_by  = $request->input('approved_by', $document->approved_by);
        $document->checked_by   = $request->input('checked_by', $document->checked_by);
        $document->prepared_by  = $request->input('prepared_by', $document->prepared_by);

        // 1. Ekstrak Istilah dan Definisi (Section C)
        $rawDefinitions = $request->input('definitions', []);
        $definitions = [];
        if (is_array($rawDefinitions)) {
            foreach ($rawDefinitions as $def) {
                $term = trim($def['term'] ?? '');
                $definition = trim($def['definition'] ?? '');
                if ($term !== '' || $definition !== '') {
                    $definitions[] = [
                        'term'       => $term,
                        'definition' => $definition,
                    ];
                }
            }
        }
        $document->definitions = $definitions;

        // 2. Ekstrak Dokumen Referensi (Section D)
        $rawReferences = $request->input('reference_documents', []);
        $references = [];
        if (is_array($rawReferences)) {
            foreach ($rawReferences as $ref) {
                $name = trim($ref['name'] ?? '');
                $number = trim($ref['number'] ?? '');
                $standard = trim($ref['standard'] ?? '');
                if ($name !== '' || $number !== '' || $standard !== '') {
                    $references[] = [
                        'name'     => $name,
                        'number'   => $number,
                        'standard' => $standard,
                    ];
                }
            }
        }
        $document->reference_documents = $references;

        // 3. Ekstrak Alur Proses & Rincian Langkah Kerja (Halaman 2)
        $rawSteps = $request->input('steps', []);
        $steps = [];
        if (is_array($rawSteps)) {
            $stepIdx = 1;
            foreach ($rawSteps as $st) {
                $title = trim($st['title'] ?? '');
                $description = trim($st['description'] ?? '');
                if ($title !== '' || $description !== '') {
                    $isDecision = !empty($st['is_decision']) && in_array((string)$st['is_decision'], ['1', 'true', 'yes'], true);
                    $steps[] = [
                        'step_number'       => $stepIdx++,
                        'title'             => $title,
                        'description'       => $description,
                        'pic'               => trim($st['pic'] ?? ''),
                        'related_documents' => trim($st['related_documents'] ?? '-'),
                        'is_decision'       => $isDecision,
                        'decision_label'    => $isDecision ? ($st['decision_label'] ?? $title) : null,
                    ];
                }
            }
        }
        $document->steps = $steps;

        // 4. Trigger Revisi Dokumen jika dicentang
        if ($request->boolean('is_revision') && $request->filled('revision_details')) {
            $rawRev = trim($request->input('new_revision', ''));
            $digits = preg_replace('/[^0-9]/', '', $rawRev);
            $cleanRevNum = $digits !== '' ? str_pad($digits, 2, '0', STR_PAD_LEFT) : ($document->revision ?: '01');
            $revPill = str_starts_with(strtolower($rawRev), 'rev') ? $rawRev : 'Rev ' . $cleanRevNum;

            $revDateRaw = $request->input('revision_date', date('Y-m-d'));
            $formattedDate = date('d-M-y', strtotime($revDateRaw));

            $history = $document->change_history ?? [];
            $history[] = [
                'date'     => $formattedDate,
                'revision' => $revPill,
                'details'  => trim($request->input('revision_details')),
            ];

            $document->change_history = $history;
            $document->revision = $cleanRevNum;
            $document->effective_date = date('Y-m-d', strtotime($revDateRaw));
        }

        $document->save();

        return redirect()->route('internal-doc.ik.show', $document)
            ->with('success', "Dokumen IK [{$document->document_number}] berhasil diperbarui.");
    }

    /**
     * Tambah entri catatan riwayat revisi mandiri dari modal detail
     */
    public function ikStoreRevision(Request $request, InternalDocument $document)
    {
        $request->validate([
            'revision' => 'required|string|max:50',
            'date'     => 'required|string',
            'details'  => 'required|string|max:1000',
        ]);

        $rawRev = trim($request->input('revision'));
        $digits = preg_replace('/[^0-9]/', '', $rawRev);
        $cleanRevNum = $digits !== '' ? str_pad($digits, 2, '0', STR_PAD_LEFT) : $rawRev;
        $revPill = str_starts_with(strtolower($rawRev), 'rev') ? $rawRev : 'Rev ' . $cleanRevNum;

        $rawDate = $request->input('date');
        $formattedDate = date('d-M-y', strtotime($rawDate));

        $history = $document->change_history ?? [];
        $history[] = [
            'date'     => $formattedDate,
            'revision' => $revPill,
            'details'  => trim($request->input('details')),
        ];

        $document->change_history = $history;
        $document->revision = $cleanRevNum;
        $document->effective_date = date('Y-m-d', strtotime($rawDate));
        $document->save();

        return redirect()->route('internal-doc.ik.show', $document)
            ->with('success', "Catatan revisi [{$revPill}] berhasil ditambahkan ke riwayat dokumen.");
    }

    /**
     * Upload & parse file Excel IK secara dinamis
     */
    public function ikUpload(Request $request, InternalDocumentService $service)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls|max:20480',
        ], [
            'file.required' => 'File Excel wajib dipilih.',
            'file.mimes'    => 'Format file harus berupa Excel (.xlsx atau .xls).',
            'file.max'      => 'Ukuran file maksimal 20MB.',
        ]);

        $uploadedFile = $request->file('file');
        $originalName = $uploadedFile->getClientOriginalName();
        $storedPath = $uploadedFile->store('internal_documents', 'public');

        try {
            $fullPath = storage_path('app/public/' . $storedPath);
            $doc = $service->importIkFromExcel($fullPath, $originalName, auth()->id());
            $doc->file_path = $storedPath;
            $doc->save();

            return redirect()->route('internal-doc.ik.index')
                ->with('success', "Dokumen Instruksi Kerja [{$doc->document_number}] - {$doc->title} berhasil diimpor & diperbarui secara otomatis!");
        } catch (\Exception $e) {
            return redirect()->route('internal-doc.ik.index')
                ->with('error', 'Gagal memproses file Excel: ' . $e->getMessage());
        }
    }

    /**
     * Download file Excel asli dari dokumen IK
     */
    public function ikDownload(InternalDocument $document)
    {
        if ($document->file_path && Storage::disk('public')->exists($document->file_path)) {
            $path = storage_path('app/public/' . $document->file_path);
            $downloadName = str_replace(['/', '\\', ' '], '_', $document->document_number) . '_' . ($document->original_filename ?: 'IK_Dokumen.xlsx');
            return response()->download($path, $downloadName);
        }

        // Fallback jika file ada di root workspace
        $fallback = base_path('06. IK Penarikan Document Technical (2).xlsx');
        if (file_exists($fallback)) {
            return response()->download($fallback, '06._IK_Penarikan_Document_Technical.xlsx');
        }

        return redirect()->back()->with('error', 'File fisik dokumen belum tersedia untuk diunduh.');
    }

    /**
     * Hapus dokumen IK
     */
    public function ikDestroy(InternalDocument $document)
    {
        if ($document->file_path && Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }

        $docNum = $document->document_number;
        $document->delete();

        return redirect()->route('internal-doc.ik.index')
            ->with('success', "Dokumen IK [{$docNum}] berhasil dihapus.");
    }

    /**
     * Tampilan halaman FORM (Formulir Dokumen Internal)
     */
    public function formIndex()
    {
        return view('internal_doc.form');
    }
}
