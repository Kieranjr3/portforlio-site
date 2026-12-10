const menuButton = document.querySelector('.menu-toggle');
const navLinks = document.querySelector('.nav-links');
const themeButton = document.querySelector('.theme-toggle');
const themeColor = document.querySelector('meta[name="theme-color"]');

menuButton?.addEventListener('click', () => {
  const isOpen = menuButton.getAttribute('aria-expanded') === 'true';
  menuButton.setAttribute('aria-expanded', String(!isOpen));
  menuButton.setAttribute('aria-label', isOpen ? 'Open navigation' : 'Close navigation');
  navLinks?.classList.toggle('open', !isOpen);
});

document.addEventListener('keydown', (event) => {
  if (event.key !== 'Escape' || menuButton?.getAttribute('aria-expanded') !== 'true') return;
  menuButton.setAttribute('aria-expanded', 'false');
  menuButton.setAttribute('aria-label', 'Open navigation');
  navLinks?.classList.remove('open');
  menuButton.focus();
});

navLinks?.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => {
  navLinks.classList.remove('open');
  menuButton?.setAttribute('aria-expanded', 'false');
  menuButton?.setAttribute('aria-label', 'Open navigation');
}));

const setTheme = (theme) => {
  document.body.dataset.theme = theme;
  const isDark = theme === 'dark';
  themeButton?.setAttribute('aria-label', isDark ? 'Switch to light theme' : 'Switch to dark theme');
  const themeIcon = themeButton?.querySelector('span');
  if (themeIcon) themeIcon.textContent = isDark ? '☼' : '◐';
  themeColor?.setAttribute('content', isDark ? '#070b12' : '#f3f7f6');
  try { localStorage.setItem('portfolio-theme', theme); } catch {}
};

let savedTheme = null;
try { savedTheme = localStorage.getItem('portfolio-theme'); } catch {}
if (savedTheme === 'light' || savedTheme === 'dark') setTheme(savedTheme);

themeButton?.addEventListener('click', () => {
  setTheme(document.body.dataset.theme === 'dark' ? 'light' : 'dark');
});

const year = document.querySelector('#year');
if (year) year.textContent = new Date().getFullYear();

