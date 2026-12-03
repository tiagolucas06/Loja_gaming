@extends('layouts.loja')

@section('titulo', 'Início')

@section('conteudo')

<div style="background: linear-gradient(135deg, #18251d, #202020, #111); padding: 65px 30px; border-radius: 12px; text-align: center; border: 1px solid #00c853;">

    <h1 style="font-size: 42px; margin-bottom: 15px;">
        Bem-vindo à Loja Gaming
    </h1>

    <p style="font-size: 18px; color: #ccc;">
        Tudo o que precisas para elevar a tua experiência gaming.
    </p>

    <br>

    <a href="{{ route('produtos.index') }}" class="botao">
        Explorar Produtos
    </a>

</div>

<br><br>

<h2>🔥 Produto em Destaque</h2>

@if($produtoDestaque)

    <div style="background: #1c1c1c; padding: 25px; border-radius: 10px; display: flex; gap: 30px; align-items: center; flex-wrap: wrap; border: 1px solid #333;">

        @if($produtoDestaque->imagem)
            <img src="{{ $produtoDestaque->imagem }}"
                 alt="{{ $produtoDestaque->nome }}"
                 style="width: 250px; height: 220px; object-fit: contain; background: white; border-radius: 8px; padding: 10px;">
        @endif

        <div style="flex: 1;">

            <h2>{{ $produtoDestaque->nome }}</h2>

            <p style="color: #bbb;">
                {{ $produtoDestaque->descricao }}
            </p>

            <p style="color: #00e676; font-size: 25px; font-weight: bold;">
                {{ number_format($produtoDestaque->preco, 2, ',', '.') }} €
            </p>

            <a href="{{ route('produtos.show', $produtoDestaque) }}" class="botao">
                Ver Produto
            </a>

        </div>

    </div>

@else

    <p style="color: #aaa;">Ainda não existem produtos disponíveis.</p>

@endif

<br><br>

<h2>🎮 Explora a Nossa Loja</h2>

<div style="display: flex; gap: 20px; flex-wrap: wrap;">

    <div style="background: #1c1c1c; padding: 25px; border-radius: 10px; flex: 1; min-width: 200px; border: 1px solid #333;">
        <h3>🖥️ PCs Gaming</h3>
        <p style="color: #bbb;">Computadores preparados para os teus jogos favoritos.</p>
    </div>

    <div style="background: #1c1c1c; padding: 25px; border-radius: 10px; flex: 1; min-width: 200px; border: 1px solid #333;">
        <h3>🎧 Periféricos</h3>
        <p style="color: #bbb;">Comandos, ratos, teclados e headsets para melhorar o teu setup.</p>
    </div>

    <div style="background: #1c1c1c; padding: 25px; border-radius: 10px; flex: 1; min-width: 200px; border: 1px solid #333;">
        <h3>🖥️ Monitores</h3>
        <p style="color: #bbb;">Imagens nítidas e movimentos fluidos para jogar melhor.</p>
    </div>

</div>

@endsection
