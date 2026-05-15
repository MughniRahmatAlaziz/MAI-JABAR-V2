<?php

namespace App\Imports;

use App\Models\Production;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class ProductionReportImport implements ToCollection, WithHeadingRow, WithValidation
{
    protected $koordinator;

    public function __construct()
    {
        $this->koordinator = Auth::user();
    }

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            // Cari anggota berdasarkan email
            $member = User::where('email', $row['email_anggota_wajib_diisi'])->first();

            // Hanya proses jika anggota ditemukan dan berada di wilayah koordinator
            if ($member && $member->profile?->regency === $this->koordinator->coordinator_regency) {
                Production::create([
                    'user_id' => $member->id,
                    'species' => $row['spesies_olahan_wajib_diisi'],
                    'quantity_in_kg' => $row['jumlah_produksi_kg_wajib_diisi'],
                ]);
            }
        }
    }

    // Aturan validasi untuk setiap baris di file Excel
    public function rules(): array
    {
        return [
            '*.email_anggota_wajib_diisi' => ['required', 'email', 'exists:users,email'],
            '*.spesies_olahan_wajib_diisi' => ['required', 'string'],
            '*.jumlah_produksi_kg_wajib_diisi' => ['required', 'numeric'],
        ];
    }
}
