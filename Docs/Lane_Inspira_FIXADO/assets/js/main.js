// Lane Inspira - UI scripts
(function () {
  // Dropdown de Ambientes (funciona em desktop e mobile)
  const dropdowns = document.querySelectorAll('.dropdown');
  dropdowns.forEach(dd => {
    const trigger = dd.querySelector('.drop-trigger');
    const menu = dd.querySelector('.dropdown-menu');
    if (!trigger || !menu) return;

    trigger.addEventListener('click', (e) => {
      e.preventDefault();
      e.stopPropagation();
      // fecha outros
      dropdowns.forEach(other => {
        if (other !== dd) other.classList.remove('open');
      });
      dd.classList.toggle('open');
    });
  });

  // fecha ao clicar fora
  document.addEventListener('click', () => {
    dropdowns.forEach(dd => dd.classList.remove('open'));
  });
})();
