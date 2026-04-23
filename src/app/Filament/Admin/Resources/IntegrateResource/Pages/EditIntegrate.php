<?php

namespace App\Filament\Admin\Resources\IntegrateResource\Pages;

use App\Filament\Admin\Resources\IntegrateResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditIntegrate extends EditRecord
{
    protected static string $resource = IntegrateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
