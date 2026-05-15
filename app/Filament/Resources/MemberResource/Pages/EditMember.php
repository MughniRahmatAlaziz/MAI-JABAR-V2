<?php

namespace App\Filament\Resources\MemberResource\Pages;

use App\Filament\Resources\MemberResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMember extends EditRecord
{
    protected static string $resource = MemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $profession = $data['profile']['profession'] ?? null;

        if (in_array($profession, ['Pembudidaya', 'Pengolah'])) {
            $data['profile']['institution_name'] = null;
        }

        if (in_array($profession, ['Guru','Dosen','Mahasiswa', 'Peneliti'])) {
            $data['profile']['business_name'] = null;
            $data['profile']['production_capacity'] = null;
            $data['profile']['species'] = null;
        }

        // Safety: biar kalau user edit, flag rekomendasi gak ilang
        $data['profile']['is_recommended'] = $data['profile']['is_recommended'] ?? false;

        return $data;
    }
}
