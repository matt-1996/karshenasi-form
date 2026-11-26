<?php

namespace App\Filament\Resources\KarshenasiRequests;

use App\Filament\Resources\KarshenasiRequests\Pages\CreateKarshenasiRequest;
use App\Filament\Resources\KarshenasiRequests\Pages\EditKarshenasiRequest;
use App\Filament\Resources\KarshenasiRequests\Pages\ListKarshenasiRequests;
use App\Filament\Resources\KarshenasiRequests\Schemas\KarshenasiRequestForm;
use App\Filament\Resources\KarshenasiRequests\Tables\KarshenasiRequestsTable;
use App\Models\KarshenasiRequest;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class KarshenasiRequestResource extends Resource
{
    protected static ?string $model = KarshenasiRequest::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'karshenasi request';

    public static function form(Schema $schema): Schema
    {
        return KarshenasiRequestForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return $table
        ->columns([
            TextColumn::make('name')
                ->label('نام مشتری')
                ->searchable(),

            TextColumn::make('phone_number')
                ->label('شماره تماس'),

            TextColumn::make('brand.name')
                ->label('برند')
                ->searchable(),

            TextColumn::make('model.name')
                ->label('مدل')
                ->searchable(),

            TextColumn::make('neighborhood.name')
                ->label('محله'),

            TextColumn::make('date')
                ->jalaliDate()
                ->label('تاریخ'),

            TextColumn::make('time')
                ->label('ساعت'),
        ])->defaultSort('id' , 'desc');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListKarshenasiRequests::route('/'),
            'create' => CreateKarshenasiRequest::route('/create'),
            'edit' => EditKarshenasiRequest::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
