<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\SiteStatistic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentStreamController extends Controller
{
    /**
     * Securely stream PDF document directly to browser (inline view).
     */
    public function stream(Request $request, int|string $id): Response|StreamedResponse|RedirectResponse
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $document = Document::with(['category', 'user'])->findOrFail($id);

        // Verify physical file exists in private disk
        if (! Storage::disk('local')->exists($document->file_path)) {
            abort(404, 'Berkas fisik dokumen tidak ditemukan di penyimpanan server.');
        }

        // Increment statistics
        $document->increment('views_count');
        SiteStatistic::incrementStat('total_document_views');

        $fileSize = Storage::disk('local')->size($document->file_path);
        $mimeType = $document->mime_type ?: 'application/pdf';
        $safeFileName = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $document->title).'.pdf';

        // Stream file directly with security headers
        return new StreamedResponse(function () use ($document) {
            $stream = Storage::disk('local')->readStream($document->file_path);
            if ($stream) {
                fpassthru($stream);
                if (is_resource($stream)) {
                    fclose($stream);
                }
            }
        }, 200, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="'.$safeFileName.'"',
            'Content-Length' => $fileSize,
            'Cache-Control' => 'private, no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Download document with verification.
     */
    public function download(Request $request, int|string $id): StreamedResponse|Response|RedirectResponse
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $document = Document::findOrFail($id);

        if (! Storage::disk('local')->exists($document->file_path)) {
            abort(404, 'Berkas fisik dokumen tidak ditemukan.');
        }

        $document->increment('downloads_count');
        SiteStatistic::incrementStat('total_document_downloads');

        $fileSize = Storage::disk('local')->size($document->file_path);
        $safeFileName = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $document->title).'.pdf';

        return new StreamedResponse(function () use ($document) {
            $stream = Storage::disk('local')->readStream($document->file_path);
            if ($stream) {
                fpassthru($stream);
                if (is_resource($stream)) {
                    fclose($stream);
                }
            }
        }, 200, [
            'Content-Type' => $document->mime_type ?: 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$safeFileName.'"',
            'Content-Length' => $fileSize,
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
