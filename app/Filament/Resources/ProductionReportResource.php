<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductionReportResource\Pages;
use App\Models\Production;
use App\Models\Category;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProductionReportResource extends Resource
{
    protected static ?string $model = Production::class;

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar-square';
    protected static ?string $navigationLabel = 'LAPORAN PRODUKSI';
    protected static ?string $modelLabel = 'LAPORAN PRODUKSI';
    protected static ?string $pluralModelLabel = 'LAPORAN PRODUKSI';

    // public static function canCreate(): bool { return false; }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->label('Nama Anggota')
                    ->live(), // 🔥 4. Tambahin ->live() di sini

                // 🔥 5. INI YANG DIUBAH BRO
                Forms\Components\Select::make('species')
                    ->required()
                    ->label('Species/Produk')
                    ->searchable()
                    ->preload() // preload() penting buat halaman edit
                    ->options(function (Get $get): array {
                        $userId = $get('user_id');
                        if (!$userId) {
                            return []; // Kosong kalo belum pilih user
                        }

                        // Ambil data user beserta profile-nya
                        $user = User::with('profile')->find($userId);
                        $profession = $user->profile?->profession;

                        // Logika ini ngikutin MemberResource.php yang tadi
                        if ($profession === 'Konsumsi') {
                            return Category::where('type', 'Kategori Produk')->pluck('name', 'name')->all();
                        }

                        if ($profession === 'Benih') {
                            return Category::where('type', 'Kategori Produk')->pluck('name', 'name')->all();
                        }

                        // Kalo user-nya (misal: admin/peneliti) gak punya
                        // profesi usaha, dropdown-nya bakal kosong
                        return [];
                    }),
                // 🔥 AKHIR PERUBAHAN

                Forms\Components\TextInput::make('quantity_in_kg')
                    ->numeric()
                    ->required()
                    ->label('Jumlah (Kg)')
                    ->default(0),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Nama Anggota')
                    ->searchable(),
                Tables\Columns\TextColumn::make('species')
                    ->label('Spesies/Produk'),
                Tables\Columns\TextColumn::make('quantity_in_kg')
                    ->label('Jumlah (Kg)')
                    ->numeric(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal Lapor')
                    ->dateTime(),
            ])
            ->defaultSort('created_at', 'desc')
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListProductionReports::route('/'),
            'create' => Pages\CreateProductionReport::route('/create'),
            'edit' => Pages\EditProductionReport::route('/{record}/edit'),
        ];
    }
}
