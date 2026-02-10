<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Responsivo e Elegante</title>
    
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Lora:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
    <style>
        /* --- RESET E FONTE GLOBAL --- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
  font-family: "Lato", sans-serif;
        }

        body{
                        background: #131313;

        }
        /* --- PARTE SUPERIOR (3 Seções) --- */
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 40px;
            background-color: #ffffff;
            border-bottom: 1px solid #eaeaea;
            min-height: 90px;
            flex-wrap: wrap; /* Permite quebrar linha se necessário */
        }

        /* Imagens */
        .top-left img { height: 50px; display: block; }
        .top-center img { height: 70px; display: block; }

        /* Área dos Botões */
        .top-right {
            display: flex;
            gap: 12px;
        }

        .btn {
            padding: 8px 20px;
            text-decoration: none;
            border-radius: 30px; /* Botões mais arredondados */
            font-size: 13px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-transform: uppercase;
        }

        .btn-login {
            color: #333;
            border: 1px solid #ccc;
        }
        .btn-login:hover {
            background-color: #333;
            color: #fff;
            border-color: #333;
        }

        .btn-register {
            background-color: #007bff;
            color: white;
            border: 1px solid #007bff;
            box-shadow: 0 4px 6px rgba(0,123,255,0.2);
        }
        .btn-register:hover {
            background-color: #0056b3;
            transform: translateY(-2px); /* Efeito de subida leve */
        }

        /* --- PARTE INFERIOR (Menu Links) --- */
        .bottom-bar {
            display: flex;
            justify-content: center;
            padding: 10px 0;
            border-bottom: 1px solid #eaeaea;
        }

        .nav-list {
            display: flex;
            gap: 25px; /* "Mais juntas", mas sem colar demais */
            list-style: none;
        }

        .bottom-bar a {
            color: #b0b0b0; /* Cinza claro para elegância */
            text-decoration: none;
            font-size: 13px; /* "Menor" */
            font-weight: 400;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding-bottom: 5px;
            padding-top: 8px;
            position: relative; /* Necessário para o efeito da linha */
            transition: color 0.3s;
        }

        /* Efeito de Hover Avançado (Linha que cresce) */
        .bottom-bar a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 50%;
            background-color: #F7BE0F; /* Cor da linha */
            transition: width 0.3s ease, left 0.3s ease;
        }

        .bottom-bar a:hover {
            color: #F7BE0F; /* Fica branco ao passar o mouse */
        }

        .bottom-bar a:hover::after {
            width: 100%;
            left: 0; /* Expande do centro para as pontas */
        }

        /* --- RESPONSIVIDADE (CELULAR) --- */
        @media (max-width: 768px) {
            .top-bar {
                flex-direction: column; /* Empilha tudo verticalmente */
                padding: 20px;
                gap: 15px;
                text-align: center;
            }

            .top-center {
                order: -1; /* Joga a imagem central para o topo no celular (opcional) */
                margin-bottom: 10px;
            }
            
            .top-center img { height: 60px; } /* Diminui um pouco a imagem */

            .top-right {
                width: 100%;
                justify-content: center; /* Centraliza botões */
            }

            .btn {
                width: 120px; /* Botões mais largos no dedo */
                text-align: center;
            }

            .nav-list {
                flex-wrap: wrap; /* Permite que os links quebrem linha */
                justify-content: center;
                gap: 15px;
            }
        }

        /* --- CONFIGURAÇÃO DO MAIN --- */
    .main-content {
        display: grid;
        /* A mágica acontece aqui: 
           1fr (uma parte) 
           3fr (três partes = 60%) 
           1fr (uma parte) 
           O Grid calcula os espaços e descontos do gap automaticamente.
        */
        grid-template-columns: 1fr 3fr 1fr; 
        gap: 30px; /* Espaço entre as colunas */
        
        /* "Padding left e right grandes" */
        padding: 40px 10%; /* 40px cima/baixo, 10% nas laterais */
        
        /* Opcional: Limite máximo para telas ultra-wide (4k) não esticarem demais */
        max-width: 90vw; 
        margin: 0 auto; /* Centraliza o bloco todo se a tela for muito grande */
        min-height: calc(100vh - 150px); /* Garante altura mínima na tela */
    }

    /* Estilização das Colunas (Para visualização) */
    .col {
        background-color: #f9f9f9;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        padding: 20px;
    }

    /* Coluna do Meio (Destaque) */
    .col-center {
        background-color: #ffffff;
            border-left: 1px solid #eaeaea;
    border-right: 1px solid #eaeaea;
       
    }

    /* --- RESPONSIVIDADE DO MAIN --- */
    @media (max-width: 900px) {
        .main-content {
            /* No tablet/celular, vira uma coluna só */
            grid-template-columns: 1fr; 
            padding: 20px; /* Diminui o padding lateral para aproveitar espaço */
        }

        /* Opcional: Mudar a ordem no celular. 
           Ex: O conteúdo principal (meio) aparecer primeiro */
        .col-center {
            order: -1; 
        }
    }
    </style>



