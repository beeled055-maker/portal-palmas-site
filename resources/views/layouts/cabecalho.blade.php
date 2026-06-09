<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="images/logo.png" href="images/logo.png">
    <title>Portal+P | Palmas-Noticias.</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/cabecalho-noticias.css') }}">
</head>

<style>
    /* ==========================================================================
   VARIÁVEIS DE DESIGN (ESTILO G1) - ESCOPO PROTEGIDO
   ========================================================================== */
    :root {
        --g1-vermelho: #c4170c;
        --g1-vermelho-escura: #9e120a;
        --texto-cinza: #666666;
        --fonte-g1: Arial, Helvetica, sans-serif;
    }

    /* Reset básico */
    html,
    body {
        margin: 0;
        padding: 0;
        font-family: var(--fonte-g1);
    }

    /* ==========================================================================
   BARRA SUPERIOR (PRODUTOS GLOBO)
   ========================================================================== */
    .globo-topbar {
        background-color: #ffffff;
        border-bottom: 1px solid #eeeeee;
        font-size: 13px;
        font-weight: bold;
        min-height: 40px;
        box-sizing: border-box;
        padding: 5px 0;
    }

    .globo-topbar * {
        box-sizing: border-box;
    }

    .topbar-container {
        max-width: 1200px;
        margin: 0 auto;
        height: 100%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0 15px;
        flex-wrap: wrap;
    }

    /* ==========================================================================
   BARRA PRINCIPAL (HEADER DE NOTÍCIAS)
   ========================================================================== */
    .portal-main-nav-header {
        background-color: var(--g1-vermelho) !important;
        min-height: 64px !important;
        width: 100%;
        position: sticky;
        top: 0;
        z-index: 9999;
        box-sizing: border-box;
        padding: 10px 0;
        display: flex;
        align-items: center;
    }

    .portal-main-nav-header * {
        box-sizing: border-box;
    }

    .header-container {
        max-width: 1200px;
        width: 100%;
        margin: 0 auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0 15px;
        gap: 10px;
    }

    /* Logo */
    .header-left {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .logo-area .logo-link {
        display: flex;
        align-items: center;
        text-decoration: none;
        color: #ffffff;
    }

    .portal-brand {
        font-size: 28px;
        font-weight: 800;
        letter-spacing: -1px;
        margin: 0;
        color: #ffffff;
    }

    .portal-brand span {
        font-size: 18px;
        font-weight: 400;
        vertical-align: super;
        margin-left: 2px;
    }

    /* Centro: Título da Seção (Estilizado) */
    .header-center {
        color: #ffffff;
        font-family: "Raleway", sans-serif;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        text-align: center;
        position: relative;
        padding-bottom: 5px;
    }

    /* Efeito moderno no título central */
    .header-center::after {
        content: "";
        position: absolute;
        left: 20%;
        bottom: 0;
        width: 60%;
        height: 2px;
        background: rgba(255, 255, 255, 0.5);
        border-radius: 2px;
    }

    /* Lado Direito */
    .header-right {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .btn-portal-login,
    .nav-logout-box {
        background-color: var(--g1-vermelho-escura);
        color: #ffffff;
        text-decoration: none;
        padding: 8px 16px;
        font-size: 12px;
        font-weight: bold;
        border-radius: 20px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border: none;
    }

    .user-name {
        color: #ffffff;
        font-size: 12px;
        font-weight: bold;
        max-width: 120px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .btn-portal-logout {
        background: none;
        border: none;
        color: #ffcccc;
        font-size: 11px;
        font-weight: bold;
        text-transform: uppercase;
        cursor: pointer;
        padding-left: 8px;
        border-left: 1px solid rgba(255, 255, 255, 0.3);
    }

    .btn-portal-logout:hover {
        color: #ffffff;
    }

    /* Tempo e Clima */
    .g1-tempo-clima {
        display: flex;
        align-items: center;
        font-size: 12px;
        color: #666666;
    }

    .tempo-temp {
        color: var(--g1-vermelho);
        font-weight: bold;
    }

    /* ==========================================================================
   RESPONSIVIDADE
   ========================================================================== */
    @media (max-width: 992px) {
        .header-center {
            font-size: 16px;
        }
    }

    @media (max-width: 768px) {
        .topbar-container {
            justify-content: center;
        }

        .header-center {
            display: none;
        }

        .portal-brand {
            font-size: 24px;
        }
    }
</style>

<body>

    <div class="globo-topbar">
        <div class="topbar-container">
            <div class="g1-tempo-clima">
                <span class="tempo-cidade">Palmas, PR</span>
                <span class="tempo-separador">—</span>
                <span id="tempo-temperatura" class="tempo-temp">...</span>
                <span class="tempo-separador">—</span>
                <span id="tempo-hora" class="tempo-hora">00:00</span>
            </div>
        </div>
    </div>

    <script>
        // 1. ATUALIZAÇÃO DO HORÁRIO EM TEMPO REAL
        function atualizarHorario() {
            const elementoHora = document.getElementById('tempo-hora');
            if (!elementoHora) return;
            const agora = new Date();
            const horas = String(agora.getHours()).padStart(2, '0');
            const minutos = String(agora.getMinutes()).padStart(2, '0');
            elementoHora.textContent = `${horas}:${minutos}`;
        }
        setInterval(atualizarHorario, 1000);
        document.addEventListener('DOMContentLoaded', atualizarHorario);

        // 2. BUSCA DA PREVISÃO DO TEMPO REAL
        async function buscarClima() {
            const elementoTemp = document.getElementById('tempo-temperatura');
            if (!elementoTemp) return;
            try {
                const resposta = await fetch('https://api.hgbrasil.com/weather?format=json-cors&woeid=456831');
                const dados = await resposta.json();
                if (dados && dados.results) {
                    const temp = dados.results.temp;
                    const condicao = dados.results.description;
                    elementoTemp.textContent = `${temp}°C`;
                    elementoTemp.setAttribute('title', condicao);
                } else {
                    elementoTemp.textContent = '--°C';
                }
            } catch (erro) {
                console.error('Erro ao buscar clima:', erro);
                elementoTemp.textContent = '--°C';
            }
        }
        document.addEventListener('DOMContentLoaded', buscarClima);
        setInterval(buscarClima, 15 * 60 * 1000);
    </script>

    <header class="portal-main-nav-header">
        <div class="header-container">

            <div class="header-left">
                <div class="logo-area">
                    <a href="{{ route('home') }}" class="logo-link">
                        <h1 class="portal-brand">Portal<span>+p</span></h1>
                    </a>
                </div>
            </div>

            <div class="header-center">
                ÚLTIMAS NOTÍCIAS
            </div>

            <div class="header-right">

                @guest
                    <a href="{{ route('login') }}" class="btn-portal-login">
                        <i class="bi bi-person-circle"></i> <span>Entrar</span>
                    </a>
                @endguest

                @auth
                    @php
                        $countAg = \App\Models\Agendamento::count();
                    @endphp

                    <div class="nav-logout-box">
                        <span class="user-name"><i class="bi bi-person-circle"></i> {{ Auth::user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}" class="logout-form">
                            @csrf
                            <button type="submit" class="btn-portal-logout">Sair</button>
                        </form>
                    </div>
                @endauth
            </div>

        </div>
    </header>

    @auth
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const badge = document.querySelector('.menu-notificacao .badge-count');
                const linkNotificacao = document.querySelector('.menu-notificacao a');
                const totalNotificacoes = {{ $countAg ?? 0 }};
                let vistas = parseInt(localStorage.getItem('notificacoesVistas') || '0');

                if (totalNotificacoes > vistas) {
                    if (badge) {
                        badge.style.display = 'inline-flex';
                        badge.textContent = totalNotificacoes - vistas;
                    }
                } else {
                    if (badge) badge.style.display = 'none';
                }

                if (linkNotificacao) {
                    linkNotificacao.addEventListener('click', () => {
                        localStorage.setItem('notificacoesVistas', totalNotificacoes);
                        if (badge) badge.style.display = 'none';
                    });
                }
            });
        </script>
    @endauth
</body>

</html>
