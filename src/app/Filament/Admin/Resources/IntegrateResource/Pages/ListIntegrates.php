<?php

namespace App\Filament\Admin\Resources\IntegrateResource\Pages;

use App\Filament\Admin\Resources\IntegrateResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListIntegrates extends ListRecords
{
    protected static string $resource = IntegrateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
