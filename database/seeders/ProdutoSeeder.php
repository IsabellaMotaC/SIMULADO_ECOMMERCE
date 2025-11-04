<?php

namespace Database\Seeders;

use App\Models\Produto;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProdutoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 100; $i++) {
            Produto::create([
                'nome' => 'Produto ' . $i,
                'descricao' => 'Descrição do produto ' . $i,
                'preco' => rand(10, 500) + rand(0, 99)/100, // valor aleatório entre 10,00 e 500,99
                'quantidade' => rand(1, 50),
                'quantidade_minima' => rand(1, 10),
            ]);
    }
}
}
