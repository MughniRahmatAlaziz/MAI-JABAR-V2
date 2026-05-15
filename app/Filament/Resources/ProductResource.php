<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Category;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Number;
use Illuminate\Support\Facades\Storage;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';
    protected static ?string $navigationLabel = 'PRODUK';
    protected static ?string $modelLabel = 'PRODUK BARU';

    protected static ?string $pluralModelLabel = 'PRODUK';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make('Informasi Produk')
                            ->schema([
                                Forms\Components\TextInput::make('name')->label('Nama Produk')->required()->maxLength(255),
                                Forms\Components\Select::make('category_id')
                                    ->label('Kategori Produk')
                                    ->options(Category::where('type', 'Kategori Produk')->pluck('name', 'id'))
                                    ->searchable()
                                    ->required(),
                                Forms\Components\TextInput::make('price')->label('Harga')->required()->numeric()->prefix('Rp'),
                            ])->columns(2),
                        Forms\Components\Section::make('Gambar & Status')
                            ->schema([
                                Forms\Components\FileUpload::make('image_path')->label('Gambar Produk')->image()->directory('products'),
                                Forms\Components\Toggle::make('is_active')->label('Aktifkan Produk')->required()->default(true),
                            ]),
                    ])->columnSpan(['lg' => 2]),
                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make('Deskripsi')
                            ->schema([
                                Forms\Components\RichEditor::make('description')
                                    ->label('Deskripsi Produk')
                                    ->toolbarButtons(['bold', 'italic', 'bulletList', 'orderedList', 'link', 'undo', 'redo'])
                                    ->columnSpanFull(),
                            ]),
                        Forms\Components\Section::make('SEO')
                            ->schema([
                                Forms\Components\TextInput::make('meta_title')->label('Meta Title'),
                                Forms\Components\Textarea::make('meta_description')->label('Meta Description'),
                            ]),
                    ])->columnSpan(['lg' => 1]),
            ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image_path')
                    ->label('Gambar')
                    ->url(fn($record): ?string => $record->image_path ? Storage::url($record->image_path) : null)
                    ->openUrlInNewTab(),

                Tables\Columns\TextColumn::make('name')->label('Nama Produk')->searchable()->wrap(),
                Tables\Columns\TextColumn::make('category.name')->label('Kategori')->badge(),
                Tables\Columns\TextColumn::make('price')
                    ->label('Harga')
                    ->formatStateUsing(fn(?string $state): string => Number::currency($state ?? 0, 'IDR'))
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')->label('Aktif')->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->relationship('category', 'name')
                    ->label('Filter Kategori')
            ])
            ->actions([
                Tables\Actions\EditAction::make()->modal(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
        ];
    }
}
