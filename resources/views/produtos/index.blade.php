@extends('layouts.loja')

@section('titulo', 'Produtos')

@section('conteudo')

<h1>🛒 Os Nossos Produtos</h1>

<p style="color:#aaa;">Descobre os melhores produtos para o teu setup gaming.</p>

{{-- Pesquisa e filtros --}}
<form action="{{ route('produtos.index') }}" method="GET"
      style="background:#1c1c1c; padding:20px; border-radius:10px; margin-bottom:30px; display:flex; gap:12px; flex-wrap:wrap;">

    <input type="text" name="pesquisa"
           placeholder="Pesquisar produtos..."
           value="{{ request('pesquisa') }}"
           style="flex:1; min-width:180px;">

    <select name="categoria_id">
        <option value="">Todas as categorias</option>
        @foreach($categorias as $categoria)
            <option value="{{ $categoria->id }}"
                {{ request('categoria_id') == $categoria->id ? 'selected' : '' }}>
                {{ $categoria->nome }}
            </option>
        @endforeach
    </select>

    <select name="ordenacao">
        <option value="nome_asc" {{ request('ordenacao') == 'nome_asc' ? 'selected' : '' }}>Nome A-Z</option>
        <option value="nome_desc" {{ request('ordenacao') == 'nome_desc' ? 'selected' : '' }}>Nome Z-A</option>
        <option value="preco_asc" {{ request('ordenacao') == 'preco_asc' ? 'selected' : '' }}>Preço crescente</option>
        <option value="preco_desc" {{ request('ordenacao') == 'preco_desc' ? 'selected' : '' }}>Preço decrescente</option>
    </select>

    <button type="submit" class="botao">Pesquisar</button>

</form>

{{-- Lista de produtos --}}
<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(230px, 1fr)); gap:22px;">

    @forelse($produtos as $produto)

        <div style="background:#1c1c1c; border:1px solid #333; border-radius:10px; overflow:hidden; display:flex; flex-direction:column;">

            @if($produto->imagem)
                <img src="{{ $produto->imagem }}"
                     alt="{{ $produto->nome }}"
                     style="width:100%; height:200px; object-fit:contain; background:white; padding:10px;">
            @else
                <div style="height:200px; background:#252525; display:flex; align-items:center; justify-content:center;">
                    <span style="color:#888;">Sem imagem</span>
                </div>
            @endif

            <div style="padding:18px; flex:1;">

                <p style="color:#00e676; font-size:13px;">
                    {{ $produto->categoria->nome }}
                </p>

                <h3 style="color:white; margin-top:5px;">
                    {{ $produto->nome }}
                </h3>

                <p style="color:#aaa; font-size:14px;">
                    {{ Str::limit($produto->descricao, 85) }}
                </p>

                <p style="color:#00e676; font-size:22px; font-weight:bold;">
                    {{ number_format($produto->preco, 2, ',', '.') }} €
                </p>

                <p style="color:#aaa; font-size:13px;">
                    Stock: {{ $produto->stock }}
                </p>

                <a href="{{ route('produtos.show', $produto) }}" class="botao">
                    Ver detalhes
                </a>

                @auth
                    @if(auth()->user()->is_admin)

                        <div style="margin-top:15px; border-top:1px solid #444; padding-top:12px;">

                            <a href="{{ route('produtos.edit', $produto) }}"
                               style="color:#00e676; text-decoration:none;">
                                Editar
                            </a>

                            <form action="{{ route('produtos.destroy', $produto) }}"
                                  method="POST" style="display:inline;"
                                  onsubmit="return confirm('Tens a certeza que queres eliminar este produto?')">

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

        </div>

    @empty

        <p style="color:#aaa;">Não foram encontrados produtos.</p>

    @endforelse

</div>

@endsection
