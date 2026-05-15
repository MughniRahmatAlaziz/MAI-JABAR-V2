<?php

namespace App\Filament\Pages;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

class PengaturanWebsite extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static string $view = 'filament.pages.pengaturan-website';
    protected static ?string $title = 'NOMOR WHATSAPP';

    public ?array $data = [];

    public function mount(): void
    {
        // Ambil data dari file config
        $this->form->fill([
            'whatsapp_number' => config('settings.whatsapp_number'),
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Kontak')
                    ->schema([
                        Forms\Components\TextInput::make('whatsapp_number')
                            ->label('Nomor WhatsApp Admin (untuk Pesanan)')
                            ->placeholder('6281234567890')
                            ->helperText('Gunakan format internasional tanpa tanda + atau spasi, contoh: 6281234567890')
                            ->required(),
                    ])
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        // Simpan ke file config
        $configPath = config_path('settings.php');
        $config = File::exists($configPath) ? include $configPath : [];
        $config['whatsapp_number'] = $data['whatsapp_number'];

        File::put($configPath, '<?php return ' . var_export($config, true) . ';');

        // Hapus cache config agar perubahan langsung aktif
        Artisan::call('config:clear');

        $this->dispatch('saved');
    }
}
