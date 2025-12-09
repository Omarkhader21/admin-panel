<?php

namespace App\Filament\Resources\Employees\Pages;

use App\Filament\Resources\Employees\EmployeeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;

class ListEmployees extends ListRecords
{
    protected static string $resource = EmployeeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'All' => Tab::make(),
            'This Week' => Tab::make()->modifyQueryUsing(fn ($query) => $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]))->badge(fn () => $this->getResource()::getModel()::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count()),
            'This Month' => Tab::make()->modifyQueryUsing(fn ($query) => $query->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()]))->badge(fn () => $this->getResource()::getModel()::whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])->count()),
            'This Year' => Tab::make()->modifyQueryUsing(fn ($query) => $query->whereBetween('created_at', [now()->startOfYear(), now()->endOfYear()]))->badge(fn () => $this->getResource()::getModel()::whereBetween('created_at', [now()->startOfYear(), now()->endOfYear()])->count()),
        ];
    }
}
