<?php

namespace App\Filament\Resources\KarshenasiRequests\Pages;

use App\Filament\Resources\KarshenasiRequests\KarshenasiRequestResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditKarshenasiRequest extends EditRecord
{
    protected static string $resource = KarshenasiRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
