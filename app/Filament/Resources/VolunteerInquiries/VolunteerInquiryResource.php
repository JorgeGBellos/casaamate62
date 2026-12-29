<?php

namespace App\Filament\Resources\VolunteerInquiries;

use App\Filament\Resources\VolunteerInquiries\Pages\ListVolunteerInquiries;
use App\Filament\Resources\VolunteerInquiries\Pages\ViewVolunteerInquiry;
use App\Filament\Resources\VolunteerInquiries\Schemas\VolunteerInquiryInfolist;
use App\Filament\Resources\VolunteerInquiries\Tables\VolunteerInquiriesTable;
use App\Models\VolunteerInquiry;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class VolunteerInquiryResource extends Resource
{
    protected static ?string $model = VolunteerInquiry::class;

    protected static ?string $recordTitleAttribute = 'name';

    protected static string|UnitEnum|null $navigationGroup = 'Leads';

    protected static ?string $navigationLabel = 'Voluntarios';

    protected static ?string $modelLabel = 'voluntario';

    protected static ?string $pluralModelLabel = 'voluntarios';

    protected static ?int $navigationSort = 2;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::query()->whereNull('read_at')->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema;
    }

    public static function infolist(Schema $schema): Schema
    {
        return VolunteerInquiryInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VolunteerInquiriesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListVolunteerInquiries::route('/'),
            'view' => ViewVolunteerInquiry::route('/{record}'),
        ];
    }
}
