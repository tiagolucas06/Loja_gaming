@extends('layouts.loja')

@section('titulo', 'Categorias')

@section('conteudo')

<h1>🎮 Categorias</h1>

<p style="color:#aaa;">
    Explora os nossos produtos por categoria e encontra tudo para o teu setup gaming.
</p>

<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(230px, 1fr)); gap:22px; margin-top:30px;">

    @forelse($categorias as $categoria)

        <div style="background:#1c1c1c; border:1px solid #333; border-radius:10px; padding:25px; display:flex; flex-direction:column;">

            <h2 style="margin-top:0;">
                {{ $categoria->nome }}
            </h2>

            <p style="color:#aaa; flex:1;">
                {{ $categoria->descricao }}
            </p>

            <a href="{{ route('categorias.show', $categoria) }}"
               class="botao">
                Ver Categoria
            </a>

            @auth
                @if(auth()->user()->is_admin)

                    <div style="margin-top:15px; border-top:1px solid #444; padding-top:12px;">

                        <a href="{{ route('categorias.edit', $categoria) }}"
                           style="color:#00e676; text-decoration:none;">
                            Editar
                        </a>

                        <form action="{{ route('categorias.destroy', $categoria) }}"
                              method="POST"
                              style="display:inline;"
                              onsubmit="return confirm('Tens a certeza que queres eliminar esta categoria?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    style="background:#dc3545; color:white; border:0; padding:7px 12px; border-radius:5px; cursor:pointer;">
                                Eliminar
                            </button>

                        </form>

                    </div>

                @endif
            @endauth

        </div>

    @empty

        <p style="color:#aaa;">Ainda não existem categorias disponíveis.</p>

    @endforelse

</div>

@endsection
