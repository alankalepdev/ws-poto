<?php
// Sección Mayoristas: deshabilitada temporalmente. Cambiar a true para reactivarla.
const MAYORISTAS_HABILITADO = false;

// Permite incluir archivos de partials/ (que bloquean el acceso directo)
define('POTOSANO', true);

// Ruta de un archivo de assets con versión según su fecha de modificación,
// para que el navegador descargue la versión nueva tras cada cambio
function asset(string $path): string {
    $file = __DIR__ . '/' . $path;
    return htmlspecialchars($path . (is_file($file) ? '?v=' . filemtime($file) : ''), ENT_QUOTES);
}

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


    <link rel="stylesheet" href="<?= asset('assets/css/styles.css') ?>">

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


    <button class="menu-btn" id="menuToggle" aria-label="Abrir menú" aria-controls="sidebar" aria-expanded="false">&#9776;</button>
    <nav class="sidebar" id="sidebar" aria-label="Menú principal">
        <button class="close-btn" id="menuClose" aria-label="Cerrar menú">&times;</button>
        <ul class="sidebar-menu">
            <li><a href="#" id="menu-home-btn" class="active">Inicio</a></li>
            <li><a href="#" id="menu-catalog-btn">Catálogo</a></li>
<?php if (MAYORISTAS_HABILITADO): ?>
            <li><a href="javascript:void(0)" id="menu-mayoristas-btn" onclick="openMayoristas()">Mayoristas</a></li>
<?php endif; ?>
            <li><a href="#" id="menu-recipe-btn">Recetas</a></li>
            <li><a href="#" id="menu-nosotros-btn">Nosotros</a></li>
        </ul>
    </nav>

    <div id="main-wrapper">
        
        <div id="home-view">
            <div class="parallax" id="mainParallaxStructure">
                <section class="parallax__header">
                    <div class="parallax__visuals">
                        <div class="parallax__black-line-overflow"></div>
                        <div data-parallax-layers class="parallax__layers">
                            <img src="<?= asset('assets/images/optimized/hero-fondo.webp') ?>" srcset="<?= asset('assets/images/optimized/hero-fondo-1000.webp') ?> 1000w, <?= asset('assets/images/optimized/hero-fondo.webp') ?> 1920w" sizes="(max-width: 768px) 200vw, 100vw" width="1920" height="1080" loading="eager" fetchpriority="high" data-parallax-layer="1" class="parallax__layer-img" alt="" aria-hidden="true">
                            <div data-parallax-layer="3" class="parallax__layer-title">
                                <h1 class="parallax__title"><img class="parallax__logo" src="<?= asset('assets/images/optimized/logo-potosano.webp') ?>" width="900" height="390" alt="Potosano — Tu elección saludable" fetchpriority="high"></h1>
                            </div>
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
            <i class="fas fa-flag" aria-hidden="true"></i>
            <h2>100% Mexicano</h2>
            <p>Orgullosamente cultivado y procesado en tierras mexicanas, apoyando el talento y la calidad de nuestro país.</p>
        </div>
        <div class="content-card pilar-card">
            <i class="fas fa-check-circle" aria-hidden="true"></i>
            <h2>Calidad Superior</h2>
            <p>Proteínas de alto nivel seleccionadas para garantizar un sabor y valor nutricional excepcional.</p>
        </div>
        <div class="content-card pilar-card">
            <i class="fas fa-leaf" aria-hidden="true"></i>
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

<?php $ubiId = 'ubicacionesTitle'; include __DIR__ . '/partials/ubicaciones.php'; ?>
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
                <h2 tabindex="-1">Línea de Productos</h2>
                <button class="back-to-home" id="backHomeBtn"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Volver al Inicio</button>
            </div>
            
            <div class="products-grid" id="productsContainer">
                </div>

            <?php $ubiId = 'ubicacionesCatalogTitle'; include __DIR__ . '/partials/ubicaciones.php'; ?>
        </div>

    </div>

    <div id="product-detail-modal" role="dialog" aria-modal="true" aria-labelledby="modalProductName">
        <div class="modal-blur-bg" id="closeModalArea"></div>
        
        <div class="blog-card" data-lenis-prevent>
            <div class="meta">
                <div class="photo" id="modalProductImgContainer">
                    </div>
            </div>
            <div class="description">
                <div class="description-slider-content" id="sliderTextContent">
                    <h1 id="modalProductName" tabindex="-1">Corte Premium</h1>
                    <h2 id="modalProductMeta">500g — $0.00</h2>
                    <p id="modalProductDesc">Cargando información...</p>
                    
                    <div class="nutrition-grid" id="nutritionGridContainer">
                        </div>
                </div>
                
