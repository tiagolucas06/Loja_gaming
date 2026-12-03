@extends('layouts.loja')

@section('titulo', 'Registar')

@section('conteudo')

<div style="max-width:450px; margin:40px auto; background:#1c1c1c; padding:35px; border-radius:12px; border:1px solid #333;">

    <h1 style="text-align:center;">🎮 Criar Conta</h1>

    <p style="text-align:center; color:#aaa;">
        Junta-te à Loja Gaming!
    </p>

    @if($errors->any())
        <div style="background:#5c2020; color:white; padding:12px; border-radius:5px; margin-bottom:15px;">
            @foreach($errors->all() as $erro)
                <p>{{ $erro }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <label>Nome:</label><br>
        <input type="text" name="name" value="{{ old('name') }}"
               required autofocus autocomplete="name"
               style="width:100%; margin-bottom:18px;">

        <label>Email:</label><br>
        <input type="email" name="email" value="{{ old('email') }}"
               required autocomplete="username"
               style="width:100%; margin-bottom:18px;">

        <label>Password:</label><br>
        <input type="password" name="password"
               required autocomplete="new-password"
               style="width:100%; margin-bottom:18px;">

        <label>Confirmar Password:</label><br>
        <input type="password" name="password_confirmation"
               required autocomplete="new-password"
               style="width:100%; margin-bottom:22px;">

        <button type="submit" class="botao" style="width:100%;">
            Criar Conta
        </button>

    </form>

    <p style="text-align:center; color:#aaa; margin-top:25px;">
        Já tens uma conta?
        <a href="{{ route('login') }}" style="color:#00e676;">
            Entrar
        </a>
    </p>

</div>

@endsection
