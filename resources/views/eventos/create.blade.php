@include('layouts.cabecalho')
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal+P - Painel de Eventos (Palmas e Região)</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #0b2545;
            --accent-color: #f26419;
            --bg-color: #f4f6f9;
            --card-bg: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border-color: #cbd5e1;
            --success-bg: #f0fdf4;
            --success-text: #166534;
            --error-bg: #fef2f2;
            --error-text: #991b1b;
        }

        .news-dashboard-page {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-main);
            padding: 40px 20px;
            min-height: 100vh;
        }

        .container-admin {
            max-width: 900px;
            margin: 0 auto;
        }

        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid var(--border-color);
            padding-bottom: 15px;
            margin-bottom: 30px;
        }

        .admin-header h2 {
            font-size: 22px;
            font-weight: 700;
            color: var(--primary-color);
            margin: 0;
        }

        .admin-header h2 span {
            color: var(--accent-color);
        }

        .back-btn a {
            text-decoration: none;
        }

        .back-btn button {
            background-color: transparent;
            color: var(--text-muted);
            border: 1px solid var(--border-color);
            padding: 8px 16px;
            font-size: 14px;
            font-weight: 500;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .back-btn button:hover {
            background-color: #e2e8f0;
            color: var(--text-main);
        }

        .alert {
            padding: 14px 20px;
            margin-bottom: 25px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
        }

        .alert-success {
            background-color: var(--success-bg);
            color: var(--success-text);
            border: 1px solid #bbf7d0;
        }

        .alert-error {
            background-color: var(--error-bg);
            color: var(--error-text);
            border: 1px solid #fecaca;
        }

        .alert ul {
            margin: 0;
            padding-left: 20px;
        }

        .news-form {
            background-color: var(--card-bg);
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05), 0 2px 4px -2px rgb(0 0 0 / 0.05);
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .full-width {
            grid-column: span 2;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .news-form label {
            font-weight: 600;
            font-size: 14px;
            display: block;
            margin-bottom: 8px;
            color: var(--text-main);
        }

        .news-form input[type="text"],
        .news-form input[type="date"],
        .news-form input[type="time"],
        .news-form input[type="file"],
        .news-form select,
        .news-form textarea {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 14px;
            background-color: #fff;
            color: var(--text-main);
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .news-form input:focus,
        .news-form select:focus,
        .news-form textarea:focus {
            outline: none;
            border-color: var(--accent-color);
            box-shadow: 0 0 0 3px rgba(242, 100, 25, 0.15);
        }

        .news-form textarea {
            resize: vertical;
            font-family: inherit;
        }

        .news-form input[type="file"] {
            padding: 8px;
            background-color: #f1f5f9;
            cursor: pointer;
        }

        .form-actions {
            border-top: 1px solid var(--border-color);
            padding-top: 25px;
            margin-top: 10px;
            display: flex;
            justify-content: flex-end;
        }

        .news-form button[type="submit"] {
            background-color: var(--accent-color);
            color: white;
            border: none;
            padding: 12px 28px;
            font-size: 15px;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .news-form button[type="submit"]:hover {
            background-color: #d75411;
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .full-width {
                grid-column: span 1;
            }

            .admin-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .news-form {
                padding: 20px;
            }
        }
    </style>
</head>

<body>
    <div class="news-dashboard-page">
        <div class="container-admin">
            <div class="admin-header">
                <h2>Portal<span>+P</span> — Agenda e Eventos da Região Palmense</h2>
                <div class="back-btn">
                    <a href="{{ route('home') }}#eventos">
                        <button type="button">← Ver Portal Aberto</button>
                    </a>
                </div>
            </div>

            @if ($errors->any())
                <div class="alert alert-error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Formulário -->
            <form action="{{ route('eventos.store') }}" method="POST" enctype="multipart/form-data" class="news-form">
                @csrf

                <div class="form-grid">

                    <div class="form-group full-width">
                        <label for="titulo">Título da Postagem / Evento:</label>
                        <input type="text" name="titulo" id="titulo"
                            placeholder="Ex: Tradicional Festa do Senhor Bom Jesus da Coluna" required>
                    </div>

                    <div class="form-group full-width">
                        <label for="descricao">Informações e Detalhes da Agenda Cultural:</label>
                        <textarea name="descricao" id="descricao" rows="5"
                            placeholder="Descreva a programação completa, atrações confirmadas e detalhes importantes para os leitores de Palmas e região..."></textarea>
                    </div>

                    <div class="form-group">
                        <label for="data_evento">Data de Realização:</label>
                        <input type="date" name="data_evento" id="data_evento" required>
                    </div>

                    <div class="form-group">
                        <label for="hora_evento">Horário Previsto:</label>
                        <input type="time" name="hora_evento" id="hora_evento">
                    </div>

                    <div class="form-group">
                        <label for="local">Local do Evento (Palmas / Região):</label>
                        <input type="text" name="local" id="local"
                            placeholder="Ex: Centro Cultural Dom Agostinho José Sartori">
                    </div>

                    <div class="form-group">
                        <label for="status">Status da Publicação:</label>
                        <select name="status" id="status">
                            <option value="ativo" selected>Ativo (Publicado no feed de notícias)</option>
                            <option value="cancelado">Cancelado / Adiado</option>
                            <option value="concluido">Concluído (Cobertura encerrada)</option>
                        </select>
                    </div>

                    <div class="form-group full-width">
                        <label for="imagem">Foto de Capa da Notícia / Banner Informativo:</label>
                        <input type="file" name="imagem" id="imagem" accept="image/*">
                    </div>

                </div>

                <div class="form-actions">
                    <button type="submit">Publicar no Portal+P</button>
                </div>
            </form>

        </div>
    </div>
</body>
@include('layouts.footer')

</html>
