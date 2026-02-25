<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MapsLocationResource\Pages;
use App\Filament\Resources\MapsLocationResource\RelationManagers;
use App\Models\MapsLocation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class MapsLocationResource extends Resource
{
    protected static ?string $model = MapsLocation::class;

    protected static ?string $navigationIcon = 'heroicon-o-map-pin';
    
    protected static ?string $navigationLabel = 'Peta Rute';
    
    protected static ?string $modelLabel = 'Peta Lokasi';
    
    protected static ?string $navigationGroup = 'Manajemen Tour';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('tour_id')
                    ->relationship('tour', 'name')
                    ->required(),
                Forms\Components\Select::make('type')
                    ->options([
                        'meeting_point' => 'Meeting Point',
                        'destination' => 'Tujuan Wisata',
                        'route' => 'Rute Perjalanan',
                    ])
                    ->required(),
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Textarea::make('gmaps_link')
                    ->label('Google Maps Embed URL / Link')
                    ->helperText('Paste link URL Google Maps langsung atau kode <iframe> embed di sini.')
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('latitude')
                    ->numeric(),
                Forms\Components\TextInput::make('longitude')
                    ->numeric(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('tour.name')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('type')
                    ->searchable(),
                Tables\Columns\TextColumn::make('title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('latitude')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('longitude')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
            'index' => Pages\ListMapsLocations::route('/'),
            'create' => Pages\CreateMapsLocation::route('/create'),
            'edit' => Pages\EditMapsLocation::route('/{record}/edit'),
        ];
    }
}
