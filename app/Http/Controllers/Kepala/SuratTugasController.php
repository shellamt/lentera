<?php

namespace App\Http\Controllers\Kepala;

use App\Http\Controllers\Upt\SuratTugasController as UptSuratTugasController;
use App\Models\SuratTugas;
use App\Services\WordExportService;
use Illuminate\Http\Request;

class SuratTugasController extends UptSuratTugasController
{
    public function cetakWord(Request $request, $id, WordExportService $wordExportService)
    {
        $format = in_array($request->get('format'), ['manual', 'srikandi'])
            ? $request->get('format')
            : 'manual';

        $suratTugas = SuratTugas::with(['teknisis.user', 'pengaduans', 'dibuatOleh'])->findOrFail($id);

        return $wordExportService->generateSuratTugas($suratTugas, $format);
    }
}
