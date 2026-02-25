<?php

namespace App\Filament\Resources\TourDocumentResource\Pages;

use App\Filament\Resources\TourDocumentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTourDocuments extends ListRecords
{
    protected static string $resource = TourDocumentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
