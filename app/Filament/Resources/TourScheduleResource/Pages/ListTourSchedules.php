<?php

namespace App\Filament\Resources\TourScheduleResource\Pages;

use App\Filament\Resources\TourScheduleResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTourSchedules extends ListRecords
{
    protected static string $resource = TourScheduleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
