@extends('layouts.loja')

@section('titulo', $produto->nome)

@section('conteudo')

<a href="{{ route('produtos.index') }}"
   style="color:#00e676; text-decoration:none;">
    ← Voltar aos produtos
</a>

<div style="background:#1c1c1c; border:1px solid #333; border-radius:12px; padding:30px; margin-top:20px; display:flex; gap:35px; flex-wrap:wrap; align-items:center;">

    {{-- Imagem --}}
    <div style="flex:1; min-width:250px;">

        @if($produto->imagem)
            <img src="{{ $produto->imagem }}"
                 alt="{{ $produto->nome }}"
                 style="width:100%; max-height:400px; object-fit:contain; background:white; border-radius:10px; padding:15px;">
        @else
            <div style="height:300px; background:#252525; display:flex; align-items:center; justify-content:center;">
                Sem imagem disponível
            </div>
        @endif

    </div>

    {{-- Informação do produto --}}
    <div style="flex:1; min-width:250px;">

        <p style="color:#00e676;">
            {{ $produto->categoria->nome }}
        </p>

        <h1 style="font-size:32px;">
            {{ $produto->nome }}
        </h1>

        <p style="color:#bbb; line-height:1.7;">
            {{ $produto->descricao }}
        </p>

        <h2 style="font-size:30px; margin-top:25px;">
            {{ number_format($produto->preco, 2, ',', '.') }} €
        </h2>

        <p style="color:#aaa;">
            Stock disponível: {{ $produto->stock }}
        </p>

        <hr style="border-color:#444; margin:25px 0;">

        @auth
            @if(auth()->user()->is_admin)

                <a href="{{ route('produtos.edit', $produto) }}" class="botao">
                    Editar Produto
                </a>

            @endif
        @endauth

        <a href="{{ route('produtos.index') }}"
           class="botao"
           style="margin-left:8px;">
            Continuar a explorar
        </a>

    </div>

</div>

@endsection
