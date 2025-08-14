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
    <h2 class="subtitulo">Já tem uma conta?<a href="{{ route('login') }}" style="color: #08fd08"> Entrar</a></h2>

    <div class="card" role="region" aria-label="Criar conta">
        <div class="panel" aria-hidden="false">
            <form method="POST" action="{{ route('register') }}" autocomplete="off">
                @csrf

                <div class="row" aria-hidden="false">
                    <label class="field" style="display:block;">
                        <input class="input-pill" type="text" name="name" placeholder="Vinicius" aria-label="Nome"
                            value="{{ old('name') }}" required>
                        <span class="icon-right" title="Nome">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
                                stroke-linecap="round" stroke-linejoin="round" style="color:var(--neon);">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </span>
                    </label>
                    <label class="field" style="display:block;">
                        <input class="input-pill" type="text" name="last_name" placeholder="Tardelli"
                            aria-label="Sobrenome" value="{{ old('last_name') }}" required>
                        <span class="icon-right" title="sobrenome">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
                                stroke-linecap="round" stroke-linejoin="round" style="color:var(--neon);">
                                <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                                <circle cx="8.5" cy="10.5" r="1.8"></circle>
                                <path d="M13 8h6M13 12h6M8 16h8"></path>
                            </svg>
                        </span>
                    </label>
                </div>

                <label class="field" style="display:block;">
                    <input id="email" class="input-pill1" type="email" name="email" placeholder="Email"
                        aria-label="Email" value="{{ old('email') }}" required>
                </label>

                <label class="field pw-field" style="display:block;">
                    <input id="password" class="input-pill1" type="password" name="password" placeholder="Senha"
                        aria-label="Senha" required>
                    <button type="button" class="icon-right eye-btn" aria-label="Mostrar senha" onclick="togglePwd()">
                        <svg id="eye-open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
                            stroke-linecap="round" stroke-linejoin="round" style="color:var(--neon); display:none;">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                        <svg id="eye-closed" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
                            stroke-linecap="round" stroke-linejoin="round" style="color:var(--neon); display:block;">
                            <path d="M17.94 17.94A10.94 10.94 0 0 1 12 20C5 20 1 12 1 12a21.91 21.91 0 0 1 5.06-6.06">
                            </path>
                            <path d="M22.54 8.46A21.89 21.89 0 0 0 19 4.63M1 1l22 22"></path>
                        </svg>
                    </button>
                </label>

                <label class="field pw-field" style="display:block;">
                    <input id="password_confirmation" class="input-pill1" type="password" name="password_confirmation"
                        placeholder="Confirmar senha" aria-label="Confirmar senha" required>
                    <button type="button" class="icon-right eye-btn" aria-label="Mostrar senha de confirmação"
                        onclick="togglePwd2()">
                        <svg id="eye2-open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
                            stroke-linecap="round" stroke-linejoin="round" style="color:var(--neon); display:none;">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                        <svg id="eye2-closed" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
                            stroke-linecap="round" stroke-linejoin="round" style="color:var(--neon); display:block;">
                            <path d="M17.94 17.94A10.94 10.94 0 0 1 12 20C5 20 1 12 1 12a21.91 21.91 0 0 1 5.06-6.06">
                            </path>
                            <path d="M22.54 8.46A21.89 21.89 0 0 0 19 4.63M1 1l22 22"></path>
                        </svg>
                    </button>
                </label>

                <div style="display:flex; gap:12px; margin-top:6px;">
                    <button class="btn-neon" type="submit">Criar Conta</button>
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

        function togglePwd2() {
            const input = document.getElementById("password_confirmation");
            const eyeOpen = document.getElementById("eye2-open");
            const eyeClosed = document.getElementById("eye2-closed");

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