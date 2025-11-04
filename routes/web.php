<?php

use App\Livewire\Auth\Login;
use App\Livewire\Dashboard;
use App\Livewire\Movimentacao\Create;
use App\Livewire\Movimentacao\Index;
use App\Livewire\Movimentacao\Show;
use App\Livewire\Produto\ProdutoCreate;
use App\Livewire\Produto\ProdutoEdit;
use App\Livewire\Produto\ProdutoIndex;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/login', Login::class)->name('login');
Route::get('/dashboard', Dashboard::class)->name('dashboard');

Route::get('/logout', function () {
    Auth::logout(); // Faz o logout do usuário autenticado
    return redirect('/login'); // Redireciona de volta para a tela de login
})->name('logout');

Route::prefix('produtos')->group(function () {
    Route::get('/', ProdutoIndex::class)->name('produtos.index');
    Route::get('/create', ProdutoCreate::class)->name('produtos.create');
    Route::get('/{produto}/edit', ProdutoEdit::class)->name('produtos.edit');
});

Route::prefix('movimentacoes')->group(function () {
    Route::get('/index', Index::class)->name('movimentacoes.index');
    Route::get('/create', Create::class)->name('movimentacoes.create');
    Route::get('/show', Show::class)->name('movimentacoes.show');
});
