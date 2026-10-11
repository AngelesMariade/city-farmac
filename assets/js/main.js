document.addEventListener("DOMContentLoaded", () => {
  initAlerts();
  initSortProducts();
  initPasswordConfirmValidation();
  initMobileNav();
  initCarousel(); // <-- Agregamos la llamada aquí
});

/**
 * Lógica del Carrusel / Slider de la Home
 */
function initCarousel() {
  const container = document.querySelector(".carousel-container");
  if (!container) return;

  const slidesContainer = container.querySelector(".carousel-slides");
  const slides = container.querySelectorAll(".carousel-slide");
  const prevBtn = container.querySelector(".carousel-btn.prev");
  const nextBtn = container.querySelector(".carousel-btn.next");
  const dots = container.querySelectorAll(".carousel-dot");

  let currentIndex = 0;
  const totalSlides = slides.length;
  let autoPlayInterval;

  function goToSlide(index) {
    if (index < 0) index = totalSlides - 1;
    if (index >= totalSlides) index = 0;

    currentIndex = index;
    slidesContainer.style.transform = `translateX(-${currentIndex * 100}%)`;

    // Actualizar dots
    dots.forEach((dot, i) => {
      dot.classList.toggle("active", i === currentIndex);
    });
  }

  function startAutoPlay() {
    stopAutoPlay();
    autoPlayInterval = setInterval(() => {
      goToSlide(currentIndex + 1);
    }, 4000); // Cambia cada 4 segundos
  }

  function stopAutoPlay() {
    if (autoPlayInterval) clearInterval(autoPlayInterval);
  }

  // Eventos de botones
  nextBtn.addEventListener("click", () => {
    goToSlide(currentIndex + 1);
    startAutoPlay();
  });

  prevBtn.addEventListener("click", () => {
    goToSlide(currentIndex - 1);
    startAutoPlay();
  });

  // Eventos de indicadores (dots)
  dots.forEach((dot) => {
    dot.addEventListener("click", (e) => {
      const index = parseInt(e.target.getAttribute("data-index"));
      goToSlide(index);
      startAutoPlay();
    });
  });

  // Pausar si el usuario pasa el mouse por encima
  container.addEventListener("mouseenter", stopAutoPlay);
  container.addEventListener("mouseleave", startAutoPlay);

  // Iniciar autoplay
  startAutoPlay();
}

/**
 
 * City Farmac - Scripts principales de interacción
 */

document.addEventListener("DOMContentLoaded", () => {
  initAlerts();
  initSortProducts();
  initPasswordConfirmValidation();
  initMobileNav();
});

/**
 * 1. Cierre de componentes de Alerta (Éxito / Error)
 */
function initAlerts() {
  const alertCloses = document.querySelectorAll(".alert-close");
  alertCloses.forEach((button) => {
    button.addEventListener("click", () => {
      const alertBox = button.closest(".alert-box");
      if (alertBox) {
        alertBox.style.opacity = "0";
        alertBox.style.transition = "opacity 0.3s ease";
        setTimeout(() => alertBox.remove(), 300);
      }
    });
  });
}

/**
 * 2. Simulación de Ordenamiento en el Catálogo de Productos
 */
function initSortProducts() {
  const sortSelect = document.getElementById("orden-select");
  if (!sortSelect) return;

  sortSelect.addEventListener("change", (e) => {
    const selectedValue = e.target.value;
    const productsGrid = document.querySelector(
      ".catalog-content .products-grid",
    );
    if (!productsGrid) return;

    // Obtenemos las tarjetas de productos
    const productCards = Array.from(
      productsGrid.querySelectorAll(".product-card"),
    );

    productCards.sort((a, b) => {
      const priceA = parseFloat(
        a
          .querySelector(".product-price")
          .textContent.replace(/[^0-9,-]+/g, "")
          .replace(",", "."),
      );
      const priceB = parseFloat(
        b
          .querySelector(".product-price")
          .textContent.replace(/[^0-9,-]+/g, "")
          .replace(",", "."),
      );
      const nameA = a
        .querySelector(".product-title")
        .textContent.trim()
        .toLowerCase();
      const nameB = b
        .querySelector(".product-title")
        .textContent.trim()
        .toLowerCase();

      switch (selectedValue) {
        case "az":
          return nameA.localeCompare(nameB);
        case "za":
          return nameB.localeCompare(nameA);
        case "rating_desc":
          // Orden de precio/rating simulado
          return priceB - priceA;
        default: // 'destacados'
          return 0;
      }
    });

    // Reordenamos visualmente en el DOM
    productsGrid.innerHTML = "";
    productCards.forEach((card) => productsGrid.appendChild(card));
  });
}

/**
 * 3. Validaciones avanzadas HTML5 / JS (Confirmación de contraseña en Registro)
 */
function initPasswordConfirmValidation() {
  const regPass = document.getElementById("reg-password");
  const regConfirm = document.getElementById("reg-confirm");

  if (!regPass || !regConfirm) return;

  function validatePasswordMatch() {
    if (regPass.value !== regConfirm.value) {
      regConfirm.setCustomValidity("Las contraseñas no coinciden");
    } else {
      regConfirm.setCustomValidity("");
    }
  }

  regPass.addEventListener("change", validatePasswordMatch);
  regConfirm.addEventListener("keyup", validatePasswordMatch);
}

/**
 * 4. Navegación Responsive en pantallas pequeñas
 */
function initMobileNav() {
  const nav = document.querySelector(".main-nav");
  if (!nav) return;

  // Si la pantalla es angosta, se asegura que las subcategorías en desplegables respondan bien al tap
  const detailsElements = document.querySelectorAll("details");
  detailsElements.forEach((detail) => {
    detail.addEventListener("toggle", () => {
      // Animación/Ajuste opcional al abrir categorías
    });
  });
}
