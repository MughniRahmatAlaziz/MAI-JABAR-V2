<?php

namespace App\Filament\Resources\MemberResource\Pages;

use App\Filament\Resources\MemberResource;
use Filament\Resources\Pages\CreateRecord;

class CreateMember extends CreateRecord
{
    protected static string $resource = MemberResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $profession = $data['profile']['profession'] ?? null;

        // Reset otomatis kalau profesinya non-bisnis
        if (in_array($profession, ['Pembudidaya', 'Pengolah'])) {
            $data['profile']['institution_name'] = null;
        }

        if (in_array($profession, ['Guru','Dosen','Mahasiswa', 'Peneliti'])) {
            $data['profile']['business_name'] = null;
            $data['profile']['production_capacity'] = null;
            $data['profile']['species'] = null;
        }

        // Default rekomendasi = false waktu create
        $data['profile']['is_recommended'] = $data['profile']['is_recommended'] ?? false;

        return $data;
    }
}
