<?php

namespace App\Filament\Resources\AboutStudioResource\Pages;

use App\Filament\Resources\AboutStudioResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAboutStudio extends EditRecord
{
    protected static string $resource = AboutStudioResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
