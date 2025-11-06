<?php

namespace App\Filament\Guest\Resources\Bids\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Bid;
use Filament\Support\Enums\TextSize;

class BidsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->query(fn(): Builder => Bid::query()->whereDate('submission_deadline', '>', now()))
            ->columns([
                Split::make([
                    // ImageColumn::make('icon')
                    //     ->label('')
                    //     ->circular()
                    //     ->grow(false)
                    //     ->defaultImageUrl('https://raw.githubusercontent.com/bit-ecosystem/bites/refs/heads/main/menu/business-idea.svg'), // to chanage to Str::kebab($record->title)
                    Stack::make([
                        TextColumn::make('reference_number')
                            ->label('Title')
                            // ->searchable()
                            ->color('primary'),
                        TextColumn::make('details')
                            ->size(TextSize::ExtraSmall)
                            ->wrap(),
                    ]),
                ]),
            ])
                        ->paginated(false)
            ->contentGrid([
                'md' => 2,
                'xl' => 3,
            ])
            ->filters([
                //
            ])
            ->recordActions([
                // ViewAction::make(),
                // EditAction::make(),
            ])
            ->toolbarActions([
                // BulkActionGroup::make([
                //     DeleteBulkAction::make(),
                // ]),
            ]);
    }
}
