document.addEventListener('DOMContentLoaded', () => {
  // Simple toast on form submit
  const contactForm = document.getElementById('contactForm');
  if (contactForm) {
    contactForm.addEventListener('submit', () => {
      // Let PHP handle processing; JS left minimal
    });
  }
});
