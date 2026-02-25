<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TourDocumentResource\Pages;
use App\Filament\Resources\TourDocumentResource\RelationManagers;
use App\Models\TourDocument;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TourDocumentResource extends Resource
{
    protected static ?string $model = TourDocument::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    
    protected static ?string $navigationLabel = 'Dokumen Tour';
    
    protected static ?string $modelLabel = 'Dokumen';
    
    protected static ?string $navigationGroup = 'Manajemen Tour';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('tour_id')
                    ->relationship('tour', 'name')
                    ->required(),
                Forms\Components\TextInput::make('document_name')
                    ->required(),
                Forms\Components\Toggle::make('is_mandatory')
                    ->required(),
                Forms\Components\Textarea::make('description')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('tour.name')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('document_name')
                    ->searchable(),
                Tables\Columns\IconColumn::make('is_mandatory')
                    ->boolean(),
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
            'index' => Pages\ListTourDocuments::route('/'),
            'create' => Pages\CreateTourDocument::route('/create'),
            'edit' => Pages\EditTourDocument::route('/{record}/edit'),
        ];
    }
}
