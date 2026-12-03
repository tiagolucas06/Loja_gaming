@extends('layouts.loja')

@section('titulo', 'Editar Produto')

@section('conteudo')

<div style="max-width:650px; margin:20px auto; background:#1c1c1c; padding:30px; border-radius:12px; border:1px solid #333;">

    <h1>✏️ Editar Produto</h1>
    <p style="color:#aaa;">Atualiza as informações do produto.</p>

    @if($errors->any())
        <div style="background:#5c2020; color:white; padding:15px; border-radius:5px; margin-bottom:20px;">
            @foreach($errors->all() as $erro)
                <p>{{ $erro }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('produtos.update', $produto) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Nome:</label><br>
        <input type="text" name="nome" value="{{ old('nome', $produto->nome) }}" required style="width:100%; margin-bottom:18px;">

        <label>Descrição:</label><br>
        <textarea name="descricao" required style="width:100%; height:100px; margin-bottom:18px;">{{ old('descricao', $produto->descricao) }}</textarea>

        <label>Preço (€):</label><br>
        <input type="number" name="preco" step="0.01" min="0" value="{{ old('preco', $produto->preco) }}" required style="width:100%; margin-bottom:18px;">

        <label>Stock:</label><br>
        <input type="number" name="stock" min="0" value="{{ old('stock', $produto->stock) }}" required style="width:100%; margin-bottom:18px;">

        <label>Imagem atual:</label><br>

        @if($produto->imagem)
            <img src="{{ $produto->imagem }}" alt="{{ $produto->nome }}" style="width:180px; height:150px; object-fit:contain; background:white; border-radius:8px; padding:10px; margin:10px 0;">
        @else
            <p style="color:#aaa;">Sem imagem disponível.</p>
        @endif

        <br>

        <label>Escolher nova imagem (opcional):</label><br>
        <input type="file" name="imagem" accept="image/jpeg,image/png,image/webp" style="width:100%; margin-bottom:18px;">

        <label>Categoria:</label><br>
        <select name="categoria_id" required style="width:100%; margin-bottom:25px;">
            @foreach($categorias as $categoria)
                <option value="{{ $categoria->id }}"
                    {{ old('categoria_id', $produto->categoria_id) == $categoria->id ? 'selected' : '' }}>
                    {{ $categoria->nome }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="botao">Guardar Alterações</button>

        <a href="{{ route('produtos.index') }}" style="color:#aaa; margin-left:12px; text-decoration:none;">
            Cancelar
        </a>

    </form>

</div>

@endsection
