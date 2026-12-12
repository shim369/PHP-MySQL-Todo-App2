(() => {
  document.addEventListener('submit', event => {
    const form = event.target;
    if (form.matches('[data-confirm]') && !window.confirm(form.dataset.confirm)) {
      event.preventDefault();
    }
  });

  document.addEventListener('change', event => {
    if (event.target.matches('.task-checkbox')) {
      event.target.form.submit();
    }
  });
})();
