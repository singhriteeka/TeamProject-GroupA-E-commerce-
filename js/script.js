/**
 * Shared Client-Side Interactive JavaScript
 * - Cursor Spotlight Reveal Lerp Engine (60fps)
 * - 3D Card Parallax Tilt on Hover
 * - Auto-dismissing Flash Messages
 * - Form Validation Helpers
 */

document.addEventListener('DOMContentLoaded', () => {
  // 1. Cursor Spotlight Reveal
  const SPOTLIGHT_R = 260;
  const revealLayer = document.querySelector('.reveal-image-layer');
  const cursorHint = document.querySelector('.cursor-hint');

  const mouse = { x: window.innerWidth / 2, y: window.innerHeight / 2 };
  const smooth = { x: window.innerWidth / 2, y: window.innerHeight / 2 };
  let hasMoved = false;

  window.addEventListener('mousemove', (e) => {
    mouse.x = e.clientX;
    mouse.y = e.clientY;
    if (!hasMoved) {
      hasMoved = true;
      if (cursorHint) {
        cursorHint.style.opacity = '0';
        setTimeout(() => cursorHint.remove(), 600);
      }
    }
  });

  window.addEventListener('touchmove', (e) => {
    if (e.touches && e.touches.length > 0) {
      mouse.x = e.touches[0].clientX;
      mouse.y = e.touches[0].clientY;
      if (!hasMoved && cursorHint) {
        hasMoved = true;
        cursorHint.style.opacity = '0';
      }
    }
  }, { passive: true });

  function renderSpotlight() {
    smooth.x += (mouse.x - smooth.x) * 0.1;
    smooth.y += (mouse.y - smooth.y) * 0.1;

    if (revealLayer) {
      const gradient = `radial-gradient(circle ${SPOTLIGHT_R}px at ${smooth.x}px ${smooth.y}px, rgba(255,255,255,1) 0%, rgba(255,255,255,1) 40%, rgba(255,255,255,0.75) 60%, rgba(255,255,255,0.4) 75%, rgba(255,255,255,0.12) 88%, rgba(255,255,255,0) 100%)`;
      revealLayer.style.webkitMaskImage = gradient;
      revealLayer.style.maskImage = gradient;
    }
    requestAnimationFrame(renderSpotlight);
  }
  requestAnimationFrame(renderSpotlight);

  // 2. 3D Tilt Effect on Cards
  const cards = document.querySelectorAll('.product-card, .geo-card-3d');
  cards.forEach(card => {
    card.addEventListener('mousemove', (e) => {
      const rect = card.getBoundingClientRect();
      const x = e.clientX - rect.left;
      const y = e.clientY - rect.top;
      const centerX = rect.width / 2;
      const centerY = rect.height / 2;
      const rotateX = ((y - centerY) / centerY) * -8;
      const rotateY = ((x - centerX) / centerX) * 8;

      card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-6px)`;
    });

    card.addEventListener('mouseleave', () => {
      card.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg) translateY(0)';
    });
  });

  // 3. Auto dismiss alert messages
  const alerts = document.querySelectorAll('.alert');
  alerts.forEach(alert => {
    setTimeout(() => {
      alert.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
      alert.style.opacity = '0';
      alert.style.transform = 'translateY(-10px)';
      setTimeout(() => alert.remove(), 400);
    }, 4000);
  });
});
