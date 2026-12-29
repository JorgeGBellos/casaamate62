<?php

namespace App\Filament\Resources\VolunteerInquiries\Pages;

use App\Filament\Resources\VolunteerInquiries\VolunteerInquiryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\ViewRecord;

class ViewVolunteerInquiry extends ViewRecord
{
    protected static string $resource = VolunteerInquiryResource::class;

    public function mount(int|string $record): void
    {
        parent::mount($record);

        $this->getRecord()->markRead();
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()->label('Eliminar'),
        ];
    }
}
