@include('layouts.cabecalho')
@php
    /*
    |--------------------------------------------------------------------------
    | Página do Fórum / Chat Comunidade - Portal de Notícias Palmas
    | Tema: Desigualdade Social e Debates Regionais (Responsividade Avançada)
    |--------------------------------------------------------------------------
    */
@endphp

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

    /* Bloco Geral e Espaçamentos Responsivos */
    .forum-scope {
        background-color: var(--bg-portal);
        padding: 40px 0;
        width: 100%;
        min-height: 100vh;
        color: var(--text-main);
    }

    @media (max-width: 768px) {
        .forum-scope {
            padding: 20px 0;
        }
    }

    .forum-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 24px;
        font-family: "Inter", system-ui, -apple-system, sans-serif;
        box-sizing: border-box;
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

    /* ===== HEADER JORNALÍSTICO (EDITORIAL) ===== */
    .portal-header {
        border-bottom: 2px solid var(--primary-news);
        padding-bottom: 24px;
        margin-bottom: 32px;
        text-align: left;
    }

    .portal-header .editoria-tag {
        display: inline-block;
        background: var(--accent-social);
        color: #fff;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        padding: 3px 10px;
        letter-spacing: 1.2px;
        margin-bottom: 12px;
        border-radius: 3px;
    }

    .portal-header h1 {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--primary-news);
        margin: 0 0 12px 0;
        letter-spacing: -1.2px;
        line-height: 1.15;
    }

    .portal-header p {
        color: var(--text-muted);
        font-size: 1.05rem;
        margin: 0;
        max-width: 760px;
        line-height: 1.6;
    }

    @media (max-width: 768px) {
        .portal-header h1 {
            font-size: 2rem;
            letter-spacing: -0.8px;
        }

        .portal-header p {
            font-size: 0.95rem;
        }
    }

    /* ===== CONTROLES DE BUSCA E FILTROS ===== */
    .controls-wrapper {
        background: var(--card-bg);
        padding: 16px 20px;
        border-radius: 10px;
        border: 1px solid var(--border-refined);
        display: flex;
        flex-direction: row;
        flex-wrap: wrap;
        gap: 16px;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 32px;
        box-shadow: var(--shadow-sm);
    }

    .search-filter-group {
        display: flex;
        flex: 1;
        gap: 12px;
        min-width: 280px;
    }

    .search-filter-group input {
        flex: 2;
        height: 44px;
        padding: 0 16px;
        border-radius: 8px;
        border: 1px solid var(--border-refined);
        background: #f8fafc;
        font-size: 0.95rem;
        color: var(--text-main);
        outline: none;
        transition: all 0.2s ease;
        width: 100%;
    }

    .search-filter-group select {
        flex: 1;
        height: 44px;
        padding: 0 12px;
        border-radius: 8px;
        border: 1px solid var(--border-refined);
        background: #f8fafc;
        font-size: 0.95rem;
        color: var(--text-main);
        outline: none;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .top-buttons {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .search-filter-group input:focus,
    .search-filter-group select:focus {
        background: #fff;
        border-color: var(--primary-news);
        box-shadow: 0 0 0 1px var(--primary-news);
    }

    @media (max-width: 840px) {
        .controls-wrapper {
            flex-direction: column;
            align-items: stretch;
        }

        .search-filter-group {
            flex-direction: column;
            width: 100%;
        }

        .top-buttons {
            width: 100%;
        }

        .top-buttons .btn-portal {
            flex: 1;
            min-width: 140px;
        }
    }

    /* ===== LAYOUT GRID PRINCIPAL ===== */
    .forum-grid {
        display: grid;
        grid-template-columns: 1fr 360px;
        gap: 32px;
        align-items: flex-start;
    }

    @media (max-width: 1024px) {
        .forum-grid {
            grid-template-columns: 1fr 320px;
            gap: 24px;
        }
    }

    @media (max-width: 992px) {
        .forum-grid {
            grid-template-columns: 1fr;
            gap: 32px;
        }
    }

    /* ===== TIMELINE DO CHAT / FEED DE DEBATES ===== */
    .chat-feed {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .forum-topic {
        background: var(--card-bg);
        border-radius: 10px;
        padding: 24px;
        border: 1px solid var(--border-refined);
        box-shadow: var(--shadow-sm);
        transition: all 0.2s ease-in-out;
        display: flex;
        gap: 20px;
        cursor: pointer;
        position: relative;
        overflow: hidden;
    }

    .forum-topic::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 3px;
        background: var(--border-refined);
        transition: background 0.2s ease;
    }

    .forum-topic:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    .forum-topic:hover::before {
        background: var(--accent-social);
    }

    /* Avatar Minimalista */
    .user-avatar {
        width: 44px;
        height: 44px;
        border-radius: 8px;
        background: #edf2f7;
        color: var(--primary-news);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.85rem;
        flex-shrink: 0;
        border: 1px solid var(--border-refined);
        letter-spacing: 0.5px;
    }

    .topic-content-box {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 6px;
        text-align: left;
    }

    .topic-header-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px 10px;
        font-size: 0.85rem;
        color: var(--text-muted);
    }

    .author-name {
        font-weight: 600;
        color: var(--primary-news);
    }

    .badge-topic {
        padding: 2px 8px;
        border-radius: 4px;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        background: #f1f5f9;
        color: var(--text-muted);
    }

    .topic-title-link {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--primary-news);
        text-decoration: none;
        line-height: 1.3;
        letter-spacing: -0.3px;
        transition: color 0.15s ease;
    }

    .forum-topic:hover .topic-title-link {
        color: var(--accent-social);
    }

    .topic-preview-text {
        font-size: 0.95rem;
        color: #475569;
        margin: 4px 0 0 0;
        line-height: 1.55;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .admin-checkbox-wrapper {
        display: flex;
        align-items: center;
        padding-right: 4px;
    }

    .admin-checkbox-wrapper input[type="checkbox"] {
        width: 16px;
        height: 16px;
        accent-color: var(--accent-social);
        cursor: pointer;
    }

    /* Otimização de Layout para Celulares nos Cards */
    @media (max-width: 576px) {
        .forum-topic {
            padding: 16px;
            gap: 12px;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            font-size: 0.75rem;
        }

        .topic-title-link {
            font-size: 1.1rem;
        }

        .topic-preview-text {
            font-size: 0.9rem;
        }
    }

    /* ===== SIDEBAR DE PARTICIPAÇÃO SOCIAL ===== */
    .forum-sidebar {
        position: sticky;
        top: 90px;
    }

    @media (max-width: 992px) {
        .forum-sidebar {
            position: static;
            order: 2;
            /* Move o formulário para baixo do feed em telas mobile/tablet */
        }
    }

    .forum-form {
        background: var(--card-bg);
        border-radius: 10px;
        padding: 24px;
        border: 1px solid var(--border-refined);
        box-shadow: var(--shadow-sm);
    }

    .forum-form h3 {
        color: var(--primary-news);
        margin: 0 0 20px 0;
        font-size: 1.15rem;
        font-weight: 700;
        letter-spacing: -0.3px;
        border-bottom: 1px solid var(--border-refined);
        padding-bottom: 14px;
        text-align: left;
    }

    .forum-form input,
    .forum-form textarea,
    .forum-form select {
        width: 100%;
        border: 1px solid var(--border-refined);
        border-radius: 8px;
        padding: 12px 14px;
        background: #f8fafc;
        font-size: 0.95rem;
        color: var(--text-main);
        margin-bottom: 16px;
        outline: none;
        transition: all 0.2s ease;
    }

    .forum-form input:focus,
    .forum-form textarea:focus,
    .forum-form select:focus {
        background: #fff;
        border-color: var(--primary-news);
        box-shadow: 0 0 0 1px var(--primary-news);
    }

    /* ===== BOTÕES E COMPONENTES DE INTERAÇÃO ===== */
    .btn-portal {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 0 18px;
        height: 42px;
        background: var(--primary-news);
        color: white;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.9rem;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: background 0.15s ease;
    }

    .btn-portal:hover {
        background: #1e293b;
        color: white;
    }

    .btn-portal.btn-back {
        background: #fff;
        color: var(--text-main);
        border: 1px solid var(--border-refined);
    }

    .btn-portal.btn-back:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
    }

    .btn-portal.btn-danger {
        background: #fff;
        color: #dc2626;
        border: 1px solid #fca5a5;
    }

    .btn-portal.btn-danger:hover {
        background: #fef2f2;
        border-color: #ef4444;
    }

    .btn-submit-topic {
        width: 100%;
        background: var(--accent-social);
        color: white;
    }

    .btn-submit-topic:hover {
        background: var(--accent-hover);
    }

    /* ===== ALERTAS INTEGRADOS ===== */
    .alert-box {
        padding: 14px 18px;
        border-radius: 8px;
        font-weight: 500;
        margin-bottom: 24px;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .alert-error {
        background: #fef2f2;
        color: #991b1b;
        border: 1px solid #fee2e2;
    }

    .alert-success {
        background: #f0fdf4;
        color: #166534;
        border: 1px solid #dcfce7;
    }
</style>

<div class="forum-scope">
    <div class="forum-container">

        {{-- HEADER DO PORTAL JORNALÍSTICO --}}
        <div class="portal-header">
            <span class="editoria-tag">Debate Público</span>
            <h1>Comunidade Palmas</h1>
            <p>Espaço de debate democrático sobre desigualdade social, infraestrutura urbana, direitos e o cenário
                socioeconômico de Palmas, PR.</p>
        </div>

        {{-- FEEDBACK DE INTERAÇÕES --}}
        @if (session('error'))
            <div class="alert-box alert-error">
                <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
            </div>
        @endif

        @if (session('success'))
            <div class="alert-box alert-success">
                <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            </div>
        @endif

        @php
            $admins = ['carolbrm265@gmail.com', 'fernandes.junior@ifpr.edu.br', 'jean.gentilini@ifpr.edu.br'];
            $user = auth()->user();
            $isAdmin = $user && in_array(strtolower($user->email), $admins);
        @endphp

        {{-- CONTROLES DE FILTRO E BUSCA REFINADOS --}}
        <div class="controls-wrapper">
            <div class="search-filter-group">
                <input type="text" id="pesquisaTopico" placeholder="Pesquisar relatos, denúncias ou debates...">

                <select id="filtroCategoria">
                    <option value="">Todos os Eixos</option>
                    <option value="Comversa">Conversa Geral</option>
                    <option value="Fisica">Infraestrutura</option>
                    <option value="Robotica">Políticas Públicas</option>
                    <option value="Duvidas">Denúncias / Ajuda</option>
                </select>
            </div>

            <div class="top-buttons">
                <a href="{{ route('home') }}" class="btn-portal btn-back">
                    <i class="bi bi-arrow-left"></i> Voltar ao Portal
                </a>
                @if ($isAdmin)
                    <button type="button" onclick="submeterExclusaoMultipla()" class="btn-portal btn-danger">
                        <i class="bi bi-trash3"></i> Remover Selecionados
                    </button>
                @endif
            </div>
        </div>

        {{-- CORPO DA INTERFACE EM GRID --}}
        <div class="forum-grid">

            {{-- FEED CENTRAL DE DISCUSSÕES --}}
            <div>
                @if ($isAdmin)
                    <form id="formDeleteMultiple" action="{{ route('forum.destroyMultiple') }}" method="POST"
                        style="display:none;">
                        @csrf
                        @method('DELETE')
                        <div id="checkboxesEscondidos"></div>
                    </form>
                @endif

                <div class="chat-feed">
                    @forelse ($topicos as $topico)
                        <div class="forum-topic" data-categoria="{{ $topico->categoria }}"
                            onclick="window.location='{{ route('forum.show', $topico->id) }}'">

                            @if ($isAdmin)
                                <div class="admin-checkbox-wrapper" onclick="event.stopPropagation();">
                                    <input type="checkbox" class="admin-select-checkbox" value="{{ $topico->id }}">
                                </div>
                            @endif

                            <div class="user-avatar">
                                {{ strtoupper(substr($topico->autor, 0, 2)) }}
                            </div>

                            <div class="topic-content-box">
                                <div class="topic-header-meta">
                                    <span class="author-name">&#64;{{ $topico->autor }}</span>
                                    <span>•</span>
                                    <span>{{ $topico->created_at->diffForHumans() }}</span>
                                    <span class="badge-topic">{{ $topico->categoria }}</span>
                                </div>

                                <a href="{{ route('forum.show', $topico->id) }}" class="topic-title-link">
                                    {{ $topico->titulo }}
                                </a>

                                <p class="topic-preview-text">
                                    {{ $topico->descricao ?? 'Clique para abrir o painel de discussão completo e dar sua opinião.' }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <div
                            style="background: var(--card-bg); border: 1px solid var(--border-refined); padding: 40px 20px; text-align: center; border-radius: 10px; color: var(--text-muted);">
                            <i class="bi bi-chat-left-text"
                                style="font-size: 2rem; display: block; margin-bottom: 12px; color: #cbd5e1;"></i>
                            Nenhum debate encontrado nesta editoria até o momento.
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- LATERAL: FORMULÁRIO DE ENGAJAMENTO COMUNITÁRIO --}}
            <div class="forum-sidebar">
                <div class="forum-form">
                    <h3><i class="bi bi-megaphone"></i> Manifestar Opinião</h3>

                    @php
                        $jaCriou =
                            !$isAdmin &&
                            \App\Models\Topico::where('autor', $user->name)
                                ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
                                ->exists();
                    @endphp

                    @if (!$isAdmin && $jaCriou)
                        <p
                            style="color: #991b1b; text-align: center; font-weight: 600; font-size: 0.9rem; margin: 0; padding: 16px; background: #fef2f2; border: 1px solid #fee2e2; border-radius: 8px; line-height: 1.5;">
                            ⚠️ Trava de Segurança:<br>Você já possui um debate ativo aberto esta semana.
                        </p>
                    @else
                        <form action="{{ route('forum.store') }}" method="POST">
                            @csrf

                            <input type="text" name="titulo" placeholder="Título do tema ou denúncia..." required>

                            <textarea name="descricao" rows="5"
                                placeholder="Expresse a realidade ou traga fatos sobre a desigualdade socioeconômica, bairros desassistidos ou propostas para Palmas..."
                                required></textarea>

                            <select name="categoria" id="categoriaSelect" required>
                                <option value="" disabled selected>Selecione a Editoria</option>
                                <option value="Comversa">Conversa Geral</option>
                                <option value="Fisica">Infraestrutura e Moradia</option>
                                <option value="Robotica">Ação Social / Políticas Públicas</option>
                                <option value="Duvidas">Denúncias de Desigualdade</option>
                                <option value="Outro">Outro Assunto</option>
                            </select>

                            <input type="text" name="categoria_outro" id="categoriaOutroForm"
                                placeholder="Especifique a nova editoria..." style="display:none;">

                            <button type="submit" class="btn-portal btn-submit-topic">
                                <i class="bi bi-chat-right-text-fill"></i> Publicar no Feed Público
                            </button>
                        </form>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>

