@extends('layouts.loja')

@section('titulo', 'Adicionar Produto')

@section('conteudo')

<div style="max-width:650px; margin:20px auto; background:#1c1c1c; padding:30px; border-radius:12px; border:1px solid #333;">

    <h1>➕ Adicionar Produto</h1>
    <p style="color:#aaa;">Preenche os dados do novo produto.</p>

    @if($errors->any())
        <div style="background:#5c2020; color:white; padding:15px; border-radius:5px; margin-bottom:20px;">
            @foreach($errors->all() as $erro)
                <p>{{ $erro }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('produtos.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Nome:</label><br>
        <input type="text" name="nome" value="{{ old('nome') }}" required style="width:100%; margin-bottom:18px;">

        <label>Descrição:</label><br>
        <textarea name="descricao" required style="width:100%; height:100px; margin-bottom:18px;">{{ old('descricao') }}</textarea>

        <label>Preço (€):</label><br>
        <input type="number" name="preco" step="0.01" min="0" value="{{ old('preco') }}" required style="width:100%; margin-bottom:18px;">

        <label>Stock:</label><br>
        <input type="number" name="stock" min="0" value="{{ old('stock') }}" required style="width:100%; margin-bottom:18px;">

        <label>Imagem do produto:</label><br>
        <input type="file" name="imagem" accept="image/jpeg,image/png,image/webp" required style="width:100%; margin-bottom:18px;">

        <label>Categoria:</label><br>
        <select name="categoria_id" required style="width:100%; margin-bottom:25px;">
            <option value="">Escolher categoria</option>

            @foreach($categorias as $categoria)
                <option value="{{ $categoria->id }}" {{ old('categoria_id') == $categoria->id ? 'selected' : '' }}>
                    {{ $categoria->nome }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="botao">Guardar Produto</button>

        <a href="{{ route('produtos.index') }}" style="color:#aaa; margin-left:12px; text-decoration:none;">
            Cancelar
        </a>

    </form>

</div>

@endsection
