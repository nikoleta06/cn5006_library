// Open and close the menu on small screens
const burger = document.querySelector('.navbar-burger');
const menu = document.getElementById('main-menu');

burger.addEventListener('click', () => {
    const isOpen = menu.classList.toggle('is-active');
    burger.classList.toggle('is-active', isOpen);
    burger.setAttribute('aria-expanded', String(isOpen));
});