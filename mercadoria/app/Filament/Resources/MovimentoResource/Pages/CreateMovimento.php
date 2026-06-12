<?php

namespace App\Filament\Resources\MovimentoResource\Pages;

use App\Filament\Resources\MovimentoResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use App\Models\Mercadoria;
use Filament\Notifications\Notification;

class CreateMovimento extends CreateRecord
{
    protected static string $resource = MovimentoResource::class;

    protected function beforeCreate(): void
    {
        $data = $this->data;
        $mercadoria = Mercadoria::find($data['id_mercadoria']);
        
        
        $estoqueMinimo = (int) $mercadoria->estoque_minimo;
        $estoqueAtual = (int) $mercadoria->quantidade;
        $tipo = $data['tipo'];
        $quantidade = (int) $data['quantidade'];

        if (!$mercadoria) {
            Notification::make()
                ->title('Mercadoria não encontrada')
                ->body('Selecione uma mercadoria válida')
                ->danger()
                ->send();
            $this->halt();

        }

        if ($tipo === 'saida' && ($estoqueAtual - $quantidade) < 0) {
            Notification::make()
                ->title('Estoque Insuficiente')
                ->body("Estoque de '{$mercadoria->nome}' é de apenas {$estoqueAtual}.")
                ->danger()
                ->send();
            $this->halt();
        }

        
        if ($tipo === 'saida' && ($estoqueAtual - $quantidade) < $estoqueMinimo) {
            Notification::make()
                ->title('Atenção: Estoque abaixo do mínimo')
                ->body("O estoque de '{$mercadoria->nome}' ficará em " . 
                       ($estoqueAtual - $quantidade) . 
                       ", abaixo do mínimo de {$estoqueMinimo}.")
                ->warning()
                ->send();
        }
    }

    protected function afterCreate(): void
    {
        $movimento = $this->getRecord();
        $produto = $movimento->produto;

        if ($movimento->tipo === 'entrada') {
            $produto->increment('quantidade', $movimento->quantidade);
        } else {
            $produto->decrement('quantidade', $movimento->quantidade);
        }

        $produto->save();
    }
}
