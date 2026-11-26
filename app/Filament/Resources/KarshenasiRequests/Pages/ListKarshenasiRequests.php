<?php

namespace App\Filament\Resources\KarshenasiRequests\Pages;

use App\Filament\Resources\KarshenasiRequests\KarshenasiRequestResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKarshenasiRequests extends ListRecords
{
    protected static string $resource = KarshenasiRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
