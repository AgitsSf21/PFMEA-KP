<?php

namespace App\Services;

use App\Models\User;
use App\Models\DfmeaHeader;
use App\Models\PfmeaHeader;
use App\Models\QcpcHeader;
use App\Mail\DocumentChangedAfterApprovalNotification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class DocumentChangeNotificationService
{
    /**
     * Kirim notifikasi email perubahan dokumen yang telah Full Approved ke admin/PIC terkait.
     *
     * @param mixed $doc Instance Header Dokumen (DfmeaHeader | PfmeaHeader | QcpcHeader)
     * @param string $portalType 'DFMEA' | 'PFMEA' | 'QCPC'
     * @param string $changeType Kategori perubahan (misal: 'Pembaruan Data Header', 'Pembaruan Baris Analisis', 'Riwayat Revisi')
     * @param string|null $notes Deskripsi tambahan / catatan revisi
     * @return void
     */
    public static function notifyOnDocumentChange($doc, string $portalType, string $changeType, ?string $notes = null): void
    {
        try {
            // 0. Cek toggle: apakah email notifikasi saat edit dokumen diaktifkan? (Default: OFF / False)
            if (!config('services.document_change_notification.enabled', env('ENABLE_DOC_CHANGE_NOTIFICATION', false))) {
                Log::info("[DocChangeNotification] Notifikasi email perubahan dokumen {$portalType} #{$doc->id} dilewati (fitur dinonaktifkan sementara via config).");
                return;
            }

            // 1. Validasi status: Dokumen WAJIB sudah berstatus approved (Full Approved)
            $status = strtolower($doc->approval_status ?? $doc->status ?? '');
            if ($status !== 'approved') {
                return;
            }

            $editor = auth()->user() ?? User::find($doc->created_by) ?? User::first();
            $recipients = self::resolveRecipients($doc, $portalType, $editor);

            if (empty($recipients)) {
                Log::info("[DocChangeNotification] Tidak ada penerima valid untuk {$portalType} #{$doc->id}");
                return;
            }

            // Generate link dokumen
            $docUrl = match ($portalType) {
                'DFMEA' => route('dfmea.show', $doc->id),
                'PFMEA' => route('pfmea.show', $doc->id),
                'QCPC'  => route('qcpc.show', $doc->id),
                default => url('/'),
            };

            $docNumber = $doc->document_number ?? $doc->pfmea_number ?? ('DOC-' . $doc->id);

            // Kirim email ke setiap penerima
            foreach ($recipients as $recipient) {
                if (empty($recipient->email) || !filter_var($recipient->email, FILTER_VALIDATE_EMAIL)) {
                    continue;
                }

                try {
                    Mail::to($recipient->email)->send(
                        new DocumentChangedAfterApprovalNotification(
                            $portalType,
                            $doc,
                            $editor,
                            $changeType,
                            $notes,
                            $recipient,
                            $docUrl
                        )
                    );
                    Log::info("[DocChangeNotification] Email perubahan {$portalType} #{$docNumber} terkirim ke: {$recipient->email} ({$recipient->name})");
                } catch (\Throwable $mailErr) {
                    Log::error("[DocChangeNotification] Gagal kirim email ke {$recipient->email}: " . $mailErr->getMessage());
                }
            }
        } catch (\Throwable $e) {
            Log::error("[DocChangeNotification] Kesalahan service notifikasi {$portalType}: " . $e->getMessage());
        }
    }

    /**
     * Kumpulkan daftar user penerima berdasarkan jenis portal dan dokumen turunan.
     */
    protected static function resolveRecipients($doc, string $portalType, $editor): array
    {
        $targetUsernames = [];
        $extraUserIds = [];

        // Pemetaan PIC & Checker untuk masing-masing modul
        $dfmeaCheckerUsernames = ['pembuat_dfmea', 'penyetuju_dfmea1', 'penyetuju_dfmea2', 'ridwan.m', 'antony'];
        $pfmeaPicUsernames     = ['pembuat_pfmea', 'penyetuju_pfmea1', 'hadiid.p', 'dedy.s', 'irfina.f'];
        $qcpcPicUsernames      = ['pembuat_qcpc', 'penyetuju_qcpc1', 'penyetuju_qcpc2', 'ghradika.a', 'm.andika', 'teguh.n', 'agung.b'];

        if ($portalType === 'DFMEA') {
            // DFMEA Berubah -> Kirim ke Tim PFMEA + Tim QCPC + Tim DFMEA
            $targetUsernames = array_merge($pfmeaPicUsernames, $qcpcPicUsernames, $dfmeaCheckerUsernames);

            // Pembuat DFMEA
            if ($doc->created_by) $extraUserIds[] = $doc->created_by;

            // Jika ada PFMEA turunan yang sudah dibuat dari DFMEA ini
            $childPfmeas = PfmeaHeader::where('dfmea_header_id', $doc->id)->get();
            foreach ($childPfmeas as $cpf) {
                if ($cpf->created_by) $extraUserIds[] = $cpf->created_by;
                // Jika PFMEA turunan punya QCPC
                $childQcpcs = QcpcHeader::where('pfmea_header_id', $cpf->id)->get();
                foreach ($childQcpcs as $cqc) {
                    if ($cqc->created_by) $extraUserIds[] = $cqc->created_by;
                }
            }
        } elseif ($portalType === 'PFMEA') {
            // PFMEA Berubah -> Kirim ke Tim QCPC + Tim DFMEA + Tim PFMEA
            $targetUsernames = array_merge($qcpcPicUsernames, $dfmeaCheckerUsernames, ['dedy.s', 'irfina.f']);

            if ($doc->created_by) $extraUserIds[] = $doc->created_by;

            // Induk DFMEA
            if ($doc->dfmea_header_id) {
                $parentDfmea = DfmeaHeader::find($doc->dfmea_header_id);
                if ($parentDfmea && $parentDfmea->created_by) $extraUserIds[] = $parentDfmea->created_by;
            }

            // Turunan QCPC
            $childQcpcs = QcpcHeader::where('pfmea_header_id', $doc->id)->get();
            foreach ($childQcpcs as $cqc) {
                if ($cqc->created_by) $extraUserIds[] = $cqc->created_by;
            }
        } elseif ($portalType === 'QCPC') {
            // QCPC Berubah -> Kirim ke Tim PFMEA + Tim DFMEA + Tim QCPC
            $targetUsernames = array_merge($pfmeaPicUsernames, $dfmeaCheckerUsernames, ['teguh.n', 'agung.b']);

            if ($doc->created_by) $extraUserIds[] = $doc->created_by;

            // Induk PFMEA
            if ($doc->pfmea_header_id) {
                $parentPfmea = PfmeaHeader::find($doc->pfmea_header_id);
                if ($parentPfmea) {
                    if ($parentPfmea->created_by) $extraUserIds[] = $parentPfmea->created_by;
                    if ($parentPfmea->dfmea_header_id) {
                        $parentDfmea = DfmeaHeader::find($parentPfmea->dfmea_header_id);
                        if ($parentDfmea && $parentDfmea->created_by) $extraUserIds[] = $parentDfmea->created_by;
                    }
                }
            }
        }

        // Ambil user dari database
        $usersFromUsername = User::whereIn('username', array_unique($targetUsernames))->get();
        $usersFromId       = User::whereIn('id', array_unique(array_filter($extraUserIds)))->get();

        $allUsers = $usersFromUsername->concat($usersFromId)->unique('id');

        // Saring penerima
        $validRecipients = [];
        $editorId = $editor ? $editor->id : 0;

        foreach ($allUsers as $u) {
            // 1. Lewati pembuat aksi edit (tidak kirim ke diri sendiri)
            if ($u->id === $editorId) {
                continue;
            }

            // 2. Lewati ajisatu / admin sesuai permintaan user
            if (in_array(strtolower($u->username), ['ajisatu', 'admin'], true) || strtolower($u->email) === 'admin@gmail.com') {
                continue;
            }

            // 3. Pastikan email tidak kosong
            if (!empty($u->email)) {
                $validRecipients[$u->email] = $u;
            }
        }

        return array_values($validRecipients);
    }
}
