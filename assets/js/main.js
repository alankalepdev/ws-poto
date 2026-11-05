/* ==========================================================================
   Potosano — lógica principal
   Depende de: gsap, ScrollTrigger, Lenis, Swiper (CDN) y data.js
   ========================================================================== */

let activeProductIndex = 0;
let lenisEngine = null;
let isAnimating = false;

/* ==========================================================================
   ACCESIBILIDAD: paneles (menú, carrito, modal, recetas, nosotros)
   - Un panel cerrado queda "inert": no recibe foco ni clics con teclado.
   - Al abrirse, el foco entra al panel; al cerrarse, regresa a donde estaba.
   - Esc cierra el panel que esté encima; Tab no se sale de los paneles modales.
   ========================================================================== */
const FOCUSABLE = 'a[href], button:not([disabled]), input:not([disabled]), select, textarea, [tabindex]:not([tabindex="-1"])';

// Orden: del que queda más arriba (z-index mayor) al más abajo
const panels = [
    { id: 'nosotros-view',        isOpen: el => el.classList.contains('active'),               modal: true,  focus: '#nosotrosTitle', close: () => closeNosotros() },
    { id: 'cart-sidebar',         isOpen: el => el.classList.contains('open'),                 modal: true,  focus: '#cartTitle',     close: () => closeCart() },
    { id: 'product-detail-modal', isOpen: el => el.classList.contains('open'),                 modal: true,  focus: '#modalProductName', close: () => closeModal() },
    { id: 'recipe-view',          isOpen: () => document.body.classList.contains('recipe-active'), modal: true, focus: '#recipeTitle', close: () => closeRecipes() },
    { id: 'sidebar',              isOpen: el => el.classList.contains('open'),                 modal: false, focus: '.sidebar-menu a', close: () => closeSidebar() },
];

function syncPanels() {
    panels.forEach(p => {
        const el = document.getElementById(p.id);
        if (!el) return;
        const open = p.isOpen(el);
        if (open === p.wasOpen) return;
        p.wasOpen = open;

        el.inert = !open;
        el.setAttribute('aria-hidden', String(!open));

        if (open) {
            p.returnFocus = document.activeElement;
            const target = el.querySelector(p.focus);
            if (target) target.focus({ preventScroll: true });
        } else if (p.returnFocus && (el.contains(document.activeElement) || document.activeElement === document.body)) {
            // Si el elemento original ya no es navegable (p. ej. un enlace del menú cerrado),
            // el foco va al botón de menú
            const target = p.returnFocus.closest('[inert]') ? document.getElementById('menuToggle') : p.returnFocus;
            target.focus({ preventScroll: true });
            p.returnFocus = null;
        }
    });

    // Catálogo e inicio: solo la vista visible es navegable con teclado
    const catalogOpen = document.body.classList.contains('catalog-active');
    document.getElementById('catalog-view').inert = !catalogOpen;
    document.getElementById('home-view').inert = catalogOpen;

    const menuToggle = document.getElementById('menuToggle');
    menuToggle.setAttribute('aria-expanded', String(document.getElementById('sidebar').classList.contains('open')));
}

function topOpenPanel() {
    return panels.find(p => {
        const el = document.getElementById(p.id);
        return el && p.isOpen(el);
    });
}

document.addEventListener('keydown', (e) => {
    // Mayoristas (si está habilitada) queda por encima de todo
    const mayoristas = document.getElementById('mayoristas-view');
    if (e.key === 'Escape' && mayoristas && mayoristas.style.display === 'flex' && typeof cerrarMayoristas === 'function') {
        cerrarMayoristas();
        return;
    }

    const top = topOpenPanel();
    if (!top) return;
    const el = document.getElementById(top.id);

    if (e.key === 'Escape') {
        e.preventDefault();
        top.close();
        return;
    }

    // Flechas: cambiar de producto dentro del modal
    if (top.id === 'product-detail-modal' && (e.key === 'ArrowRight' || e.key === 'ArrowLeft')) {
        e.preventDefault();
        switchProductWithAnimation(e.key === 'ArrowRight' ? 'next' : 'prev');
        return;
    }

    // Tab: mantener el foco dentro de los paneles modales
    if (e.key === 'Tab' && top.modal) {
        const items = [...el.querySelectorAll(FOCUSABLE)].filter(n => n.offsetParent !== null);
        if (!items.length) return;
        const first = items[0];
        const last = items[items.length - 1];
        if (!el.contains(document.activeElement)) {
            e.preventDefault();
            first.focus();
        } else if (e.shiftKey && (document.activeElement === first || !items.includes(document.activeElement))) {
            e.preventDefault();
            last.focus();
        } else if (!e.shiftKey && document.activeElement === last) {
            e.preventDefault();
            first.focus();
        }
    }
});

// Cualquier cambio de clase en los paneles o en <body> sincroniza el estado
const panelObserver = new MutationObserver(syncPanels);

/* ==========================================================================
   MENÚ LATERAL
   ========================================================================== */
