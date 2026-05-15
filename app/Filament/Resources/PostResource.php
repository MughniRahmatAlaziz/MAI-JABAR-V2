<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostResource\Pages;
use App\Models\Post;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';
    protected static ?string $navigationLabel = 'POSTINGAN';
    protected static ?string $modelLabel = 'POSTINGAN BARU';
    protected static ?string $pluralModelLabel = 'DAFTAR POSTINGAN';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Konten Utama')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('title')
                                    ->required()
                                    ->maxLength(255)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn(Forms\Set $set, ?string $state) => $set('slug', Str::slug($state))),
                                Forms\Components\TextInput::make('slug')
                                    ->required()
                                    ->maxLength(255)
                                    ->disabled()
                                    ->dehydrated(),
                            ]),
                        Forms\Components\RichEditor::make('content')
                            ->required()
                            ->toolbarButtons([
                                'attachFiles',
                                'blockquote',
                                'bold',
                                'bulletList',
                                'codeBlock',
                                'h2',
                                'h3',
                                'italic',
                                'link',
                                'orderedList',
                                'redo',
                                'strike',
                                'underline',
                                'undo',
                                // 🔥 TAMBAHIN INI BRO 🔥
                                'alignLeft',
                                'alignCenter',
                                'alignRight',
                                'alignJustify',
                            ])
                            ->helperText('Untuk link eksternal, pastikan menyertakan https://')
                            ->fileAttachmentsDisk('public')
                            ->fileAttachmentsDirectory('posts/content')
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Media & Kategori')
                    ->schema([
                        Forms\Components\Radio::make('media_type')
                            ->label('Jenis Media')
                            ->options(['image' => 'Gambar Unggulan', 'video' => 'Video'])
                            ->default('image')
                            ->live(),
                        Forms\Components\FileUpload::make('image_path')
                            ->label('Upload Gambar')
                            ->image()->directory('posts')
                            ->visible(fn(Get $get) => $get('media_type') === 'image'),
                        Forms\Components\TextInput::make('video_link')
                            ->label('Link Video (YouTube URL)')
                            ->placeholder('Contoh: https://www.youtube.com/watch?v=xxxxxx')
                            ->visible(fn(Get $get) => $get('media_type') === 'video'),
                        Forms\Components\Select::make('category')
                            ->required()
                            ->options(['Berita' => 'Berita', 'Agenda' => 'Agenda', 'Inovasi' => 'Inovasi']),
                    ])->columns(2),

                Forms\Components\Section::make('SEO')
                    ->schema([
                        Forms\Components\TextInput::make('meta_title')
                            ->label('Meta Title')
                            ->helperText('Judul yang akan tampil di tab browser dan hasil pencarian Google. Optimal 60 karakter.'),
                        Forms\Components\Textarea::make('meta_description')
                            ->label('Meta Description')
                            ->helperText('Deskripsi singkat untuk hasil pencarian Google. Optimal 155-160 karakter.'),
                    ]),

                Forms\Components\Section::make('Publikasi')
                    ->schema([
                        Forms\Components\Toggle::make('is_published')
                            ->required()
                            ->label('Publikasikan Postingan Ini'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ViewColumn::make('thumbnail')->view('filament.tables.columns.thumbnail')->label('Thumbnail'),
                Tables\Columns\TextColumn::make('title')->label('Judul')->searchable()->wrap(),
                Tables\Columns\TextColumn::make('category')->label('Kategori')->badge(),
                Tables\Columns\IconColumn::make('is_published')->label('Status')->boolean(),
            ])
            ->filters([
                // Filter berdasarkan kategori
                Tables\Filters\SelectFilter::make('category')
                    ->options([
                        'Berita' => 'Berita',
                        'Agenda' => 'Agenda',
                        'Inovasi' => 'Inovasi',
                    ])
            ])
            ->actions([
                Tables\Actions\EditAction::make()->modal(), // Pertimbangkan tidak pakai modal() kalo kontennya panjang
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPosts::route('/'),
            // Kalau mau halaman create/edit terpisah (gak modal) tambahin ini:
            // 'create' => Pages\CreatePost::route('/create'),
            // 'edit' => Pages\EditPost::route('/{record}/edit'),
        ];
    }
}
