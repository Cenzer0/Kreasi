<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TourLeaderResource\Pages;
use App\Filament\Resources\TourLeaderResource\RelationManagers;
use App\Models\TourLeader;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TourLeaderResource extends Resource
{
    protected static ?string $model = TourLeader::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    
    protected static ?string $navigationLabel = 'Pemandu Wisata';
    
    protected static ?string $modelLabel = 'Tour Leader';
    
    protected static ?string $navigationGroup = 'Manajemen Operasional';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Pribadi')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('contact')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('experience_years')
                            ->required()
                            ->numeric()
                            ->suffix('Tahun')
                            ->default(0),
                        Forms\Components\TextInput::make('languages')
                            ->maxLength(255)
                            ->placeholder('Contoh: English, Indonesia'),
                        Forms\Components\RichEditor::make('description')
                            ->columnSpanFull(),
                    ])->columns(2),

                Forms\Components\Section::make('Dokumen & Media')
                    ->schema([
                        Forms\Components\FileUpload::make('photo_url')
                            ->image()
                            ->directory('tour_leaders/photos'),
                        Forms\Components\FileUpload::make('certificate_url')
                            ->directory('tour_leaders/certificates'),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('photo_url')
                    ->circular(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('contact')
                    ->searchable(),
                Tables\Columns\TextColumn::make('experience_years')
                    ->numeric()
                    ->sortable()
                    ->suffix(' Tahun'),
                Tables\Columns\TextColumn::make('languages')
                    ->searchable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTourLeaders::route('/'),
            'create' => Pages\CreateTourLeader::route('/create'),
            'edit' => Pages\EditTourLeader::route('/{record}/edit'),
        ];
    }
}
