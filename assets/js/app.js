document.addEventListener('DOMContentLoaded', function () {
  let switchers = document.querySelectorAll('.lang-switcher');

  if (switchers.length === 0) {
    return;
  }

  switchers.forEach(function (switcher) {
    switcher.addEventListener('click', function (event) {
      event.stopPropagation();
      switchers.forEach(function (other) {
        if (other !== switcher) {
          other.classList.remove('active');
        }
      });

      this.classList.toggle('active');
    });
  });

  document.addEventListener('click', function () {
    switchers.forEach(function (switcher) {
      switcher.classList.remove('active');
    });
  });
});

// burger menu
document.addEventListener('DOMContentLoaded', function () {
  const burger = document.querySelector('.burger-menu');
  const menuWrapper = document.querySelector('.header-menu-wrapper');
  const closeBtn = document.querySelector('.close-menu');
  const body = document.body;

  function toggleMenu() {
    menuWrapper.classList.toggle('is-active');
    body.classList.toggle('lock-scroll');
  }

  if (burger) {
    burger.addEventListener('click', toggleMenu);
  }
  if (closeBtn) {
    closeBtn.addEventListener('click', toggleMenu);
  }

  const menuItems = document.querySelectorAll('.header-menu-wrapper .menu-item-has-children > a');

  menuItems.forEach((item) => {
    item.addEventListener('click', function (e) {
      if (window.innerWidth < 992) {
        e.preventDefault();

        const parent = this.parentElement;
        const subMenu = parent.querySelector('.sub-menu');

        parent.classList.toggle('submenu-open');

        if (subMenu.style.display === 'block') {
          subMenu.style.display = 'none';
        } else {
          subMenu.style.display = 'block';
        }
      }
    });
  });
});

// Для модалки для команды
document.addEventListener('DOMContentLoaded', function () {
  const openButtons = document.querySelectorAll('.js-open-modal');

  openButtons.forEach((button) => {
    button.addEventListener('click', function (e) {
      e.preventDefault();
      const modalId = this.getAttribute('data-modal-id');
      const modal = document.getElementById(modalId);
      if (modal) {
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
      }
    });
  });

  const closeButtons = document.querySelectorAll('.team-modal-close');

  closeButtons.forEach((button) => {
    button.addEventListener('click', function () {
      const modal = this.closest('.team-modal-overlay');
      modal.classList.remove('active');
      document.body.style.overflow = '';
    });
  });

  const overlays = document.querySelectorAll('.team-modal-overlay');

  overlays.forEach((overlay) => {
    overlay.addEventListener('click', function (e) {
      if (e.target === this) {
        this.classList.remove('active');
        document.body.style.overflow = '';
      }
    });
  });
});
