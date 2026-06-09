<div class="login-wrapper">
    <div class="login-container">

        <div class="login-card-section">
            <div class="login-card-content">
                <a href="{{ route('home') }}" class="back-btn"><i class="fas fa-arrow-left"></i> Voltar ao Portal</a>

                <div class="portal-logo-area">
                    <h1 class="portal-logo">Portal<span>+p</span></h1>
                    <p class="portal-sub">Palmas • PR</p>
                </div>

                <h2 class="login-title">Acesso do Assinante / Colaborador</h2>

                @if (session('status'))
                    <p class="login-status">{{ session('status') }}</p>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="form-group">
                        <label for="email" class="form-label">E-mail cadastrado</label>
                        <div class="input-icon-wrapper">
                            <i class="far fa-envelope input-icon"></i>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                                autofocus autocomplete="username" class="form-input" placeholder="seu@email.com">
                        </div>
                        @error('email')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Sua senha</label>
                        <div class="input-icon-wrapper">
                            <i class="fas fa-lock input-icon"></i>
                            <input id="password" type="password" name="password" required
                                autocomplete="current-password" class="form-input" placeholder="••••••••">
                        </div>
                        @error('password')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-options">
                        <label for="remember_me" class="remember-label">
                            <input id="remember_me" type="checkbox" name="remember" class="remember-checkbox">
                            <span class="remember-text">Manter conectado</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="form-link">Esqueceu a senha?</a>
                        @endif
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="form-button">Entrar no Portal <i
                                class="fas fa-arrow-right"></i></button>
                    </div>
                </form>

                <div class="form-footer">
                    <p>Ainda não tem uma conta?
                        <a href="{{ route('register') }}" class="form-register-link">Acesse agora.</a>
                    </p>
                </div>

                <div class="mobile-support-card">
                    <div class="mobile-support-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <div class="mobile-support-text">
                        <h3>Precisa de ajuda?</h3>
                        <p>Dificuldades para acessar? Entre em contato com nosso suporte.</p>
                        <a href="mailto:carolbrm265@gmail.com" class="mobile-support-link">
                            <i class="far fa-envelope"></i> carolbrm265@gmail.com
                        </a>
                    </div>
                </div>

            </div>
        </div>

        <div class="login-sidebar">
            <div class="sidebar-overlay"></div>
            <div class="sidebar-content">
                <div class="support-icon-box">
                    <i class="fas fa-headset"></i>
                </div>
                <h3>Precisa de ajuda?</h3>
                <p>Em caso de perda de e-mail ou senha, ou se encontrar dificuldades para acessar sua conta, entre em
                    contato direto com a nossa equipe de suporte.</p>
                <a href="mailto:carolbrm265@gmail.com" class="support-email-link">
                    <i class="far fa-envelope"></i> carolbrm265@gmail.com
                </a>
            </div>
        </div>

    </div>
</div>