function closeSidebar() {
    document.getElementById('sidebar').classList.remove('open');
}

/* ==========================================================================
   NOSOTROS
   ========================================================================== */
function openNosotros() {
    closeSidebar();
    document.getElementById('nosotros-view').classList.add('active');
}

function closeNosotros() {
    document.getElementById('nosotros-view').classList.remove('active');
}

/* ==========================================================================
   PREGUNTAS FRECUENTES
   ========================================================================== */
document.querySelectorAll('.faq-question').forEach((button, i) => {
    const answer = button.nextElementSibling;
    answer.id = answer.id || `faq-answer-${i}`;
    button.setAttribute('aria-controls', answer.id);
    button.setAttribute('aria-expanded', 'false');

    button.addEventListener('click', () => {
        const wasOpen = answer.style.display === 'block';

        // Cierra todas las respuestas y abre la seleccionada solo si estaba cerrada
        document.querySelectorAll('.faq-question').forEach(b => {
            b.nextElementSibling.style.display = 'none';
            b.setAttribute('aria-expanded', 'false');
        });
        answer.style.display = wasOpen ? 'none' : 'block';
        button.setAttribute('aria-expanded', String(!wasOpen));
    });
});

/* ==========================================================================
   CARRUSEL DE NOTICIAS
   ========================================================================== */
const swiper = new Swiper(".mySwiper", {
    spaceBetween: 30,
    centeredSlides: true,
    autoplay: {
        delay: 3500, // cambia cada 3.5 segundos
        disableOnInteraction: false,
    },
    pagination: {
        el: ".swiper-pagination",
        clickable: true,
    },
    loop: true,
});

/* ==========================================================================
   BRILLO DEL BOTÓN DE MENÚ AL TERMINAR LA BIENVENIDA
   ========================================================================== */
window.addEventListener('load', () => {
    const menuBtn = document.querySelector('.menu-btn');
    if (!menuBtn) return;

    setTimeout(() => {
        menuBtn.classList.add('menu-pulse');
        setTimeout(() => menuBtn.classList.remove('menu-pulse'), 3000); // 3 segundos de brillo
    }, 2500); // esperar a que termine la bienvenida (1.3s + 1.2s de salida)
});

/* ==========================================================================
   RECETAS
   ========================================================================== */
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
        badge.innerHTML = `<i class="fa-solid ${a.icon}" aria-hidden="true"></i>`;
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
        gsap.to(box, { y: 0, opacity: 1, duration: 0.5 });
    }});
}

function openRecipes() {
    closeSidebar();
    // Al abrir por primera vez se muestra una receta directamente
    if (!recipeShown) { renderRecipe(); recipeShown = true; }
    document.body.classList.add('recipe-active');
}

function closeRecipes() {
    document.body.classList.remove('recipe-active');
}

document.getElementById('nextRecipeBtn').addEventListener('click', () => {
    rIdx = (rIdx + 1) % recipes.length;
    updateRecipe();
});
document.getElementById('menu-recipe-btn').addEventListener('click', (e) => { e.preventDefault(); openRecipes(); });
document.getElementById('closeRecipeBtn').addEventListener('click', closeRecipes);

/* ==========================================================================
   MODAL DE DETALLE DE PRODUCTO
   ========================================================================== */
function openDetailedProduct(id) {
    activeProductIndex = id;
    updateModalContentInstant();
    document.getElementById('product-detail-modal').classList.add('open');
}

function closeModal() {
    document.getElementById('product-detail-modal').classList.remove('open');
}

function updateModalContentInstant() {
    const p = productsData[activeProductIndex];

    document.getElementById('modalProductImgContainer').innerHTML = `
        <img src="${woodBoardSrc}" class="modal-board" alt="">
        <img src="${p.img}" class="modal-food" alt="${p.name}">
    `;

    document.getElementById('modalProductName').textContent = p.name;
    document.getElementById('modalProductMeta').textContent = `${p.spec} — ${p.price}`;
    document.getElementById('modalProductDesc').textContent = p.desc;
    renderNutritionCircles(p.nutrients);
}

// Cambio de producto con barrido (350 ms, sincronizado con styles.css)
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
        const total = productsData.length;
        activeProductIndex = (direction === 'next')
            ? (activeProductIndex + 1) % total
            : (activeProductIndex - 1 + total) % total;

        updateModalContentInstant();

        // Se coloca en el extremo opuesto mientras es invisible…
        photo.className = "photo " + inClass;
        textContainer.className = "description-slider-content " + inClass;
        photo.offsetHeight; // reflow forzado

        // …y regresa al centro con transición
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
        const val = parseInt(nut.v, 10);                 // "88%" -> 88
        const strokeOffset = 138 - (val / 100 * 138);    // 138 = circunferencia del círculo

        const card = document.createElement('div');
        card.className = 'nutrient-item';
        card.innerHTML = `
            <div class="svg-circle-container" aria-hidden="true">
                <svg>
                    <circle class="circle-bg" cx="25" cy="25" r="22"></circle>
                    <circle class="circle-progress" cx="25" cy="25" r="22" style="stroke-dashoffset: 138;"></circle>
                </svg>
                <div class="circle-text">${val}%</div>
            </div>
            <div class="nutrient-label">
                <span class="nutrient-title">${nut.n}</span>
                <span class="visually-hidden">${val}%</span>
            </div>
        `;
        container.appendChild(card);

        // Disparar la animación de llenado después de añadir al DOM
        requestAnimationFrame(() => {
            setTimeout(() => {
                card.querySelector('.circle-progress').style.strokeDashoffset = strokeOffset;
            }, 50);
        });
    });
}

