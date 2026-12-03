<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('titulo') - Loja Gaming</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #101010;
            color: #eeeeee;
        }

        header {
            background: #181818;
            padding: 20px 40px;
            border-bottom: 2px solid #00c853;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        nav h2 {
            color: #00e676;
            margin: 0;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin: 8px;
            font-weight: bold;
        }

        nav a:hover {
            color: #00e676;
        }

        nav button {
            background: #00c853;
            color: #101010;
            border: none;
            padding: 9px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        nav button:hover {
            background: #00e676;
        }

        .conteudo {
            max-width: 1150px;
            min-height: 75vh;
            margin: 35px auto;
            padding: 25px;
        }

        h1, h2, h3 {
            color: #00e676;
        }

        .botao {
            display: inline-block;
            background: #00c853;
            color: #101010;
            padding: 11px 18px;
            border-radius: 6px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }

        .botao:hover {
            background: #00e676;
        }

        input, textarea, select {
            background: #222;
            color: white;
            border: 1px solid #444;
            border-radius: 5px;
            padding: 10px;
            margin-top: 5px;
            max-width: 100%;
        }

        input:focus, textarea:focus, select:focus {
            outline: 1px solid #00e676;
        }

        .mensagem {
            background: #174d2b;
            color: #b9f6ca;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        footer {
            background: #181818;
            color: #aaa;
            text-align: center;
            padding: 25px;
            margin-top: 50px;
            border-top: 2px solid #00c853;
        }

        /* Melhorias para telemóveis e tablets */
        @media (max-width: 768px) {
            header {
                padding: 15px;
            }

            nav {
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 12px;
            }

            nav > div {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                align-items: center;
                gap: 8px;
            }

            nav a {
                display: inline-block;
                margin: 5px;
                font-size: 14px;
            }

            nav button {
                margin: 5px;
            }

            .conteudo {
                width: 100%;
                padding: 15px;
                margin: 20px auto;
            }

            img {
                max-width: 100%;
                height: auto;
            }

            button, input, select, textarea {
                max-width: 100%;
            }

            footer {
                padding: 20px 10px;
                font-size: 14px;
            }
        }
    </style>
</head>

<body>

<header>
    <nav>
        <h2>🎮 Loja Gaming</h2>

        <div>
            <a href="{{ route('inicio') }}">Início</a>
            <a href="{{ route('produtos.index') }}">Produtos</a>
            <a href="{{ route('categorias.index') }}">Categorias</a>
            <a href="{{ route('contacto') }}">Contacto</a>

            @auth
                @if(auth()->user()->is_admin)
                    <a href="{{ route('produtos.create') }}">Adicionar produto</a>
                    <a href="{{ route('categorias.create') }}">Adicionar categoria</a>
                @endif

                <a href="{{ route('dashboard') }}">Painel</a>

                <form action="{{ route('logout') }}" method="POST" style="display:inline">
                    @csrf
                    <button type="submit">Sair</button>
                </form>
            @else
                <a href="{{ route('login') }}">Entrar</a>
                <a href="{{ route('register') }}">Registar</a>
            @endauth
        </div>
    </nav>
</header>

<main class="conteudo">

    @if(session('sucesso'))
        <div class="mensagem">
            {{ session('sucesso') }}
        </div>
    @endif

    @yield('conteudo')

</main>

<footer>
    <p>🎮 Loja Gaming © 2026 - Todos os direitos reservados</p>
</footer>

</body>
</html>
