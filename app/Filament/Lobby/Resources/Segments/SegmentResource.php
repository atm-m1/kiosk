<?php

namespace App\Filament\Lobby\Resources\Segments;

use App\Filament\Lobby\Resources\Segments\Pages\CreateSegment;
use App\Filament\Lobby\Resources\Segments\Pages\EditSegment;
use App\Filament\Lobby\Resources\Segments\Pages\ListSegments;
use App\Filament\Lobby\Resources\Segments\Schemas\SegmentForm;
use App\Filament\Lobby\Resources\Segments\Tables\SegmentsTable;
use App\Models\Segment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SegmentResource extends Resource
{
    protected static ?string $model = Segment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return SegmentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SegmentsTable::configure($table);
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
            'index' => ListSegments::route('/'),
            'create' => CreateSegment::route('/create'),
            'edit' => EditSegment::route('/{record}/edit'),
        ];
    }
}
