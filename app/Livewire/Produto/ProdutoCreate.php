<?php

namespace App\Livewire\Produto;

use App\Models\Produto;
use Livewire\Component;

class ProdutoCreate extends Component
{
     public $nome, $descricao, $preco, $quantidade, $quantidade_minima;

    protected $rules = [
        'nome' => 'required|string|max:255',
        'descricao' => 'required|string',
        'preco' => 'required|numeric|min:0',
        'quantidade' => 'required',
        'quantidade_minima' => 'required'

    ];

    public function store()
    {
        $this->validate();

        Produto::create([
            'nome' => $this->nome,
            'descricao' => $this->descricao,
            'preco' => $this->preco,
            'quantidade' => $this->quantidade,
            'quantidade_minima' => $this->quantidade_minima
        ]);

        session()->flash('success', 'Produto cadastrado com sucesso!');
        return redirect()->route('produtos.index');
    }
    public function render()
    {
        return view('livewire.produto.produto-create');
    }
}
