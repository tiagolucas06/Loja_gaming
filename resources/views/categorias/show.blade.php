@extends('layouts.loja')

@section('titulo', $categoria->nome)

@section('conteudo')

<a href="{{ route('categorias.index') }}"
   style="color:#00e676; text-decoration:none;">
    ← Voltar às categorias
</a>

<div style="background:#1c1c1c; border:1px solid #333; border-radius:12px; padding:25px; margin-top:20px;">

    <h1>{{ $categoria->nome }}</h1>

    <p style="color:#bbb;">
        {{ $categoria->descricao }}
    </p>

</div>

<br>

<h2>🛒 Produtos nesta categoria</h2>

<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(230px, 1fr)); gap:22px;">

    @forelse($categoria->produtos as $produto)

        <div style="background:#1c1c1c; border:1px solid #333; border-radius:10px; overflow:hidden;">

            @if($produto->imagem)
                <img src="{{ $produto->imagem }}"
                     alt="{{ $produto->nome }}"
                     style="width:100%; height:190px; object-fit:contain; background:white; padding:10px;">
            @else
                <div style="height:190px; background:#252525; display:flex; align-items:center; justify-content:center;">
                    Sem imagem
                </div>
            @endif

            <div style="padding:18px;">

                <h3 style="color:white;">
                    {{ $produto->nome }}
                </h3>

                <p style="color:#aaa;">
                    {{ Str::limit($produto->descricao, 75) }}
                </p>

                <p style="color:#00e676; font-size:22px; font-weight:bold;">
                    {{ number_format($produto->preco, 2, ',', '.') }} €
                </p>

                <a href="{{ route('produtos.show', $produto) }}" class="botao">
                    Ver detalhes
                </a>

            </div>

        </div>

    @empty

        <p style="color:#aaa;">
            Ainda não existem produtos nesta categoria.
        </p>

    @endforelse

</div>

@endsection
