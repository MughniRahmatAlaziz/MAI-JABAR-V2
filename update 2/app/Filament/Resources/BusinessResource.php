<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BusinessResource\Pages;
use App\Models\Business;
use App\Models\Category;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class BusinessResource extends Resource
{
    protected static ?string $model = Business::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-storefront';
    protected static ?string $navigationLabel = 'DAFTAR USAHA';
    protected static ?string $modelLabel = 'USAHA BARU';
    protected static ?string $pluralModelLabel = 'USAHA';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')->relationship('user', 'name')->searchable()->required()->label('Pemilik Usaha'),
                Forms\Components\TextInput::make('name')->required()->maxLength(255)->label('Nama Usaha'),
                Forms\Components\Select::make('type')->required()->options(['Konsumsi' => 'Konsumsi', 'Benih' => 'Benih'])->label('Tipe Usaha'),
                Forms\Components\Select::make('status')->required()->options(['pending' => 'Pending', 'active' => 'Active', 'rejected' => 'Rejected'])->default('pending'),
                Forms\Components\Select::make('regency')
                    ->label('Kota / Kabupaten')->searchable()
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
                    ])->required(),
                Forms\Components\Textarea::make('address')->required()->columnSpanFull()->label('Alamat Lengkap'),
                Forms\Components\Select::make('categories')
                    ->relationship(
                        'categories',
                        'name',
                        modifyQueryUsing: fn(Builder $query, Forms\Get $get) =>
                        $get('type') === 'Konsumsi' ? $query->where('type', 'Kategori Produk') : $query->where('type', 'Kategori Produk')
                    )
                    ->multiple()->preload()->searchable()->label('Kategori Produk'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Nama Usaha')->searchable()->wrap(),
                Tables\Columns\TextColumn::make('user.name')->label('Pemilik')->searchable(),
                Tables\Columns\TextColumn::make('regency')->label('Lokasi')->searchable(),
                Tables\Columns\TextColumn::make('type')->label('Tipe')->badge(),
                Tables\Columns\TextColumn::make('status')->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'pending' => 'warning',
                        'active' => 'success',
                        'rejected' => 'danger',
                    }),
                Tables\Columns\ToggleColumn::make('is_recommended')
                    ->label('Direkomendasikan')
                    ->disabled(fn(Business $record): bool => $record->status !== 'active'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')->options(['pending' => 'Pending', 'active' => 'Active', 'rejected' => 'Rejected']),

                // --- BAGIAN YANG DIPERBAIKI ---
                Tables\Filters\SelectFilter::make('regency')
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
                // -----------------------------

                Tables\Filters\TernaryFilter::make('is_recommended')->label('Status Rekomendasi'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('approve')
                    ->label('Approve')->color('success')->icon('heroicon-o-check-circle')
                    ->action(fn(Business $record) => $record->update(['status' => 'active']))
                    ->visible(fn(Business $record): bool => $record->status === 'pending'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBusinesses::route('/'),
            'create' => Pages\CreateBusiness::route('/create'),
            'edit' => Pages\EditBusiness::route('/{record}/edit'),
        ];
    }
}
