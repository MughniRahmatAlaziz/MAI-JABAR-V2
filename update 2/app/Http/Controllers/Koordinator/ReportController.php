<?php

namespace App\Http\Controllers\Koordinator;

use App\Exports\ProductionReportTemplateExport;
use App\Http\Controllers\Controller;
use App\Imports\ProductionReportImport;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException;

class ReportController extends Controller
{
    /**
     * Menghasilkan dan mengunduh file template Excel.
     */
    public function downloadTemplate()
    {
        /** @var \App\Models\User $koordinator */
        $koordinator = Auth::user();
        $koordinatorRegency = $koordinator->profile?->regency; // 🔥 FIX 1

        // Ambil data anggota di wilayah koordinator untuk dijadikan contoh di template
        $members = User::where('role', 'member')
            ->whereHas('profile', fn($q) => $q->where('regency', $koordinatorRegency)) // 🔥 FIX 2
            ->with('profile')
            ->get();

        // Siapkan data contoh untuk file Excel
        $sampleData = $members->map(function ($member) {
            return [
                'Nama Anggota' => $member->name,
                'Email Anggota (Wajib Diisi)' => $member->email,
                'Alamat Lengkap' => $member->profile?->address,
                'Spesies / Olahan (Wajib Diisi)' => '', // Dikosongkan untuk diisi koordinator
                'Jumlah Produksi (Kg) (Wajib Diisi)' => '', // Dikosongkan
            ];
        })->toArray();

        return Excel::download(new ProductionReportTemplateExport($sampleData), 'template_laporan_produksi.xlsx');
    }

    /**
     * Menangani upload file Excel laporan produksi.
     */
    public function uploadReport(Request $request)
    {
        $request->validate([
            'report_file' => ['required', 'file', 'mimes:xlsx'],
        ]);

        try {
            Excel::import(new ProductionReportImport, $request->file('report_file'));
        } catch (ValidationException $e) {
            $failures = $e->failures();
            $errorMessages = [];
            // Format pesan error agar lebih mudah dibaca
            foreach ($failures as $failure) {
                $errorMessages[] = "Baris " . $failure->row() . ": " . implode(', ', $failure->errors()) . " (Nilai: '" . $failure->values()[$failure->attribute()] . "')";
            }
            return back()->withErrors(['report_file' => $errorMessages]);
        }

        return redirect()->route('koordinator.dashboard')->with('status', 'Laporan produksi berhasil di-upload dan diproses!');
    }
}
