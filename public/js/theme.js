/* Runs before first paint to avoid a flash of the wrong theme. Light is the default. */
(function () {
  try {
    if (localStorage.getItem('ga-theme') === 'dark') document.documentElement.classList.add('dark');
  } catch (e) { /* storage blocked: stay light */ }
})();
