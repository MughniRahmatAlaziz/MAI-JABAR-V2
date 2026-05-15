<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PartnershipResource\Pages;
use App\Models\Partnership;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PartnershipResource extends Resource
{
    protected static ?string $model = Partnership::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-storefront';
    protected static ?string $navigationLabel = 'MITRA (PARTNERSHIP)';
    protected static ?string $modelLabel = 'MITRA';
    protected static ?string $pluralModelLabel = 'MITRA';


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->label('Nama Mitra'),
                Forms\Components\FileUpload::make('logo_path')
                    ->required()
                    ->image()
                    ->directory('partnerships')
                    ->label('Logo Mitra'),
                Forms\Components\Toggle::make('is_visible')
                    ->required()
                    ->default(true)
                    ->label('Tampilkan di Homepage'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('logo_path')->label('Logo'),
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Mitra')
                    ->searchable(),
                Tables\Columns\IconColumn::make('is_visible')
                    ->label('Tampil')
                    ->boolean(),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->modal(), // DIUBAH DI SINI
                Tables\Actions\DeleteAction::make(),      // SUDAH OTOMATIS ADA KONFIRMASI
            ]);
    }

    public static function getPages(): array
    {
        // DIUBAH DI SINI: Hapus 'create' dan 'edit'
        return [
            'index' => Pages\ListPartnerships::route('/'),
        ];
    }
}