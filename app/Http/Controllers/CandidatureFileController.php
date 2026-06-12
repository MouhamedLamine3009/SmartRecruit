<?php

namespace App\Http\Controllers;

use App\Models\Candidature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CandidatureFileController extends Controller
{
    public function downloadCv(Request $request, Candidature $candidature)
    {
        if (!$candidature->cv_path) {
            abort(404);
        }

        $absolutePath = Storage::disk('private')->path($candidature->cv_path);

        if (!file_exists($absolutePath)) {
            abort(404);
        }

        $fileName = pathinfo($candidature->cv_path, PATHINFO_FILENAME);
        $extension = pathinfo($candidature->cv_path, PATHINFO_EXTENSION) ?: 'pdf';

        $mimeType = Storage::disk('private')->mimeType($candidature->cv_path) ?? 'application/pdf';

        return response()->file($absolutePath, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'attachment; filename="' . ($fileName . '.' . $extension) . '"',
        ]);
    }

    public function previewCv(Request $request, Candidature $candidature)
    {
        if (!$candidature->cv_path) {
            abort(404);
        }

        $absolutePath = Storage::disk('private')->path($candidature->cv_path);

        if (!file_exists($absolutePath)) {
            abort(404);
        }

        $fileName = pathinfo($candidature->cv_path, PATHINFO_FILENAME);
        $extension = pathinfo($candidature->cv_path, PATHINFO_EXTENSION) ?: 'pdf';

        $mimeType = Storage::disk('private')->mimeType($candidature->cv_path) ?? 'application/pdf';

        return response()->file($absolutePath, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . ($fileName . '.' . $extension) . '"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, max-age=0, must-revalidate',
        ]);
    }


    public function downloadLettre(Request $request, Candidature $candidature)
    {
        if (!$candidature->lettre_motivation_path) {
            abort(404);
        }

        $absolutePath = storage_path('app/private/' . ltrim($candidature->lettre_motivation_path, '/\\'));

        if (!file_exists($absolutePath)) {
            abort(404);
        }

        $fileName = pathinfo($candidature->lettre_motivation_path, PATHINFO_FILENAME);
        $extension = pathinfo($candidature->lettre_motivation_path, PATHINFO_EXTENSION) ?: 'pdf';

        $mimeType = Storage::disk('private')->mimeType($candidature->lettre_motivation_path) ?? 'application/pdf';

        return response()->file($absolutePath, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'attachment; filename="' . ($fileName . '.' . $extension) . '"',
        ]);
    }

    public function previewLettre(Request $request, Candidature $candidature)
    {
        if (!$candidature->lettre_motivation_path) {
            abort(404);
        }

        $absolutePath = storage_path('app/private/' . ltrim($candidature->lettre_motivation_path, '/\\'));

        if (!file_exists($absolutePath)) {
            abort(404);
        }

        $fileName = pathinfo($candidature->lettre_motivation_path, PATHINFO_FILENAME);
        $extension = pathinfo($candidature->lettre_motivation_path, PATHINFO_EXTENSION) ?: 'pdf';

        $mimeType = Storage::disk('private')->mimeType($candidature->lettre_motivation_path) ?? 'application/pdf';

        return response()->file($absolutePath, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . ($fileName . '.' . $extension) . '"',
        ]);
    }
}

