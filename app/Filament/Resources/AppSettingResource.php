<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AppSettingResource\Pages;
use App\Filament\Resources\AppSettingResource\RelationManagers;
use App\Models\AppSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AppSettingResource extends Resource
{
    protected static ?string $model = AppSetting::class;

    protected static ?string $navigationIcon = 'heroicon-o-cog-8-tooth';
    
    protected static ?string $navigationGroup = 'Manajemen Sistem';

    public static function canViewAny(): bool
    {
        return auth()->user()->role === 'superadmin';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Umum')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required(),
                        Forms\Components\Textarea::make('about_us')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('contact_address')
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('contact_phone')
                            ->tel(),
                        Forms\Components\TextInput::make('contact_email')
                            ->email(),
                    ])->columns(2),

                Forms\Components\Section::make('Media Sosial')
                    ->schema([
                        Forms\Components\TextInput::make('social_instagram'),
                        Forms\Components\TextInput::make('social_facebook'),
                        Forms\Components\TextInput::make('social_tiktok'),
                    ])->columns(3),

                Forms\Components\Section::make('Pengaturan Pembayaran')
                    ->description('Atur informasi rekening bank yang ditampilkan saat checkout.')
                    ->schema([
                        Forms\Components\TextInput::make('bank_name_1')
                            ->label('Nama Bank 1')
                            ->placeholder('Contoh: BCA'),
                        Forms\Components\TextInput::make('bank_account_1')
                            ->label('No. Rekening 1')
                            ->placeholder('Contoh: 1234567890'),
                        Forms\Components\TextInput::make('bank_holder_1')
                            ->label('Atas Nama 1')
                            ->placeholder('Contoh: PT Kreasi Tour Travel'),
                        Forms\Components\TextInput::make('bank_name_2')
                            ->label('Nama Bank 2')
                            ->placeholder('Contoh: Mandiri'),
                        Forms\Components\TextInput::make('bank_account_2')
                            ->label('No. Rekening 2')
                            ->placeholder('Contoh: 0987654321'),
                        Forms\Components\TextInput::make('bank_holder_2')
                            ->label('Atas Nama 2')
                            ->placeholder('Contoh: PT Kreasi Tour Travel'),
                        Forms\Components\Textarea::make('payment_instructions')
                            ->label('Instruksi Pembayaran')
                            ->placeholder('Contoh: Mohon transfer sesuai nominal yang tertera...')
                            ->columnSpanFull(),
                    ])->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('contact_phone')
                    ->searchable(),
                Tables\Columns\TextColumn::make('contact_email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('social_instagram')
                    ->searchable(),
                Tables\Columns\TextColumn::make('social_facebook')
                    ->searchable(),
                Tables\Columns\TextColumn::make('social_tiktok')
                    ->searchable(),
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
            'index' => Pages\ListAppSettings::route('/'),
            'create' => Pages\CreateAppSetting::route('/create'),
            'edit' => Pages\EditAppSetting::route('/{record}/edit'),
        ];
    }
}
