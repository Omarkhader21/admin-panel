<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
            Section::make('User Information')
                ->schema([
                TextEntry::make('name')
                    ->label('Full Name')
                    ->icon('heroicon-o-user'),
                TextEntry::make('email')
                    ->label('Email Address')
                    ->icon('heroicon-o-envelope')
                    ->copyable(),
                ]),
            Section::make('Verification & Timestamps')
                ->schema([
                TextEntry::make('email_verified_at')
                    ->label('Email Verified')
                    ->dateTime()
                    ->icon('heroicon-o-check-circle')
                    ->placeholder('Not verified'),
                TextEntry::make('created_at')
                    ->label('Created At')
                    ->dateTime()
                    ->icon('heroicon-o-calendar')
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->label('Updated At')
                    ->dateTime()
                    ->icon('heroicon-o-pencil')
                    ->placeholder('-'),
                ]),
            ]);
    }
}
