<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AnnouncementResource\Pages;
use App\Models\Announcement;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AnnouncementResource extends Resource
{
    protected static ?string $model = Announcement::class;
    protected static ?string $navigationIcon = 'heroicon-o-megaphone';
    protected static ?string $navigationGroup = 'Manajemen Konten';
    protected static ?string $navigationLabel = 'Pengumuman & Promo';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Detail Pengumuman')
                ->schema([
                    Forms\Components\TextInput::make('title')
                        ->label('Judul')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\Select::make('type')
                        ->label('Tipe')
                        ->options([
                            'promo' => '🏷️ Promo',
                            'info' => 'ℹ️ Informasi',
                            'warning' => '⚠️ Peringatan',
                        ])
                        ->default('info')
                        ->required(),
                    Forms\Components\RichEditor::make('content')
                        ->label('Konten')
                        ->required()
                        ->columnSpanFull(),
                    Forms\Components\FileUpload::make('image')
                        ->label('Gambar Banner')
                        ->image()
                        ->directory('announcements')
                        ->columnSpanFull(),
                ])->columns(2),

            Forms\Components\Section::make('Jadwal & Status')
                ->schema([
                    Forms\Components\Toggle::make('is_active')
                        ->label('Aktif')
                        ->default(true),
                    Forms\Components\Toggle::make('is_pinned')
                        ->label('Sematkan di Atas')
                        ->helperText('Pengumuman yang disematkan akan selalu tampil paling atas.'),
                    Forms\Components\DateTimePicker::make('published_at')
                        ->label('Tanggal Tayang')
                        ->helperText('Kosongkan untuk tayang langsung.'),
                    Forms\Components\DateTimePicker::make('expires_at')
                        ->label('Tanggal Kadaluarsa')
                        ->helperText('Kosongkan agar tidak kadaluarsa.'),
                    Forms\Components\Hidden::make('created_by')
                        ->default(fn() => auth()->id()),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->limit(40),
                Tables\Columns\BadgeColumn::make('type')
                    ->label('Tipe')
                    ->colors([
                        'success' => 'promo',
                        'info' => 'info',
                        'warning' => 'warning',
                    ]),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
                Tables\Columns\IconColumn::make('is_pinned')
                    ->label('📌')
                    ->boolean(),
                Tables\Columns\TextColumn::make('published_at')
                    ->label('Tayang')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('expires_at')
                    ->label('Kadaluarsa')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('creator.name')
                    ->label('Dibuat Oleh'),
            ])
            ->defaultSort('is_pinned', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'promo' => 'Promo',
                        'info' => 'Informasi',
                        'warning' => 'Peringatan',
                    ]),
                Tables\Filters\TernaryFilter::make('is_active')->label('Status Aktif'),
            ])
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
            'index' => Pages\ListAnnouncements::route('/'),
            'create' => Pages\CreateAnnouncement::route('/create'),
            'edit' => Pages\EditAnnouncement::route('/{record}/edit'),
        ];
    }
}
