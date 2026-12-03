@extends('layouts.loja')

@section('titulo', 'Contacto')

@section('conteudo')

<div style="text-align:center; margin-bottom:35px;">
    <h1>📩 Contacta-nos</h1>
    <p style="color:#aaa;">
        Tens alguma dúvida? Estamos aqui para ajudar!
    </p>
</div>

<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(250px, 1fr)); gap:20px;">

    <div style="background:#1c1c1c; border:1px solid #333; padding:25px; border-radius:10px;">
        <h2>📧 Email</h2>
        <p style="color:#bbb;">Envia-nos as tuas questões.</p>
        <p style="color:#00e676;">contacto@lojagaming.pt</p>
    </div>

    <div style="background:#1c1c1c; border:1px solid #333; padding:25px; border-radius:10px;">
        <h2>📍 Localização</h2>
        <p style="color:#bbb;">Estamos localizados em:</p>
        <p style="color:#00e676;">Portugal</p>
    </div>

    <div style="background:#1c1c1c; border:1px solid #333; padding:25px; border-radius:10px;">
        <h2>🕒 Horário</h2>
        <p style="color:#bbb;">Segunda a Sexta</p>
        <p style="color:#00e676;">09:00 - 18:00</p>
    </div>

</div>

<div style="background:#1c1c1c; border:1px solid #333; padding:30px; border-radius:10px; margin-top:30px; text-align:center;">

    <h2>🎮 Loja Gaming</h2>

    <p style="color:#bbb;">
        A tua loja online de produtos gaming, computadores e acessórios.
    </p>

    <a href="{{ route('produtos.index') }}" class="botao">
        Explorar Produtos
    </a>

</div>

@endsection
