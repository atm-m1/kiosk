<?php

namespace App\Filament\Lobby\Resources\Segments\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Support\Enums\TextSize;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\Layout\Split;

class SegmentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // TextColumn::make('name')->searchable(),

                Split::make([
                    Stack::make([
                        TextColumn::make('name')
                            ->color('primary'),
                        TextColumn::make('ancestry')
                            ->size(TextSize::ExtraSmall)
                            ->wrap(),
                    ]),
                    TextColumn::make('description')->searchable()->size(TextSize::ExtraSmall),
                ]),
            ])
            // ->defaultGroup('progenitor')
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
