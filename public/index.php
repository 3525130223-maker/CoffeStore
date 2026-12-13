 <?php
    session_start();
    require_once __DIR__ . '/../models/Auth.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="styles.css">
  <link rel="stylesheet" href="/CoffeStore/public/views/usuario/styles.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>

  .modal {
    display: none;
    position: fixed;
    z-index: 9999;
    inset: 0;
    background: rgba(0, 0, 0, 0.55);
    justify-content: center;
    align-items: center;
    padding: 20px;
}

.modal-contenido {
    background: #fff;
    width: 100%;
    max-width: 420px;
    padding: 30px;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 10px 35px rgba(0,0,0,.25);
    animation: aparecer .25s ease;
}

.modal-icono {
    font-size: 45px;
    color: #e5a000;
    margin-bottom: 10px;
}

.modal-contenido h2 {
    margin-bottom: 15px;
    color: #333;
}

.modal-contenido p {
    color: #666;
    margin-bottom: 25px;
}

.modal-botones {
    display: flex;
    justify-content: center;
    gap: 12px;
}

.modal-botones button,
.modal-botones a {
    border: none;
    padding: 11px 22px;
    border-radius: 6px;
    cursor: pointer;
    text-decoration: none;
    font-size: 14px;
}

.btn-modal-cancelar {
    background: #e5e5e5;
    color: #333;
}

.btn-modal-eliminar {
    background: #dc3545;
    color: white;
}

.btn-modal-eliminar:hover {
    background: #b02a37;
}

