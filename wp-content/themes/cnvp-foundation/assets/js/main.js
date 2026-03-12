(() => {
  const links = document.querySelectorAll('.main-nav a');
  links.forEach((link) => {
    if (link.href === window.location.href) {
      link.setAttribute('aria-current', 'page');
    }
  });
})();
