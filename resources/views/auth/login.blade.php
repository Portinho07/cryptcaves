<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css/cadastro.css">
    <title>Entrar</title>
</head>

<body>
    <h1 class="nome">CryptCave</h1>
    <h1 class="titulo">Criar uma conta.</h1>
    <h2 class="subtitulo">Não tem uma conta ainda?<a href="{{ route('register') }}" style="color: #08fd08"> Register</a></h2>

    <div class="card" role="region" aria-label="Entrar na conta">
        <div class="panel" aria-hidden="false">
            <form method="POST" action="{{ route('login') }}" autocomplete="off">
                @csrf

                <label class="field" style="display:block;">
                    <input id="email" class="input-pill1" type="email" name="email" placeholder="Email"
                        aria-label="Email" value="{{ old('email') }}" required>
                </label>

                <label class="field pw-field" style="display:block;">
                    <input id="password" class="input-pill1" type="password" name="password" placeholder="Senha"
                        aria-label="Senha" required>
                    <button type="button" class="icon-right eye-btn" aria-label="Mostrar senha" onclick="togglePwd()">
                        <!-- SVG olho -->
                    </button>
                </label>

                <div style="display:flex; gap:12px; margin-top:6px;">
                    <button class="btn-neon" type="submit">Entrar</button>
                </div>

                <!-- Erros de validação -->
                @if ($errors->any())
                    <div class="errors" style="color:red; margin-top:10px;">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </form>
        </div>

        <div
            style="display:flex; align-items:center; justify-content:center; width: 1000px; position: relative; top: -250px;">
            <img src="{{ asset('hacker3.png') }}" width="850" height="700" alt="hacker">
        </div>
    </div>

    <script>
        function togglePwd() {
            const input = document.getElementById("password");
            const eyeOpen = document.getElementById("eye-open");
            const eyeClosed = document.getElementById("eye-closed");

            if (input.type === "password") {
                input.type = "text";
                eyeOpen.style.display = "block";
                eyeClosed.style.display = "none";
            } else {
                input.type = "password";
                eyeOpen.style.display = "none";
                eyeClosed.style.display = "block";
            }
        }

    </script>
</body>

</html>