document.getElementById('nextProductBtn').addEventListener('click', () => switchProductWithAnimation('next'));
document.getElementById('prevProductBtn').addEventListener('click', () => switchProductWithAnimation('prev'));
document.getElementById('closeModalArea').addEventListener('click', closeModal);
document.getElementById('textCloseModal').addEventListener('click', closeModal);

/* ==========================================================================
   SCROLL SUAVE (Lenis) Y PARALLAX
   El parallax y el ticker se configuran UNA sola vez; Lenis se recrea
   cada vez que se vuelve al inicio (se destruye al abrir el catálogo).
   ========================================================================== */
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
        const tl = gsap.timeline({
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
    gsap.ticker.add((time) => { if (lenisEngine) lenisEngine.raf(time * 1000); });
    gsap.ticker.lagSmoothing(0);
}

/* ==========================================================================
   ARRANQUE
   ========================================================================== */
document.addEventListener("DOMContentLoaded", () => {
    const body = document.body;
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.getElementById('sidebar');
    const productsContainer = document.getElementById('productsContainer');

    // --- Pantalla de bienvenida ---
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

    // --- Catálogo: una tarjeta por producto ---
    productsData.forEach(p => {
        const card = document.createElement('div');
        card.className = 'product-item';
        card.setAttribute('role', 'button');
        card.tabIndex = 0;
        card.setAttribute('aria-label', `${p.name}, ${p.spec}, ${p.price}. Ver detalle`);
        card.innerHTML = `
            <div class="product-frame" aria-hidden="true">
                <i class="${p.icon} category-background-icon"></i>
                <div class="wood-cutting-board-wrapper">
                    <img src="${woodBoardSrc}" alt="" class="board-bg" loading="lazy" decoding="async">
                    <img src="${p.img}" alt="" class="food-png" loading="lazy" decoding="async">
                </div>
            </div>
            <div class="product-info" aria-hidden="true">
                <h3>${p.name}</h3>
                <div class="product-meta"><span>${p.spec}</span><span class="product-price">${p.price}</span></div>
            </div>
        `;
        card.addEventListener('click', () => openDetailedProduct(p.id));
        card.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                openDetailedProduct(p.id);
            }
        });
        productsContainer.appendChild(card);
    });

    // --- Navegación entre vistas ---
    const menuCatalogBtn = document.getElementById('menu-catalog-btn');
    const menuHomeBtn = document.getElementById('menu-home-btn');

    function goToCatalog() {
        closeSidebar();
        menuHomeBtn.classList.remove('active');
        menuCatalogBtn.classList.add('active');
        if (lenisEngine) { lenisEngine.destroy(); lenisEngine = null; }
        // El catálogo vive en la parte superior de la página: regresamos arriba
        // para que se vea aunque el usuario haya bajado (p. ej. hasta las FAQ)
        window.scrollTo(0, 0);
        body.classList.add('catalog-active');
        document.getElementById('catalog-view').scrollTo(0, 0);
        document.querySelector('.catalog-header h2').focus({ preventScroll: true });
    }

    function goToHome() {
        body.classList.remove('catalog-active');
        menuCatalogBtn.classList.remove('active');
        menuHomeBtn.classList.add('active');
        if (!lenisEngine) initScroll();
    }

    menuToggle.addEventListener('click', () => sidebar.classList.add('open'));
    document.getElementById('menuClose').addEventListener('click', closeSidebar);
    menuCatalogBtn.addEventListener('click', (e) => { e.preventDefault(); goToCatalog(); });
    menuHomeBtn.addEventListener('click', (e) => { e.preventDefault(); goToHome(); closeSidebar(); });
    document.getElementById('backHomeBtn').addEventListener('click', goToHome);
    document.getElementById('menu-nosotros-btn').addEventListener('click', (e) => { e.preventDefault(); openNosotros(); });
    document.getElementById('nosotrosCloseBtn').addEventListener('click', closeNosotros);

    // --- Accesibilidad: estado inicial y observación de cambios ---
    panels.forEach(p => {
        const el = document.getElementById(p.id);
        if (el) panelObserver.observe(el, { attributes: true, attributeFilter: ['class'] });
    });
    panelObserver.observe(body, { attributes: true, attributeFilter: ['class'] });
    syncPanels();
});
