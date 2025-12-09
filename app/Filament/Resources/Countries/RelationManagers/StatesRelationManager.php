<?php

namespace App\Filament\Resources\Countries\RelationManagers;

use App\Filament\Resources\States\Schemas\StateForm;
use App\Filament\Resources\States\Tables\StatesTable;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class StatesRelationManager extends RelationManager
{
    protected static string $relationship = 'states';

    public function form(Schema $schema): Schema
    {
        return StateForm::configure($schema);
    }

    public function table(Table $table): Table
    {
        return StatesTable::configure($table);
    }
}
