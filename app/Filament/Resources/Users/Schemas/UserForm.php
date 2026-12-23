<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                Select::make('role')
                    ->options(fn (?User $record): array => $record?->isAdmin()
                        ? ['admin' => 'Admin', 'staff' => 'Staff', 'customer' => 'Customer']
                        : ['staff' => 'Staff', 'customer' => 'Customer'])
                    ->default('customer')
                    ->required()
                    ->live()
                    ->disabled(fn (?User $record): bool => $record?->isAdmin() ?? false),
                TextInput::make('business_name')
                    ->label('Business name')
                    ->maxLength(255)
                    ->visible(fn (Get $get): bool => $get('role') === 'customer'),
                TextInput::make('phone')
                    ->tel()
                    ->maxLength(255),
                Textarea::make('address')
                    ->maxLength(65535)
                    ->columnSpanFull()
                    ->visible(fn (Get $get): bool => $get('role') === 'customer'),
                Toggle::make('is_approved')
                    ->label('Approved')
                    ->default(true)
                    ->visible(fn (Get $get): bool => $get('role') === 'customer'),
                TextInput::make('password')
                    ->password()
                    ->revealable()
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->dehydrateStateUsing(fn (string $state): string => Hash::make($state))
                    ->minLength(8)
                    ->maxLength(255),
            ]);
    }
}
