<?php

namespace App\Filament\Resources;

use Closure;
use Filament\Forms;
use App\Models\User;
use Filament\Tables;
use Filament\Forms\Get;
use Filament\Infolists;
use App\Models\Category;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\UserProfile;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\MemberResource\Pages;

class MemberResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationLabel = 'ANGGOTA/MEMBER';
    protected static ?string $modelLabel = 'ANGGOTA BARU';
    protected static ?string $pluralModelLabel = 'DAFTAR ANGGOTA';

    // 🔥 Perubahan 1: Batasi siapa yang bisa lihat menu ini
    public static function canViewAny(): bool
    {
        $role = auth()->user()->role;
        // Hanya 'admin' dan 'koordinator' yang bisa lihat
        return $role === 'admin' || $role === 'koordinator';
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Informasi Akun')
                    ->schema([
                        Infolists\Components\TextEntry::make('name')->label('Nama Lengkap'),
                        Infolists\Components\TextEntry::make('email')->label('Email'),
                    ])->columns(2),
                Infolists\Components\Section::make('Data Registrasi')
                    ->relationship('profile')
                    ->schema([
                        Infolists\Components\TextEntry::make('address')->label('Alamat Lengkap')->columnSpanFull(),
                        Infolists\Components\TextEntry::make('regency')->label('Kota / Kabupaten'),
                        Infolists\Components\TextEntry::make('phone')->label('Nomor Telepon'),
                        Infolists\Components\TextEntry::make('profession')->label('Profesi/Produksi'),
                        Infolists\Components\TextEntry::make('business_name')->label('Nama Usaha'),
                        Infolists\Components\TextEntry::make('institution_name')->label('Nama Institusi'),
                        Infolists\Components\TextEntry::make('production_capacity')->label('Kapasitas Produksi (Kg/Ekor)'),
                        Infolists\Components\TextEntry::make('species')->label('Spesies/Olahan'),
                        Infolists\Components\TextEntry::make('document_path')
                            ->label('Dokumen KTP')
                            ->formatStateUsing(fn(?string $state): string => $state ? 'Lihat Dokumen' : 'Tidak ada')
                            ->url(fn(?string $state): ?string => $state ? Storage::url($state) : null, true)
                            ->badge()
                            ->color('info'),
                    ])->columns(2),
            ]);
    }

    // 🔥 Perubahan 2: Filter data yang tampil di tabel berdasarkan role
    public static function getEloquentQuery(): Builder
    {
        $user = auth()->user();
        $query = parent::getEloquentQuery();

        // Admin bisa lihat semua
        if ($user->role === 'admin') {
            return $query;
        }

        // Koordinator cuma lihat wilayahnya
        if ($user->role === 'koordinator') {
            $coordinatorRegency = $user->profile?->regency;

            if (!$coordinatorRegency) {
                // Kalo koordinatornya gak punya wilayah, jangan tampilkan siapa-siapa
                return $query->whereRaw('1 = 0'); // Query aman untuk return 0 hasil
            }

            // Filter member berdasarkan regency koordinator
            // Ini juga akan otomatis nampilin user koordinator itu sendiri
            return $query->whereHas('profile', function (Builder $q) use ($coordinatorRegency) {
                $q->where('regency', $coordinatorRegency);
            });
        }

        // Failsafe, gak seharusnya terjadi karena ada canViewAny()
        return $query->whereRaw('1 = 0');
    }


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Data Akun')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Lengkap')
                            ->required(),
                        Forms\Components\TextInput::make('email')
                            ->label('Email')
                            ->required()
                            ->email(),
                        Forms\Components\Select::make('status')
                            ->label('Status Akun')
                            ->options([
                                'pending' => 'Pending',
                                'active' => 'Active',
                                'rejected' => 'Rejected',
                            ])
                            ->required(),

                        // 🔥 Perubahan 3: Sesuaikan Opsi Role
                        Forms\Components\Select::make('role')
                            ->label('Peran')
                            // Koordinator cuma bisa bikin member
                            ->options(fn(): array => auth()->user()->role === 'admin' ? [
                                'member' => 'Member',
                                'koordinator' => 'Koordinator',
                                'admin' => 'Admin',
                            ] : ['member' => 'Member'])
                            ->default('member') // Otomatis pilih member
                            ->required(),

                        Forms\Components\TextInput::make('password')
                            ->label('Password Default')
                            ->password()
                            ->revealable()
                            ->required(fn(string $operation): bool => $operation === 'create')
                            ->dehydrateStateUsing(fn(string $state): string => Hash::make($state))
                            ->dehydrated(fn(?string $state): bool => filled($state))
                            ->visibleOn('create'),
                        Forms\Components\TextInput::make('password_confirmation')
                            ->label('Konfirmasi Password')
                            ->password()
                            ->revealable()
                            ->required(fn(string $operation): bool => $operation === 'create')
                            ->dehydrated(false)
                            ->visibleOn('create'),
                    ])->columns(2),

                Forms\Components\Section::make('Data Keanggotaan')
                    ->relationship('profile')
                    ->schema([
                        Forms\Components\TextInput::make('member_id')
                            ->label('Nomor Anggota')
                            ->placeholder('Contoh: 4321-10-10-2025')
                            ->maxLength(20)
                            ->unique(ignoreRecord: true)
                            ->helperText('Nomor anggota unik, gunakan format: 4 digit terakhir NIK - Tanggal - Bulan - Tahun')
                            ->required(fn($livewire) => $livewire instanceof \Filament\Resources\Pages\CreateRecord),
                        Forms\Components\DatePicker::make('card_expires_at')
                            ->label('Masa Berlaku Kartu')
                            ->default(now()->addYear())
                            ->required(),
                    ])->columns(2),

                Forms\Components\Section::make('Profil Anggota / Usaha')
                    ->relationship('profile')
                    ->schema([
                        Forms\Components\TextInput::make('address')
                            ->label('Alamat Lengkap')
                            ->maxLength(255),

                        // 🔥 Perubahan 4: Kunci wilayah untuk Koordinator
                        Forms\Components\Select::make('regency')
                            ->label('Kota / Kabupaten di Jawa Barat')
                            ->disabled(fn(): bool => auth()->user()->role === 'koordinator')
                            ->default(fn(): ?string => auth()->user()->role === 'koordinator' ? auth()->user()->profile?->regency : null)
                            ->searchable()
                            ->options([
                                'Kab. Bandung' => 'Kab. Bandung',
                                'Kab. Bandung Barat' => 'Kab. Bandung Barat',
                                'Kab. Bekasi' => 'Kab. Bekasi',
                                'Kab. Bogor' => 'Kab. Bogor',
                                'Kab. Ciamis' => 'Kab. Ciamis',
                                'Kab. Cianjur' => 'Kab. Cianjur',
                                'Kab. Cirebon' => 'Kab. Cirebon',
                                'Kab. Garut' => 'Kab. Garut',
                                'Kab. Indramayu' => 'Kab. Indramayu',
                                'Kab. Karawang' => 'Kab. Karawang',
                                'Kab. Kuningan' => 'Kab. Kuningan',
                                'Kab. Majalengka' => 'Kab. Majalengka',
                                'Kab. Pangandaran' => 'Kab. Pangandaran',
                                'Kab. Purwakarta' => 'Kab. Purwakarta',
                                'Kab. Subang' => 'Kab. Subang',
                                'Kab. Sukabumi' => 'Kab. Sukabumi',
                                'Kab. Sumedang' => 'Kab. Sumedang',
                                'Kab. Tasikmalaya' => 'Kab. Tasikmalaya',
                                'Kota Bandung' => 'Kota Bandung',
                                'Kota Banjar' => 'Kota Banjar',
                                'Kota Bekasi' => 'Kota Bekasi',
                                'Kota Bogor' => 'Kota Bogor',
                                'Kota Cimahi' => 'Kota Cimahi',
                                'Kota Cirebon' => 'Kota Cirebon',
                                'Kota Depok' => 'Kota Depok',
                                'Kota Sukabumi' => 'Kota Sukabumi',
                                'Kota Tasikmalaya' => 'Kota Tasikmalaya',
                            ]),

                        Forms\Components\TextInput::make('phone')
                            ->label('Nomor Telepon'),

                        // 🔥 Ubah profesi/Produksi jadi dropdown reaktif
                        Forms\Components\Select::make('profession')
                            ->label('Profesi/Produksi')
                            ->options([
                                'Konsumsi' => 'Konsumsi',
                                'Benih' => 'Benih',
                                'Guru' => 'Guru',
                                'Dosen' => 'Dosen',
                                'Mahasiswa' => 'Mahasiswa',
                                'Peneliti' => 'Peneliti',
                            ])
                            ->placeholder('Pilih Profesi/Produksi...')
                            ->required()
                            ->live(), // biar field lain langsung adaptasi

                        Forms\Components\TextInput::make('business_name')
                            ->label('Nama Usaha')
                            ->visible(fn(Get $get) => in_array($get('profession'), ['Konsumsi', 'Benih'])),

                        Forms\Components\TextInput::make('institution_name')
                            ->label('Nama Institusi')
                            ->visible(fn(Get $get) => in_array($get('profession'), ['Dosen', 'Guru', 'Mahasiswa', 'Peneliti'])),

                        Forms\Components\TextInput::make('production_capacity')
                            ->label('Kapasitas Produksi (Kg)')
                            ->visible(fn(Get $get) => in_array($get('profession'), ['Konsumsi', 'Benih'])),

                        Forms\Components\Select::make('species')
                            ->label('Spesies / Olahan')
                            ->options(function (Get $get): array {
                                $profession = $get('profession');

                                if ($profession === 'Konsumsi') {
                                    // Ambil dari Kategori Tipe 'Spesies Budidaya'
                                    return Category::where('type', 'Kategori Produk')->pluck('name', 'name')->all();
                                }

                                if ($profession === 'Benih') {
                                    // Ambil dari Kategori Tipe 'Jenis Olahan'
                                    return Category::where('type', 'Kategori Produk')->pluck('name', 'name')->all();
                                }

                                return []; // Kosongin kalo profesinya bukan usaha
                            })
                            ->searchable()
                            ->visible(fn(Get $get) => in_array($get('profession'), ['Konsumsi', 'Benih'])),

                        Forms\Components\FileUpload::make('document_path')
                            ->label('Dokumen KTP')
                            ->directory('documents/ktp')
                            ->preserveFilenames()
                            ->acceptedFileTypes(['application/pdf', 'image/*']),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable()->wrap(),
                Tables\Columns\TextColumn::make('profile.member_id')->label('Nomor Anggota')->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'pending' => 'warning',
                        'active' => 'success',
                        'rejected' => 'danger',
                    }),
                Tables\Columns\ToggleColumn::make('profile.is_recommended')
                    ->label('Rekomendasikan')
                    ->disabled(fn(User $record) => !$record->profile?->business_name),
            ])
            ->filters([
                // 🔥 Perubahan 5: Tambah Koordinator di Filter & update query logic
                Tables\Filters\SelectFilter::make('role_or_profession')
                    ->label('Jenis Anggota')
                    ->options([
                        'admin' => 'Admin',
                        'koordinator' => 'Koordinator', // <-- Ditambahkan
                        'Konsumsi' => 'Konsumsi',
                        'Benih' => 'Benih',
                        'Peneliti' => 'Peneliti',
                        'Guru' => 'Guru',
                        'Dosen' => 'Dosen',
                        'Mahasiswa' => 'Mahasiswa',
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        $value = $data['value'] ?? null;
                        if (empty($value)) return $query;
                        // Logika query diubah untuk handle 'admin' dan 'koordinator'
                        if (in_array($value, ['admin', 'koordinator'])) {
                            return $query->where('role', $value);
                        }
                        return $query->whereHas('profile', fn(Builder $q) => $q->where('profession', $value));
                    }),

                // 🔥 Perubahan 6: Tambah Filter Wilayah (hanya untuk Admin)
                Tables\Filters\SelectFilter::make('regency')
                    ->label('Wilayah')
                    ->searchable()
                    ->options([
                        'Kab. Bandung' => 'Kab. Bandung',
                        'Kab. Bandung Barat' => 'Kab. Bandung Barat',
                        'Kab. Bekasi' => 'Kab. Bekasi',
                        'Kab. Bogor' => 'Kab. Bogor',
                        'Kab. Ciamis' => 'Kab. Ciamis',
                        'Kab. Cianjur' => 'Kab. Cianjur',
                        'Kab. Cirebon' => 'Kab. Cirebon',
                        'Kab. Garut' => 'Kab. Garut',
                        'Kab. Indramayu' => 'Kab. Indramayu',
                        'Kab. Karawang' => 'Kab. Karawang',
                        'Kab. Kuningan' => 'Kab. Kuningan',
                        'Kab. Majalengka' => 'Kab. Majalengka',
                        'Kab. Pangandaran' => 'Kab. Pangandaran',
                        'Kab. Purwakarta' => 'Kab. Purwakarta',
                        'Kab. Subang' => 'Kab. Subang',
                        'Kab. Sukabumi' => 'Kab. Sukabumi',
                        'Kab. Sumedang' => 'Kab. Sumedang',
                        'Kab. Tasikmalaya' => 'Kab. Tasikmalaya',
                        'Kota Bandung' => 'Kota Bandung',
                        'Kota Banjar' => 'Kota Banjar',
                        'Kota Bekasi' => 'Kota Bekasi',
                        'Kota Bogor' => 'Kota Bogor',
                        'Kota Cimahi' => 'Kota Cimahi',
                        'Kota Cirebon' => 'Kota Cirebon',
                        'Kota Depok' => 'Kota Depok',
                        'Kota Sukabumi' => 'Kota Sukabumi',
                        'Kota Tasikmalaya' => 'Kota Tasikmalaya',
                    ])
                    // Filter ini hanya muncul untuk admin
                    ->visible(fn(): bool => auth()->user()->role === 'admin')
                    ->query(function (Builder $query, array $data): Builder {
                        $value = $data['value'] ?? null;
                        if (empty($value)) return $query;
                        // Cukup filter berdasarkan relasi profile
                        return $query->whereHas('profile', fn(Builder $q) => $q->where('regency', $value));
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()->label('Lihat Detail'),
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('approve')
                    ->label('Approve')
                    ->color('success')
                    ->icon('heroicon-o-check-circle')
                    ->form([
                        Forms\Components\Placeholder::make('document_preview')
                            ->label('Dokumen Registrasi')
                            ->content(fn(User $record) => new HtmlString("<a href='" . Storage::url($record->profile?->document_path) . "' target='_blank' class='text-primary-600 hover:underline font-bold'>Klik di sini untuk melihat dokumen</a>")),
                        Forms\Components\Checkbox::make('is_verified')->label('Saya sudah memverifikasi dokumen.')->live(),
                        Forms\Components\Checkbox::make('has_paid')->label('Sudah melakukan pembayaran iuran.')->live(),
                        Forms\Components\Placeholder::make('member_id_guide')->label('Panduan Nomor Anggota')->content('Format: 4 Digit Terakhir NIK - Tanggal - Bulan - Tahun'),
                        Forms\Components\TextInput::make('member_id')
                            ->label('Nomor Kartu Anggota')
                            ->placeholder('Contoh: 4321-01-10-2025')
                            ->required()
                            ->disabled(fn(Get $get): bool => !$get('is_verified') || !$get('has_paid'))
                            ->rule(fn() => function (string $attribute, $value, Closure $fail) {
                                $existingProfile = UserProfile::where('member_id', $value)->first();
                                if ($existingProfile) {
                                    $fail("Nomor anggota '{$value}' telah digunakan oleh: {$existingProfile->user->name}. Harap ganti kombinasi 4 digit awal.");
                                }
                            }),
                        Forms\Components\DatePicker::make('card_expires_at')
                            ->label('Kartu Berlaku Sampai')
                            ->default(now()->addYear())
                            ->required()
                            ->disabled(fn(Get $get): bool => !$get('is_verified') || !$get('has_paid')),
                    ])
                    ->action(function (User $record, array $data) {
                        $record->profile()->update([
                            'member_id' => $data['member_id'],
                            'card_expires_at' => $data['card_expires_at'],
                        ]);
                        $record->update(['status' => 'active']);
                    })
                    ->visible(fn(User $record): bool => $record->status === 'pending'),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMembers::route('/'),
        ];
    }
}
