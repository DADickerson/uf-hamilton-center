/* Hamilton Center - static site helpers */
document.addEventListener('DOMContentLoaded', function () {
	document.querySelectorAll('[data-current-year]').forEach(function (el) { el.textContent = new Date().getFullYear(); });
});
