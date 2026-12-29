<?php

namespace App\Filament\Resources\VolunteerInquiries\Pages;

use App\Filament\Resources\VolunteerInquiries\VolunteerInquiryResource;
use Filament\Resources\Pages\ListRecords;

class ListVolunteerInquiries extends ListRecords
{
    protected static string $resource = VolunteerInquiryResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
