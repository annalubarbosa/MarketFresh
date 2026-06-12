<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MercadoriaResource\Pages;
use App\Filament\Resources\MercadoriaResource\RelationManagers;
use App\Models\Mercadoria;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class MercadoriaResource extends Resource
{
    protected static ?string $model = Mercadoria::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                TextInput::make('nome')
                    ->label('Nome')
                    ->required(),

                TextInput::make('fornecedor')
                    ->label('Fornecedor')
                    ->required(),

                TextInput::make('preco')
                    ->label('Preço')
                    ->numeric()
                    ->required(),

                TextInput::make('quantidade')
                    ->label('Quantidade')
                    ->numeric()
                    ->required(),

                TextInput::make('marca')
                    ->label('Marca da Mercadoria')
                    ->required(),

                Select::make('medida')
                    ->label('Unidade de Medida')
                    ->options([
                        'kg' => 'Quilograma (kg)',
                        'litro' => 'Litro',
                        'unidade' => 'Unidade'
                    ])
                    ->required(),

                TextInput::make('codigo_barra')
                    ->label('Código de barras (EAN)')
                    ->required(),

                TextInput::make('estoque_minimo')
                    ->label('Estoque Mínimo para Reposição')
                    ->required(),

                
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([


                TextColumn::make('nome')
                    ->label('Nome')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('fornecedor')
                    ->label('Fornecedor')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('preco')
                    ->label('Preço em R$')
                    ->money('BRL')
                    ->sortable(),

                TextColumn::make('quantidade')
                    ->label('Quantidade')
                    ->sortable(),

                TextColumn::make('marca')
                    ->label('Marca do Produto')
                    ->sortable(),

                TextColumn::make('medida')
                    ->label('Unidade de Medidas')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'kg' => 'success',
                        'litro' => 'success',
                        'unidade' => 'success',
                    })
                    ->sortable(),

                
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                 Tables\Actions\DeleteAction::make(),

            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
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
            'index' => Pages\ListMercadorias::route('/'),
            'create' => Pages\CreateMercadoria::route('/create'),
            'edit' => Pages\EditMercadoria::route('/{record}/edit'),
        ];
    }
}
