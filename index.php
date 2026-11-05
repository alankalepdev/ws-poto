<?php
// Sección Mayoristas: deshabilitada temporalmente. Cambiar a true para reactivarla.
const MAYORISTAS_HABILITADO = false;

// Dominio público del sitio, p. ej. 'https://potosano.com.mx' (sin "/" al final).
// Si se deja vacío se detecta automáticamente a partir de la petición.
const SITE_URL = 'https://potosano.com';

function site_url(string $path = ''): string {
    $base = SITE_URL;
    if ($base === '') {
        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
        $host = preg_replace('/[^A-Za-z0-9.\-:]/', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
        $base = ($https ? 'https' : 'http') . '://' . $host;
    }
    return htmlspecialchars(rtrim($base, '/') . '/' . ltrim($path, '/'), ENT_QUOTES);
}

$seoTitle = 'Potosano | Pollo y pescado 100% natural en San Luis Potosí';
$seoDesc  = 'Pollo, pescado y pulpas para jugo 100% naturales, sin conservadores y empacados al vacío. Entrega a domicilio en San Luis Potosí. Pide por WhatsApp.';
?>
<!DOCTYPE html>
<html lang="es-MX">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $seoTitle ?></title>
    <meta name="description" content="<?= $seoDesc ?>">
    <link rel="canonical" href="<?= site_url('/') ?>">
    <meta name="theme-color" content="#000000">

    <!-- Íconos -->
    <link rel="icon" type="image/png" sizes="32x32" href="assets/images/meta/favicon-32.png">
    <link rel="icon" type="image/png" sizes="512x512" href="assets/images/meta/icon-512.png">
    <link rel="apple-touch-icon" href="assets/images/meta/apple-touch-icon.png">

    <!-- Vista previa al compartir (WhatsApp, Facebook, X) -->
    <meta property="og:type" content="website">
    <meta property="og:locale" content="es_MX">
    <meta property="og:site_name" content="Potosano">
    <meta property="og:title" content="<?= $seoTitle ?>">
    <meta property="og:description" content="<?= $seoDesc ?>">
    <meta property="og:url" content="<?= site_url('/') ?>">
    <meta property="og:image" content="<?= site_url('assets/images/meta/og-image.jpg') ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Productos Potosano: pollo, pescado y más">
    <meta name="twitter:card" content="summary_large_image">

    <!-- Datos estructurados de negocio local (Google) -->
    <script type="application/ld+json">
    <?= json_encode([
        '@context'    => 'https://schema.org',
        '@type'       => 'LocalBusiness',
        'name'        => 'Potosano',
        'description' => $seoDesc,
        'url'         => html_entity_decode(site_url('/')),
        'logo'        => html_entity_decode(site_url('assets/images/meta/icon-512.png')),
        'image'       => html_entity_decode(site_url('assets/images/meta/og-image.jpg')),
        'telephone'   => '+52 444 416 4749',
        'foundingDate'=> '2023',
        'address'     => [
            '@type'           => 'PostalAddress',
            'addressLocality' => 'San Luis Potosí',
            'addressRegion'   => 'SLP',
            'addressCountry'  => 'MX',
        ],
        'areaServed'  => 'San Luis Potosí',
        'priceRange'  => '$$',
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) ?>
    </script>

    <link rel="stylesheet" href="https://slater.app/10324/23333.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700;800&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


    <style>
    /* El botón está oculto por defecto */
/* Botón flotante: parte inferior derecha */
/* Botón flotante estilizado */
#cartFloatBtn {
    position: fixed; bottom: 20px; right: 20px; z-index: 9999;
    background: #8BC34A; color: #000; border: none; 
    width: 60px; height: 60px; /* Tamaño fijo */
    border-radius: 50%; font-size: 1.5rem; 
    cursor: pointer; box-shadow: 0 4px 15px rgba(139, 195, 74, 0.4);
    display: none; transition: opacity 0.3s;
}

/* Se muestra cuando hay productos en el carrito y el sidebar está cerrado (ver syncCartBtn) */
#cartFloatBtn.visible { display: block; }
#cartFloatBtn .cart-count {
    position: absolute; top: -4px; right: -4px; min-width: 22px; height: 22px;
    background: #fff; color: #000; border-radius: 11px; font-size: 0.75rem;
    font-weight: 700; line-height: 22px; padding: 0 4px; box-sizing: border-box;
}

/* Estilo para la X de cierre (Verde sobre fondo transparente) */
#closeCartBtn {
    background: none; border: none; color: #8BC34A; /* Color verde */
    font-size: 1.8rem; cursor: pointer; transition: transform 0.3s;
}
#closeCartBtn:hover { transform: scale(1.2); }
    .whatsapp-btn {
    background: #25D366;
    color: #fff;
    border: none;
    padding: 10px 18px;
    border-radius: 25px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.9rem;
    transition: transform 0.3s, background 0.3s;
}
.whatsapp-btn:hover { background: #128C7E; transform: scale(1.05); }

.splash-text {
    display: flex;
    flex-wrap: wrap; /* Esto es vital */
    justify-content: center;
    text-align: center;
    font-size: 3rem;
}
@media (max-width: 768px) {
    #main-wrapper {
        width: 100vw !important; /* Forzar ancho real de pantalla */
        display: block !important; /* Eliminar el flex horizontal */
    }

    .parallax__layers {
        height: 60vh !important; /* Altura más cómoda para móvil */
    }

    .parallax__layer-img {
        height: 100% !important; /* Evitar que la imagen se estire */
        top: 0 !important;
        object-fit: cover;
    }
}
        /* --- ESTILOS BASE Y ARQUITECTURA --- */
        html, body {
            background-color: #000000;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            width: 100%;
            font-family: 'Montserrat', sans-serif;
            color: #ffffff;
        }



        body.locked {
            overflow-y: hidden !important;
            height: 100vh !important;
        }

#main-wrapper {
    display: flex;
    width: 100vw; /* Cambia 200vw a 100vw */
    position: relative;
    overflow: hidden; /* Esto cortará cualquier "residuo" de otras secciones */
}

        #home-view {
            width: 100vw;
            transition: transform 1s cubic-bezier(0.76, 0, 0.24, 1);
        }

        #catalog-view {
            width: 100vw;
            height: 100vh;
            background: #000000;
            position: absolute;
            left: 100vw;
            top: 0;
            opacity: 0;
            padding: 100px 4% 60px 4%;
            box-sizing: border-box;
            transition: opacity 0.5s ease;
            overflow-y: auto;
        }

        /* Con el catálogo abierto solo se desplaza el catálogo (tiene su propio scroll):
           se bloquea el scroll de la página y se ocultan las FAQ que quedan debajo */
        body.catalog-active { overflow: hidden; height: 100vh; }
        body.catalog-active #faq-section { display: none; }
        .catalog-active #home-view { transform: translateX(-100vw); }
        .catalog-active #catalog-view { transform: translateX(-100vw); opacity: 1; }

        /* --- INTRO SPLASH SCREEN ESTÁTICO --- */
        #splash-screen {
            position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background-color: #000000;
            z-index: 9999; display: flex; justify-content: center; align-items: center;
            transition: transform 1.2s cubic-bezier(0.77, 0, 0.175, 1);
        }
        .splash-content { display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; }
/* Estilos generales (Escritorio) */
.splash-text {
    display: flex;       /* Mantiene todo en una línea por defecto */
    flex-wrap: wrap;     /* Permite envolver si no cabe */
    justify-content: center;
    gap: 10px;           /* Espacio pequeño entre palabras */
    font-size: 3rem;     /* Ajusta según tu diseño */
    font-weight: 700;    /* mismo aspecto que tenía como h1 */
    margin: 0.67em 0;
}