{{-- SCRIPT DE FILTRAGEM FLUIDA EM TEMPO REAL --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const pesquisaInput = document.getElementById('pesquisaTopico');
        const filtroSelect = document.getElementById('filtroCategoria');
        const topicos = document.querySelectorAll('.forum-topic');

        function aplicarFiltros() {
            const termo = pesquisaInput.value.toLowerCase();
            const categoria = filtroSelect.value;

            topicos.forEach(t => {
                const titulo = t.querySelector('.topic-title-link').innerText.toLowerCase();
                const descricao = t.querySelector('.topic-preview-text').innerText.toLowerCase();
                const catTopico = t.dataset.categoria;

                const correspondePesquisa = titulo.includes(termo) || descricao.includes(termo);
                const correspondeCategoria = !categoria || catTopico === categoria;

                if (correspondePesquisa && correspondeCategoria) {
                    t.style.display = 'flex';
                } else {
                    t.style.display = 'none';
                }
            });
        }

        pesquisaInput.addEventListener('input', aplicarFiltros);
        filtroSelect.addEventListener('change', aplicarFiltros);

        const categoriaSelect = document.getElementById('categoriaSelect');
        const categoriaOutroForm = document.getElementById('categoriaOutroForm');

        categoriaSelect?.addEventListener('change', function() {
            if (this.value === 'Outro') {
                categoriaOutroForm.style.display = 'block';
                categoriaOutroForm.required = true;
            } else {
                categoriaOutroForm.style.display = 'none';
                categoriaOutroForm.required = false;
                categoriaOutroForm.value = "";
            }
        });
    });

    function submeterExclusaoMultipla() {
        const checkboxesMarcados = document.querySelectorAll('.admin-select-checkbox:checked');
        if (checkboxesMarcados.length === 0) {
            alert('Por favor, selecione ao menos uma publicação para remoção.');
            return;
        }

        if (confirm('Confirmar a exclusão permanente dos tópicos selecionados do portal público?')) {
            const form = document.getElementById('formDeleteMultiple');
            const container = document.getElementById('checkboxesEscondidos');
            container.innerHTML = '';

            checkboxesMarcados.forEach(cb => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'topicos[]';
                input.value = cb.value;
                container.appendChild(input);
            });

            form.submit();
        }
    }
</script>

@include('layouts.footer')
