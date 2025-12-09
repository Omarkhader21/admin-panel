<?php

namespace App\Filament\App\Resources\Employees\Schemas;

use Filament\Facades\Filament;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Ysfkaya\FilamentPhoneInput\Forms\PhoneInput;
use Ysfkaya\FilamentPhoneInput\PhoneInputNumberType;

class EmployeeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Personal Information')
                    ->description('Please provide the following information.')->schema([
                        TextInput::make('first_name')
                            ->required(),
                        TextInput::make('last_name')
                            ->required(),
                        TextInput::make('middle_name'),
                        DatePicker::make('date_of_birth')
                            ->native(false)
                            ->displayFormat('d/m/Y')
                            ->required(),
                    ])->columnSpanFull()->columns(3),
                Section::make('Contact Information')->schema([
                    TextInput::make('email')
                        ->label('Email address')
                        ->email()
                        ->required(),
                    TextInput::make('address')
                        ->required(),
                    TextInput::make('zip_code')
                        ->required(),
                    PhoneInput::make('phone_number')
                        ->focusNumberFormat(PhoneInputNumberType::E164)
                        ->defaultCountry('JO')
                        ->displayNumberFormat(PhoneInputNumberType::E164)
                        ->required(),
                ])->columnSpanFull()->columns(3),
                Section::make('Job Information')->schema([
                    DatePicker::make('email_verified_at')
                        ->native(false)
                        ->displayFormat('d/m/Y')
                        ->required(),
                    DatePicker::make('date_of_joining')
                        ->native(false)
                        ->displayFormat('d/m/Y')
                        ->required(),
                ])->columnSpanFull()->columns(2),
                Section::make('Location Information')->schema([
                    Select::make('department_id')
                        ->relationship('department', 'name', fn(Builder $query) => $query->whereBelongsTo(Filament::getTenant()))
                        ->label('Department')
                        ->required(),
                    Select::make('country_id')
                        ->relationship('country', 'name')
                        ->label('Country')
                        ->searchable()
                        ->preload()
                        ->native(false)
                        ->live()
                        ->afterStateUpdated(fn (callable $set) => $set('state_id', null))
                        ->required(),
                    Select::make('state_id')
                        ->relationship('state', 'name')
                        ->label('State')
                        ->searchable()
                        ->preload()
                        ->native(false)
                        ->options(fn (callable $get) => \App\Models\State::where('country_id', $get('country_id'))->pluck('name', 'id'))
                        ->live()
                        ->afterStateUpdated(fn (callable $set) => $set('city_id', null))
                        ->required(),
                    Select::make('city_id')
                        ->relationship('city', 'name')
                        ->label('City')
                        ->searchable()
                        ->preload()
                        ->native(false)
                        ->options(fn (callable $get) => \App\Models\City::where('state_id', $get('state_id'))->pluck('name', 'id'))
                        ->live()
                        ->required(),
                ])->columnSpanFull()->columns(3),
            ]);
    }
}