@keyframes aparecer {
    from {
        opacity: 0;
        transform: scale(.9);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}


</style>
</head>

<body>
  <!--Nav-Bar Section And Responsive-->
  <nav class="nav-bar">
    <div class="navbar-container">
      <h1 style="color: white; font-weight: bold;">☕ Coffee</h1>
      <ul>
        <li><?= Auth::verificarRol(['admin']) ? "  <a href='?opc=usuario'> Usuario </a> " : ""; ?></li>
        <li><?= Auth::verificarRol(['admin']) ? "  <a href='?opc=rol'> Rol </a> " : ""; ?></li>
        <li><?= Auth::verificarRol(['admin']) ? "  <a href='?opc=usuarioRol'> Permisos </a> " : ""; ?></li>
        <li><?= Auth::verificarRol(['operador']) ? "  <a href='?opc=cliente'> Clientes </a> " : ""; ?></li>
        <li><?= Auth::verificarRol(['operador']) ? "  <a href='?opc=reserva'>  </a> " : ""; ?></li>
       <li><?= Auth::verificarRol(['admin','operador']) ? "  <a href='index.php'> Home </a> " : ""; ?></li>
       <li><?= Auth::verificarRol(['operador']) ? "  <a href='?opc=pedido'> Pedidos </a> " : ""; ?></li>
       <li><?= Auth::verificarRol(['admin','operador']) ? " <a href='?opc=producto'> Productos </a> " : ""; ?></li>
       <li><?= Auth::verificarRol(['operador']) ? "  <a href='?opc=pago'> Pagos </a> " : ""; ?></li>
       <li><?= Auth::verificarRol(['operador']) ? "  <a href='?opc=domicilio'> Domicilios </a> " : ""; ?></li>
        <li>
<?php if( isset($_SESSION['usuario'])): ?>
                    
                    
                    <a href='?opc=auth/logout'> Cerrar Sesión</a>
            <?php else: ?> 
                    <a href='?opc=auth/login'> Login</a>
            <?php endif; ?>    

        </li>

      </ul>
      <div class="hamburguesa" id="hamburguesa">
        <span></span>
        <span></span>
        <span></span>
      </div>
    </div>
    <div class="nav-bar-responsive" id="nav-bar-responsive">
      <ul>
        <li><a href="#home">Home</a></li>
        <li><a href="#about-us">About</a></li>
        <li><a href="#menu">Menu</a></li>
        <li><a href="#testimonials">Testimonials</a></li>
        <li><a href="#galery">Galery</a></li>
        <li><a href="#contact-us">Contact</a></li>
      </ul>
    </div>
  </nav>
<?php if (isset($_GET['opc'])): ?>

    <?php require_once __DIR__ . '/../views/web/routes.php'; ?>

<?php else: ?>
  <!--Hero-Section-->
  <section class="hero" id="home">
    <div class="hero-content">
      <div class="hero-info">
        <h1>Best Coffee</h1>
        <h3>Make your day great with our special coffee!</h3>
        <p>wellcome to our coofee paradise, Where every bean tells a story and every cup sparks joy</p>
        <div class="hero-btn">
          <a href="#">Order Now</a>
          <a href="#" style="background: #3b141c;">Contact Us</a>
        </div>
      </div>
      <div class="hero-img" id="home">
        <img src="images/coffee-hero-section.png">
      </div>

    </div>
  </section>
  <!--About-Us-Section-->
  <section id="about-us" class="about-us">
    <div class="about-us-content">
      <div class="about-us-img">
        <img src="images/about-image.jpg">
      </div>
      <div class="about-us-info">
        <h3>About US</h3>
        <span></span>
        <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Libero eveniet est soluta repudiandae, officia nam
          alias? Cumque, porro voluptas consequatur vitae doloremque alias cupiditate quidem assumenda eaque sequi.
          Natus, alias! Lorem ipsum dolor, sit amet consectetur adipisicing elit. </p>
        <div class="social-links">
          <a href="#"><i class="fab fa-facebook"></i></a>
          <a href="#"><i class="fab fa-instagram"></i></a>
          <a href="#"><i class="fab fa-twitter"></i></a>
        </div>
      </div>
    </div>
  </section>
  <!--Menu-Section-->
  <section class="menu" id="menu">
    <h1 style="color: white; font-weight: 700;">Our Menu</h1>
    <div class="menu-content">
      <div class="itemMenu">
        <div class="menuImg">
          <img src="images/hot-beverages.png">
        </div>
        <div class="menuInfo">
          <h3>Hot Beverages</h3>
          <p>Wide range of streaming hot coffee to make you fresh and light</p>
        </div>
      </div>
      <div class="itemMenu">
        <div class="menuImg">
          <img src="images/cold-beverages.png">
        </div>
        <div class="menuInfo">
          <h3>Cold Beverages</h3>
          <p>Cremy and frothy cold coffee to make your cool</p>
        </div>
      </div>
      <div class="itemMenu">
        <div class="menuImg">
          <img src="images/refreshment.png">
        </div>
        <div class="menuInfo">
          <h3>Refreshment</h3>
          <p>fruit and icy refreshment drink to make feel refresh</p>
        </div>
      </div>
      <div class="itemMenu">
        <div class="menuImg">
          <img src="images/special-combo.png">
        </div>
        <div class="menuInfo">
          <h3>Special Combos</h3>
          <p>Wide range of streaming hot coffee to make you fresh and light</p>
        </div>
      </div>
      <div class="itemMenu">
        <div class="menuImg">
          <img src="images/desserts.png">
        </div>
        <div class="menuInfo">
          <h3>Desserts</h3>
          <p>Wide range of streaming hot coffee to make you fresh and light</p>
        </div>
      </div>
      <div class="itemMenu">
        <div class="menuImg">
          <img src="images/burger-frenchfries.png">
        </div>
        <div class="menuInfo">
          <h3>Desserts</h3>
          <p>Wide range of streaming hot coffee to make you fresh and light</p>
        </div>
      </div>
    </div>

  </section>
  <!--Testimonials-Section-->
  <section class="testimonials" id="testimonials">
    <h1>Testimonials</h1>
    <div class="testimonial-content">
      <div class="testimonial-item">
        <div class="testimonial-img">
          <img src="images/user-1.jpg">
        </div>
        <div class="testimonial-info">
          <h3>Sarah jonshan</h3>
          <p>"Loved the french roast perfectly balanced and rich will order against"</p>
        </div>
      </div>
      <div class="testimonial-item">
        <div class="testimonial-img">
          <img src="images/user-2.jpg">
        </div>
        <div class="testimonial-info">
          <h3>james Willason</h3>
          <p>"Loved the french roast perfectly balanced and rich will order against"</p>
        </div>
      </div>
      <div class="testimonial-item">
        <div class="testimonial-img">
          <img src="images/user-3.jpg">
        </div>
        <div class="testimonial-info">
          <h3>de Cock</h3>
          <p>"Loved the french roast perfectly balanced and rich will order against"</p>
        </div>
      </div>
      <div class="testimonial-item">
        <div class="testimonial-img">
          <img src="images/user-4.jpg">
        </div>
        <div class="testimonial-info">
          <h3>Emily Harris</h3>
          <p>"Loved the french roast perfectly balanced and rich will order against"</p>
        </div>
      </div>
      <div class="testimonial-item">
        <div class="testimonial-img">
          <img src="images/user-5.jpg">
        </div>
        <div class="testimonial-info">
          <h3>Anthony Thompso</h3>
          <p>"Loved the french roast perfectly balanced and rich will order against"</p>
        </div>
      </div>
    </div>
  </section>
  <!--Galery-Section-->
  <section class="galery" id="galery">
    <h2>Galery</h2>
    <div class="galery-content">
      <div class="galery-item">
        <img src="images/gallery-1.jpg">
      </div>
      <div class="galery-item">
        <img src="images/gallery-2.jpg">
      </div>
      <div class="galery-item">
        <img src="images/gallery-3.jpg">
      </div>
      <div class="galery-item">
        <img src="images/gallery-4.jpg">
      </div>
      <div class="galery-item">
        <img src="images/gallery-5.jpg">
      </div>
      <div class="galery-item">
        <img src="images/gallery-6.jpg">
      </div>
    </div>
  </section>
  <!--Contact-Section-->
  <section class="contact-us" id="contact-us">
    <h2>CONTACT US</h2>
    <div class="contact-us-content">
      <div class="contactos">
        <ul style="list-style: none;" class="contact-info">
          <li><i class="fa-solid fa-location-dot"></i>123 Campsite Avenue, Wilderness, CA 98765</li>
          <li><i class="fa-solid fa-envelope"></i>info@example.com</li>
          <li><i class="fa-solid fa-phone"></i>+1 (123) 456-7890</li>
          <li><i class="fa-regular fa-clock"></i>Monday-Friday 9:00AM - 6:00PM</li>
          <li><i class="fa-regular fa-clock"></i>Sunday: Closed</li>
          <li><i class="fa-solid fa-globe"></i>www.codingnepalweb.com</li>
        </ul>
      </div>
      <form class="form">
        <input type="text" placeholder="Your Name">
        <input type="email" placeholder="Your Email">
        <textarea style="resize: none; width: 100%; height: 200px; padding: 20px; margin-bottom: 15px;"
          placeholder="Your Message"></textarea>
        <button type="submit">Submit</button>
      </form>
    </div>

  </section>
  <!--Footer-Section-->
  <footer>
    <div class="footer-content">
      <h3 style="color: white; font-weight: bold;">0 2025 Coffee Shop</h3>
      <div class="social-links">
        <a href="#"><i class="fab fa-facebook"></i>Daniel Perez Rios 3525130223@uth.edu.mx</a>
        <a href="#"><i class="fab fa-instagram"></i>David Romero Tochihuitl 3525130981@uth.edu.mx</a>
        <a href="#"><i class="fab fa-twitter"></i>Cristobal Sernas Silva 3525130056@uth.edu.mx</a>
          <a href="#"><i class="fa-solid fa-envelope"></i>Cristobal Sernas Silva 3525130056@uth.edu.mx</a>
          <a href="#"><i class="fa-brands fa-hubspot"></i>Ana Valeria Marquez Lucero 3525130788@uth.edu.mx</a>
          <a href="#"><i class="fa-brands fa-mailchimp"></i>Penelope Monserrat Cruz Juarez 3525131021@uth.edu.mx</a>
      </div>
      <h3 style="color: white; font-weight: bold;">Privicy Policy * Refound Policy</h3>
    </div>
  </footer>
  <?php endif; ?>
  <div id="modalConfirmacion" class="modal">
    <div class="modal-contenido">

        <h2>Confirmar eliminación</h2>

        <p>
            ¿Está seguro de que desea eliminar
            <strong id="nombreRegistro"></strong>?
        </p>

        <div class="modal-botones">
            <button type="button"
                    class="btn-modal-cancelar"
                    onclick="cerrarModal()">
                Cancelar
            </button>

            <a href="#" id="btnEliminar" class="btn-modal-eliminar">
                Eliminar
            </a>
        </div>

    </div>
</div>
 <script>    
const modal = document.getElementById('modalConfirmacion');

function abrirModal(url, nombre) {
    document.getElementById('nombreRegistro').textContent = nombre;
    document.getElementById('btnEliminar').href = url;
    modal.style.display = 'flex';
}

function cerrarModal() {
    modal.style.display = 'none';
}

// Cerrar al hacer clic fuera del modal
modal.addEventListener('click', function(event) {
    if (event.target === modal) {
        cerrarModal();
    }
});

// Cerrar con tecla Escape
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        cerrarModal();
    }
});
</script>
</body>

</html>
