<?php
// Solo se puede incluir desde index.php; acceso directo => 404
if (!defined('POTOSANO')) { http_response_code(404); exit; }
?>
/* ==========================================================================
   Potosano — sección Mayoristas
   Solo se carga si MAYORISTAS_HABILITADO = true en index.php.
   NOTA: la contraseña está en el navegador y cualquiera puede verla en el
   código fuente. Antes de reactivar la sección conviene validar en PHP.
   ========================================================================== */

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
