<?php

namespace App\Filament\Resources\KarshenasiRequests\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Filament\Schemas\Components\Utilities\Get;

class KarshenasiRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('phone_number')
                    ->tel()
                    ->required(),
                DatePicker::make('date')
                    ->jalali()
                    ->required(),
                TimePicker::make('time')
                    ->required(),
                Select::make('neighborhood_id')
                    ->relationship('neighborhood', 'name')
                    ->required(),
                Textarea::make('address')
                    ->required()
                    ->columnSpanFull(),
                Select::make('brand_id')
                    ->label('Brand')
                    ->relationship('brand', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->live()
                    ->afterStateUpdated(fn (Set $set) => $set('brand_model_id', null)),

                Select::make('brand_model_id')
                    ->label('Brand Model')
                    ->relationship(
                        name: 'brandModel',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn (Builder $query, Get $get) =>
                        $query->where('brand_id', $get('brand_id'))
                    )
                    ->searchable()
                    ->preload()
                    ->required()
                    ->disabled(fn (Get $get) => !$get('brand_id')),
                TextInput::make('description'),
            ]);
    }
}
