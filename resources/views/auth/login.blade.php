@extends('layouts.loja')

@section('titulo', 'Entrar')

@section('conteudo')

<div style="max-width:450px; margin:40px auto; background:#1c1c1c; padding:35px; border-radius:12px; border:1px solid #333;">

    <h1 style="text-align:center;">🎮 Bem-vindo de volta!</h1>

    <p style="text-align:center; color:#aaa;">
        Entra na tua conta da Loja Gaming.
    </p>

    @if($errors->any())
        <div style="background:#5c2020; color:white; padding:12px; border-radius:5px; margin-bottom:15px;">
            @foreach($errors->all() as $erro)
                <p>{{ $erro }}</p>
            @endforeach
        </div>
    @endif

    @if(session('status'))
        <p style="color:#00e676;">{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <label>Email:</label><br>
        <input type="email" name="email" value="{{ old('email') }}"
               required autofocus autocomplete="username"
               style="width:100%; margin-bottom:20px;">

        <label>Password:</label><br>
        <input type="password" name="password"
               required autocomplete="current-password"
               style="width:100%; margin-bottom:20px;">

        <label style="display:flex; align-items:center; gap:8px; color:#bbb;">
            <input type="checkbox" name="remember">
            Lembrar-me
        </label>

        <br>

        <button type="submit" class="botao" style="width:100%;">
            Entrar
        </button>
    </form>

    <p style="text-align:center; color:#aaa; margin-top:25px;">
        Ainda não tens conta?
        <a href="{{ route('register') }}" style="color:#00e676;">
            Registar
        </a>
    </p>

</div>

@endsection