/* Estilos para Celulares (max-width: 768px) */
@media (max-width: 768px) {
    .splash-text {
        flex-direction: column; /* Cambia a columna: una palabra debajo de la otra */
        align-items: center;    /* Centra el texto */
        gap: 0;                 /* Elimina espacio extra */
    }

    /* Opcional: ajustar el tamaño en móvil */
    .splash-text span {
        font-size: 2rem; 
    }
}        #changing-word { display: inline-block; font-weight: 700; transition: opacity 0.08s ease-in-out; margin: 0 12px; color: #8BC34A; }
        .fade-out { opacity: 0 !important; }
        .logo-wrapper { width: 280px; height: auto; display: flex; justify-content: center; align-items: center; }
        .splash-logo { width: 100%; height: auto; opacity: 0; animation: fadeInIntro 1.5s ease-out 0.8s forwards; }
        #splash-screen.slide-up { transform: translateY(-100vh); }
        @keyframes fadeInIntro { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        /* --- MENÚ SIDEBAR --- */
        .menu-btn {
            position: fixed; top: 20px; left: 20px; z-index: 1000; font-size: 2rem; background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(5px); border: 1px solid rgba(255,255,255,0.1); color: #ffffff; cursor: pointer;
            padding: 5px 15px; border-radius: 5px; opacity: 0; pointer-events: none; transition: opacity 0.5s;
        }
        .menu-btn.show { opacity: 1; pointer-events: auto; }
        .sidebar {
            position: fixed; top: 0; left: -300px; width: 300px; height: 100vh; background-color: rgba(10, 10, 10, 0.98);
            z-index: 2000; transition: left 0.4s cubic-bezier(0.77, 0, 0.175, 1); padding: 80px 30px; border-right: 2px solid #8BC34A;
        }
        .sidebar.open { left: 0; }
        .close-btn { position: absolute; top: 20px; right: 25px; font-size: 2rem; background: none; border: none; color: #ffffff; cursor: pointer; }
        .sidebar-menu { list-style: none; display: flex; flex-direction: column; gap: 25px; padding: 0;}
        .sidebar-menu a { color: #ffffff; text-decoration: none; font-size: 1.1rem; transition: all 0.3s; display: block; }
        .sidebar-menu a:hover, .sidebar-menu a.active { color: #8BC34A; padding-left: 10px; font-weight: 600; }

        /* --- ESTRUCTURA PARALLAX --- */
        .parallax { width: 100%; position: relative; overflow: hidden; opacity: 0; transition: opacity 1.2s ease-in-out; }
        .parallax__layers { position: relative; width: 100%; height: 100vh; }
        .parallax__layer-img { pointer-events: none; object-fit: cover; width: 100%; height: 117.5%; position: absolute; top: -17.5%; left: 0; }
        .parallax__layer-title { justify-content: center; align-items: center; width: 100%; height: 100vh; display: flex; position: absolute; top: 0; left: 0; }
        .parallax__visuals { background-color: #000000; position: relative; }
        /* Ajustes para el título parallax */
.parallax__title { 
    font-size: 11vw; 
    font-weight: 800; 
    margin: 0; 
    color: #ffffff; /* Tu color verde */
    transition: font-size 0.3s ease;

    /* Aquí está el truco del contorno negro */
    text-shadow: 
        -1px -1px 0 #000,  
         1px -1px 0 #000,
        -1px  1px 0 #000,
         1px  1px 0 #000;
}
@media (max-width: 768px) {
    .parallax__layer-img {
        /* Usamos 'cover' para que llene el espacio, pero 'object-position' para enfocar arriba */
        object-fit: cover !important; 
        object-position: 30% center !important; /* Aquí está la magia: enfoca arriba-centro */
        height: 100% !important; 
        
        /* Mantenemos el degradado para que se vea limpio el corte */
        -webkit-mask-image: linear-gradient(to bottom, 
            rgba(0,0,0,0) 0%, 
            rgba(0,0,0,1) 15%, 
            rgba(0,0,0,1) 85%, 
            rgba(0,0,0,0) 100%);
        mask-image: linear-gradient(to bottom, 
            rgba(0,0,0,0) 0%, 
            rgba(0,0,0,1) 15%, 
            rgba(0,0,0,1) 85%, 
            rgba(0,0,0,0) 100%);
    }
}

/* Reglas específicas para móvil */
@media (max-width: 768px) {
    /* 1. Asegurar que el contenedor del título sea visible */
    .parallax__layer-title {
        display: flex !important;
        justify-content: center !important;
        align-items: flex-start !important; /* Alinea hacia arriba */
        position: absolute !important;
        top: 0 !important;
        left: 0 !important;
        width: 100% !important;
        height: 100vh !important;
        z-index: 10 !important; /* Asegura que esté por encima de las imágenes */
        padding-top: 15vh !important; /* Controla qué tan arriba está */
    }

    /* 2. Estilo del título que no se puede ocultar */
    .parallax__title {
        font-size: 4rem !important; /* Tamaño fijo para que no se pierda */
        margin: 0 !important;
        color: #ffffff !important;
        text-align: center !important;
        opacity: 1 !important;
        visibility: visible !important;
        display: block !important;
    }
}
        .parallax__fade {
            position: absolute; bottom: 0; left: 0; width: 100%; height: 35vh;
            background: linear-gradient(to top, #000000 0%, rgba(0,0,0,0) 100%); z-index: 20; pointer-events: none;
        }
        .parallax__content { position: relative; min-height: 100vh; background-color: #000000; padding: 80px 20px; display: flex; flex-direction: column; align-items: center; z-index: 50; }

        .content-card {
            background: rgba(15, 15, 15, 0.65); border: 1px solid rgba(255, 255, 255, 0.05); border-left: 5px solid #8BC34A;
            max-width: 800px; width: 100%; padding: 45px; margin-bottom: 60px; border-radius: 8px; opacity: 0;
            transform: translateY(50px); transition: all 0.9s cubic-bezier(0.215, 0.610, 0.355, 1);
        }
        .content-card.appear { opacity: 1; transform: translateY(0); }
        .content-card h2 { font-size: 2.2rem; color: #8BC34A; margin-bottom: 20px; }
        .content-card p { font-size: 1.1rem; line-height: 1.9; color: #e0e0e0; font-weight: 300; }

        /* --- NUEVO DISEÑO DE CATÁLOGO GOURMET (TABLA DE MADERA INTERACTIVA) --- */
        .catalog-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 20px; }
        .catalog-header h2 { font-size: 2.5rem; margin: 0; font-weight: 700; letter-spacing: 1px; }
        .back-to-home { background: none; border: 1px solid #8BC34A; color: #8BC34A; padding: 10px 20px; border-radius: 4px; cursor: pointer; font-weight: 600; transition: all 0.3s; }
        .back-to-home:hover { background: #8BC34A; color: #fff; }

        .products-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 40px; width: 100%; padding-bottom: 80px; }
        .product-item { display: flex; flex-direction: column; cursor: pointer; position: relative; }
        
        /* Contenedor del marco abstracto moderno */
        .product-frame { 
            width: 100%; 
            aspect-ratio: 1; 
            position: relative;
            background: radial-gradient(circle at 50% 50%, #161616 0%, #0a0a0a 100%);
            border-radius: 24px;
            overflow: visible; /* Permite que la tabla sobresalga en 3D */
            display: flex; 
            justify-content: center; 
            align-items: center; 
            border: 1px solid rgba(255,255,255,0.03);
            box-shadow: inset 0 0 20px rgba(0,0,0,0.6);
            transition: border-color 0.4s, transform 0.4s;
        }

        /* Icono de fondo sutil que identifica la categoría (Pollo o Pescado) */
        .category-background-icon {
            position: absolute;
            font-size: 5.5rem;
            color: rgba(255, 255, 255, 0.02);
            z-index: 1;
            transform: rotate(-15deg);
            transition: color 0.4s, transform 0.4s;
            pointer-events: none;
        }

        /* Renderizado simulado de la Pechuga/Salmón sobre Tabla de Madera */
        .wood-cutting-board-wrapper {
            position: relative;
            z-index: 2;
            width: 82%;
            height: 82%;
            display: flex;
            justify-content: center;
            align-items: center;
            transform: translate3d(0, 0, 0);
            transition: transform 0.4s cubic-bezier(0.25, 1, 0.5, 1);
            will-change: transform;
        }

        /* Capa de la Tabla de madera gourmet */
        .board-bg {
            position: absolute;
            width: 100%;
            height: 100%;
            object-fit: contain;
            filter: drop-shadow(0 15px 15px rgba(0,0,0,0.65));
            transition: filter 0.4s;
        }

        /* El alimento crudo fresco arriba de la tabla en PNG transparente */
        .food-png {
            position: absolute;
            width: 68%;
            height: 68%;
            object-fit: contain;
            transform: translateY(-4px) scale(1);
            transition: transform 0.4s cubic-bezier(0.25, 1, 0.5, 1);
        }

        /* Interacciones dinámicas Hover */
        .product-item:hover .product-frame { border-color: rgba(139, 195, 74, 0.25); }
        .product-item:hover .category-background-icon { color: rgba(139, 195, 74, 0.05); transform: rotate(-5deg) scale(1.1); }
        .product-item:hover .wood-cutting-board-wrapper { transform: translate3d(0, -12px, 0) scale(1.05); }
        .product-item:hover .board-bg { filter: drop-shadow(0 25px 25px rgba(0,0,0,0.85)); }
        .product-item:hover .food-png { transform: translateY(-8px) scale(1.04); }
        .product-item:hover .product-info h3 { color: #fff; animation: textGlowPulse 0.8s ease-in-out infinite alternate; }

        .product-info { margin-top: 18px; padding: 0 4px; }
        .product-info h3 { margin: 0 0 6px 0; font-size: 1.15rem; font-weight: 700; color: #e0e0e0; transition: color 0.3s; }
        .product-meta { display: flex; justify-content: space-between; align-items: center; font-size: 0.9rem; color: #999; }
        .product-price { color: #8BC34A; font-weight: 600; font-size: 1.05rem; }

        @keyframes textGlowPulse {
            from { text-shadow: 0 0 2px rgba(255,255,255,0.1); }
            to { text-shadow: 0 0 10px rgba(139, 195, 74, 0.6); }
        }

        /* --- INTERFAZ DETALLADA SLIDER MODAL (CAMBIO ULTRA FLUIDO EN 350MS) --- */
        #product-detail-modal {
            position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; z-index: 5000;
            display: flex; justify-content: center; align-items: center; opacity: 0; pointer-events: none; transition: opacity 0.4s ease;
        }
        #product-detail-modal.open { opacity: 1; pointer-events: auto; }
        .modal-blur-bg { position: absolute; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.9); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); }

        .blog-card {
            position: relative; z-index: 10; width: 92%; max-width: 950px; height: 600px;
            background: #0d0d0d; border-radius: 16px; box-shadow: 0 30px 70px rgba(0,0,0,0.95);
            display: flex; overflow: hidden; border: 1px solid rgba(255,255,255,0.05);
            transform: scale(0.95); transition: transform 0.4s cubic-bezier(0.25, 1, 0.5, 1);
        }
        #product-detail-modal.open .blog-card { transform: scale(1); }

        .meta { width: 45%; height: 100%; background: #121212; overflow: hidden; position: relative; display: flex; justify-content: center; align-items: center; }
        
        .photo { 
            width: 85%; height: 85%; display: flex; justify-content: center; align-items: center; position: relative;
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.35s ease;
            will-change: transform, opacity; transform: translate3d(0,0,0);
        }
        .photo .modal-board { width: 100%; height: 100%; object-fit: contain; filter: drop-shadow(0 20px 20px rgba(0,0,0,0.7)); }
        .photo .modal-food { position: absolute; width: 98%; height: 98%; object-fit: contain; transform: translateY(-5px); }
        
        .description { width: 55%; padding: 40px; box-sizing: border-box; display: flex; flex-direction: column; position: relative; background: #0d0d0d; border-left: 1px solid rgba(255,255,255,0.03); }
        .description-slider-content { 
            display: flex; flex-direction: column; height: 100%; 
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.35s ease;
            will-change: transform, opacity; transform: translate3d(0,0,0);
        }

        .description h1 { font-family: 'Playfair Display', serif; font-size: 2.2rem; margin: 0 0 6px 0; color: #fff; }
        .description h2 { font-size: 0.95rem; color: #8BC34A; margin: 0 0 15px 0; letter-spacing: 2px; text-transform: uppercase; }
        .description p { font-size: 0.9rem; line-height: 1.6; color: #b0b0b0; margin: 0 0 20px 0; font-weight: 300; min-height: 70px; }

        /* Clases de barrido cinemático instantáneo */
        .slide-out-left { transform: translate3d(-100%, 0, 0) !important; opacity: 0 !important; }
        .slide-out-right { transform: translate3d(100%, 0, 0) !important; opacity: 0 !important; }
        .slide-in-left { transform: translate3d(-100%, 0, 0) !important; opacity: 0 !important; transition: none !important; }
        .slide-in-right { transform: translate3d(100%, 0, 0) !important; opacity: 0 !important; transition: none !important; }

        /* --- CÍRCULOS NUTRICIONALES --- */
        /* Grid 3x2 dinámico */
.nutrition-grid { 
    display: grid; 
    grid-template-columns: repeat(3, 1fr); 
    grid-template-rows: repeat(2, auto); 
    gap: 15px; 
    margin-bottom: 25px; 
    width: 100%; 
}

/* Animación de llenado de 0 a 100% */
.circle-progress { 
    fill: none; 
    stroke: #8BC34A; 
    stroke-width: 4; 
    stroke-linecap: round; 
    /* El valor 138 es la circunferencia (2 * pi * 22) */
    stroke-dasharray: 138; 
    stroke-dashoffset: 138; 
    transition: stroke-dashoffset 1.2s cubic-bezier(0.2, 0, 0.05, 1);
}
        .nutrient-item { display: flex; align-items: center; gap: 12px; background: rgba(255,255,255,0.02); padding: 10px; border-radius: 6px; border: 1px solid rgba(255,255,255,0.04); }
        .svg-circle-container { position: relative; width: 50px; height: 50px; }
        .svg-circle-container svg { width: 50px; height: 50px; transform: rotate(-90deg); }
        .circle-bg { fill: none; stroke: rgba(255, 255, 255, 0.1); stroke-width: 4; }
        .circle-text { position: absolute; inset: 0; display: flex; justify-content: center; align-items: center; font-size: 0.75rem; font-weight: 700; color: #ffffff; }
        .nutrient-label { display: flex; flex-direction: column; }
        .nutrient-title { font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px; color: #888; }
        .nutrient-value { font-size: 0.9rem; font-weight: 600; color: #fff; }

        .slider-controls { margin-top: auto; display: flex; gap: 15px; align-items: center; }
        .nav-arrow { background: #141414; border: 1px solid rgba(255,255,255,0.08); color: #fff; width: 45px; height: 45px; border-radius: 50%; display: flex; justify-content: center; align-items: center; cursor: pointer; transition: all 0.3s; }
        .nav-arrow:hover { background: #8BC34A; border-color: #8BC34A; }
        .close-modal-btn { margin-left: auto; background: none; border: none; color: #666; cursor: pointer; font-size: 0.9rem; font-weight: 500; transition: color 0.3s; }
        .close-modal-btn:hover { color: #fff; }

        @media (max-width: 992px) {
            .products-grid { grid-template-columns: repeat(2, 1fr); gap: 20px; }
            .blog-card { flex-direction: column; height: auto; max-height: 90vh; overflow-y: auto;}
            .meta { width: 100%; height: 260px; }
            .description { width: 100%; padding: 25px; }
            .nutrition-grid { grid-template-columns: repeat(2, 1fr); grid-template-rows: repeat(3, 1fr); }
        }
        @media (max-width: 576px) {
            .products-grid { grid-template-columns: 1fr; }
            .nutrition-grid { grid-template-columns: repeat(2, 1fr); }
        }
.cart-sidebar {
    position: fixed; 
    top: 0; 
    right: -400px; /* IMPORTANTE: los dos puntos : */
    width: 350px; 
    height: 100vh;
    background: #111; 
    z-index: 6000; 
    padding: 20px; 
    transition: 0.4s;
    border-left: 1px solid #333; /* Cambiado a left para que esté a la derecha */
    display: flex; 
    flex-direction: column;
}

.cart-sidebar.open { 
    right: 0; /* Asegúrate de que esto esté aquí */
}
.cart-items { flex: 1; overflow-y: auto; margin: 20px 0; }
.cart-item { display: flex; align-items: center; justify-content: space-between; margin-bottom: 15px; }
.cart-item-info h4 { margin: 0; font-size: 0.9rem; }
.qty-btn { background: #333; border: none; color: white; padding: 5px 10px; cursor: pointer; }
.whatsapp-btn-full { width: 100%; padding: 15px; background: #25D366; border: none; color: white; font-weight: bold; cursor: pointer; }
    
/* Estado para cuando la receta está activa */
.recipe-active #home-view { transform: translateX(-200vw); }
.recipe-active #catalog-view { transform: translateX(-200vw); }
.recipe-active #recipe-view { transform: translateX(-200vw); }

#recipe-view {
    width: 100vw; height: 100vh; position: absolute; left: 200vw; top: 0;
    background: #000; display: flex; align-items: center; justify-content: center;
    transition: transform 0.8s cubic-bezier(0.76, 0, 0.24, 1);
    z-index: 3000; padding: 20px; 
}
.recipe-active #recipe-view { transform: translateX(-200vw); }
#recipeImg { width: 100%; max-width: 400px; border-radius: 20px; margin: 20px 0; opacity: 0; }
.recipe-icons { display: flex; justify-content: center; gap: 15px; margin: 10px 0; color: #8BC34A; }
.recipe-controls { margin-top: 30px; display: flex; gap: 20px; justify-content: center; }
button#nextRecipeBtn { background: #8BC34A; border: none; padding: 10px 25px; cursor: pointer; font-weight: bold; }

/* Bloqueo total cuando receta está activa */
/* Bloqueo total y forzado */
body.recipe-active {
    height: 100vh !important;
    position: fixed;
    width: 100%;
}

/* Asegurar que el contenedor de receta cubra todo */
#recipe-view {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    z-index: 3000;
    background: #000;
    transform: translateX(100vw);
    transition: transform 0.8s cubic-bezier(0.76, 0, 0.24, 1);
    
    /* ESTOS SON LOS CAMBIOS CRÍTICOS */
    overflow-y: auto !important; /* Habilita el scroll */
    padding-bottom: 50px !important; /* Espacio extra al final para que no se corte */
}

.recipe-content {
    max-width: 600px;
    margin: 0 auto; /* Centrar el contenido */
    padding: 100px 20px; /* Padding superior para no chocar con el borde */
    display: flex;
    flex-direction: column;
    align-items: center;
}

.recipe-active #recipe-view {
    transform: translateX(0); /* Entra en pantalla */
}

/* Iconos de atributos */
.recipe-icon-badge {
    background: rgba(139, 195, 74, 0.1);
    padding: 8px 15px;
    border-radius: 20px;
    font-size: 0.8rem;
    display: flex;
    align-items: center;
    gap: 8px;
    border: 1px solid rgba(139, 195, 74, 0.3);
}
/* Clase que aplicaremos al botón del menú para el efecto */
.menu-pulse {
    animation: glow-effect 2s ease-in-out infinite;
}

@keyframes glow-effect {
    0%, 100% { 
        filter: drop-shadow(0 0 0px #8BC34A); 
        transform: scale(1);
    }
    50% { 
        filter: drop-shadow(0 0 15px #8BC34A); 
        transform: scale(1.1);
    }
}

/* Estilo base para el slider */
.news-slider-section {
    padding: 20px 0;
    width: 100%;
}

.swiper {
    width: 90%; /* Un poco de aire a los lados */
    max-width: 800px;
    border-radius: 15px;
    height: 300px; /* Altura estándar en escritorio */
}

.swiper-slide img {
    width: 100%;
    height: 100%;
    object-fit: cover; /* Mantiene la proporción sin deformar */
}

/* --- Ajuste para móviles --- */
@media (max-width: 768px) {
    .swiper {
        height: 200px !important; /* Slider más compacto en el celular */
        border-radius: 10px;
    }
    .content-card {
        width: 90% !important; /* Que ocupe el 90% del ancho en lugar de un tamaño fijo */
        margin: 10px auto !important; /* Centrado automático */
        padding: 20px !important; /* Menos relleno interno */
    }

    .content-card h2 {
        font-size: 1.5rem !important; /* Reducir tamaño de títulos dentro de la tarjeta */
    }

    .content-card p {
        font-size: 0.9rem !important; /* Texto un poco más pequeño para que no se vea amontonado */
    }
}


/* Cambiar el color de los puntos de paginación a tu verde */
.swiper-pagination-bullet-active {
    background: #8BC34A !important;
}

.texture-overlay {
    position: fixed;       /* Fija en toda la pantalla */
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    pointer-events: none;  /* ¡IMPORTANTE! Permite que los clics pasen a través de ella */
    z-index: 3001;        /* La coloca por encima de absolutamente todo */
    
    /* El patrón de rejilla */
    background-image: 
        linear-gradient(rgba(255, 255, 255, 0.05) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255, 255, 255, 0.05) 1px, transparent 1px);
    background-size: 40px 40px;
    
    /* Efecto opcional: un poco de desenfoque si quieres que se vea más profesional */
    /* filter: blur(0.5px); */ 
}

.proceso-section { padding: 60px 20px; background: rgba(255,255,255,0.02); }
.proceso-grid { display: flex; justify-content: space-around; flex-wrap: wrap; gap: 20px; max-width: 900px; margin: 0 auto; }
.proceso-item { text-align: center; width: 250px; }
.numero { font-size: 3rem; font-weight: 800; color: #8BC34A; opacity: 0.5; }

.frase-section { padding: 80px 20px; text-align: center; }
.frase-destacada { 
    font-family: 'Playfair Display', serif; 
    font-size: 2rem; 
    font-style: italic; 
    color: #fff; 
    max-width: 700px; 
    margin: 0 auto; 
    border-left: 5px solid #8BC34A; 
    padding-left: 20px;
}
.frase-destacada cite { display: block; margin-top: 15px; font-size: 1rem; color: #8BC34A; }

.faq-item { border-bottom: 1px solid #333; margin-bottom: 10px; }
.faq-question { 
    background: transparent; color: #fff; width: 100%; border: none; 
    padding: 15px; text-align: left; font-size: 1.1rem; cursor: pointer;
    display: flex; justify-content: space-between; font-family: 'Montserrat';
}
.faq-answer { display: none; padding: 15px; color: #ccc; font-size: 0.95rem; }

#nosotros-view {
    position: fixed; top: 0; left: 0; width: 100vw; height: 100vh;
    background: radial-gradient(circle at center, #1a1a1a 0%, #000 100%);
    z-index: 9999;
    transform: translateX(100vw);
    transition: transform 0.8s cubic-bezier(0.76, 0, 0.24, 1);
    overflow-y: auto; padding: 60px 20px; color: #fff;
}
#nosotros-view.active { transform: translateX(0); }

.nosotros-content { max-width: 900px; margin: 0 auto; text-align: center; }
.glow-text { font-size: 3.5rem; color: #fff; text-shadow: 0 0 20px rgba(139, 195, 74, 0.5); margin-bottom: 10px; }
.subtitle { color: #8BC34A; margin-bottom: 50px; font-style: italic; }

.story-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; }
.story-card {
    background: rgba(255, 255, 255, 0.03); padding: 30px; border-radius: 20px;
    border: 1px solid rgba(139, 195, 74, 0.2); transition: 0.5s;
}
.story-card:hover { transform: translateY(-10px); border-color: #8BC34A; background: rgba(139, 195, 74, 0.05); }
.story-card i { font-size: 2.5rem; color: #8BC34A; margin-bottom: 20px; }

.stats-container { display: flex; justify-content: center; gap: 50px; margin-top: 60px; }
.number { display: block; font-size: 2.5rem; font-weight: 800; color: #8BC34A; }
.label { font-size: 0.9rem; color: #aaa; text-transform: uppercase; letter-spacing: 1px; }

#nosotros-view .close-btn {
    position: fixed; top: 20px; right: 30px; background: none; border: none;
    color: #fff; font-size: 3rem; cursor: pointer; z-index: 10000;
}

@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}
#mayoristas-view {
    position: fixed;
    top: 0; left: 0;
    width: 100vw; height: 100vh;
    background: rgba(0, 0, 0, 0.95);
    z-index: 99999; /* Muy alto para que quede encima de todo */
    display: none; /* Oculto por defecto */
    flex-direction: column;
    align-items: center;
    justify-content: center;
}    </style>

</head>

<body class="locked">

    <div id="splash-screen">
        <div class="splash-content">
<p class="splash-text">
    <span>100%</span> 
    <span id="changing-word">Natural</span>
</p>
            <div class="logo-wrapper">
                <img class="splash-logo" src="assets/images/optimized/remote/jPSmDq7K-logo.webp" alt="Potosano Logo">
            </div>
        </div>
    </div>


    <button class="menu-btn" id="menuToggle" aria-label="Abrir menú">&#9776;</button>
    <nav class="sidebar" id="sidebar">
        <button class="close-btn" id="menuClose">&times;</button>
        <ul class="sidebar-menu">
            <li><a href="#" id="menu-home-btn" class="active">Inicio</a></li>
            <li><a href="#" id="menu-catalog-btn">Catálogo</a></li>
<?php if (MAYORISTAS_HABILITADO): ?>
            <li><a href="javascript:void(0)" id="menu-mayoristas-btn" onclick="openMayoristas()">Mayoristas</a></li>
<?php endif; ?>
            <li><a href="#" id="menu-recipe-btn">Recetas</a></li>
            <li><a href="javascript:void(0)" onclick="openNosotros()">Nosotros</a></li>
        </ul>
    </nav>

    <div id="main-wrapper">
        
        <div id="home-view">
            <div class="parallax" id="mainParallaxStructure">
                <section class="parallax__header">
                    <div class="parallax__visuals">
                        <div class="parallax__black-line-overflow"></div>
                        <div data-parallax-layers class="parallax__layers">
                            <img src="assets/images/optimized/remote/nMrxfBVG-img3c.webp" loading="eager" width="800" data-parallax-layer="1" class="parallax__layer-img" alt="" aria-hidden="true">
                            <img src="assets/images/optimized/remote/tpQ0XQkg-img2c.webp" loading="eager" width="800" data-parallax-layer="2" class="parallax__layer-img" alt="" aria-hidden="true">
                            <div data-parallax-layer="3" class="parallax__layer-title">
                                <h1 class="parallax__title">Potosano</h1>
                            </div>
                            <img src="assets/images/optimized/remote/WWSt29Gc-img0c.webp" loading="eager" width="800" data-parallax-layer="4" class="parallax__layer-img" alt="" aria-hidden="true">
                        </div>
                        <div class="parallax__fade"></div>
                    </div>
                </section>



                <section class="parallax__content">
                                                    <section class="news-slider-section">
  <div class="swiper mySwiper">
    <div class="swiper-wrapper">
      <div class="swiper-slide"><img src="assets/images/optimized/remote/RGJGpSHf-pb1.webp" alt="Promoción"></div>
      <div class="swiper-slide"><img src="assets/images/optimized/remote/1YbH2x6p-pb2.webp" alt="Nuevo Producto"></div>
      <div class="swiper-slide"><img src="assets/images/optimized/remote/MySXTzxD-pb3.webp" alt="Noticia"></div>
    </div>
    <div class="swiper-pagination"></div>
  </div>
</section>
<section class="pilares-section">
    <h2 class="section-title">¿Por qué Potosano?</h2>
    <div class="pilares-container">
        <div class="content-card pilar-card">
            <i class="fas fa-flag"></i>
            <h2>100% Mexicano</h2>
            <p>Orgullosamente cultivado y procesado en tierras mexicanas, apoyando el talento y la calidad de nuestro país.</p>
        </div>
        <div class="content-card pilar-card">
            <i class="fas fa-check-circle"></i>
            <h2>Calidad Superior</h2>
            <p>Proteínas de alto nivel seleccionadas para garantizar un sabor y valor nutricional excepcional.</p>
        </div>
        <div class="content-card pilar-card">
            <i class="fas fa-leaf"></i>
            <h2>Sin Conservadores</h2>
            <p>100% natural. Procesos limpios que conservan la frescura real sin químicos ni añadidos artificiales.</p>
        </div>
    </div>
</section>

<section class="proceso-section">
    <h2 class="section-title">Nuestro Proceso</h2>
    <div class="proceso-grid">
        <div class="proceso-item">
            <div class="numero">01</div>
            <h3>Selección</h3>
            <p>Elegimos solo lo mejor bajo estándares de alta calidad.</p>
        </div>
        <div class="proceso-item">
            <div class="numero">02</div>
            <h3>Procesamiento</h3>
            <p>Manejo higiénico y sin conservadores, preservando la pureza de la carne.</p>
        </div>
        <div class="proceso-item">
            <div class="numero">03</div>
            <h3>Entrega</h3>
            <p>Empacado al vacío para garantizar que llegue fresco hasta tu cocina.</p>
        </div>
    </div>
</section>

<section class="frase-section">
    <blockquote class="frase-destacada">
        "La verdadera calidad no necesita conservadores, solo el respeto por lo natural."
        <cite>— Potosano</cite>
    </blockquote>
</section>
                    <div class="content-card">
                        <h2>Misión</h2>
                        <p>Brindar a nuestros clientes una experiencia alimenticia de excelencia, ofreciendo proteínas de la más alta calidad y origen 100% mexicano. Nos comprometemos a nutrir a las familias con productos naturales, sin conservadores, que combinan el mejor sabor con un valor nutricional superior para impulsar un estilo de vida saludable y lleno de energía.</p>
                    </div>
                    <div class="content-card">
                        <h2>Visión</h2>
                        <p>Convertirnos en la marca referente de confianza en México para quienes buscan calidad, pureza y sabor en su mesa. Aspiramos a transformar la manera en que nuestros clientes se nutren, demostrando que es posible disfrutar de proteínas de alto nivel sin sacrificar lo natural, apoyando al mismo tiempo la producción y el talento de nuestro país.</p>
                    </div>
                </section>
            </div>
        </div>


        <div id="catalog-view">
            <div class="catalog-header">
                <h2>Línea de Productos</h2>
                <button class="back-to-home" id="backHomeBtn"><i class="fa-solid fa-arrow-left"></i> Volver al Inicio</button>
            </div>
            
            <div class="products-grid" id="productsContainer">
                </div>
        </div>

    </div>

    <div id="product-detail-modal">
        <div class="modal-blur-bg" id="closeModalArea"></div>
        
        <div class="blog-card">
            <div class="meta">
                <div class="photo" id="modalProductImgContainer">
                    </div>
            </div>
            <div class="description">
                <div class="description-slider-content" id="sliderTextContent">
                    <h1 id="modalProductName">Corte Premium</h1>
                    <h2 id="modalProductMeta">500g — $0.00</h2>
                    <p id="modalProductDesc">Cargando información...</p>
                    
                    <div class="nutrition-grid" id="nutritionGridContainer">
                        </div>
                </div>
                
<div class="slider-controls">
    <button class="nav-arrow" id="prevProductBtn"><i class="fa-solid fa-chevron-left"></i></button>
    <button class="nav-arrow" id="nextProductBtn"><i class="fa-solid fa-chevron-right"></i></button>
    
    <button class="whatsapp-btn" id="whatsappOrderBtn">
        <i class="fa-brands fa-whatsapp"></i> Pedir
    </button>
    
    <button class="close-modal-btn" id="textCloseModal">Cerrar vista</button>
</div>
            </div>
        </div>
    </div>
<div id="cart-sidebar" class="cart-sidebar">
    <div class="cart-header">
        <h3>Tu Pedido</h3>
        <button id="closeCartBtn" aria-label="Cerrar carrito">
            <i class="fa-solid fa-times"></i>
        </button>
    </div>
    <div id="cart-items" class="cart-items"></div>
    <div class="cart-footer">
        <div class="cart-total">Total: <span id="cartTotal">$0</span></div>
        <button id="whatsappFinalBtn" class="whatsapp-btn-full">Pedir por WhatsApp</button>
    </div>
</div>


<div id="recipe-view">
    <div class="recipe-content" id="recipeBox">
        <h1 id="recipeTitle"></h1>
        <div class="recipe-icons" id="recipeIcons"></div>
        <img id="recipeImg" alt="" decoding="async">
        <div class="recipe-details">
            <h3>Ingredientes</h3>
            <p id="recipeIngredients"></p>
            <h3>Preparación</h3>
            <p id="recipeSteps"></p>
        </div>
        <div class="recipe-controls">
            <button id="nextRecipeBtn">Otra Receta</button>
            <button id="closeRecipeBtn">Volver</button>
        </div>
    </div>
</div>

<div id="nosotros-view" class="view-container">
    <button class="close-btn" onclick="closeView('nosotros-view')">&times;</button>
    
    <div class="nosotros-content">
        <h1 class="glow-text">POTOSANO</h1>
        <p class="subtitle">Calidad que honra nuestra tierra desde 2023</p>

        <div class="story-grid">
            <div class="story-card">
                <i class="fas fa-seedling"></i>
                <h3>Nuestros Inicios</h3>
                <p>En 2023, Potosano nació con una misión clara: devolverle a las familias potosinas la calidad real del campo a su mesa.</p>
            </div>
            <div class="story-card">
                <i class="fas fa-heart"></i>
                <h3>Nuestro Compromiso</h3>
                <p>Más que un negocio, somos una tradición que cuida tu salud, seleccionando solo productos sin conservadores.</p>
            </div>
            <div class="story-card">
                <i class="fas fa-users"></i>
                <h3>Nuestra Comunidad</h3>
                <p>Crecemos junto a ti, fortaleciendo la economía local y asegurando frescura en cada entrega que realizamos.</p>
            </div>

            <div class="story-card">
                <i class="fas fa-chart-line"></i>
                <h3>Crecimiento Constante</h3>
                <p>Gracias a tu preferencia, nuestra familia Potosano crece cada día, expandiendo nuestra capacidad para servirte mejor.</p>
            </div>
            <div class="story-card">
                <i class="fas fa-box-open"></i>
                <h3>Más Variedad</h3>
                <p>Estamos incorporando nuevos cortes y productos seleccionados a nuestro catálogo basándonos siempre en tus peticiones.</p>
            </div>
            <div class="story-card">
                <i class="fas fa-award"></i>
                <h3>Aceptación que nos inspira</h3>
                <p>Cada vez más hogares potosinos confían en nosotros. Tu confianza es el motor que nos impulsa a seguir manteniendo la excelencia.</p>
            </div>
        </div>

        <div class="stats-container">
            <div class="stat">
                <span class="number">500+</span>
                <span class="label">Familias Potosinas</span>
            </div>
            <div class="stat">
                <span class="number">10+</span>
                <span class="label">Nuevos Productos</span>
            </div>
        </div>
    </div>
</div>


<section id="faq-section" style="padding: 60px 20px; max-width: 800px; margin: 0 auto;">
    <h2 style="text-align: center; color: #8BC34A; margin-bottom: 40px; font-family: 'Playfair Display', serif;">Preguntas Frecuentes</h2>

    <div class="faq-item">
        <button class="faq-question">¿Cómo garantizan la frescura de sus productos? <span>+</span></button>
        <div class="faq-answer"><p>Todo nuestro producto es procesado y empacado al vacío el mismo día de la entrega, asegurando que la calidad y la cadena de frío se mantengan intactas.</p></div>
    </div>
    <div class="faq-item">
        <button class="faq-question">¿Tienen costo de envío? <span>+</span></button>
        <div class="faq-answer"><p>El envío es sin costo en compras mayores a $1,200. En pedidos menores, aplicamos una tarifa mínima de entrega local.</p></div>
    </div>
    <div class="faq-item">
        <button class="faq-question">¿Cuáles son sus zonas de cobertura en SLP? <span>+</span></button>
        <div class="faq-answer"><p>Cubrimos toda el área metropolitana de San Luis Potosí. Si tienes dudas sobre una colonia específica, consúltanos por WhatsApp.</p></div>
    </div>
    <div class="faq-item">
        <button class="faq-question">¿Cómo puedo realizar mi pago? <span>+</span></button>
        <div class="faq-answer"><p>Aceptamos transferencias bancarias, pagos con tarjeta al recibir y efectivo. Todo el proceso se confirma a través de nuestro chat de atención.</p></div>
    </div>
    <div class="faq-item">
        <button class="faq-question">¿Sus productos contienen conservadores? <span>+</span></button>
        <div class="faq-answer"><p>¡Para nada! Nuestros productos son 100% naturales, sin químicos ni conservadores artificiales, garantizando salud en tu mesa.</p></div>
    </div>
    <div class="faq-item">
        <button class="faq-question">¿Cuál es el tiempo estimado de entrega? <span>+</span></button>
        <div class="faq-answer"><p>Entregamos en un lapso de 24 a 48 horas después de confirmar tu pedido, para asegurar la máxima frescura.</p></div>
    </div>
    <div class="faq-item">
        <button class="faq-question">¿Puedo programar mi pedido para un día específico? <span>+</span></button>
        <div class="faq-answer"><p>¡Claro! Solo indícanos la fecha y hora de tu preferencia al momento de armar tu carrito en el chat de WhatsApp.</p></div>
    </div>
    <div class="faq-item">
        <button class="faq-question">¿Qué pasa si no estoy en casa al recibirlo? <span>+</span></button>
        <div class="faq-answer"><p>Te llamaremos previamente. Si no es posible la entrega, reprogramaremos tu pedido sin costo adicional por una vez.</p></div>
    </div>
    <div class="faq-item">
        <button class="faq-question">¿Tienen precios especiales para mayoristas? <span>+</span></button>
        <div class="faq-answer"><p>Sí, contamos con esquemas especiales para restaurantes, negocios o compras de volumen. Contáctanos para cotizar.</p></div>
    </div>
    <div class="faq-item">
        <button class="faq-question">¿Por qué elegir Potosano y no el súper? <span>+</span></button>
        <div class="faq-answer"><p>Porque ofrecemos trazabilidad, calidad de granja local y un producto que no ha pasado días en refrigeradores de supermercado. Frescura superior garantizada.</p></div>
    </div>
</section>
<?php if (MAYORISTAS_HABILITADO): ?>
<div id="mayoristas-view" style="position:fixed; top:0; left:0; width:100vw; height:100vh; background:rgba(0,0,0,0.95); z-index:99999; display:none; flex-direction:column; align-items:center; justify-content:center; color:white;">
    <button class="close-btn" onclick="cerrarMayoristas()" style="position:absolute; top:20px; right:30px; background:none; border:none; color:white; font-size:3rem; cursor:pointer;">&times;</button>
    
    <div id="login-mayorista" style="text-align:center;">
        <h2>Acceso Mayorista</h2>
        <input type="text" id="user" placeholder="Usuario" style="display:block; margin:10px auto; padding:10px; color:black;">
        <input type="password" id="pass" placeholder="Contraseña" style="display:block; margin:10px auto; padding:10px; color:black;">
        <button onclick="validarMayorista()" style="padding:10px 20px; background:#8BC34A; border:none; cursor:pointer; font-weight:bold;">Ingresar</button>
    </div>

    <div id="contenido-mayorista" style="display:none; opacity:0; transition:opacity 2s; text-align:center;">
        <h2 id="welcome-msg"></h2>
        <h2>Beneficios Exclusivos Potosano</h2>
<table style="width:100%; border-collapse: collapse; color: white; margin-top:20px;">
    <tr style="background: #8BC34A; color: black;">
        <th style="padding:10px;">Beneficio</th><th style="padding:10px;">Detalle</th>
    </tr>
    <tr>
        <td style="padding:10px; border:1px solid #444;">Precios por Volumen</td>
        <td style="padding:10px; border:1px solid #444;">Mayoreo a partir de 50kg.</td>
    </tr>
    <tr>
        <td style="padding:10px; border:1px solid #444;">Logística Prioritaria</td>
        <td style="padding:10px; border:1px solid #444;">Entregas programadas en menos de 24 horas.</td>
    </tr>
    <tr>
        <td style="padding:10px; border:1px solid #444;">Crédito Flexible</td>
        <td style="padding:10px; border:1px solid #444;">Facilidades de pago a 7 y 15 días para socios.</td>
    </tr>
    <tr>
        <td style="padding:10px; border:1px solid #444;">Comodato de Congeladores</td>
        <td style="padding:10px; border:1px solid #444;">Instalación de equipo de congelador dependiendo la capacidad de compra.</td>
    </tr>
    <tr>
        <td style="padding:10px; border:1px solid #444;">Atención Especializada</td>
        <td style="padding:10px; border:1px solid #444;">Asesoría directa con un ejecutivo asignado para tu negocio.</td>
    </tr>
</table>

        <h3 style="margin-top:30px;">¿Quieres mas información?</h3>
        <button onclick="enviarMensajeWhatsApp()" 
        style="background:#25D366; border:none; padding:15px; border-radius:10px; color:white; font-weight:bold; cursor:pointer; margin-top:20px;">
    Chatear con Ventas
</button>
    </div>
</div>
<?php endif; ?>




    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
    <script src="https://unpkg.com/lenis@1.1.14/dist/lenis.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>

<?php if (MAYORISTAS_HABILITADO): ?>
// Variable global para guardar el nombre
// 1. Variable global para guardar el nombre
let nombreMayorista = "";

// 2. Función para abrir la vista
function openMayoristas() {
    const vista = document.getElementById('mayoristas-view');
    if (vista) {
        vista.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
}

// 3. Función para cerrar la vista
function cerrarMayoristas() {
    const vista = document.getElementById('mayoristas-view');
    if (vista) {
        vista.style.display = 'none';
        document.body.style.overflow = ''; // restaura el scroll de la página
    }
}

// 4. ÚNICA función de validación (COMBINADA)
function validarMayorista() {
    const user = document.getElementById('user').value;
    const pass = document.getElementById('pass').value;

    if (pass === "proveedor17" && user.trim() !== "") {
        // Guardamos el nombre en la variable global
        nombreMayorista = user; 
        
        // Ocultamos el login (usamos ambos IDs por seguridad)
        const login1 = document.getElementById('login-container');
        const login2 = document.getElementById('login-mayorista');
        if (login1) login1.style.display = 'none';
        if (login2) login2.style.display = 'none';
        
        // Mostramos el contenido
        const content = document.getElementById('contenido-mayorista');
        if (content) {
            content.style.display = 'block';
            setTimeout(() => { content.style.opacity = '1'; }, 50);
        }
        
        // Si tienes mensaje de bienvenida, lo actualizamos
        const msg = document.getElementById('welcome-msg');
        if (msg) msg.innerText = "Bienvenido, " + user;

    } else {
        alert("Contraseña incorrecta o nombre vacío");
    }
}

// 5. Función de WhatsApp (Ahora sí usará el nombre correcto)
function enviarMensajeWhatsApp() {
    const telefono = "524444164749"; // formato internacional: 52 (México) + 10 dígitos
    const mensaje = `Hola, soy ${nombreMayorista} y me gustaría conocer más beneficios para mayoristas.`;
    const url = `https://wa.me/${telefono}?text=${encodeURIComponent(mensaje)}`;
    window.open(url, '_blank');
}
<?php endif; ?>

// Función para abrir la vista
function openNosotros() {
    document.getElementById('nosotros-view').classList.add('active');
}

function closeView(id) {
    document.getElementById(id).classList.remove('active');
}

document.querySelectorAll('.faq-question').forEach(button => {
    button.addEventListener('click', () => {
        const answer = button.nextElementSibling;
        const wasOpen = answer.style.display === 'block';

        // Cierra todas las respuestas y abre la seleccionada solo si estaba cerrada
        document.querySelectorAll('.faq-answer').forEach(ans => ans.style.display = 'none');
        answer.style.display = wasOpen ? 'none' : 'block';
    });
});

    var swiper = new Swiper(".mySwiper", {
    spaceBetween: 30,
    centeredSlides: true,
    autoplay: {
        delay: 3500, // Cambia cada 3.5 segundos
        disableOnInteraction: false,
    },
    pagination: {
        el: ".swiper-pagination",
        clickable: true,
    },
    loop: true, // Para que sea infinito
});

    window.addEventListener('load', () => {
    // Selecciona tu botón de menú (ajusta el selector si es necesario)
    const menuBtn = document.querySelector('.menu-btn'); 
    
    if (menuBtn) {
        // Esperar a que pase la pantalla de bienvenida
        setTimeout(() => {
            // Aplicar la clase de animación
            menuBtn.classList.add('menu-pulse');
            
            // Remover la clase después de 8 segundos
            setTimeout(() => {
                menuBtn.classList.remove('menu-pulse');
            }, 3000); // 3 segundos de brillo
            
        }, 2500); // Esperar a que termine la bienvenida (1.3s + 1.2s de salida)
    }
});
const recipes = [
    { title: "Pechuga al Grill con Hierbas", attrs: [{icon: "fa-fire", label: "Saludable"}, {icon: "fa-leaf", label: "Ligero"}], img: "https://gourmet.iprospect.cl/wp-content/uploads/2012/07/pollo-grillado.jpg", ing: "Pechuga natural, romero, ajo, aceite de oliva", prep: "Sellar la pechuga a fuego medio-alto por 6 min por lado hasta dorar." },
    { title: "Filete de Pollo a la Plancha", attrs: [{icon: "fa-bolt", label: "Rápido"}, {icon: "fa-utensils", label: "Clásico"}], img: "https://static.vecteezy.com/system/resources/previews/003/332/173/non_2x/grilled-chicken-with-butter-lemon-and-garlic-photo.jpg", ing: "Filete natural, sal, pimienta, mantequilla", prep: "Cocer en plancha caliente con un toque de mantequilla hasta que esté tierno." },
    { title: "Filete al Ajillo", attrs: [{icon: "fa-fire", label: "Aromatico"}, {icon: "fa-star", label: "Gourmet"}], img: "https://cdn.shopify.com/s/files/1/0271/8960/8525/files/Receta_Filete_de_Pescado_al_Ajillo_Sabor_Tradicional_en_el_Hogar.jpg?v=1753377271", ing: "Filete sazonado, mucho ajo, guindilla, perejil", prep: "Sofreír el ajo en aceite y sellar el filete sazonado hasta caramelizar." },
    { title: "Pollo Crujiente al Horno", attrs: [{icon: "fa-utensils", label: "Fácil"}, {icon: "fa-child", label: "Ideal niños"}], img: "https://arancooks.com/wp-content/uploads/Pollo-crujiente-al-horno.jpg", ing: "Filete empanizado, limón, sal", prep: "Hornear a 200°C por 15 min hasta que el empanizado esté bien dorado." },
    { title: "Bowl de Pollo Oriental", attrs: [{icon: "fa-leaf", label: "Saludable"}, {icon: "fa-bolt", label: "Rápido"}], img: "https://www.superpollo.cl/img/recetas/pollo-oriental.webp", ing: "Cubitos naturales, brócoli, salsa de soya", prep: "Saltear los cubitos a fuego fuerte y terminar con un toque de soya." },
    { title: "Cubitos de Pollo a las Finas Hierbas", attrs: [{icon: "fa-utensils", label: "Versátil"}], img: "https://cdn0.recetasgratis.net/es/posts/3/9/4/pinchos_de_pollo_a_las_finas_hierbas_21493_orig.jpg", ing: "Cubitos sazonados, tomillo, orégano, vino blanco", prep: "Saltear los cubitos y desglasar con un chorrito de vino blanco." },
    { title: "Tacos de Pollo Spicy", attrs: [{icon: "fa-fire", label: "Picante"}], img: "https://salsatabasco.mx/img/recetas/_1200x630_crop_center-center_82_none/tacos.jpg?mtime=1519942832", ing: "Cubitos spicy, tortillas, cebolla morada", prep: "Saltear los cubitos spicy y servir en tortillas calientes con cebolla." },
    { title: "Brochetas Mostaza-Miel", attrs: [{icon: "fa-star", label: "Gourmet"}], img: "https://www.cocinacaserayfacil.net/wp-content/uploads/2021/07/Brochetas-de-pollo-marinadas-con-miel-y-mostaza-1.jpg", ing: "Cubitos mostaza-miel, pimientos, cebolla", prep: "Insertar en palillos y asar a la parrilla barnizando con la salsa." },
    { title: "Pollo Limón-Pimienta Salteado", attrs: [{icon: "fa-bolt", label: "Rápido"}], img: "https://i.ytimg.com/vi/YzM5ASZfvHs/hq720.jpg?sqp=-oaymwEhCK4FEIIDSFryq4qpAxMIARUAAAAAGAElAADIQj0AgKJD&rs=AOn4CLDK6dxhfIBQ-3S0QY3IVU5ec30U9w", ing: "Cubitos pimienta-limón, espárragos", prep: "Saltear los cubitos con los espárragos hasta que el pollo esté cocido." },
    { title: "Fajitas al Estilo Mexicano", attrs: [{icon: "fa-utensils", label: "Tradicional"}], img: "https://cdn.avena.io/avena-recipes-v2/2019/10/1571783269589.jpeg", ing: "Fajitas naturales, pimiento morrón, cebolla", prep: "Saltear las fajitas con los vegetales hasta que doren ligeramente." },
    { title: "Wraps de Fajita Sazonada", attrs: [{icon: "fa-leaf", label: "Saludable"}], img: "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQZUxC2sbEP9EOw20PQm_9-dghZh_6T_GLu9Q&s", ing: "Fajitas sazonadas, lechuga, tortilla de harina", prep: "Cocinar las fajitas y envolver en tortilla con lechuga fresca." },
    { title: "Fajitas Spicy al Wok", attrs: [{icon: "fa-fire", label: "Intenso"}], img: "https://s3.festivalfoods.net/blog/uploads/2021/02/IMG_8928.jpeg", ing: "Fajitas spicy, vegetales chinos, jengibre", prep: "Saltear a fuego muy alto para mantener la textura crujiente." },
    { title: "Alitas al Estilo Buffalo", attrs: [{icon: "fa-fire", label: "Clásico"}], img: "https://imagenes.elpais.com/resizer/v2/MB75455QRVHIDLHSLNUFW2FUYY.png?auth=3b20b59ff88d5949a251bb2b4e0d870e9136400c52633628dd5fbaec4d6468f5&width=1200", ing: "Alitas naturales, salsa buffalo, apio", prep: "Dorar las alitas y bañar generosamente en la salsa picante." },
    { title: "Alitas BBQ Artesanal", attrs: [{icon: "fa-star", label: "Gourmet"}], img: "https://conave.org/wp-content/uploads/2019/07/Alitas-de-pollo-BBQ.jpg", ing: "Alitas sazonadas, salsa BBQ, miel", prep: "Hornear las alitas y barnizar con BBQ los últimos 5 minutos." },
    { title: "Hamburguesa Potosano", attrs: [{icon: "fa-utensils", label: "Consistente"}], img: "https://polloseldorado.co/wp-content/uploads/2023/02/Imagen-1-3-1024x536.jpg", ing: "Medallón de pollo, queso, pan, tomate", prep: "Asar el medallón y montar en pan con tus ingredientes favoritos." },
    { title: "Bowl Fitness de Molida", attrs: [{icon: "fa-leaf", label: "Proteico"}], img: "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS9RlTEN_IWTpOsEXM-cttS9WsIihCR4GdegA&s", ing: "Molida natural, arroz integral, aguacate", prep: "Cocinar la molida con sal y pimienta, servir sobre una cama de arroz." },
    { title: "Albóndigas en Salsa de Tomate", attrs: [{icon: "fa-utensils", label: "Casero"}], img: "https://www.tresjotas.com/wp-content/uploads/2021/04/Albondigas-salsa-tomate.jpg", ing: "Molida para albóndigas, jitomate, cebolla", prep: "Formar bolitas, sellar y cocinar a fuego lento en salsa de tomate." },
    { title: "Tilapia al Vapor con Limón", attrs: [{icon: "fa-leaf", label: "Muy sano"}], img: "https://cdn0.uncomo.com/es/posts/5/4/3/como_hacer_pescado_al_vapor_29345_600.jpg", ing: "Tilapia, limón, rodajas de tomate, cilantro", prep: "Envolver en papel aluminio con los ingredientes y hornear 12 min." },
    { title: "Salmón a la Mantequilla", attrs: [{icon: "fa-star", label: "Gourmet"}], img: "https://comedera.com/wp-content/uploads/sites/9/2023/10/shutterstock_590193029.jpg", ing: "Salmón, mantequilla, eneldo, ajo", prep: "Sellar el salmón por el lado de la piel y terminar con mantequilla al eneldo." }
];

let rIdx = 0;
let recipeShown = false;

// Escribe la receta actual en la vista (título, íconos, imagen, ingredientes, pasos)
function renderRecipe() {
    const r = recipes[rIdx];
    document.getElementById('recipeTitle').textContent = r.title;
    document.getElementById('recipeIngredients').textContent = r.ing;
    document.getElementById('recipeSteps').textContent = r.prep;

    const icons = document.getElementById('recipeIcons');
    icons.innerHTML = '';
    r.attrs.forEach(a => {
        const badge = document.createElement('span');
        badge.className = 'recipe-icon-badge';
        badge.innerHTML = `<i class="fa-solid ${a.icon}"></i>`;
        badge.append(a.label);
        icons.appendChild(badge);
    });

    // La imagen aparece solo cuando termina de cargar; si falla, se oculta
    const img = document.getElementById('recipeImg');
    img.style.display = '';
    img.style.opacity = 0;
    img.alt = r.title;
    img.onload = () => gsap.to(img, { opacity: 1, duration: 1 });
    img.onerror = () => { img.style.display = 'none'; };
    img.src = r.img;
}

function updateRecipe() {
    const box = document.getElementById('recipeBox');

    // Animación de caída de elementos
    gsap.to(box, { y: 100, opacity: 0, duration: 0.5, onComplete: () => {
        renderRecipe();
        // Regresar elementos a su lugar
        gsap.to(box, { y: 0, opacity: 1, duration: 0.5 });
    }});
}

// Eventos
document.getElementById('nextRecipeBtn').addEventListener('click', () => {
    rIdx = (rIdx + 1) % recipes.length;
    updateRecipe();
});

document.getElementById('menu-recipe-btn').addEventListener('click', (e) => {
    e.preventDefault();
    document.getElementById('sidebar').classList.remove('open');
    // Al abrir por primera vez se muestra una receta directamente
    if (!recipeShown) { renderRecipe(); recipeShown = true; }
    document.body.classList.add('recipe-active');
});

document.getElementById('closeRecipeBtn').addEventListener('click', () => {
    document.body.classList.remove('recipe-active');
});
        // BASE DE DATOS OPTIMIZADA CON ICONOS Y CATEGORÍAS (POLLO, PESCADO, SALMÓN)
        // Nota: Los enlaces de las imágenes PNG corresponden a fotos reales aisladas con fondo transparente
// BASE DE DATOS AMPLIADA (12 PRODUCTOS)
const productsData = [
    { id: 0, category: "chicken", icon: "fa-solid fa-drumstick-bite", name: "Pechuga de Pollo natural", spec: "1kg", price: "$125.00", img: "assets/images/optimized/productos/pecha-natural.webp", desc: "Corte premium, libre de piel y grasa excesiva. La opción más magra y saludable.", nutrients: [{n:"Prot", v:"92%"}, {n:"Sod", v:"3%"}, {n:"Gras", v:"2%"}, {n:"Cal", v:"10%"}, {n:"Hier", v:"15%"}, {n:"VitB", v:"40%"}] },
    { id: 1, category: "chicken", icon: "fa-solid fa-drumstick-bite", name: "Filete de Pollo natural", spec: "500g", price: "$88.00", img: "assets/images/optimized/productos/filete-pollo-natural.webp", desc: "Filetes seleccionados de granja local, listos para cocinar al gusto.", nutrients: [{n:"Prot", v:"88%"}, {n:"Sod", v:"4%"}, {n:"Gras", v:"5%"}, {n:"Cal", v:"12%"}, {n:"Hier", v:"10%"}, {n:"VitB", v:"35%"}] },
    { id: 2, category: "chicken", icon: "fa-solid fa-drumstick-bite", name: "Filete de Pollo sazonado", spec: "500g", price: "$90.00", img: "assets/images/optimized/productos/filete-pollo-sazonado.webp", desc: "Marinado con especias naturales de la casa. ¡Directo a la sartén!", nutrients: [{n:"Prot",v:"85%"}, {n:"Sod",v:"12%"}, {n:"Gras",v:"6%"}, {n:"Hier",v:"12%"}, {n:"Zinc",v:"15%"}, {n:"VitB",v:"30%"}] },
    { id: 3, category: "chicken", icon: "fa-solid fa-drumstick-bite", name: "Filete de Pollo empanizado", spec: "500g", price: "$98.00", img: "assets/images/optimized/productos/filete-pollo-empanizado.webp", desc: "Crujiente por fuera, tierno por dentro. Perfecto para niños y adultos.", nutrients: [{n:"Prot",v:"70%"}, {n:"Sod",v:"15%"}, {n:"Gras",v:"18%"}, {n:"Cal",v:"25%"}, {n:"Hier",v:"10%"}, {n:"VitB",v:"20%"}] },
    { id: 4, category: "chicken", icon: "fa-solid fa-drumstick-bite", name: "Cubitos de Pollo naturales", spec: "500g", price: "$88.00", img: "assets/images/optimized/productos/cubiltos-pollo-natural.webp", desc: "Cortes uniformes para ensaladas, pastas o guisos rápidos.", nutrients: [{n:"Prot",v:"90%"}, {n:"Sod",v:"3%"}, {n:"Gras",v:"4%"}, {n:"Cal",v:"8%"}, {n:"Hier",v:"10%"}, {n:"VitB",v:"35%"}] },
    { id: 5, category: "chicken", icon: "fa-solid fa-drumstick-bite", name: "Cubitos de Pollo sazonados", spec: "500g", price: "$88.00", img: "assets/images/optimized/productos/cubiltos-pollo-sazonados.webp", desc: "Sazonado artesanal con hierbas finas. Ideal para brochetas.", nutrients: [{n:"Prot",v:"86%"}, {n:"Sod",v:"14%"}, {n:"Gras",v:"6%"}, {n:"Hier",v:"12%"}, {n:"Zinc",v:"18%"}, {n:"VitB",v:"28%"}] },
    { id: 6, category: "chicken", icon: "fa-solid fa-drumstick-bite", name: "Cubitos de Pollo spicy", spec: "500g", price: "$88.00", img: "assets/images/optimized/productos/filete-pollo-spicy.webp", desc: "Un toque picante equilibrado para darle vida a tus comidas.", nutrients: [{n:"Prot",v:"85%"}, {n:"Sod",v:"18%"}, {n:"Gras",v:"5%"}, {n:"Caps",v:"50%"}, {n:"Cal",v:"10%"}, {n:"VitB",v:"25%"}] },
    { id: 7, category: "chicken", icon: "fa-solid fa-drumstick-bite", name: "Cubitos de Pollo mostaza miel", spec: "500g", price: "$85.00", img: "assets/images/optimized/productos/cubiltos-pollo-mostazamiel.webp", desc: "Contraste dulce-salado irresistible. El favorito de las reuniones.", nutrients: [{n:"Prot",v:"80%"}, {n:"Sod",v:"10%"}, {n:"Gras",v:"8%"}, {n:"Hier",v:"8%"}, {n:"Zinc",v:"12%"}, {n:"VitB",v:"20%"}] },
    { id: 8, category: "chicken", icon: "fa-solid fa-drumstick-bite", name: "Cubitos de Pollo pimienta limón", spec: "500g", price: "$85.00", img: "assets/images/optimized/productos/cubiltos-pollo-pimientalimon.webp", desc: "Frescura cítrica con el toque justo de pimienta negra.", nutrients: [{n:"Prot",v:"85%"}, {n:"Sod",v:"12%"}, {n:"Gras",v:"5%"}, {n:"VitB",v:"30%"}, {n:"Zinc",v:"15%"}, {n:"Hier",v:"10%"}] },
    { id: 9, category: "chicken", icon: "fa-solid fa-drumstick-bite", name: "Fajitas naturales", spec: "500g", price: "$88.00", img: "assets/images/optimized/productos/fajitas-pollo-natural.webp", desc: "Tiras de pollo perfectas para tacos, wraps o salteados.", nutrients: [{n:"Prot",v:"90%"}, {n:"Sod",v:"3%"}, {n:"Hier",v:"10%"}, {n:"Gras",v:"4%"}, {n:"VitB",v:"35%"}, {n:"Zinc",v:"12%"}] },
    { id: 10, category: "chicken", icon: "fa-solid fa-drumstick-bite", name: "Fajitas sazonadas", spec: "500g", price: "$88.00", img: "assets/images/optimized/productos/fajitas-pollo-sazonadas.webp", desc: "Sazonado estilo fajita para un sabor auténtico y delicioso.", nutrients: [{n:"Prot",v:"86%"}, {n:"Sod",v:"15%"}, {n:"VitB",v:"30%"}, {n:"Gras",v:"6%"}, {n:"Zinc",v:"15%"}, {n:"Hier",v:"12%"}] },
    { id: 11, category: "chicken", icon: "fa-solid fa-drumstick-bite", name: "Fajitas spicy", spec: "500g", price: "$88.00", img: "assets/images/optimized/productos/fajitas-pollo-spicy.webp", desc: "El balance perfecto entre fuego y sabor natural.", nutrients: [{n:"Prot",v:"85%"}, {n:"Gras",v:"6%"}, {n:"Zinc",v:"15%"}, {n:"Sod",v:"18%"}, {n:"Hier",v:"12%"}, {n:"VitB",v:"25%"}] },
    { id: 12, category: "chicken", icon: "fa-solid fa-drumstick-bite", name: "Alitas naturales", spec: "500g", price: "$60.00", img: "assets/images/optimized/productos/alitas-naturales.webp", desc: "Alitas frescas, ideales para preparar con tu salsa favorita.", nutrients: [{n:"Prot",v:"75%"}, {n:"Gras",v:"20%"}, {n:"Zinc",v:"18%"}, {n:"Sod",v:"5%"}, {n:"Hier",v:"10%"}, {n:"VitB",v:"25%"}] },
    { id: 13, category: "chicken", icon: "fa-solid fa-drumstick-bite", name: "Alitas sazonadas", spec: "500g", price: "$75.00", img: "assets/images/optimized/productos/alitas-sazonadas.webp", desc: "Pre-marinadas para ahorrarte tiempo en la cocina.", nutrients: [{n:"Prot",v:"72%"}, {n:"Gras",v:"22%"}, {n:"Zinc",v:"18%"}, {n:"Sod",v:"15%"}, {n:"Hier",v:"10%"}, {n:"VitB",v:"25%"}] },
    { id: 14, category: "chicken", icon: "fa-solid fa-drumstick-bite", name: "Medallón de Pollo p/ hamburguesa", spec: "500g", price: "$85.00", img: "assets/images/optimized/productos/medallon-pollo-hamburguesa.webp", desc: "Carne de pollo molida y compactada, lista para la parrilla.", nutrients: [{n:"Prot",v:"80%"}, {n:"Gras",v:"12%"}, {n:"Zinc",v:"20%"}, {n:"Sod",v:"10%"}, {n:"Hier",v:"15%"}, {n:"VitB",v:"20%"}] },
    { id: 15, category: "chicken", icon: "fa-solid fa-drumstick-bite", name: "Molida de Pollo natural", spec: "500g", price: "$85.00", img: "assets/images/optimized/productos/molida-pollo-natural.webp", desc: "Versátil y saludable. Ideal para recetas fitness o dietas especiales.", nutrients: [{n:"Prot",v:"92%"}, {n:"Gras",v:"4%"}, {n:"Zinc",v:"15%"}, {n:"Sod",v:"3%"}, {n:"Hier",v:"12%"}, {n:"VitB",v:"30%"}] },
    { id: 16, category: "chicken", icon: "fa-solid fa-drumstick-bite", name: "Molida de Pollo p/ albóndigas", spec: "500g", price: "$85.00", img: "assets/images/optimized/productos/molida-pollo-albondigas.webp", desc: "Con la textura ideal para que tus albóndigas no se desarmen.", nutrients: [{n:"Prot",v:"88%"}, {n:"Gras",v:"8%"}, {n:"Zinc",v:"15%"}, {n:"Sod",v:"8%"}, {n:"Hier",v:"12%"}, {n:"VitB",v:"25%"}] },
    { id: 17, category: "fish", icon: "fa-solid fa-fish", name: "Tilapia Premium", spec: "500g", price: "$80.00", img: "assets/images/optimized/productos/tilapia-premium.webp", desc: "Pescado blanco de sabor suave y carne firme. Muy saludable.", nutrients: [{n:"Prot",v:"85%"}, {n:"Gras",v:"2%"}, {n:"Yodo",v:"40%"}, {n:"Sod",v:"5%"}, {n:"Fósf",v:"30%"}, {n:"VitB",v:"20%"}] },
    { id: 18, category: "fish", icon: "fa-solid fa-fish", name: "Salmón Premium", spec: "500g", price: "$230.00", img: "https://i.ibb.co/d071gm6D/19.png", desc: "Alto en Omega-3. El rey de los pescados por su sabor y textura.", nutrients: [{n:"Prot",v:"75%"}, {n:"Gras",v:"18%"}, {n:"Omega",v:"95%"}, {n:"Sod",v:"3%"}, {n:"VitD",v:"80%"}, {n:"Fósf",v:"45%"}] },
    { id: 19, category: "fish", icon: "fa-solid fa-bottle-water", name: "Pulpa Jugo Verde", spec: "6 unidades", price: "$165.00", img: "assets/images/optimized/productos/pulpa-jugo-verde.webp", desc: "Concentrado de espinaca, apio, piña y limón. Alto en clorofila y fibra, ideal para desintoxicar y mejorar la digestión.", nutrients: [{n:"VitC",v:"60%"}, {n:"Fibr",v:"55%"}, {n:"Clorof",v:"95%"}, {n:"Potas",v:"40%"}, {n:"Antio",v:"50%"}, {n:"Hierro",v:"35%"}] },
    { id: 20, category: "fish", icon: "fa-solid fa-bottle-water", name: "Pulpa Jugo Cúrcuma", spec: "6 unidades", price: "$165.00", img: "assets/images/optimized/productos/pulpa-jugo-curcuma.webp", desc: "Concentrado de cúrcuma fresca con jengibre y naranja. Potente antiinflamatorio natural y reforzador del sistema inmune.", nutrients: [{n:"Curcu",v:"95%"}, {n:"Antiin",v:"90%"}, {n:"VitC",v:"70%"}, {n:"Antio",v:"80%"}, {n:"Magnes",v:"30%"}, {n:"Energ",v:"45%"}] },
    { id: 21, category: "fish", icon: "fa-solid fa-bottle-water", name: "Pulpa Jugo Betabel", spec: "6 unidades", price: "$165.00", img: "assets/images/optimized/productos/pulpa-jugo-betabel.webp", desc: "Concentrado de betabel puro con un toque de manzana. Ideal para mejorar la circulación y el rendimiento físico por sus nitratos naturales.", nutrients: [{n:"Nitra",v:"95%"}, {n:"Potas",v:"50%"}, {n:"Fibr",v:"45%"}, {n:"Antio",v:"75%"}, {n:"Hierro",v:"40%"}, {n:"VitC",v:"35%"}] },
    { id: 22, category: "fish", icon: "fa-solid fa-bottle-water", name: "Kit Vitalidad", spec: "6 unidades", price: "$165.00", img: "assets/images/optimized/remote/twVMZpH6-jugos.webp", desc: "Paquete completo con pulpas para jugos, betabel y cúrcuma, 6 piezas a elegir de 250ml de concentrado, rinden hasta 1 L, diluir en jugo o agua.", nutrients: [{n:"VitC",v:"85%"}, {n:"Nitra",v:"70%"}, {n:"Curcu",v:"90%"}, {n:"Potas",v:"30%"}, {n:"Antio",v:"95%"}, {n:"Fibr",v:"40%"}] } 
];

        // URL fija de la tabla de picar de madera gourmet en PNG (Se usa de base para todo el catálogo)
        const woodBoardSrc = "assets/images/optimized/image-bg.webp"; // logo de fondo detrás de cada producto

        let activeProductIndex = 0;
        let lenisEngine = null;
        let isAnimating = false;

        document.addEventListener("DOMContentLoaded", () => {
            const body = document.body;
            const menuToggle = document.getElementById('menuToggle');
            const sidebar = document.getElementById('sidebar');
            const productsContainer = document.getElementById('productsContainer');
            const detailModal = document.getElementById('product-detail-modal');

            // CONTROL DEL INTRO SPLASH
            const wordSpan = document.getElementById('changing-word');
            const wordsList = ["Calidad", "Mexicano", "Carne", "Proteina", "sin conservadores"];
            let wIdx = 0;
            
            const introTimer = setInterval(() => {
                wordSpan.classList.add('fade-out');
                setTimeout(() => {
                    wIdx = (wIdx + 1) % wordsList.length;
                    wordSpan.textContent = wordsList[wIdx];
                    wordSpan.classList.remove('fade-out');
                }, 80); // debe coincidir con la transición de #changing-word (0.08s)
            }, 250); // cambia cada 0.25s: alcanza a mostrar las 5 palabras en 1.3s

            setTimeout(() => {
                clearInterval(introTimer);
                window.scrollTo(0, 0);
                document.getElementById('mainParallaxStructure').style.opacity = "1";
                document.getElementById('splash-screen').classList.add('slide-up');
                setTimeout(() => {
                    document.getElementById('splash-screen').remove();
                    body.classList.remove('locked');
                    menuToggle.classList.add('show');
                    initScroll();
                }, 1200); // debe coincidir con la transición de #splash-screen (1.2s)
            }, 1300); // tiempo de la bienvenida en pantalla (total con salida: 2.5s)

            // AUTO INYECCIÓN DEL CATÁLOGO 3D GOURMET
            productsData.forEach(p => {
                const card = document.createElement('div');
                card.className = 'product-item';
                card.innerHTML = `
                    <div class="product-frame">
                        <i class="${p.icon} category-background-icon"></i>
                        
                        <div class="wood-cutting-board-wrapper">
                            <img src="${woodBoardSrc}" alt="" class="board-bg" loading="lazy" decoding="async">
                            <img src="${p.img}" alt="${p.name}" class="food-png" loading="lazy" decoding="async">
                        </div>
                    </div>
                    <div class="product-info">
                        <h3>${p.name}</h3>
                        <div class="product-meta"><span>${p.spec}</span><span class="product-price">${p.price}</span></div>
                    </div>
                `;
                card.addEventListener('click', () => openDetailedProduct(p.id));
                productsContainer.appendChild(card);
            });

            // LÓGICA DE NAVEGACIÓN ENTRE VISTAS
            menuToggle.addEventListener('click', () => sidebar.classList.add('open'));
            document.getElementById('menuClose').addEventListener('click', () => sidebar.classList.remove('open'));

            const menuCatalogBtn = document.getElementById('menu-catalog-btn');
            const menuHomeBtn = document.getElementById('menu-home-btn');
            const backHomeBtn = document.getElementById('backHomeBtn');

            function goToCatalog() {
                sidebar.classList.remove('open');
                menuHomeBtn.classList.remove('active');
                menuCatalogBtn.classList.add('active');
                if(lenisEngine) { lenisEngine.destroy(); lenisEngine = null; }
                // El catálogo vive en la parte superior de la página: regresamos arriba
                // para que se vea aunque el usuario haya bajado (p. ej. hasta las FAQ)
                window.scrollTo(0, 0);
                body.classList.add('catalog-active');
                document.getElementById('catalog-view').scrollTo(0,0);
            }

            function goToHome() {
                body.classList.remove('catalog-active');
                menuCatalogBtn.classList.remove('active');
                menuHomeBtn.classList.add('active');
                if(!lenisEngine) initScroll();
            }

            menuCatalogBtn.addEventListener('click', (e) => { e.preventDefault(); goToCatalog(); });
            menuHomeBtn.addEventListener('click', (e) => { e.preventDefault(); goToHome(); sidebar.classList.remove('open'); });
            backHomeBtn.addEventListener('click', goToHome);

            // CONTROL DEL MODAL DETALLE
            function openDetailedProduct(id) {
                activeProductIndex = id;
                updateModalContentInstant();
                detailModal.classList.add('open');
            }

            function updateModalContentInstant() {
                const p = productsData[activeProductIndex];
                
                // Actualizar la estructura visual interna de la foto del modal
                const photoContainer = document.getElementById('modalProductImgContainer');
                photoContainer.innerHTML = `
                    <img src="${woodBoardSrc}" class="modal-board" alt="Tabla">
                    <img src="${p.img}" class="modal-food" alt="${p.name}">
                `;

                document.getElementById('modalProductName').textContent = p.name;
                document.getElementById('modalProductMeta').textContent = `${p.spec} — ${p.price}`;
                document.getElementById('modalProductDesc').textContent = p.desc;
                renderNutritionCircles(p.nutrients);
            }

            // INTERCAMBIO CINEMÁTICO SIN RETARDO (RESPUESTA INSTANTÁNEA A 350MS)
            function switchProductWithAnimation(direction) {
                if (isAnimating) return;
                isAnimating = true;

                const photo = document.getElementById('modalProductImgContainer');
                const textContainer = document.getElementById('sliderTextContent');

                const outClass = (direction === 'next') ? 'slide-out-left' : 'slide-out-right';
                const inClass = (direction === 'next') ? 'slide-in-right' : 'slide-in-left';

                photo.classList.add(outClass);
                textContainer.classList.add(outClass);

                setTimeout(() => {
                    if (direction === 'next') {
                        activeProductIndex = (activeProductIndex + 1) % productsData.length;
                    } else {
                        activeProductIndex = (activeProductIndex - 1 + productsData.length) % productsData.length;
                    }

                    updateModalContentInstant();

                    // Teletransportación al extremo opuesto en el punto invisible
                    photo.className = "photo " + inClass;
                    textContainer.className = "description-slider-content " + inClass;

                    // Reflow forzado
                    photo.offsetHeight;

                    // Regreso al centro fluido
                    requestAnimationFrame(() => {
                        photo.classList.remove('slide-in-right', 'slide-in-left');
                        textContainer.classList.remove('slide-in-right', 'slide-in-left');
                        
                        setTimeout(() => { isAnimating = false; }, 350);
                    });

                }, 350); 
            }
function renderNutritionCircles(nutrients) {
    const container = document.getElementById('nutritionGridContainer');
    container.innerHTML = '';

    nutrients.forEach(nut => {
        // Limpiamos el valor (ej: "88%" -> 88)
        const val = parseInt(nut.v);
        // Calculamos el offset: (100 - val) / 100 * 138
        const strokeOffset = 138 - (val / 100 * 138);

        const card = document.createElement('div');
        card.className = 'nutrient-item';
        card.innerHTML = `
            <div class="svg-circle-container">
                <svg>
                    <circle class="circle-bg" cx="25" cy="25" r="22"></circle>
                    <circle class="circle-progress" cx="25" cy="25" r="22" style="stroke-dashoffset: 138;"></circle>
                </svg>
                <div class="circle-text">${val}%</div>
            </div>
            <div class="nutrient-label">
                <span class="nutrient-title">${nut.n}</span>
            </div>
        `;
        container.appendChild(card);

        // Disparamos la animación después de añadir al DOM
        requestAnimationFrame(() => {
            setTimeout(() => {
                card.querySelector('.circle-progress').style.strokeDashoffset = strokeOffset;
            }, 50);
        });
    });
}
            document.getElementById('nextProductBtn').addEventListener('click', () => switchProductWithAnimation('next'));
            document.getElementById('prevProductBtn').addEventListener('click', () => switchProductWithAnimation('prev'));

            function closeModal() { detailModal.classList.remove('open'); }
            document.getElementById('closeModalArea').addEventListener('click', closeModal);
            document.getElementById('textCloseModal').addEventListener('click', closeModal);

            // MOTOR SMOOTH SCROLL & PARALLAX INTEGRADO
            // El parallax y el ticker se configuran UNA sola vez; Lenis se recrea
            // cada vez que se vuelve al inicio (se destruye al abrir el catálogo).
            let scrollSetupDone = false;

            function initScroll() {
                if (!scrollSetupDone) {
                    setupParallaxOnce();
                    scrollSetupDone = true;
                }
                if (lenisEngine) return;

                lenisEngine = new Lenis();
                lenisEngine.on('scroll', () => {
                    ScrollTrigger.update();
                    document.querySelectorAll('.content-card').forEach(c => {
                        if (c.getBoundingClientRect().top < window.innerHeight * 0.88) c.classList.add('appear');
                    });
                });
                // Recalcula posiciones del parallax tras volver del catálogo
                ScrollTrigger.refresh();
            }

            function setupParallaxOnce() {
                gsap.registerPlugin(ScrollTrigger);

                document.querySelectorAll('[data-parallax-layers]').forEach((el) => {
                    let tl = gsap.timeline({
                        scrollTrigger: { trigger: el, start: "0% 0%", end: "100% 0%", scrub: 0 }
                    });
                    const layers = [
                        { layer: "1", yPercent: 70 }, { layer: "2", yPercent: 55 },
                        { layer: "3", yPercent: 40 }, { layer: "4", yPercent: 10 }
                    ];
                    layers.forEach((l, idx) => {
                        tl.to(el.querySelectorAll(`[data-parallax-layer="${l.layer}"]`), { yPercent: l.yPercent, ease: "none" }, idx === 0 ? undefined : "<");
                    });
                });

                // Un solo callback en el ticker; usa el Lenis activo (si existe)
                gsap.ticker.add((time) => { if(lenisEngine) lenisEngine.raf(time * 1000); });
                gsap.ticker.lagSmoothing(0);
            }
        });
    </script>

<script>
    const MI_NUMERO = "524444164749";
    // Siempre empieza vacío al recargar la página
    let cart = []; 

    document.addEventListener("DOMContentLoaded", () => {
        // Inicializar vacío
        renderCart();

        // Botón flotante para abrir el carrito
        document.getElementById('cartFloatBtn').addEventListener('click', () => {
            document.getElementById('cart-sidebar').classList.add('open');
            syncCartBtn();
        });

        // Conectar el botón "Pedir" del Modal
        document.getElementById('whatsappOrderBtn').onclick = () => {
            const p = productsData[activeProductIndex];
            addToCart(p);
        };
        
        // Botón cerrar (X verde)
        document.getElementById('closeCartBtn').addEventListener('click', () => {
            document.getElementById('cart-sidebar').classList.remove('open');
            syncCartBtn();
        });
    });

    // Muestra el botón flotante solo si hay productos y el carrito está cerrado
    function syncCartBtn() {
        const btn = document.getElementById('cartFloatBtn');
        const isOpen = document.getElementById('cart-sidebar').classList.contains('open');
        const count = cart.reduce((acc, item) => acc + item.qty, 0);
        btn.querySelector('.cart-count').textContent = count;
        btn.classList.toggle('visible', count > 0 && !isOpen);
    }

    function addToCart(product) {
        const existing = cart.find(item => item.id === product.id);
        if (existing) {
            existing.qty += 1;
        } else {
            cart.push({...product, qty: 1});
        }
        document.getElementById('cart-sidebar').classList.add('open');
        renderCart();
    }

    function updateQty(id, change) {
        const item = cart.find(i => i.id === id);
        if (item) {
            item.qty += change;
            if (item.qty <= 0) cart = cart.filter(i => i.id !== id);
            renderCart();
        }
    }

    function renderCart() {
        const container = document.getElementById('cart-items');
        container.innerHTML = cart.map(item => `
            <div class="cart-item">
                <div class="cart-item-info">
                    <h4>${item.name}</h4>
                    <span>${item.price} x ${item.qty}</span>
                </div>
                <div>
                    <button class="qty-btn" onclick="updateQty(${item.id}, -1)">-</button>
                    <button class="qty-btn" onclick="updateQty(${item.id}, 1)">+</button>
                </div>
            </div>
        `).join('');
        
        const total = cart.reduce((acc, item) => acc + (parseFloat(item.price.replace('$','')) * item.qty), 0);
        document.getElementById('cartTotal').innerText = `$${total.toFixed(2)}`;
        syncCartBtn();
    }

    // Botón de enviar WhatsApp
    document.getElementById('whatsappFinalBtn').onclick = () => {
        if (cart.length === 0) return alert("Tu carrito está vacío.");
        let message = "Hola Potosano, quiero hacer este pedido:\n\n";
        cart.forEach(item => {
            message += `• *${item.name}* (${item.spec}) - ${item.qty}pz - ${item.price}\n`;
        });
        message += `\n*Total estimado:* ${document.getElementById('cartTotal').innerText}`;
        // encodeURIComponent evita que caracteres como & o # corten el mensaje
        window.open(`https://wa.me/${MI_NUMERO}?text=${encodeURIComponent(message)}`, '_blank');
    };
</script>
<button id="cartFloatBtn" aria-label="Ver carrito">
    <i class="fa-solid fa-cart-shopping"></i>
    <span class="cart-count">0</span>
</button>
</body>
</html>