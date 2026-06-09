@include('layouts.cabecalho')
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eventos - IFLAB | IFPR Palmas</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cedarville+Cursive&family=Merriweather:ital,opsz,wght@0,18..144,300..900;1,18..144,300..900&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/home.css">

</head>



<body>
    <div class="video-container">

        <video class="video-bg" autoplay loop muted playsinline>
            <source src="{{ asset('videos/video.mp4') }}" type="video/mp4">
            Seu navegador não suporta vídeos em HTML5.
        </video>


        <div class="overlay"></div>


        <div class="content-overlay">
            <h1>Noticias +Comunidade</h1>
        </div>
    </div>

    <div class="news-section-header section-desigualdade">
        <h2 class="news-section-title">
            <span class="title-accent">Desigualdade</span> em Foco
        </h2>
        <p class="news-section-subtitle">Dados, indicadores e a realidade socioeconômica de Palmas e do Paraná</p>
    </div>

    <main class="container-noticia">
        <article class="conteudo-principal">
            <h1 class="manchete">
                Palmas registra aumento nos índices de vulnerabilidade social em bairros periféricos
            </h1>

            <p class="subtitulo">
                Dados recentes do município alertam para a necessidade de políticas públicas urgentes em saneamento e
                emprego na região sul.
            </p>

            <ul class="links-relacionados">
                <li>
                    <a href="#">Análise: O impacto da inflação de alimentos nas famílias de baixa renda de
                        Palmas</a>
                </li>
                <li>
                    <a href="#">Secretaria de Assistência Social promete novos mutirões de cadastro no
                        CadÚnico</a>
                </li>
            </ul>
        </article>

        <aside class="container-video">
            <div class="video-wrapper">
                <iframe width="560" height="315"
                    src="https://www.youtube.com/embed/z0F5akVlcgU?si=540r0lLVZT7rv_PH" title="YouTube video player"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                <div class="tag-ao-vivo">Palmas PR</div>
            </div>
            <div class="patrocinadores">
                <span>Palmas PR - Canal Pacheco Vivavidavivida</span>
            </div>
        </aside>
    </main>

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
    @if (session('success'))
        <div id="mensagem-sucesso" class="mensagem-sucesso">
            <div class="mensagem-content">
                <i class="bi bi-check-circle-fill"></i>
                <span>{{ session('success') }}</span>
            </div>
            <button onclick="fecharMensagem()" class="fechar">&times;</button>
        </div>
    @endif

    <section id="eventos">
        <h1 class="tech-header">Noticias <span>em alta.</span></h1>
        <div class="carousel-container">
            <button class="carousel-btn prev" aria-label="Anterior">&#10094;</button>

            <div class="carousel-wrapper">
                <div class="carousel-track">
                    @foreach ($eventos as $evento)
                        @if (empty($evento->status) || strtolower($evento->status) == 'ativo')
                            <a href="{{ route('eventos.show', $evento->id) }}"
                                class="carousel-item event-card card-link" data-category="{{ $evento->categoria }}">
                                <div class="event-image">
                                    @if ($evento->imagem && Storage::disk('public')->exists($evento->imagem))
                                        <img src="{{ Storage::url($evento->imagem) }}" alt="{{ $evento->titulo }}">
                                    @else
                                        <div class="placeholder">
                                            <i class="bi bi-image"></i>
                                            <span>Sem imagem disponível</span>
                                        </div>
                                    @endif
                                    <span class="badge-categoria">{{ $evento->categoria ?? 'Destaque' }}</span>
                                </div>

                                <div class="event-content">
                                    <span class="event-date">
                                        <i class="bi bi-calendar3"></i>
                                        {{ \Carbon\Carbon::parse($evento->data_evento)->format('d/m/Y') }}
                                        <i class="bi bi-clock" style="margin-left: 8px;"></i>
                                        {{ \Carbon\Carbon::parse($evento->hora_evento)->format('H:i') }}
                                    </span>
                                    <h3>{{ $evento->titulo }}</h3>
                                    <span class="leia-mais">Ler notícia <i class="bi bi-arrow-right"></i></span>
                                </div>
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>

            <button class="carousel-btn next" aria-label="Próximo">&#10095;</button>
        </div>
        <div class="filter-container">
            @auth
                @if (in_array(strtolower(Auth::user()->email), ['carolbrm265@gmail.com']))
                    <a href="{{ route('eventos.create') }}" class="Eventos-btn-componente">
                        <i class="bi bi-plus-circle"></i> Cadastrar Novo Evento
                    </a>
                @endif
            @endauth
        </div>




        <h1 class="tech-header">Desenvolvimento e <span>Tecnologia.</span></h1>
        <div class="carousel-container carrossel-encerrados" style="margin-top: 50px; position: relative;">
            <button class="carousel-btn prev" aria-label="Anterior">&#10094;</button>

            <div class="carousel-wrapper" style="overflow: hidden; width: 100%;">
                <div class="carousel-track"
                    style="display: flex; align-items: stretch; transition: transform 0.4s ease-in-out; width: 100%;">

                    @foreach ($eventos as $evento)
                        {{-- FILTRO: Apenas status igual a concluído --}}
                        @if (!empty($evento->status) && in_array(strtolower($evento->status), ['concluido', 'concluído']))
                            <div class="item-encerrado-hz"
                                style="flex: 0 0 50%; max-width: 50%; box-sizing: border-box; padding: 0 15px;">

                                <a href="{{ route('eventos.show', $evento->id) }}"
                                    style="display: flex !important; flex-direction: row !important; align-items: center !important; gap: 20px !important; text-decoration: none !important; color: #333333 !important; background: #ffffff !important; border-radius: 12px !important; overflow: hidden !important; width: 100% !important; height: 160px !important; box-sizing: border-box !important; position: relative !important; padding: 0 !important; border: 1px solid #eaeaea !important; float: none !important;">

                                    <div
                                        style="flex: 0 0 40% !important; max-width: 40% !important; height: 100% !important; position: relative !important; overflow: hidden !important; border-radius: 12px !important; margin: 0 !important; padding: 0 !important;">
                                        @if ($evento->imagem && Storage::disk('public')->exists($evento->imagem))
                                            <img src="{{ Storage::url($evento->imagem) }}"
                                                alt="{{ $evento->titulo }}"
                                                style="width: 100% !important; height: 100% !important; object-fit: cover !important; display: block !important; position: static !important; transform: none !important;">
                                        @else
                                            <div
                                                style="width: 100% !important; height: 100% !important; display: flex !important; align-items: center !important; justify-content: center !important; background: #f2f2f2 !important; color: #888 !important;">
                                                <i class="bi bi-image" style="font-size: 20px;"></i>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="conteudo-hz-container"
                                        style="flex: 1 1 auto !important; height: 100% !important; display: flex !important; flex-direction: column !important; justify-content: space-between !important; padding: 12px 15px 12px 0 !important; box-sizing: border-box !important; text-align: left !important; overflow: hidden !important; background: transparent !important; position: static !important;">

                                        <div
                                            style="color: #666666 !important; font-weight: bold !important; font-size: 13px !important; text-transform: uppercase !important; font-family: Arial, sans-serif !important;">
                                            {{ $evento->categoria ?? 'Notícia' }}
                                        </div>

                                        <div
                                            style="color: #cc0000 !important; font-size: 16px !important; font-weight: bold !important; line-height: 1.3 !important; font-family: Arial, sans-serif !important; margin: 3px 0 !important; display: -webkit-box !important; -webkit-line-clamp: 2 !important; -webkit-box-orient: vertical !important; overflow: hidden !important; text-overflow: ellipsis !important; word-break: break-word !important; width: 100% !important;">
                                            {{ $evento->titulo }}
                                        </div>

                                        <div
                                            style="color: #555555 !important; font-size: 13px !important; line-height: 1.3 !important; font-family: Arial, sans-serif !important; display: -webkit-box !important; -webkit-line-clamp: 2 !important; -webkit-box-orient: vertical !important; overflow: hidden !important; text-overflow: ellipsis !important; margin-bottom: 5px !important;">
                                            {{ $evento->descricao ?? ($evento->conteudo ?? ($evento->texto ?? 'Sem descrição detalhada disponível.')) }}
                                        </div>
                                        <div
                                            style="font-size: 11px !important; color: #777777 !important; display: flex !important; align-items: center !important; gap: 4px !important; font-family: Arial, sans-serif !important; flex-wrap: wrap !important; background: transparent !important; position: static !important;">
                                            <i class="bi bi-calendar3"></i>
                                            <span>{{ \Carbon\Carbon::parse($evento->data_evento)->format('d/m/Y') }}</span>
                                            <i class="bi bi-clock" style="margin-left: 4px !important;"></i>
                                            <span>{{ \Carbon\Carbon::parse($evento->hora_evento)->format('H:i') }}</span>
                                            <span style="color: #ccc !important;">—</span>
                                            <span
                                                style="font-weight: bold !important; text-transform: uppercase !important; color: #999999 !important;">{{ $evento->status }}</span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>

            <button class="carousel-btn next" aria-label="Próximo">&#10095;</button>
        </div>




        <div class="noticias-lista-container">
            <h1 class="tech-header">Mais <span>Noticias</span></h1>

            @php
                // Filtramos agora apenas para 'cancelado'
                $eventosCancelados = $eventos->filter(function ($evento) {
                    return strtolower($evento->status ?? '') == 'cancelado';
                });
            @endphp

            @forelse ($eventosCancelados as $evento)
                <a href="{{ route('eventos.show', $evento->id) }}" class="noticia-item">
                    <div class="noticia-imagem">
                        @if ($evento->imagem && Storage::disk('public')->exists($evento->imagem))
                            <img src="{{ Storage::url($evento->imagem) }}" alt="{{ $evento->titulo }}">
                        @else
                            <div class="placeholder"><i class="bi bi-image"></i></div>
                        @endif
                    </div>
                    <div class="noticia-conteudo">
                        <span class="noticia-categoria">{{ $evento->status }}</span>
                        <h3>{{ $evento->titulo }}</h3>
                        <span class="noticia-data">
                            {{ \Carbon\Carbon::parse($evento->data_evento)->format('d/m/Y') }}
                        </span>
                    </div>
                </a>
            @empty
                <p style="text-align: center; color: #888;">Nenhum evento cancelado encontrado.</p>
            @endforelse
        </div>

        {{-- Botão com estilo inline para não depender de arquivos externos --}}
        <button class="carousel-btn-vert down"
            style="display: block; width: 100%; padding: 10px; background-color: #f8f9fa; border: 1px solid #ddd; border-radius: 5px; cursor: pointer; text-align: center; font-size: 18px; color: #555; margin-top: 10px; transition: background 0.3s;">
            ▼
        </button>
    </section>
    <div class="comunidade-flutuante-container">
        <div class="comunidade-balao">
            <span>Participe da nossa comunidade palmense!</span>
        </div>

        <a href="{{ route('forum.index') }}" target="_blank" class="comunidade-btn-icone"
            aria-label="Participar da Comunidade">
            <i class="bi bi-chat-text-fill"></i>
        </a>
    </div>
    <div class="container-colunistas">

        <div class="colunista-item">
            <img src="https://rbj.com.br/wp-content/uploads/2024/10/whatsapp-image-2024-10-06-at-144013.jpeg"
                alt="Mauro Cezar" class="avatar">
            <div class="conteudo">
                <span class="nome">Daniel Langaro</span>
                <p class="titulo-artigo">Prefeito atual de palmas-pr.</p>
            </div>
        </div>

        <div class="colunista-item">
            <img src="https://rbj.com.br/wp-content/uploads/2024/03/dsc-0403-1208x800.jpg" alt="Josias de Souza"
                class="avatar">
            <div class="conteudo">
                <span class="nome">Lagarto</span>
                <p class="titulo-artigo">Vice Prefeito atual de palmas-pr.</p>
            </div>
        </div>

        <div class="colunista-item">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTowG5bn-D97vGccz7KNu0sMp43CQV2woHO_w&s"
                alt="Maria Prata" class="avatar">
            <div class="conteudo">
                <span class="nome">Ratinho Junior</span>
                <p class="titulo-artigo">Governador do Estado do Parana.</p>
            </div>
        </div>

        <div class="colunista-item">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTxqF1sQxg1-dd8rnR8Gd8ppGtjEeL4G1Ob2Q&s"
                alt="Tony Marlon" class="avatar">
            <div class="conteudo">
                <span class="nome">Marcio Pacheco</span>
                <p class="titulo-artigo">Deputado estadual</p>
            </div>
        </div>
    </div>
    <div class="video-carousel-container" style="width: 100%; overflow: hidden; font-family: sans-serif;">

        <div class="carousel-header"
            style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <h2 class="carousel-title" style="margin: 0;">Vídeos</h2>
            <div class="carousel-nav" style="display: flex; align-items: center; gap: 10px;">
                <a href="https://www.youtube.com/results?search_query=desigualdade+social" target="_blank"
                    class="see-more"
                    style="text-decoration: none; color: #0066cc; font-size: 14px; margin-right: 10px;">Ver mais
                    vídeos</a>
                <button class="nav-btn" aria-label="Anterior" style="cursor: pointer;">&#x2190;</button>
                <button class="nav-btn" aria-label="Próximo" style="cursor: pointer;">&#x2192;</button>
            </div>
        </div>


        <div class="video-grid"
            style="display: flex; flex-direction: row; gap: 20px; overflow-x: auto; padding-bottom: 15px; scroll-behavior: smooth;">


            <a href="http://www.youtube.com/watch?v=KPzfMAsAzmA" target="_blank" class="video-card-link"
                style="text-decoration: none; color: inherit; flex: 0 0 280px; display: block;">
                <div class="video-card" style="width: 100%;">
                    <div class="thumbnail-wrapper"
                        style="position: relative; height: 160px; border-radius: 8px; overflow: hidden;">

                        <div class="thumbnail-img"
                            style="background: linear-gradient(to top, rgba(0,0,0,0.85), rgba(0,0,0,0.2)), url('https://img.youtube.com/vi/KPzfMAsAzmA/mqdefault.jpg') center/cover no-repeat; height: 100%;">
                        </div>
                        <div class="thumbnail-text"
                            style="position: absolute; bottom: 10px; left: 10px; right: 10px; color: #fff;">
                            <div class="inner-title"
                                style="font-weight: bold; font-size: 14px; line-height: 1.3; text-shadow: 1px 1px 3px rgba(0,0,0,0.8);">
                                4 dados que mostram por que Brasil é um dos países mais desiguais do mundo</div>
                        </div>
                        <div class="play-button"></div>
                    </div>
                    <p class="video-description"
                        style="font-size: 13px; color: #555; margin-top: 8px; line-height: 1.4;">Análise detalhada
                        sobre os fatores econômicos e sociais da desigualdade nacional | BBC News Brasil</p>
                </div>
            </a>


            <a href="http://www.youtube.com/watch?v=TC2FSe15i20" target="_blank" class="video-card-link"
                style="text-decoration: none; color: inherit; flex: 0 0 280px; display: block;">
                <div class="video-card" style="width: 100%;">
                    <div class="thumbnail-wrapper"
                        style="position: relative; height: 160px; border-radius: 8px; overflow: hidden;">

                        <div class="thumbnail-img"
                            style="background: linear-gradient(to top, rgba(0,0,0,0.85), rgba(0,0,0,0.2)), url('https://img.youtube.com/vi/TC2FSe15i20/mqdefault.jpg') center/cover no-repeat; height: 100%;">
                        </div>
                        <div class="thumbnail-text"
                            style="position: absolute; bottom: 10px; left: 10px; right: 10px; color: #fff;">
                            <div class="inner-title"
                                style="font-weight: bold; font-size: 14px; line-height: 1.3; text-shadow: 1px 1px 3px rgba(0,0,0,0.8);">
                                Desigualdade Social no Brasil: das origens aos dias atuais</div>
                        </div>
                        <div class="play-button"></div>
                    </div>
                    <p class="video-description"
                        style="font-size: 13px; color: #555; margin-top: 8px; line-height: 1.4;">Documentário
                        explicativo que aborda o contexto histórico da nossa estrutura social | Conteúdo Progressista
                    </p>
                </div>
            </a>


            <a href="http://www.youtube.com/watch?v=zHMUzQhv9fM" target="_blank" class="video-card-link"
                style="text-decoration: none; color: inherit; flex: 0 0 280px; display: block;">
                <div class="video-card" style="width: 100%;">
                    <div class="thumbnail-wrapper"
                        style="position: relative; height: 160px; border-radius: 8px; overflow: hidden;">

                        <div class="thumbnail-img"
                            style="background: linear-gradient(to top, rgba(0,0,0,0.85), rgba(0,0,0,0.2)), url('https://img.youtube.com/vi/zHMUzQhv9fM/mqdefault.jpg') center/cover no-repeat; height: 100%;">
                        </div>
                        <div class="thumbnail-text"
                            style="position: absolute; bottom: 10px; left: 10px; right: 10px; color: #fff;">
                            <div class="inner-title"
                                style="font-weight: bold; font-size: 14px; line-height: 1.3; text-shadow: 1px 1px 3px rgba(0,0,0,0.8);">
                                DESIGUALDADE SOCIAL - Estratificação e Mobilidade</div>
                        </div>
                        <div class="play-button"></div>
                    </div>
                    <p class="video-description"
                        style="font-size: 13px; color: #555; margin-top: 8px; line-height: 1.4;">Conceitos sociológicos
                        ilustrados explicados de forma simples e didática | geo ilustrada</p>
                </div>
            </a>


            <a href="http://www.youtube.com/watch?v=okqAC9oq8ko" target="_blank" class="video-card-link"
                style="text-decoration: none; color: inherit; flex: 0 0 280px; display: block;">
                <div class="video-card" style="width: 100%;">
                    <div class="thumbnail-wrapper"
                        style="position: relative; height: 160px; border-radius: 8px; overflow: hidden;">

                        <div class="thumbnail-img"
                            style="background: linear-gradient(to top, rgba(0,0,0,0.85), rgba(0,0,0,0.2)), url('https://img.youtube.com/vi/okqAC9oq8ko/mqdefault.jpg') center/cover no-repeat; height: 100%;">
                        </div>
                        <div class="thumbnail-text"
                            style="position: absolute; bottom: 10px; left: 10px; right: 10px; color: #fff;">
                            <div class="inner-title"
                                style="font-weight: bold; font-size: 14px; line-height: 1.3; text-shadow: 1px 1px 3px rgba(0,0,0,0.8);">
                                DESIGUALDADE SOCIAL - Causas, consequências e soluções</div>
                        </div>
                        <div class="play-button"></div>
                    </div>
                    <p class="video-description"
                        style="font-size: 13px; color: #555; margin-top: 8px; line-height: 1.4;">Uma visão sobre a
                        teoria de Justiça e Igualdade de John Rawls aplicada à nossa realidade | Cíntia Brunelli</p>
                </div>
            </a>


            <a href="http://www.youtube.com/watch?v=Fb_Z-Ty1Eh4" target="_blank" class="video-card-link"
                style="text-decoration: none; color: inherit; flex: 0 0 280px; display: block;">
                <div class="video-card" style="width: 100%;">
                    <div class="thumbnail-wrapper"
                        style="position: relative; height: 160px; border-radius: 8px; overflow: hidden;">

                        <div class="thumbnail-img"
                            style="background: linear-gradient(to top, rgba(0,0,0,0.85), rgba(0,0,0,0.2)), url('https://img.youtube.com/vi/Fb_Z-Ty1Eh4/mqdefault.jpg') center/cover no-repeat; height: 100%;">
                        </div>
                        <div class="thumbnail-text"
                            style="position: absolute; bottom: 10px; left: 10px; right: 10px; color: #fff;">
                            <div class="inner-title"
                                style="font-weight: bold; font-size: 14px; line-height: 1.3; text-shadow: 1px 1px 3px rgba(0,0,0,0.8);">
                                Entrevista com Maria - BRASIL - #HUMAN</div>
                        </div>
                        <div class="play-button"></div>
                    </div>
                    <p class="video-description"
                        style="font-size: 13px; color: #555; margin-top: 8px; line-height: 1.4;">Um relato emocionante
                        e real sobre as dificuldades da sobrevivência na periferia do Brasil | HUMAN o filme</p>
                </div>
            </a>

        </div>
    </div>


    <div class="parallax-container">

    </div>


    <style>

    </style>
    <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d228675.82378807667!2d-52.010038042993536!3d-26.42154845258564!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94e5aaf70c6830ef%3A0xa420706993c73656!2sPalmas%20-%20PR%2C%2085555-000!5e0!3m2!1spt-BR!2sbr!4v1780838211926!5m2!1spt-BR!2sbr"
        width="100%" height="100" style="border:0;" allowfullscreen="" loading="lazy"
        referrerpolicy="no-referrer-when-downgrade" class="mapa-animado">
    </iframe>


    <script>
        document.querySelectorAll('.carousel-container-vertical').forEach(container => {
            const track = container.querySelector('.carousel-track-vert');
            const items = container.querySelectorAll('.item-vert');
            const upBtn = container.querySelector('.up');
            const downBtn = container.querySelector('.down');

            let index = 0;
            const itemHeight = 130; // Altura fixa definida no CSS (flex: 0 0 130px)

            downBtn.addEventListener('click', () => {
                if (index < items.length - 2) { // Limite para não passar do último
                    index++;
                    track.style.transform = `translateY(-${index * itemHeight}px)`;
                }
            });

            upBtn.addEventListener('click', () => {
                if (index > 0) {
                    index--;
                    track.style.transform = `translateY(-${index * itemHeight}px)`;
                }
            });
        });
    </script>
    <script>
        // Gerenciador de mensagens de sucesso
        function fecharMensagem() {
            const mensagem = document.getElementById('mensagem-sucesso');
            if (mensagem) {
                mensagem.classList.add('ocultar');
                setTimeout(() => {
                    mensagem.remove();
                }, 500);
            }
        }

        window.addEventListener('DOMContentLoaded', () => {
            const mensagem = document.getElementById('mensagem-sucesso');
            if (mensagem) {
                setTimeout(fecharMensagem, 4000);
            }
        });

        // Lógica Unificada do Carrossel Inteligente
        document.addEventListener("DOMContentLoaded", function() {
            const track = document.querySelector(".carousel-track");
            const container = document.querySelector(".carousel-container");
            const btnPrev = document.querySelector(".carousel-btn.prev");
            const btnNext = document.querySelector(".carousel-btn.next");
            const items = document.querySelectorAll(".carousel-item");

            if (items.length === 0) return;

            let currentIndex = 0;
            let autoPlayTimer = null;
            const gap = 24; // Tamanho do gap definido no CSS

            function getItemsPerView() {
                const width = window.innerWidth;
                if (width <= 650) return 1;
                if (width <= 1024) return 2;
                return 3;
            }

            function updateCarouselLayout() {
                const itemsPerView = getItemsPerView();
                const containerWidth = track.parentElement.offsetWidth;

                // Calcula a largura exata baseada no espaço visível e nos gaps
                const totalGapsWidth = gap * (itemsPerView - 1);
                const calculatedWidth = (containerWidth - totalGapsWidth) / itemsPerView;

                items.forEach(item => {
                    // Impede que o card passe de 280px se houver poucos itens na tela de desktop
                    if (items.length < itemsPerView && window.innerWidth > 1024) {
                        item.style.width = '280px';
                    } else {
                        item.style.width = `${calculatedWidth}px`;
                    }
                });

                moveCarousel(currentIndex);
            }

            function moveCarousel(index) {
                const itemsPerView = getItemsPerView();
                const maxIndex = Math.max(0, items.length - itemsPerView);

                if (index < 0) {
                    currentIndex = maxIndex;
                } else if (index > maxIndex) {
                    currentIndex = 0;
                } else {
                    currentIndex = index;
                }

                if (items.length <= itemsPerView) {
                    track.style.transform = `translateX(0px)`;
                    btnPrev.style.display = 'none';
                    btnNext.style.display = 'none';
                    return;
                } else if (window.innerWidth > 768) {
                    btnPrev.style.display = 'flex';
                    btnNext.style.display = 'flex';
                }

                const itemWidth = items[0].offsetWidth;
                const offset = currentIndex * (itemWidth + gap);
                track.style.transform = `translateX(-${offset}px)`;
            }

            function startAutoPlay() {
                if (!autoPlayTimer && items.length > getItemsPerView()) {
                    autoPlayTimer = setInterval(() => {
                        moveCarousel(currentIndex + 1);
                    }, 3000);
                }
            }

            function stopAutoPlay() {
                clearInterval(autoPlayTimer);
                autoPlayTimer = null;
            }

            btnNext.addEventListener("click", () => {
                stopAutoPlay();
                moveCarousel(currentIndex + 1);
                startAutoPlay();
            });
            btnPrev.addEventListener("click", () => {
                stopAutoPlay();
                moveCarousel(currentIndex - 1);
                startAutoPlay();
            });

            container.addEventListener("mouseenter", stopAutoPlay);
            container.addEventListener("mouseleave", startAutoPlay);

            window.addEventListener("resize", updateCarouselLayout);

            // Inicialização primária
            updateCarouselLayout();
            startAutoPlay();
        });

        document.addEventListener("DOMContentLoaded", () => {
            const options = {
                root: null,
                threshold: 0.2, // Dispara quando 20% do elemento estiver em tela
                rootMargin: "0px"
            };

            const observer = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("revealed");
                        observer.unobserve(entry.target); // Executa apenas uma vez ao rolar
                    }
                });
            }, options);

            const container = document.querySelector(".premium-grid-container");
            if (container) {
                observer.observe(container);
            }
        });
    </script>

    <script defer>
        document.addEventListener("DOMContentLoaded", function() {
            const container = document.querySelector(".carousel-container.carrossel-encerrados");
            if (!container) return;

            const track = container.querySelector(".carousel-track");
            const btnPrev = container.querySelector(".carousel-btn.prev");
            const btnNext = container.querySelector(".carousel-btn.next");
            const items = container.querySelectorAll(".item-encerrado-hz"); // Usando a nova classe segura

            if (!track || items.length === 0) return;

            let currentIndex = 0;
            const maxIndex = Math.max(0, items.length - 2);

            function updateCarousel() {
                const amountToMove = currentIndex * 50;
                track.style.transform = `translateX(-${amountToMove}%)`;
            }

            btnNext.addEventListener("click", function(e) {
                e.preventDefault();
                if (currentIndex < maxIndex) {
                    currentIndex++;
                } else {
                    currentIndex = 0;
                }
                updateCarousel();
                resetAutoplay();
            });

            btnPrev.addEventListener("click", function(e) {
                e.preventDefault();
                if (currentIndex > 0) {
                    currentIndex--;
                } else {
                    currentIndex = maxIndex;
                }
                updateCarousel();
                resetAutoplay();
            });

            let autoplay = setInterval(function() {
                if (currentIndex < maxIndex) {
                    currentIndex++;
                } else {
                    currentIndex = 0;
                }
                updateCarousel();
            }, 5000);

            function resetAutoplay() {
                clearInterval(autoplay);
                autoplay = setInterval(function() {
                    if (currentIndex < maxIndex) {
                        currentIndex++;
                    } else {
                        currentIndex = 0;
                    }
                    updateCarousel();
                }, 5000);
            }
        });
    </script>
    @include('layouts.footer')
</body>

</html>
