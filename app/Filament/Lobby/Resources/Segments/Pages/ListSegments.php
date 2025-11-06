<?php

namespace App\Filament\Lobby\Resources\Segments\Pages;

use App\Filament\Lobby\Resources\Segments\SegmentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use App\Models\Segment;


class ListSegments extends ListRecords
{
    protected static string $resource = SegmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }



public function getTabs(): array
{
    $segments = Segment::all();

    $grouped = $segments->groupBy(fn($segment) => $segment->progenitor);

    $tabs = [
        'all' => Tab::make('All'),
    ];

    foreach ($grouped as $progenitorName => $group) {
        $tabs[$progenitorName] = Tab::make(ucwords($progenitorName))
            ->modifyQueryUsing(fn($query) => $query->whereIn('id', $group->pluck('id')));
    }

    return $tabs;
}

}
