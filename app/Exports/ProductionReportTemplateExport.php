<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ProductionReportTemplateExport implements FromArray, WithHeadings
{
    protected $members;

    // Ambil data anggota dari controller
    public function __construct(array $members)
    {
        $this->members = $members;
    }

    // Definisikan header kolom sesuai permintaan Anda
    public function headings(): array
    {
        return [
            'Nama Anggota',
            'Email Anggota (Wajib Diisi)',
            'Alamat Lengkap',
            'Spesies / Olahan (Wajib Diisi)',
            'Jumlah Produksi (Kg) (Wajib Diisi)',
        ];
    }

    // Siapkan data contoh untuk diisi di template
    public function array(): array
    {
        return $this->members;
    }
}
