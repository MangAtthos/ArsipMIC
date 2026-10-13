<?php

namespace App\Http\Controllers;

use App\Models\AccessToken;
use App\Models\Document;
use App\Models\SiteStatistic;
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
    public function stream(Request $request, int|string $id): Response|StreamedResponse
    {
        $document = Document::with(['criteria', 'category'])->findOrFail($id);

        // Security check if document is locked
        if ($document->is_locked) {
            $isAuthorized = false;

            // 1. Check if logged-in admin
            if (Auth::check()) {
                $isAuthorized = true;
            }

            // 2. Check token in query parameter (e.g. ?token=MIC-XXXX)
            if (!$isAuthorized && $request->filled('token')) {
                $tokenStr = strtoupper(trim($request->query('token')));
                $token = AccessToken::where('token', $tokenStr)->first();
                if ($token && $token->isValid()) {
                    $isAuthorized = true;
                    // Record usage if not already recorded in this request
                    $token->increment('used_count');
                    $token->update(['last_used_at' => now()]);
                    
                    // Also store into session
                    $authorized = $request->session()->get('authorized_tokens', []);
                    if (!in_array($token->token, $authorized)) {
                        $authorized[] = $token->token;
                        $request->session()->put('authorized_tokens', $authorized);
                    }
                }
            }

            // 3. Check active tokens stored in session
            if (!$isAuthorized && $request->session()->has('authorized_tokens')) {
                $authorizedSessionTokens = (array) $request->session()->get('authorized_tokens', []);
                if (!empty($authorizedSessionTokens)) {
                    $validCount = AccessToken::whereIn('token', $authorizedSessionTokens)
                        ->where('is_revoked', false)
                        ->where('expires_at', '>', now())
                        ->count();
                    if ($validCount > 0) {
                        $isAuthorized = true;
                    }
                }
            }

            // If unauthorized, return 403 with friendly page or message
            if (!$isAuthorized) {
                return response()->view('errors.document-locked', [
                    'document' => $document,
                    'message' => 'Dokumen ini diproteksi ketat oleh Pesantren. Anda memerlukan Token Akses Asesor yang valid dan belum kedaluwarsa untuk membuka berkas ini.'
                ], 403);
            }
        }

        // Verify physical file exists in private disk
        if (!Storage::disk('local')->exists($document->file_path)) {
            abort(404, 'Berkas fisik dokumen tidak ditemukan di penyimpanan server.');
        }

        // Increment statistics
        $document->increment('views_count');
        SiteStatistic::incrementStat('total_document_views');

        $fileSize = Storage::disk('local')->size($document->file_path);
        $mimeType = $document->mime_type ?: 'application/pdf';
        $safeFileName = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $document->title) . '.pdf';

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
            'Content-Disposition' => 'inline; filename="' . $safeFileName . '"',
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
    public function download(Request $request, int|string $id): StreamedResponse|Response
    {
        $document = Document::findOrFail($id);

        if ($document->is_locked && !Auth::check()) {
            $tokenStr = strtoupper(trim($request->query('token', '')));
            $hasValidToken = false;

            if ($tokenStr) {
                $token = AccessToken::where('token', $tokenStr)->first();
                if ($token && $token->isValid()) {
                    $hasValidToken = true;
                    $token->increment('used_count');
                    $token->update(['last_used_at' => now()]);

                    // Store token into session to unlock ALL documents for this session
                    $authorized = (array) $request->session()->get('authorized_tokens', []);
                    if (!in_array($token->token, $authorized)) {
                        $authorized[] = $token->token;
                        $request->session()->put('authorized_tokens', $authorized);
                    }
                }
            }

            if (!$hasValidToken && $request->session()->has('authorized_tokens')) {
                $authorized = (array) $request->session()->get('authorized_tokens', []);
                $hasValidToken = AccessToken::whereIn('token', $authorized)
                    ->where('is_revoked', false)
                    ->where('expires_at', '>', now())
                    ->exists();
            }

            if (!$hasValidToken) {
                return response()->view('errors.document-locked', [
                    'document' => $document,
                    'message' => 'Dokumen terkunci. Masukkan token akses yang sah untuk mengunduh.'
                ], 403);
            }
        }

        if (!Storage::disk('local')->exists($document->file_path)) {
            abort(404, 'Berkas fisik dokumen tidak ditemukan.');
        }

        $document->increment('downloads_count');
        SiteStatistic::incrementStat('total_document_downloads');

        $fileSize = Storage::disk('local')->size($document->file_path);
        $safeFileName = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $document->title) . '.pdf';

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
            'Content-Disposition' => 'attachment; filename="' . $safeFileName . '"',
            'Content-Length' => $fileSize,
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
