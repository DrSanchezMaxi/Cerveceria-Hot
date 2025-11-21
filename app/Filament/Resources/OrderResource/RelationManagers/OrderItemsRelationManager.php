<?php

namespace App\Filament\Resources\OrderResource\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class OrderItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('product.name')->label('Producto'),
                Tables\Columns\TextColumn::make('qty')->label('Cantidad'),
                Tables\Columns\TextColumn::make('unit_price')->label('Precio unitario')->money('ARS'),
                Tables\Columns\TextColumn::make('subtotal')->label('Subtotal')->money('ARS'),
            ])
            ->paginated(false);
    }
    
    public static function getRelations(): array
    {
        return [
            RelationManagers\OrderItemsRelationManager::class,
        ];
    }

}
