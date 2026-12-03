@extends('layouts.loja')

@section('conteudo')
<div style="max-width: 650px; margin: 40px auto; background: #1b1b1b; padding: 30px; border-radius: 12px;">

    <h1 style="color: #39ff14; margin-bottom: 10px;">Adicionar Categoria</h1>
    <p style="color: #aaa; margin-bottom: 25px;">
        Crie uma nova categoria para organizar os produtos da loja.
    </p>

    @if ($errors->any())
        <div style="background: #4a1515; color: white; padding: 12px; border-radius: 6px; margin-bottom: 20px;">
            @foreach ($errors->all() as $erro)
                <p>{{ $erro }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('categorias.store') }}" method="POST">
        @csrf

        <label style="color: white;">Nome da categoria</label>
        <input type="text" name="nome" value="{{ old('nome') }}"
            placeholder="Ex: Consolas" required
            style="width: 100%; padding: 12px; margin: 8px 0 20px; border-radius: 6px;">

        <label style="color: white;">Descrição</label>
        <textarea name="descricao" rows="4"
            placeholder="Descreva esta categoria..."
            style="width: 100%; padding: 12px; margin: 8px 0 20px; border-radius: 6px;">{{ old('descricao') }}</textarea>

        <button type="submit"
            style="background: #39ff14; color: black; padding: 12px 22px; border: none; border-radius: 6px; font-weight: bold; cursor: pointer;">
            Guardar Categoria
        </button>

        <a href="{{ route('categorias.index') }}"
            style="color: #aaa; margin-left: 15px; text-decoration: none;">
            Cancelar
        </a>
    </form>
</div>
@endsection