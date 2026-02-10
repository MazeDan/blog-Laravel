<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Novo Post</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            background: #131313;
            color: #fff;
            font-family: Lato, sans-serif;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            background: #fff;
            color: #000;
            padding: 30px;
            border-radius: 12px;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: 600;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        textarea {
            min-height: 180px;
        }

        .row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .actions {
            margin-top: 25px;
            display: flex;
            gap: 15px;
        }

        button {
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
        }

        .btn-primary {
            background: #007bff;
            color: #fff;
        }

        .btn-secondary {
            background: #e0e0e0;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Criar Novo Post</h1>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <form method="POST" action="{{ route('posts.store') }}" enctype="multipart/form-data">
        @csrf

        <label>Categoria</label>
        <select name="category_id" required>
            @foreach($categories as $category)
                <option value="{{ $category->id }}">
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <label>Título</label>
        <input type="text" name="title" required>

        <label>Resumo (Excerpt)</label>
        <textarea name="excerpt"></textarea>

        <label>Conteúdo</label>
        <textarea name="content" required></textarea>

        <div class="row">
            <div>
                <label>Imagem de Capa</label>
                <input type="file" name="featured_image">
            </div>

            <div>
                <label>Avaliação (1 a 5)</label>
                <select name="rating">
                    <option value="">Sem avaliação</option>
                    @for($i = 1; $i <= 5; $i++)
                        <option value="{{ $i }}">{{ $i }} ⭐</option>
                    @endfor
                </select>
            </div>
        </div>

        <label>
            <input type="checkbox" name="is_published" value="1">
            Publicar imediatamente
        </label>

        <div class="actions">
            <button class="btn-primary" type="submit">Salvar Post</button>
            <button class="btn-secondary" type="reset">Limpar</button>
        </div>
    </form>
</div>

</body>
</html>