<style>
    /* ==============================
       Estilo Global e Reset
    ============================== */
    body {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        margin: 0;
        padding: 0;
        background-color: #ffffff;
        min-height: 100vh;
    }

    .login-wrapper {
        width: 100vw;
        height: 100vh;
        overflow-x: hidden;
    }

    .login-container {
        display: flex;
        width: 100%;
        height: 100%;
    }

    /* ==============================
       Seção do Formulário (Lado Esquerdo)
    ============================== */
    .login-card-section {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #ffffff;
        padding: 40px;
        box-sizing: border-box;
    }

    .login-card-content {
        width: 100%;
        max-width: 400px;
        animation: fadeIn 0.5s ease-out;
    }

    /* Oculto por padrão no Desktop */
    .mobile-support-card {
        display: none;
    }

    /* ==============================
       Barra Lateral em Vermelho (Lado Direito - Desktop)
    ============================== */
    .login-sidebar {
        flex: 1;
        position: relative;
        background-image: url('https://images.unsplash.com/photo-1495020689067-958852a6565d?q=80&w=1200&auto=format&fit=crop');
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px;
        color: #ffffff;
        box-sizing: border-box;
    }

    .sidebar-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(140, 15, 15, 0.96) 0%, rgba(211, 47, 47, 0.92) 100%);
        z-index: 1;
    }

    .sidebar-content {
        position: relative;
        z-index: 2;
        text-align: center;
        max-width: 360px;
    }

    .support-icon-box {
        width: 64px;
        height: 64px;
        background-color: rgba(0, 0, 0, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 24px auto;
        font-size: 26px;
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .sidebar-content h3 {
        font-size: 26px;
        margin: 0 0 16px 0;
        font-weight: 700;
        letter-spacing: -0.5px;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.15);
    }

    .sidebar-content p {
        font-size: 15px;
        line-height: 1.6;
        color: rgba(255, 255, 255, 0.9);
        margin: 0 0 32px 0;
    }

    .support-email-link {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background-color: #1a202c;
        color: #ffffff;
        padding: 14px 28px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 700;
        transition: all 0.2s ease;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .support-email-link:hover {
        background-color: #2d3748;
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.4);
    }

    /* ==============================
       Elementos do Formulário
    ============================== */
    .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 32px;
        font-size: 13px;
        font-weight: 500;
        color: #657786;
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .back-btn:hover {
        color: #1a365d;
    }

    .portal-logo-area {
        text-align: center;
        margin-bottom: 16px;
    }

    .portal-logo {
        font-size: 36px;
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

    .login-title {
        text-align: center;
        margin-bottom: 36px;
        font-size: 15px;
        color: #4a5568;
        font-weight: 400;
    }

    .login-status {
        background-color: #fff5f5;
        border-left: 4px solid #e53e3e;
        padding: 10px;
        font-size: 14px;
        color: #c53030;
        border-radius: 4px;
        margin-bottom: 20px;
    }

    .form-group {
        margin-bottom: 24px;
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
        padding: 14px 14px 14px 40px;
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

    .form-options {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 32px;
    }

    .remember-label {
        display: flex;
        align-items: center;
        font-size: 13px;
        color: #4a5568;
        cursor: pointer;
    }

    .remember-checkbox {
        margin-right: 8px;
        accent-color: #1a365d;
        width: 16px;
        height: 16px;
    }

    .form-link {
        font-size: 13px;
        color: #1a365d;
        text-decoration: none;
        font-weight: 500;
    }

    .form-link:hover {
        text-decoration: underline;
    }

    .form-actions {
        margin-bottom: 28px;
    }

    .form-button {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background-color: #d32f2f;
        color: #ffffff;
        padding: 15px;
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

    .form-footer {
        text-align: center;
        font-size: 14px;
        border-top: 1px solid #edf2f7;
        padding-top: 24px;
        color: #718096;
    }

    .form-register-link {
        color: #d32f2f;
        text-decoration: none;
        font-weight: 700;
        margin-left: 4px;
    }

    .form-register-link:hover {
        text-decoration: underline;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateX(-10px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    /* ==============================
       Responsividade (Celulares e Tablets)
    ============================== */
    @media (max-width: 992px) {
        body {
            background-color: #ffffff;
        }

        .login-wrapper {
            height: auto;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-container {
            flex-direction: column;
            height: auto;
            width: 100%;
        }

        .login-card-section {
            padding: 32px 20px;
            width: 100%;
        }

        .login-card-content {
            max-width: 100%;
        }

        /* Esconde a barra lateral padrão do Desktop */
        .login-sidebar {
            display: none;
        }

        /* ATIVA O CARD DE SUPORTE MOBILE COMPACTO */
        .mobile-support-card {
            display: flex;
            align-items: center;
            gap: 16px;
            background: linear-gradient(135deg, #8c0f0f 0%, #d32f2f 100%);
            color: #ffffff;
            padding: 20px;
            border-radius: 8px;
            margin-top: 32px;
            box-shadow: 0 4px 15px rgba(211, 47, 47, 0.2);
            text-align: left;
        }

        .mobile-support-icon {
            font-size: 24px;
            background-color: rgba(0, 0, 0, 0.15);
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border: 1px solid rgba(255, 255, 255, 0.25);
        }

        .mobile-support-text h3 {
            margin: 0 0 4px 0;
            font-size: 16px;
            font-weight: 700;
        }

        .mobile-support-text p {
            margin: 0 0 12px 0;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.9);
            line-height: 1.4;
        }

        .mobile-support-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background-color: #1a202c;
            color: #ffffff;
            padding: 8px 14px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }
    }

    @media (max-width: 480px) {
        .form-options {
            flex-direction: row;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .remember-text,
        .form-link {
            font-size: 12px;
        }

        .portal-logo {
            font-size: 32px;
        }

        .form-input {
            font-size: 16px;
            padding: 16px 14px 16px 40px;
        }

        .form-button {
            padding: 16px;
        }

        /* Ajuste do card de suporte para celulares muito pequenos */
        .mobile-support-card {
            flex-direction: column;
            text-align: center;
            gap: 12px;
        }

        .mobile-support-text {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
    }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
