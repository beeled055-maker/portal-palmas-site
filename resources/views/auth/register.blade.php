<div class="register-wrapper">
    <div class="register-card">

        <a href="{{ route('home') }}" class="back-btn"><i class="fas fa-arrow-left"></i> Voltar ao Portal</a>

        <div class="portal-logo-area">
            <h1 class="portal-logo">Portal<span>+p</span></h1>
            <p class="portal-sub">Palmas • PR</p>
        </div>

        <h2 class="form-title">Crie sua conta de Assinante</h2>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label for="name" class="form-label">Nome Completo</label>
                <div class="input-icon-wrapper">
                    <i class="far fa-user input-icon"></i>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                        autocomplete="name" class="form-input" placeholder="Seu nome completo">
                </div>
                @error('name')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="email" class="form-label">E-mail</label>
                <div class="input-icon-wrapper">
                    <i class="far fa-envelope input-icon"></i>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required
                        autocomplete="username" class="form-input" placeholder="seu@email.com">
                </div>
                @error('email')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Senha</label>
                <div class="input-icon-wrapper">
                    <i class="fas fa-lock input-icon"></i>
                    <input id="password" type="password" name="password" required autocomplete="new-password"
                        class="form-input" placeholder="No mínimo 8 caracteres">
                </div>
                @error('password')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation" class="form-label">Confirmar Senha</label>
                <div class="input-icon-wrapper">
                    <i class="fas fa-shield-alt input-icon"></i>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                        autocomplete="new-password" class="form-input" placeholder="Repita a senha">
                </div>
                @error('password_confirmation')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="form-button">Concluir Cadastro <i class="fas fa-check"></i></button>
            </div>
        </form>

        <div class="form-footer">
            <p>Já possui uma conta?
                <a href="{{ route('login') }}" class="form-link">Fazer Login</a>
            </p>
        </div>
    </div>
</div>

<style>
    /* ==============================
       Estilo Global - Grid Editorial Profissional
    ============================== */
    body {
        background-color: #f4f7f6;
        background-image:
            radial-gradient(at 50% 0%, rgba(26, 54, 93, 0.05) 0px, transparent 50%),
            radial-gradient(at 0% 100%, rgba(211, 47, 47, 0.02) 0px, transparent 50%),
            linear-gradient(to right, rgba(0, 0, 0, 0.03) 1px, transparent 1px),
            linear-gradient(to bottom, rgba(0, 0, 0, 0.03) 1px, transparent 1px);
        background-size: 100% 100%, 100% 100%, 40px 40px, 40px 40px;

        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        margin: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
    }

    /* ==============================
       Wrapper do Registro
    ============================== */
    .register-wrapper {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        padding: 30px 24px;
        box-sizing: border-box;
        position: relative;
    }

    /* ==============================
       Card Imprensa Premium
    ============================== */
    .register-card {
        background-color: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 12px;
        box-shadow:
            0 4px 6px -1px rgba(0, 0, 0, 0.05),
            0 20px 40px -5px rgba(26, 54, 93, 0.1);
        padding: 45px 40px;
        width: 100%;
        max-width: 440px;
        box-sizing: border-box;
        position: relative;
        border: 1px solid rgba(255, 255, 255, 0.8);
        border-top: 5px solid #d32f2f;
        animation: fadeIn 0.5s ease-out;
    }

    /* ==============================
       Botão Voltar Elegante
    ============================== */
    .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 24px;
        font-size: 13px;
        font-weight: 500;
        color: #657786;
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .back-btn:hover {
        color: #1a365d;
    }

    /* ==============================
       Brand / Logo Portal+p
    ============================== */
    .portal-logo-area {
        text-align: center;
        margin-bottom: 16px;
    }

    .portal-logo {
        font-size: 32px;
        font-weight: 800;
        color: #1a365d;
        margin: 0;
        letter-spacing: -1px;
    }

    .portal-logo span {
        color: #d32f2f;
    }

    .portal-sub {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: #8898aa;
        margin: 4px 0 0 0;
        font-weight: 700;
    }

    .form-title {
        text-align: center;
        margin-bottom: 32px;
        font-size: 15px;
        color: #4a5568;
        font-weight: 400;
    }

    /* ==============================
       Inputs Corporativos com Ícones
    ============================== */
    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        font-size: 13px;
        color: #2d3748;
    }

    .input-icon-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    .input-icon {
        position: absolute;
        left: 14px;
        color: #a0aec0;
        font-size: 14px;
        pointer-events: none;
    }

    .form-input {
        width: 100%;
        padding: 12px 12px 12px 40px;
        border-radius: 6px;
        border: 1px solid #cbd5e0;
        font-size: 14px;
        color: #2d3748;
        background-color: #f7fafc;
        box-sizing: border-box;
        transition: all 0.2s ease;
        -webkit-appearance: none;
    }

    .form-input:focus {
        outline: none;
        border-color: #1a365d;
        background-color: #fff;
        box-shadow: 0 0 0 3px rgba(26, 54, 93, 0.15);
    }

    .form-error {
        margin-top: 6px;
        color: #e53e3e;
        font-size: 12px;
        font-weight: 500;
    }

    /* ==============================
       Ação Principal (Call to Action)
    ============================== */
    .form-actions {
        margin-top: 30px;
        margin-bottom: 24px;
    }

    .form-button {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background-color: #d32f2f;
        color: #ffffff;
        padding: 14px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 15px;
        font-weight: 700;
        letter-spacing: 0.3px;
        transition: background-color 0.2s ease;
    }

    .form-button:hover {
        background-color: #b71c1c;
    }

    /* ==============================
       Rodapé / Link para Login
    ============================== */
    .form-footer {
        text-align: center;
        font-size: 14px;
        border-top: 1px solid #edf2f7;
        padding-top: 20px;
        color: #718096;
    }

    .form-link {
        color: #d32f2f;
        text-decoration: none;
        font-weight: 700;
        margin-left: 4px;
    }

    .form-link:hover {
        text-decoration: underline;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* ==============================
       Responsividade Otimizada para Mobile
    ============================== */
    @media (max-width: 768px) {
        body {
            background-image: none;
            /* Remove padrões pesados no mobile */
            background-color: #ffffff;
            /* Fundo sólido para focar no cadastro */
        }

        .register-wrapper {
            padding: 16px;
        }

        .register-card {
            padding: 30px 20px;
            box-shadow: none;
            /* Remove sombras complexas */
            border: none;
            border-top: 5px solid #d32f2f;
            background-color: #ffffff;
            max-width: 100%;
        }

        .form-input {
            font-size: 16px;
            /* Impede zoom indesejado no iOS */
            padding: 15px 12px 15px 40px;
            /* Toque físico mais confortável */
        }

        .form-button {
            padding: 16px;
            font-size: 16px;
        }

        .portal-logo {
            font-size: 30px;
        }
    }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
