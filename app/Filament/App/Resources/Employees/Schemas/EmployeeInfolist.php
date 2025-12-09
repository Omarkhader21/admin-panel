<?php

namespace App\Filament\App\Resources\Employees\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EmployeeInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Personal Information')->schema([
                    TextEntry::make('first_name')->label('First Name'),
                    TextEntry::make('last_name')->label('Last Name'),
                    TextEntry::make('middle_name')
                        ->label('Middle Name')
                        ->placeholder('-'),
                    TextEntry::make('date_of_birth')
                        ->label('Date of Birth')
                        ->date(),
                ])->columns(2),
                Section::make('Contact Information')->schema([
                    TextEntry::make('email')
                        ->label('Email Address'),
                    TextEntry::make('phone_number')
                        ->label('Phone Number'),
                    TextEntry::make('address'),
                ])->columns(2),
                Section::make('Location')->schema([
                    TextEntry::make('country.name')
                        ->label('Country'),
                    TextEntry::make('state.name')
                        ->label('State'),
                    TextEntry::make('city.name')
                        ->label('City'),
                    TextEntry::make('zip_code')
                        ->label('Zip Code'),
                ])->columns(2),
                Section::make('Employment')->schema([
                    TextEntry::make('department.name')
                        ->label('Department'),
                    TextEntry::make('date_of_joining')
                        ->label('Date of Joining')
                        ->date(),
                ])->columns(2),
                Section::make('Metadata')->schema([
                    TextEntry::make('created_at')
                        ->label('Created At')
                        ->dateTime()
                        ->placeholder('-'),
                    TextEntry::make('updated_at')
                        ->label('Updated At')
                        ->dateTime()
                        ->placeholder('-'),
                ])->columns(2),
            ]);
    }
}
