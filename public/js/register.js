document.addEventListener('DOMContentLoaded', () => {
  const registerLink = document.querySelector('.register-link');
  const loginLink = document.querySelector('.login-link');
  const underline = document.querySelector('.main-underline');
  const submitBtn = document.querySelector('.submit-button');
  const modeInput = document.getElementById('auth-mode');

  const message = document.querySelector('.message');

  const modeFromServer = document.body.dataset.mode || 'register';

  function moveUnderlineTo(linkEl) {
    if (!linkEl || !underline) return;

    const card = document.querySelector('.auth-card');
    const header = document.querySelector('.auth-header');
    if (!card || !header) return;

    const cardRect = card.getBoundingClientRect();
    const linkRect = linkEl.getBoundingClientRect();
    const headerRect = header.getBoundingClientRect();

    const left = Math.round(linkRect.left - cardRect.left);
    const width = Math.round(linkRect.width);

    const titleEl = header.querySelector('.auth-title');
    const titleHeight = titleEl ? titleEl.getBoundingClientRect().height : headerRect.height;
    const top = Math.round(headerRect.top - cardRect.top + titleHeight + 6);

    underline.style.left = `${left}px`;
    underline.style.width = `${width}px`;
    underline.style.top = `${top}px`;
  }

  function activateLink(linkEl) {
    if (!linkEl) return;
    
    if (modeInput) {
      modeInput.value = (linkEl === registerLink) ? 'register' : 'login';
    }

    if (submitBtn) {
      submitBtn.textContent = (linkEl === registerLink) ? 'Зарегистрироваться' : 'Войти';
    }

    registerLink.classList.remove('active');
    loginLink.classList.remove('active');
    linkEl.classList.add('active');

    
    requestAnimationFrame(() => moveUnderlineTo(linkEl));
  }

  if (modeFromServer === 'login') {
    activateLink(loginLink);
  } else {
    activateLink(registerLink);
  }

  if (registerLink) {
    registerLink.addEventListener('click', (e) => {
      e.preventDefault();
      if (message) message.textContent = '';
      activateLink(registerLink);
    });
  }

  if (loginLink) {
    loginLink.addEventListener('click', (e) => {
      e.preventDefault();
      if (message) message.textContent = '';
      activateLink(loginLink);
    });
  }

  document.querySelectorAll('.eye-button').forEach(button => {
    button.addEventListener('click', () => {
      const input = button.parentElement.querySelector('input');
      if (input) {
        const isVisible = input.type === 'text';
        input.type = isVisible ? 'password' : 'text';
        button.classList.toggle('active', !isVisible);
      }
    });
  });

  window.addEventListener('resize', () => {
    const active = document.querySelector('.auth-link.active');
    if (active) moveUnderlineTo(active);
  });
});