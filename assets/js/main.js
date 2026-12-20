document.addEventListener('DOMContentLoaded', () => {
  const toggle = document.querySelector('.nav-toggle');
  const nav = document.querySelector('.main-nav');
  if (toggle && nav) {
    toggle.addEventListener('click', () => {
      const open = nav.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', String(open));
    });
  }

  const registerForm = document.getElementById('register-form');
  if (registerForm) {
    registerForm.addEventListener('submit', (event) => {
      const username = registerForm.elements.username.value.trim();
      const email = registerForm.elements.email.value.trim();
      const password = registerForm.elements.password.value;
      const role = registerForm.elements.role.value;
      const code = registerForm.elements.registration_code.value.trim();
      let message = '';
      if (username.length < 3) message = 'Το username πρέπει να έχει τουλάχιστον 3 χαρακτήρες.';
      else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) message = 'Εισαγάγετε έγκυρο email.';
      else if (password.length < 8) message = 'Ο κωδικός πρέπει να έχει τουλάχιστον 8 χαρακτήρες.';
      else if (!role) message = 'Επιλέξτε ρόλο.';
      else if (!code) message = 'Συμπληρώστε τον ειδικό κωδικό εγγραφής.';
      if (message) {
        event.preventDefault();
        alert(message);
      }
    });
  }
});
