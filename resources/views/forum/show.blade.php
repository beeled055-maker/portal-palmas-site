@include('layouts.cabecalho')

<style>
    /* ===== PALETA DE CORES EDITORIAL REFINADA ===== */
    :root {
        --primary-news: #0f172a;
        /* Azul Escuro / Grafite Editorial */
        --accent-social: #e11d48;
        /* Vermelho Alerta G1/Nexo */
        --accent-hover: #be123c;
        /* Vermelho Profundo Hover */
        --bg-portal: #f8fafc;
        /* Fundo off-white limpo */
        --card-bg: #ffffff;
        /* Fundo dos blocos limpo */
        --text-main: #1e293b;
        /* Corpo de texto principal */
        --text-muted: #64748b;
        /* Subtítulos e metadados */
        --border-refined: #e2e8f0;
        /* Linhas divisórias ultra-finas */
        --shadow-sm: 0 1px 3px 0 rgba(0, 0, 0, 0.05), 0 1px 2px -1px rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 6px -1px rgba(15, 23, 42, 0.05), 0 2px 4px -2px rgba(15, 23, 42, 0.05);
    }

    .forum-scope {
        background-color: var(--bg-portal);
        padding: 60px 0;
        width: 100%;
        min-height: 100vh;
        color: var(--text-main);
        font-family: "Inter", system-ui, -apple-system, sans-serif;
    }

    @media (max-width: 768px) {
        .forum-scope {
            padding: 32px 0;
        }
    }

    .forum-container {
        max-width: 820px;
        /* Largura ideal para leitura de artigos/debates */
        margin: 0 auto;
        padding: 0 24px;
        box-sizing: border-box;
        display: flex;
        flex-direction: column;
        animation: fadeInRefined 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }

    @media (max-width: 576px) {
        .forum-container {
            padding: 0 16px;
        }
    }

    .forum-container * {
        box-sizing: border-box;
    }

    @keyframes fadeInRefined {
        from {
            opacity: 0;
            transform: translateY(8px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* ===== BOTÃO VOLTAR REFINADO ===== */
    .btn-portal-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: transparent;
        color: var(--text-muted);
        padding: 8px 0;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
        border: none;
        transition: all 0.2s ease;
        margin-bottom: 32px;
        align-self: flex-start;
    }

    .btn-portal-back:hover {
        color: var(--primary-news);
        transform: translateX(-4px);
    }

    .btn-portal-back svg {
        width: 16px;
        height: 16px;
        stroke: currentColor;
        transition: transform 0.2s ease;
    }

    /* ===== CABEÇALHO DO TÓPICO (EDITORIAL PREMIUM) ===== */
    .topic-editorial-header {
        border-bottom: 2px solid var(--primary-news);
        padding-bottom: 32px;
        margin-bottom: 40px;
        text-align: left;
        width: 100%;
    }

    .topic-editorial-header h1 {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--primary-news);
        margin: 0 0 16px 0;
        letter-spacing: -1.2px;
        line-height: 1.2;
    }

    .topic-editorial-header .main-description {
        font-size: 1.2rem;
        color: #334155;
        line-height: 1.65;
        margin: 0 0 20px 0;
        font-weight: 400;
    }

    .topic-meta-data {
        font-size: 0.85rem;
        color: var(--text-muted);
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .topic-meta-data strong {
        color: var(--primary-news);
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .topic-editorial-header h1 {
            font-size: 1.9rem;
            letter-spacing: -0.8px;
        }

        .topic-editorial-header .main-description {
            font-size: 1.05rem;
        }
    }

    /* ===== TIMELINE DE RESPOSTAS (ESTILO ARTIGO) ===== */
    .chat-section-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--primary-news);
        margin: 0 0 24px 0;
        letter-spacing: -0.3px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .conversas-timeline {
        position: relative;
        padding-left: 24px;
        margin-bottom: 48px;
    }

    .conversas-timeline::before {
        content: '';
        position: absolute;
        left: 7px;
        top: 8px;
        bottom: 0;
        width: 2px;
        background: var(--border-refined);
    }

    /* Item individual da timeline */
    .conversa-item {
        position: relative;
        margin-bottom: 32px;
    }

    .conversa-item:last-child {
        margin-bottom: 0;
    }

    /* Marcador da linha */
    .conversa-marker {
        position: absolute;
        left: -24px;
        top: 4px;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background: var(--bg-portal);
        border: 2px solid var(--text-muted);
        z-index: 2;
        transition: all 0.2s ease;
    }

    .conversa-item:hover .conversa-marker {
        border-color: var(--accent-social);
        background: var(--accent-social);
    }

    .conversa-wrapper {
        background: var(--card-bg);
        border-radius: 8px;
        padding: 20px 24px;
        border: 1px solid var(--border-refined);
        box-shadow: var(--shadow-sm);
        display: flex;
        gap: 16px;
    }

    .conversa-item-checkbox {
        margin-top: 4px;
        width: 16px;
        height: 16px;
        accent-color: var(--accent-social);
        cursor: pointer;
    }

    .conversa-content {
        flex: 1;
    }

    .conversa-content p {
        font-size: 1rem;
        color: #334155;
        margin: 0 0 10px 0;
        line-height: 1.6;
        word-break: break-word;
    }

    .conversa-meta-info {
        font-size: 0.82rem;
        color: var(--text-muted);
        margin: 0;
    }

    .conversa-meta-info strong {
        color: var(--primary-news);
        font-weight: 600;
    }

    @media (max-width: 576px) {
        .conversas-timeline {
            padding-left: 16px;
        }

        .conversas-timeline::before {
            left: 3px;
        }

        .conversa-marker {
            left: -17px;
            width: 12px;
            height: 12px;
            top: 6px;
        }

        .conversa-wrapper {
            padding: 16px;
        }
    }

    /* ===== ÁREA DO FORMULÁRIO DE RESPOSTA ===== */
    .form-section-box {
        background: var(--card-bg);
        border-radius: 12px;
        padding: 32px;
        border: 1px solid var(--border-refined);
        box-shadow: var(--shadow-sm);
        margin-top: 20px;
    }

    @media (max-width: 576px) {
        .form-section-box {
            padding: 20px;
        }
    }

    .form-section-box h4 {
        font-size: 1.15rem;
        font-weight: 700;
        color: var(--primary-news);
        margin: 0 0 24px 0;
        letter-spacing: -0.3px;
    }

    .form-grid-inputs {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .input-block {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .input-block label {
        font-weight: 600;
        color: var(--text-main);
        font-size: 0.88rem;
    }

    .custom-input {
        padding: 12px 16px;
        border-radius: 6px;
        border: 1px solid var(--border-refined);
        font-size: 0.95rem;
        color: var(--text-main);
        background: #f8fafc;
        width: 100%;
        outline: none;
        transition: all 0.2s ease;
    }

    .custom-input:focus {
        background: #fff;
        border-color: var(--primary-news);
        box-shadow: 0 0 0 1px var(--primary-news);
    }

    .custom-input[readonly] {
        background: #f1f5f9;
        color: var(--text-muted);
        cursor: not-allowed;
    }

    /* ===== BOTÕES DE AÇÃO INTERATIVA ===== */
    .btn-editorial-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 0 24px;
        height: 44px;
        font-size: 0.9rem;
        font-weight: 600;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        transition: background 0.15s ease;
    }

    .btn-submit-opinion {
        background: var(--accent-social);
        color: white;
    }

    .btn-submit-opinion:hover {
        background: var(--accent-hover);
    }

    .btn-admin-delete {
        background: #fff;
        color: #dc2626;
        border: 1px solid #fca5a5;
        height: 34px;
        font-size: 0.8rem;
        padding: 0 12px;
    }

    .btn-admin-delete:hover {
        background: #fef2f2;
        border-color: #ef4444;
    }

    @media (max-width: 576px) {
        .btn-submit-opinion {
            width: 100%;
        }
    }
</style>

<div class="forum-scope">
    <div class="forum-container">

        {{-- BOTÃO VOLTAR DESIGN MINIMALISTA --}}
        <a href="{{ route('forum.index') }}#servicos" class="btn-portal-back">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7 m0 0l7-7 m-7 7h18" />
            </svg>
            Voltar ao feed de debates
        </a>

        {{-- CABEÇALHO DO TÓPICO PREMIUM --}}
        <div class="topic-editorial-header">
            <h1>{{ $topico->titulo }}</h1>
            <p class="main-description">{{ $topico->descricao }}</p>
            <div class="topic-meta-data">
                <span>Por <strong>{{ $topico->autor }}</strong></span>
                <span>•</span>
                <span>Publicado em {{ $topico->created_at->format('d/m/Y') }}</span>
            </div>
        </div>

        @php
            $admins = ['carolbrm265@gmail.com', 'fernandes.junior@ifpr.edu.br', 'jean.gentilini@ifpr.edu.br'];
            $isAdmin = Auth::check() && in_array(strtolower(Auth::user()->email), $admins);
        @endphp

        {{-- SEÇÃO DE CONTRIBUIÇÕES / MENSAGENS --}}
        <div class="chat-section-title">
            <span>Respostas da Comunidade ({{ count($conversas) }})</span>
        </div>

        <form action="{{ route('forum.conversas.excluirSelecionadas', $topico->id) }}" method="POST">
            @csrf
            @method('DELETE')

            @if ($isAdmin && count($conversas) > 0)
                <div style="margin-bottom: 20px; text-align: left;">
                    <button type="submit" class="btn-editorial-action btn-admin-delete">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M3 6h18m-2 0v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6m3 0V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                        </svg>
                        Excluir Selecionadas
                    </button>
                </div>
            @endif

            <div class="conversas-timeline">
                @forelse ($conversas as $conversa)
                    <div class="conversa-item">
                        <div class="conversa-marker"></div>
                        <div class="conversa-wrapper">
                            @if ($isAdmin)
                                <input type="checkbox" name="conversas[]" value="{{ $conversa->id }}"
                                    class="conversa-item-checkbox">
                            @endif

                            <div class="conversa-content">
                                <p>{{ $conversa->conteudo }}</p>
                                <p class="conversa-meta-info">
                                    <strong>&#64;{{ $conversa->autor }}</strong> —
                                    {{ $conversa->created_at->format('d/m/Y \à\s H:i') }}
                                </p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div
                        style="background: var(--card-bg); border: 1px solid var(--border-refined); padding: 32px; text-align: center; border-radius: 8px; color: var(--text-muted); font-size: 0.95rem;">
                        Nenhuma contribuição enviada para este tópico. Seja o primeiro a opinar abaixo.
                    </div>
                @endforelse
            </div>
        </form>

        {{-- FORMULÁRIO DE ENVIO DE RESPOSTAS EDITORIAL --}}
        <div class="form-section-box">
            <h4>Participe deste Debate Público</h4>

            <form action="{{ route('forum.responder', $topico->id) }}" method="POST">
                @csrf

                <div class="form-grid-inputs">
                    <div class="input-block">
                        <label for="autor">Sua Identificação no Portal</label>
                        <input type="text" class="custom-input" name="autor" id="autor"
                            value="{{ auth()->user()->name ?? '' }}" placeholder="Anônimo" readonly>
                    </div>

                    <div class="input-block">
                        <label for="conteudo">Seu Argumento ou Ponto de Vista</label>
                        <textarea name="conteudo" id="conteudo" class="custom-input" rows="4" required
                            placeholder="Contribuir de forma construtiva sobre as realidades socioeconômicas e de infraestrutura..."></textarea>
                    </div>

                    <div style="display: flex; justify-content: flex-end; margin-top: 4px;">
                        <button type="submit" class="btn-editorial-action btn-submit-opinion">
                            Publicar Resposta
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="22" y1="2" x2="11" y2="13"></line>
                                <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                            </svg>
                        </button>
                    </div>
                </div>
            </form>
        </div>

    </div>
</div>



@include('layouts.footer')
