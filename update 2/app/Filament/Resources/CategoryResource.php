<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategoryResource\Pages;
use App\Models\Category;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static ?string $navigationIcon = 'heroicon-o-tag';
    protected static ?string $navigationLabel = 'KATEGORI';
    protected static ?string $modelLabel = 'KATEGORI';
    protected static ?string $pluralModelLabel = 'KATEGORI';
    protected static ?int $navigationSort = 4; // Urutan di sidebar

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Select::make('type')
                    ->required()
                    ->options([
                        // 'Spesies Budidaya' => 'Spesies Budidaya',
                        // 'Jenis Olahan' => 'Jenis Olahan',
                        'Kategori Produk' => 'Kategori Produk',
                        // 'Kategori Pengeluaran' => 'Kategori Pengeluaran',
                    ])
                    ->label('Tipe Kategori'),
                Forms\Components\Textarea::make('description')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('type')
                    ->label('Tipe')
                    ->badge(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        // 'Spesies Budidaya' => 'Spesies Budidaya',
                        // 'Jenis Olahan' => 'Jenis Olahan',
                        'Kategori Produk' => 'Kategori Produk',
                        // 'Kategori Pengeluaran' => 'Kategori Pengeluaran',
                    ])
            ])
            ->actions([
                Tables\Actions\EditAction::make()->modal(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCategories::route('/'),
        ];
    }
}
