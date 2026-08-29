/**
 * EcoNest — Client-Side Interactions
 * Simple, purposeful JavaScript for a college project:
 * - Auto-dismissing notification alerts
 * - Safe delete confirmation
 * - Quantity validation feedback
 */

document.addEventListener('DOMContentLoaded', () => {
  // 1. Auto dismiss alert messages after 4 seconds
  const alerts = document.querySelectorAll('.alert');
  alerts.forEach(alert => {
    setTimeout(() => {
      alert.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
      alert.style.opacity = '0';
      alert.style.transform = 'translateY(-6px)';
      setTimeout(() => alert.remove(), 300);
    }, 4000);
  });

  // 2. Simple Quantity Input Guard
  const qtyInputs = document.querySelectorAll('input[type="number"][name="quantity"]');
  qtyInputs.forEach(input => {
    input.addEventListener('change', (e) => {
      const val = parseInt(e.target.value, 10);
      if (isNaN(val) || val < 1) {
        e.target.value = 1;
      }
    });
  });
});
