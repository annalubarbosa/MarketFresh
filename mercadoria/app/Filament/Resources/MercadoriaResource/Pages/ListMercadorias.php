<?php

namespace App\Filament\Resources\MercadoriaResource\Pages;

use App\Filament\Resources\MercadoriaResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMercadorias extends ListRecords
{
    protected static string $resource = MercadoriaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
