@include('layouts.cabecalho')
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="css/eventos.css">
    <title>Document</title>
</head>
<style>
    :root {
        --primary-color: #0056b3;
        --primary-hover: #004085;
        --text-main: #212529;
        --text-muted: #6c757d;
        --bg-card: #ffffff;
        --bg-side: #f8f9fa;
        --border-color: #e9ecef;
        --radius-sm: 6px;
        --radius-md: 12px;
        --transition: all 0.25s ease-in-out;
    }

    .portal-layout-centralizado {
        max-width: 760px;
        margin: 50px auto;
        padding: 0 20px;
        font-family: "Inter", system-ui, sans-serif;
    }

    .noticia-container {
        color: var(--text-main);
    }

    .noticia-header {
        margin-bottom: 30px;
        text-align: left;
    }

    .noticia-tag {
        display: inline-block;
        padding: 6px 12px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        border-radius: var(--radius-sm);
        margin-bottom: 16px;
    }

    .noticia-tag.ativo,
    .noticia-tag.ativa {
        background-color: #e3f2fd;
        color: #0d47a1;
    }

    .noticia-tag.pendente {
        background-color: #fff3e0;
        color: #e65100;
    }

    .noticia-tag.cancelado {
        background-color: #ffebee;
        color: #b71c1c;
    }

    .noticia-titulo {
        font-size: 40px;
        line-height: 1.25;
        font-weight: 800;
        color: #111111;
        margin: 0 0 20px 0;
        letter-spacing: -0.8px;
    }

    .noticia-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 24px;
        font-size: 14px;
        color: var(--text-muted);
        border-bottom: 1px solid var(--border-color);
        padding-bottom: 20px;
    }

    .noticia-meta .meta-item {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .noticia-midia {
        margin: 35px 0;
    }

    .noticia-imagem {
        width: 100%;
        max-height: 480px;
        object-fit: cover;
        border-radius: var(--radius-md);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
    }

    .noticia-midia .sem-imagem {
        background: #f1f3f5;
        color: var(--text-muted);
        height: 320px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        border: 2px dashed #dee2e6;
        border-radius: var(--radius-md);
        font-weight: 500;
    }

    .noticia-conteudo {
        font-size: 18.5px;
        line-height: 1.9;
        color: #2c3e50;
    }

    .noticia-texto-principal {
        margin-bottom: 30px;
        white-space: pre-line;
        text-align: justify;
    }

    .noticia-divisor {
        border: 0;
        border-top: 1px solid var(--border-color);
        margin: 40px 0 25px 0;
    }

    .noticia-acoes {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 50px;
    }

    .btn-link-voltar {
        display: flex;
        align-items: center;
        gap: 8px;
        color: var(--primary-color);
        text-decoration: none;
        font-weight: 600;
        font-size: 15px;
        transition: var(--transition);
    }

    .btn-link-voltar:hover {
        color: var(--primary-hover);
        transform: translateX(-3px);
    }

    .admin-actions-group {
        display: flex;
        gap: 12px;
    }

    .inline-form {
        display: inline;
    }

    .btn-admin {
        padding: 10px 20px;
        font-size: 13.5px;
        font-weight: 600;
        border-radius: var(--radius-sm);
        border: 1px solid transparent;
        cursor: pointer;
        transition: var(--transition);
        text-decoration: none;
    }

    .btn-editar-news {
        background-color: #ffffff;
        color: #495057;
        border-color: #ced4da;
    }

    .btn-editar-news:hover {
        background-color: #e9ecef;
    }

    .btn-excluir-news {
        background-color: #ffe3e3;
        color: #dc3545;
        border-color: #ffc9c9;
    }

    .btn-excluir-news:hover {
        background-color: #dc3545;
        color: #ffffff;
    }

    .portal-noticia-footer {
        margin-top: 60px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        border-top: 1px solid var(--border-color);
        padding-top: 40px;
    }

    .widget-clima {
        background: var(--bg-side);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        padding: 20px;
    }

    .clima-header {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        margin-bottom: 12px;
        border-bottom: 1px solid var(--border-color);
        padding-bottom: 8px;
    }

    .clima-cidade {
        font-size: 18px;
        font-weight: 700;
        color: #111111;
    }

    .clima-estado {
        font-size: 11px;
        color: var(--text-muted);
        text-transform: uppercase;
    }

    .clima-corpo {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 15px;
    }

    .clima-temp {
        font-size: 28px;
        font-weight: 800;
        color: #111111;
    }

    .clima-condicao {
        font-size: 13px;
        color: #495057;
    }

    .clima-detalhes {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 6px;
        background: var(--bg-card);
        padding: 10px;
        border-radius: var(--radius-sm);
        border: 1px solid var(--border-color);
        text-align: center;
    }

    .clima-detalhe-item {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .clima-detalhe-item span {
        font-size: 10px;
        color: var(--text-muted);
        text-transform: uppercase;
    }

    .clima-detalhe-item strong {
        font-size: 13px;
        color: var(--text-main);
    }

    .widget-lateral-info {
        border-left: 4px solid var(--primary-color);
        background: var(--bg-side);
        padding: 20px;
        border-radius: 0 var(--radius-md) var(--radius-md) 0;
        border-block: 1px solid var(--border-color);
        border-right: 1px solid var(--border-color);
    }

    .widget-lateral-info h3 {
        font-size: 16px;
        font-weight: 700;
        margin: 0 0 8px 0;
        color: #111111;
    }

    .widget-lateral-info p {
        font-size: 13px;
        line-height: 1.6;
        color: var(--text-muted);
        margin: 0;
    }

    @media (max-width: 768px) {
        .noticia-titulo {
            font-size: 32px;
        }

        .portal-noticia-footer {
            grid-template-columns: 1fr;
        }

        .noticia-meta {
            flex-direction: column;
            gap: 10px;
        }

        .noticia-acoes {
            flex-direction: column;
            align-items: flex-start;
        }

        .admin-actions-group {
            width: 100%;
        }

        .btn-admin {
            flex: 1;
            text-align: center;
        }
    }

    .noticia-tag.tag-admin-carol {
        background-color: #ffe5e5 !important;
        color: #dc3545 !important;
        border: 1px solid #ffc9c9;
    }

    .container-flutuante {
        position: fixed;
        right: 20px;
        top: 50%;
        transform: translateY(-50%);
        display: flex;
        flex-direction: column;
        gap: 15px;
        z-index: 1000;
    }

    .container-flutuante img {
        width: 60px;
        cursor: pointer;
        transition: transform 0.3s;
    }

    .container-flutuante img:hover {
        transform: scale(1.1);
    }
</style>

<body>
    <div class="portal-layout-centralizado">
        <article class="noticia-container">
            <header class="noticia-header">
                <span
                    class="noticia-tag {{ strtolower($evento->status) }} {{ strtolower(Auth::user()?->email) === 'carolbrm265@gmail.com' ? 'tag-admin-carol' : '' }}">
                    {{ ucfirst($evento->status) }}
                </span>
                <h1 class="noticia-titulo">{{ $evento->titulo }}</h1>

                <div class="noticia-meta">
                    <span class="meta-item">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            viewBox="0 0 16 16">
                            <path
                                d="M10.854 7.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7.5 9.793l2.646-2.647a.5.5 0 0 1 .708 0z" />
                            <path
                                d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4H1z" />
                        </svg>
                        Publicado em: <strong>{{ $evento->data_evento }}</strong> às
                        <strong>{{ $evento->hora_evento ?? '00:00' }}</strong>
                    </span>
                    @if ($evento->local)
                        <span class="meta-item">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                viewBox="0 0 16 16">
                                <path
                                    d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10zm0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6z" />
                            </svg>
                            Local: <strong>{{ $evento->local }}</strong>
                        </span>
                    @endif
                </div>
            </header>

            <div class="container-flutuante">
                <a href="https://wa.me/seu-numero" target="_blank">
                    <img src="https://brasil.un.org/profiles/undg_country/themes/custom/undg/images/SDGs/pt-br/SDG-1.svg"
                        alt="WhatsApp">
                </a>
                <a href="link-do-outro-icone">
                    <img src="https://brasil.un.org/profiles/undg_country/themes/custom/undg/images/SDGs/pt-br/SDG-10.svg"
                        alt="Outro Ícone">
                </a>
            </div>
            <div class="noticia-midia">
                @if ($evento->imagem && Storage::disk('public')->exists($evento->imagem))
                    <img src="{{ Storage::url($evento->imagem) }}" alt="{{ $evento->titulo }}" class="noticia-imagem">
                @else
                    <div class="noticia-imagem sem-imagem">
                        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="currentColor"
                            viewBox="0 0 16 16" style="margin-bottom: 8px;">
                            <path
                                d="M.002 3a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2h-12a2 2 0 0 1-2-2V3zm1 9c0 .552.448 1 1 1h12c.552 0 1-.448 1-1V3c0-.552-.448-1-1-1h-12c-.552 0-1 .448-1 1v9z" />
                            <path
                                d="M10.648 7.646a.5.5 0 0 1 .708 0l2.5 2.5a.5.5 0 0 1-.708.708l-2.146-2.147-2.146 2.147a.5.5 0 0 1-.708-.708l2.5-2.5zM4.5 5.5a1 1 0 1 0 0-2 1 1 0 0 0 0 2z" />
                        </svg>
                        <span>Imagem de Destaque indisponível</span>
                    </div>
                @endif
            </div>

            <div class="noticia-conteudo">
                <p class="noticia-texto-principal">
                    {{ $evento->descricao ?? 'Esta notícia não possui uma descrição detalhada.' }}
                </p>
            </div>

            <hr class="noticia-divisor">

            <div class="noticia-acoes">
                <a href="/#eventos" class="btn-link-voltar">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        viewBox="0 0 16 16">
                        <path fill-rule="evenodd"
                            d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z" />
                    </svg>
                    Voltar para o feed
                </a>

                @auth
                    @if (collect(['carolbrm265@gmail.com', 'fernandes.junior@ifpr.edu.br', 'jean.gentilini@ifpr.edu.br'])->contains(
                            strtolower(Auth::user()->email)))
                        <div class="admin-actions-group">
                            <a href="{{ route('eventos.edit', $evento->id) }}" class="btn-admin btn-editar-news">Editar
                                Matéria</a>
                            <form action="{{ route('eventos.destroy', $evento->id) }}" method="POST"
                                onsubmit="return confirm('Tem certeza que deseja apagar?');" class="inline-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-admin btn-excluir-news">Excluir</button>
                            </form>
                        </div>
                    @endif
                @endauth
            </div>
        </article>

        <!-- ==========================================
         RODAPÉ INFORMATIVO (Antiga Sidebar adaptada)
         ========================================== -->
        <footer class="portal-noticia-footer">
            <div class="widget-clima">
                <div class="clima-header">
                    <span class="clima-cidade">Palmas</span>
                    <span class="clima-estado">Paraná</span>
                </div>
                <div class="clima-corpo">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="#f39c12"
                        class="bi bi-cloud-sun-fill" viewBox="0 0 16 16">
                        <path
                            d="M11.473 11a4.5 4.5 0 0 0-8.72-.99A3 3 0 0 0 3 16h8.5a2.5 2.5 0 0 0 .973-4.8M8 1.5a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-1 0V2a.5.5 0 0 1 .5-.5m4.005 1.22a.5.5 0 0 1 0 .707l-.707.708a.5.5 0 1 1-.708-.708l.707-.707a.5.5 0 0 1 .707 0m2.495 4.28a.5.5 0 0 1 .5.5h1a.5.5 0 0 1 0 1h-1a.5.5 0 0 1-.5-.5m-2.495 4.28a.5.5 0 0 1 .707 0l.707.707a.5.5 0 0 1-.707.708l-.707-.707a.5.5 0 0 1 0-.708M4.465 3.164a.5.5 0 0 1 .707 0l.707.707a.5.5 0 0 1-.707.708l-.707-.707a.5.5 0 0 1 0-.708M.5 7.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 0 1H1a.5.5 0 0 1-.5-.5" />
                        <path d="M10.5 7.5a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0" />
                    </svg>
                    <div class="clima-info">
                        <span class="clima-temp">19°C</span>
                        <span class="clima-condicao">Parcialmente Nublado</span>
                    </div>
                </div>
                <div class="clima-detalhes">
                    <div class="clima-detalhe-item"><span>Sensação</span><strong>18°C</strong></div>
                    <div class="clima-detalhe-item"><span>Umidade</span><strong>74%</strong></div>
                    <div class="clima-detalhe-item"><span>Vento</span><strong>12 km/h</strong></div>
                </div>
            </div>

            <div class="widget-lateral-info">
                <h3>Plantão de Notícias</h3>
                <p>Fique por dentro das atualizações do campus e da região em tempo real.</p>
            </div>
        </footer>
    </div>

    <style>

    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const formularios = document.querySelectorAll('form');

            formularios.forEach(form => {
                form.addEventListener('submit', function(e) {
                    const botaoSubmit = form.querySelector('[type="submit"]');

                    if (botaoSubmit) {
                        botaoSubmit.disabled = true;
                        const textoOriginal = botaoSubmit.innerText;
                        botaoSubmit.innerText = 'Enviando...';
                    }
                });
            });
        });
    </script>
    @include('layouts.footer')

</body>

</html>
