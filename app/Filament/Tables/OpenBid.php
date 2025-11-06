<?php

namespace App\Filament\Tables;

use App\Models\Bid;
use Filament\Actions\BulkActionGroup;
use Filament\Tables\Table;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\TextSize;
use Illuminate\Support\Facades\Route;

class OpenBid
{
    public static function configure(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => Bid::query())
            ->columns([
                Split::make([
                    // ImageColumn::make('icon')
                    //     ->label('')
                    //     ->circular()
                    //     ->grow(false)
                    //     ->defaultImageUrl('https://raw.githubusercontent.com/bit-ecosystem/bites/refs/heads/main/menu/business-idea.svg'), // to chanage to Str::kebab($record->title)
                    Stack::make([
                        TextColumn::make('title')
                            ->label('Title')
                            // ->searchable()
                            ->color('danger'),
                        TextColumn::make('description')
                            ->size(TextSize::ExtraSmall)
                            ->wrap(),
                    ]),
                ]),
            ])
            ->paginated(false)
            ->contentGrid([
                'md' => 2,
                'xl' => 4,
            ])
            ->recordUrl(
                fn (Bid $record): string => $record->internal_link && Route::has($record->internal_link)
                    ? route($record->internal_link)
                    : ($record->external_link ?? '#')
            )

            ->filters([
                //
            ])
            ->headerActions([
                //
            ])
            ->recordActions([
                //
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    //
                ]),
            ]);
    }
}
