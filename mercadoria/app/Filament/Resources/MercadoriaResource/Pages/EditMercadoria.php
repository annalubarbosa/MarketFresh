<?php

namespace App\Filament\Resources\MercadoriaResource\Pages;

use App\Filament\Resources\MercadoriaResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMercadoria extends EditRecord
{
    protected static string $resource = MercadoriaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
