document.addEventListener("DOMContentLoaded", () => {
  initAlerts();
  initPasswordConfirmValidation();
  initMobileNav();
  initCarousel();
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
 * 2. Validaciones avanzadas HTML5 / JS (Confirmación de contraseña en Registro)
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
 * 3. Navegación Responsive en pantallas pequeñas
 */
function initMobileNav() {
  const nav = document.querySelector(".main-nav");
  if (!nav) return;

  const detailsElements = document.querySelectorAll("details");
  detailsElements.forEach((detail) => {
    detail.addEventListener("toggle", () => {
      // Ajuste visual opcional al abrir/cerrar categorías
    });
  });
}

/**
 * 4. Lógica del Carrusel / Slider de la Home
 */
function initCarousel() {
  const container = document.querySelector(".carousel-container");
  if (!container) return;

  const slidesContainer = container.querySelector(".carousel-slides");
  const slides = container.querySelectorAll(".carousel-slide");
  const prevBtn = container.querySelector(".carousel-btn.prev");
  const nextBtn = container.querySelector(".carousel-btn.next");
  const dots = container.querySelectorAll(".carousel-dot");

  if (!slidesContainer || slides.length === 0) return;

  let currentIndex = 0;
  const totalSlides = slides.length;
  let autoPlayInterval = null;

  function goToSlide(index) {
    if (index < 0) index = totalSlides - 1;
    if (index >= totalSlides) index = 0;

    currentIndex = index;
    slidesContainer.style.transform = `translateX(-${currentIndex * 100}%)`;

    dots.forEach((dot, i) => {
      dot.classList.toggle("active", i === currentIndex);
    });
  }

  function startAutoPlay() {
    stopAutoPlay();
    autoPlayInterval = setInterval(() => {
      goToSlide(currentIndex + 1);
    }, 4000);
  }

  function stopAutoPlay() {
    if (autoPlayInterval) {
      clearInterval(autoPlayInterval);
      autoPlayInterval = null;
    }
  }

  if (nextBtn) {
    nextBtn.addEventListener("click", () => {
      goToSlide(currentIndex + 1);
      startAutoPlay();
    });
  }

  if (prevBtn) {
    prevBtn.addEventListener("click", () => {
      goToSlide(currentIndex - 1);
      startAutoPlay();
    });
  }

  dots.forEach((dot) => {
    dot.addEventListener("click", (e) => {
      const idxAttr = e.currentTarget.getAttribute("data-index");
      const index = parseInt(idxAttr, 10);
      if (!Number.isNaN(index)) {
        goToSlide(index);
        startAutoPlay();
      }
    });
  });

  container.addEventListener("mouseenter", stopAutoPlay);
  container.addEventListener("mouseleave", startAutoPlay);

  startAutoPlay();
}