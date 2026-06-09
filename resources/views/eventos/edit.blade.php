@include('layouts.cabecalho')
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal+P - Editar Evento (Palmas e Região)</title>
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

        .back-btn button {
            background-color: transparent;
            color: var(--text-muted);
            border: 1px solid var(--border-color);
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .back-btn button:hover {
            background-color: #e2e8f0;
        }

        .alert {
            padding: 14px 20px;
            margin-bottom: 25px;
            border-radius: 8px;
            font-size: 14px;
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

        .news-form {
            background-color: var(--card-bg);
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05);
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
            margin-bottom: 8px;
            display: block;
        }

        .news-form input[type="text"],
        .news-form input[type="date"],
        .news-form input[type="time"],
        .news-form select,
        .news-form textarea {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-size: 14px;
        }

        .current-image-container {
            background-color: #f8fafc;
            border: 1px dashed var(--border-color);
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 6px;
        }

        .news-form img {
            max-width: 250px;
            height: auto;
            border-radius: 6px;
            margin-top: 10px;
        }

        .form-actions {
            border-top: 1px solid var(--border-color);
            padding-top: 25px;
            display: flex;
            justify-content: flex-end;
        }

        .news-form button[type="submit"] {
            background-color: var(--accent-color);
            color: white;
            border: none;
            padding: 12px 28px;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <div class="news-dashboard-page">
        <div class="container-admin">
            <div class="admin-header">
                <h2>Portal<span>+P</span> — Editar Evento</h2>
                <div class="back-btn">
                    <a href="{{ route('home') }}#eventos"><button type="button">← Voltar</button></a>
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
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('eventos.update', $evento->id) }}" method="POST" enctype="multipart/form-data"
                class="news-form">
                @csrf
                @method('PUT')

                <div class="form-grid">
                    <div class="form-group full-width">
                        <label for="titulo">Título da Postagem:</label>
                        <input type="text" name="titulo" id="titulo" value="{{ old('titulo', $evento->titulo) }}"
                            required>
                    </div>

                    <div class="form-group full-width">
                        <label for="descricao">Informações e Detalhes:</label>
                        <textarea name="descricao" id="descricao" rows="5" placeholder="Descreva os detalhes...">{{ old('descricao', $evento->descricao) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="data_evento">Data de Realização:</label>
                        <input type="date" name="data_evento" id="data_evento"
                            value="{{ old('data_evento', $evento->data_evento) }}" required>
                    </div>

                    <div class="form-group">
                        <label for="hora_evento">Horário:</label>
                        <input type="time" name="hora_evento" id="hora_evento"
                            value="{{ old('hora_evento', $evento->hora_evento) }}">
                    </div>

                    <div class="form-group">
                        <label for="local">Local:</label>
                        <input type="text" name="local" id="local" value="{{ old('local', $evento->local) }}">
                    </div>

                    <div class="form-group">
                        <label for="status">Status:</label>
                        <select name="status" id="status">
                            <option value="ativo" {{ $evento->status == 'ativo' ? 'selected' : '' }}>Ativo</option>
                            <option value="cancelado" {{ $evento->status == 'cancelado' ? 'selected' : '' }}>Cancelado
                            </option>
                            <option value="concluido" {{ $evento->status == 'concluido' ? 'selected' : '' }}>Concluído
                            </option>
                        </select>
                    </div>

                    <div class="form-group full-width">
                        <label for="imagem">Foto de Capa:</label>
                        @if ($evento->imagem)
                            <div class="current-image-container">
                                <p>Imagem Atual:</p>
                                <img src="{{ Storage::url($evento->imagem) }}" alt="Imagem do Evento">
                            </div>
                        @endif
                        <input type="file" name="imagem" id="imagem" accept="image/*">
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit">Salvar Alterações</button>
                </div>
            </form>
        </div>
    </div>
</body>
@include('layouts.footer')

</html>
