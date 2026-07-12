<?php

namespace App\Filament\Admin\Resources; // <- FIX: Menyesuaikan sub-folder Admin boilerplate djambred

use App\Filament\Admin\Resources\GalleryResource\Pages;
use App\Models\Gallery;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class GalleryResource extends Resource
{
    protected static ?string $model = Gallery::class;
    protected static ?string $navigationIcon = 'heroicon-o-photo'; // Icon foto estetik
    protected static ?string $navigationLabel = 'Galeri Dokumentasi';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->label('Nama / Judul Event')
                    ->required()
                    ->maxLength(255),

                // KOMPONEN UPLOAD GAMBAR OTOMATIS FILAMENT V3
                Forms\Components\FileUpload::make('image_path')
                    ->label('Foto Dokumentasi Acara')
                    ->image() // Validasi wajib gambar
                    ->directory('galleries') // Masuk ke folder storage/app/public/galleries
                    ->imageEditor() // Admin bisa nge-crop/rotate gambar langsung dari Filament!
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul Event')
                    ->searchable(),

                // Thumbnail gambar mini di tabel admin
                Tables\Columns\ImageColumn::make('image_path')
                    ->label('Preview Foto')
                    ->circular(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([])
            ->actions([
                // FIX: Membersihkan double Tables\Tables bawaan typo kemarin
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // FIX: Membersihkan juga di area bulk actions
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGalleries::route('/'),
            'create' => Pages\CreateGallery::route('/create'),
            'edit' => Pages\EditGallery::route('/{record}/edit'),
        ];
    }
}