<div class="slider-controls">
    <button class="nav-arrow" id="prevProductBtn" aria-label="Producto anterior"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></button>
    <button class="nav-arrow" id="nextProductBtn" aria-label="Producto siguiente"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></button>
    
    <button class="whatsapp-btn" id="whatsappOrderBtn">
        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> Pedir
    </button>
    
    <button class="close-modal-btn" id="textCloseModal">Cerrar vista</button>
</div>
            </div>
        </div>
    </div>
<div id="cart-sidebar" class="cart-sidebar" role="dialog" aria-modal="true" aria-labelledby="cartTitle" data-lenis-prevent>
    <div class="cart-header">
        <h3 id="cartTitle" tabindex="-1">Tu Pedido</h3>
        <button id="closeCartBtn" aria-label="Cerrar carrito">
            <i class="fa-solid fa-times" aria-hidden="true"></i>
        </button>
    </div>
    <div id="cart-items" class="cart-items"></div>
    <div class="cart-footer">
        <div class="cart-total">Total: <span id="cartTotal" aria-live="polite">$0</span></div>
        <button id="whatsappFinalBtn" class="whatsapp-btn-full">Pedir por WhatsApp</button>
    </div>
</div>


<div id="recipe-view" role="dialog" aria-modal="true" aria-labelledby="recipeTitle" data-lenis-prevent>
    <div class="recipe-content" id="recipeBox">
        <h1 id="recipeTitle" tabindex="-1"></h1>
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

<div id="nosotros-view" class="view-container" role="dialog" aria-modal="true" aria-labelledby="nosotrosTitle" data-lenis-prevent>
    <button class="close-btn" id="nosotrosCloseBtn" aria-label="Cerrar Nosotros">&times;</button>
    
    <div class="nosotros-content">
        <h1 class="glow-text" id="nosotrosTitle" tabindex="-1">POTOSANO</h1>
        <p class="subtitle">Calidad que honra nuestra tierra desde 2023</p>

        <div class="story-grid">
            <div class="story-card">
                <i class="fas fa-seedling" aria-hidden="true"></i>
                <h3>Nuestros Inicios</h3>
                <p>En 2023, Potosano nació con una misión clara: devolverle a las familias potosinas la calidad real del campo a su mesa.</p>
            </div>
            <div class="story-card">
                <i class="fas fa-heart" aria-hidden="true"></i>
                <h3>Nuestro Compromiso</h3>
                <p>Más que un negocio, somos una tradición que cuida tu salud, seleccionando solo productos sin conservadores.</p>
            </div>
            <div class="story-card">
                <i class="fas fa-users" aria-hidden="true"></i>
                <h3>Nuestra Comunidad</h3>
                <p>Crecemos junto a ti, fortaleciendo la economía local y asegurando frescura en cada entrega que realizamos.</p>
            </div>

            <div class="story-card">
                <i class="fas fa-chart-line" aria-hidden="true"></i>
                <h3>Crecimiento Constante</h3>
                <p>Gracias a tu preferencia, nuestra familia Potosano crece cada día, expandiendo nuestra capacidad para servirte mejor.</p>
            </div>
            <div class="story-card">
                <i class="fas fa-box-open" aria-hidden="true"></i>
                <h3>Más Variedad</h3>
                <p>Estamos incorporando nuevos cortes y productos seleccionados a nuestro catálogo basándonos siempre en tus peticiones.</p>
            </div>
            <div class="story-card">
                <i class="fas fa-award" aria-hidden="true"></i>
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




<button id="cartFloatBtn" aria-label="Ver carrito">
    <i class="fa-solid fa-cart-shopping" aria-hidden="true"></i>
    <span class="cart-count">0</span>
</button>

    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
    <script src="https://unpkg.com/lenis@1.1.14/dist/lenis.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script src="<?= asset('assets/js/data.js') ?>"></script>
    <script src="<?= asset('assets/js/main.js') ?>"></script>
    <script src="<?= asset('assets/js/cart.js') ?>"></script>
<?php if (MAYORISTAS_HABILITADO): ?>
    <script><?php include __DIR__ . '/partials/mayoristas.js.php'; ?></script>
<?php endif; ?>
</body>
</html>