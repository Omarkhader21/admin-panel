<?php

namespace App\Filament\Resources\States\RelationManagers;

use App\Filament\Resources\Cities\Schemas\CityForm;
use App\Filament\Resources\Cities\Tables\CitiesTable;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class CitiesRelationManager extends RelationManager
{
    protected static string $relationship = 'cities';

    public function form(Schema $schema): Schema
    {
        return CityForm::configure($schema);
    }

    public function table(Table $table): Table
    {
        return CitiesTable::configure($table);
    }
}
