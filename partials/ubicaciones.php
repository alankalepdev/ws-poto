<?php if (!defined('POTOSANO')) { http_response_code(404); exit; } ?>
<?php /* Puntos de venta + invitación a tiendas. Se muestra en el inicio y debajo del catálogo. */ ?>
<section class="ubicaciones-section" aria-labelledby="<?= $ubiId ?>">
    <h2 class="section-title" id="<?= $ubiId ?>">¿Dónde encontrarnos?</h2>
    <p class="ubicaciones-intro">Además de entrega a domicilio, encuentra Potosano en estos puntos de venta:</p>
    <ul class="ubicaciones-grid">
        <li class="ubicacion-card">
            <i class="fas fa-store" aria-hidden="true"></i>
            <h3>UniTienda</h3>
            <p>Zona Universitaria</p>
            <a href="https://maps.app.goo.gl/d2Snr7hzt9ur4MKE8" target="_blank" rel="noopener">Ver en mapa <span class="visually-hidden">(UniTienda, se abre en otra pestaña)</span></a>
        </li>
        <li class="ubicacion-card">
            <i class="fas fa-store" aria-hidden="true"></i>
            <h3>Súper El Águila</h3>
            <p>Colonia Tequis</p>
            <a href="https://maps.app.goo.gl/jNSaQo6yA6BNZLgm7" target="_blank" rel="noopener">Ver en mapa <span class="visually-hidden">(Súper El Águila, se abre en otra pestaña)</span></a>
        </li>
        <li class="ubicacion-card">
            <i class="fas fa-store" aria-hidden="true"></i>
            <h3>Súper Frutería Oscarin</h3>
            <p>Av. Nicolás Zapata</p>
            <a href="https://maps.app.goo.gl/6zrgSUFzhBovu68t8" target="_blank" rel="noopener">Ver en mapa <span class="visually-hidden">(Súper Frutería Oscarin, se abre en otra pestaña)</span></a>
        </li>
        <li class="ubicacion-card">
            <i class="fas fa-store" aria-hidden="true"></i>
            <h3>Distrito Cero</h3>
            <p>Calle 18 de Marzo #145, Col. Burócrata</p>
            <a href="https://www.google.com/maps/search/?api=1&amp;query=<?= rawurlencode('Distrito Cero, 18 de Marzo 145, Burócrata, San Luis Potosí') ?>" target="_blank" rel="noopener">Ver en mapa <span class="visually-hidden">(Distrito Cero, se abre en otra pestaña)</span></a>
        </li>
    </ul>
    <div class="ubicaciones-cta">
        <p>¿Tienes un súper y quieres vender nuestros productos?</p>
        <a class="ubicaciones-cta-btn" href="https://wa.me/524444164749?text=<?= rawurlencode('Hola Potosano, tengo un súper y me interesa vender sus productos.') ?>" target="_blank" rel="noopener">
            <i class="fab fa-whatsapp" aria-hidden="true"></i> Contáctanos
        </a>
    </div>
</section>