<style>
/* --- ESTILO GERAL DOS CARDS --- */
        .card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border: 1px solid #f0f0f0;
            transition: transform 0.6s cubic-bezier(0.25, 0.8, 0.25, 1), box-shadow 0.6s ease;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.15);
        }

        /* --- COLUNAS LATERAIS --- */
        .side-column {
            display: flex;
            flex-direction: column;
            gap: 30px;
            height: 100%;
        }

        .side-column .card {
            flex: 1;
            width: 100%;
            justify-content: flex-start; /* Conteúdo começa do topo */
        }

        /* --- IMAGEM E TAG NOS CARDS LATERAIS --- */
        .side-image-container {
            width: 100%;
            height: 140px;
            overflow: hidden;
            border-radius: 5px; /* Igual ao seu main card */
            margin-bottom: 10px;
            flex-shrink: 0;
        }

        .side-image-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .card:hover .side-image-container img {
            transform: scale(1.1);
        }

        /* TAG Lateral (Pequena e na Direita) */
        .side-tag {
            font-size: 10px; 
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 4px 10px;
            border-radius: 4px; /* Mais quadrado para diferenciar */
            margin-bottom: 10px;
            
            /* Alinhamento à DIREITA */
            align-self: flex-end; 
        }

        /* Cores das Tags */
        .tag-tech { background-color: #e3f2fd; color: #1565c0; }
        .tag-news { background-color: #fff3e0; color: #e65100; }
        .tag-ad { background-color: #f5f5f5; color: #616161; }

        .side-card-content h4 {
            font-size: 16px;
            margin-bottom: 8px;
            color: #333;
            line-height: 1.3;
        }

        .side-card-content p {
            font-size: 13px;
            color: #777;
            line-height: 1.5;
        }

        /* --- CARD CENTRAL (Seu CSS Modificado) --- */
        .main-card {
            text-align: left;
            padding: 40px;
            justify-content: flex-start;
            overflow: hidden; 
        }

        /* 1. Assunto */
        .card-category {
            display: inline-block;
            background-color: #eef2ff;
            color: #007bff;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 20px;
            letter-spacing: 1px;
            align-self: center;
        }

        /* 2. Imagem Central (SEU CÓDIGO APLICADO) */
        .card-image-container {
            height: 400px;
            width: 100%; /* Contida no padding */
            border-radius: 5px; /* Bordas arredondadas */
            overflow: hidden;
            flex-shrink: 0;
            margin-bottom: 25px; /* Espaço para o título */
        }

        .card-image-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.8s ease;
        }

        .main-card:hover .card-image-container img {
            transform: scale(1.05);
        }

        /* 3. Título */
        .card-title {
            font-size: 32px;
            font-weight: 600;
            color: #222;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        /* 4. Descrição */
        .card-description {
            font-size: 18px;
            color: #666;
            line-height: 1.6;
            max-width: 100%;
        }

        /* --- RESPONSIVIDADE --- */
        @media (max-width: 1024px) {
            .main-content { padding: 40px 5%; gap: 20px; }
        }

        @media (max-width: 768px) {
            .main-content { grid-template-columns: 1fr; }
            .side-column { height: auto; }
            .col-center { order: -1; }
            .card-image-container { height: 250px; }
        }







        .cat-textos {
        --bg-theme: #fffbf0; /* Creme muito suave */
        --accent-theme: #bcaaa4; /* Marrom café suave */
        --tag-bg: #efebe9;
    }

    /* CATEGORIA: MINHAS MÚSICAS (Lilás/Roxo - Criativo, vibe) */
    .cat-musicas {
        --bg-theme: #fdfbff; /* Lilás quase branco */
        --accent-theme: #9575cd; /* Roxo médio */
        --tag-bg: #ede7f6;
    }

    /* CATEGORIA: MINHAS FOTOS (Verde Menta/Teal - Fresco, visual) */
    .cat-fotos {
        --bg-theme: #f1f8f6; /* Menta gelo */
        --accent-theme: #4db6ac; /* Verde água */
        --tag-bg: #e0f2f1;
    }

    /* CATEGORIA: REVIEWS DE FILMES (Rosé/Salmão - Cinema, emoção) */
    .cat-filmes {
        --bg-theme: #fff5f5; /* Rosé muito leve */
        --accent-theme: #e57373; /* Vermelho suave */
        --tag-bg: #ffebee;
    }

    /* --- APLICAÇÃO DAS CORES NOS CARDS --- */
    
    /* Aplica o fundo pastel se a classe de categoria existir */
    .card[class*="cat-"] {
        background-color: var(--bg-theme);
        border-color: transparent; /* Remove borda cinza para ficar mais clean */
    }

    /* Muda a cor da TAG automaticamente baseada na categoria */
    .card[class*="cat-"] .side-tag,
    .card[class*="cat-"] .card-category {
        background-color: var(--tag-bg);
        color: var(--accent-theme);
    }

    /* Efeito Hover: Borda colorida sutil ao passar o mouse */
    .card[class*="cat-"]:hover {
        border: 1px solid var(--accent-theme);
        box-shadow: 0 15px 35px rgba(0,0,0,0.08); /* Sombra mais difusa */
    }

    /* Ajuste para botões dentro dos cards coloridos (ex: Newsletter) */
    .card[class*="cat-"] button {
        background-color: var(--accent-theme) !important;
        color: #fff;
    }

    /* Títulos ficam levemente coloridos no hover para dar charme */
    .card[class*="cat-"]:hover h4,
    .card[class*="cat-"]:hover .card-title {
        color: var(--accent-theme);
        transition: color 0.3s ease;
    }
</style>
</head>
<body>

    <header>
        <div class="top-bar">
            
            <div class="top-left">
                <img src="http://localhost/DansbPortifolio/portifolio/Naru/assets/images/logo/menu.png" alt="Logo">
            </div>

            <div class="top-center">
                <img src="http://localhost/DansbPortifolio/portifolio/Naru/assets/images/logo/menu.png" alt="Destaque">
            </div>

            <div class="top-right">
                <a href="#" class="btn btn-login">Login</a>
                <a href="#" class="btn btn-register">Cadastre-se</a>
            </div>

        </div>

        <nav class="bottom-bar">
            <div class="nav-list">
                <a href="#">Início</a>
                <a href="#">Músicas</a>
                <a href="#">Filmes</a>
                <a href="#">Textos</a>
                <a href="#">Fotos</a>
            </div>
        </nav>
    </header>

<main class="main-content">
    
   <aside class="side-column col-left">
    @foreach ($leftPosts as $post)
        <div class="card side-card-content {{ $post->category->css_class }}">
            <div class="side-image-container">
                <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}">
            </div>

            <span class="side-tag">
                {{ $post->category->name }}
            </span>

            <h4>{{ $post->title }}</h4>
            <p>{{ $post->excerpt }}</p>
        </div>
    @endforeach
</aside>


 @if($mainPost)
<section class="card main-card col-center {{ $mainPost->category->css_class }}">
    <span class="card-category">
        {{ $mainPost->category->name }}
    </span>

    <div class="card-image-container">
        <img src="{{ asset('storage/' . $mainPost->featured_image) }}" alt="{{ $mainPost->title }}">
    </div>

    <h2 class="card-title">{{ $mainPost->title }}</h2>

    <p class="card-description">
        {{ $mainPost->excerpt }}
    </p>
</section>
@endif


  <aside class="side-column col-right">
    @foreach ($rightPosts as $post)
        <div class="card side-card-content {{ $post->category->css_class }}">
            <div class="side-image-container">
                <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}">
            </div>

            <span class="side-tag">
                {{ $post->category->name }}
            </span>

            <h4>{{ $post->title }}</h4>
            <p>{{ $post->excerpt }}</p>

            @if($post->category->slug === 'musicas')
                <button style="width:100%; padding:8px; border:none; border-radius:4px; margin-top:5px; cursor:pointer;">
                    Inscrever
                </button>
            @endif
        </div>
    @endforeach
</aside>


</main>
</body>
</html>