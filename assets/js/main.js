const menuButton = document.querySelector('.menu-toggle');
const navLinks = document.querySelector('.nav-links');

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

// Start fetching local pages as soon as a visitor points to or focuses a link.
// This keeps the normal browser navigation and works without a framework.
const prefetchedPages = new Set();
const prefetchPage = (link) => {
  const url = new URL(link.href, window.location.href);
  if (url.origin !== window.location.origin || !url.pathname.endsWith('.html') || prefetchedPages.has(url.href)) return;
  prefetchedPages.add(url.href);
  const prefetch = document.createElement('link');
  prefetch.rel = 'prefetch';
  prefetch.href = url.href;
  document.head.append(prefetch);
};

document.querySelectorAll('a[href$=".html"]').forEach((link) => {
  link.addEventListener('pointerenter', () => prefetchPage(link), { once: true });
  link.addEventListener('focus', () => prefetchPage(link), { once: true });
});

const year = document.querySelector('#year');
if (year) year.textContent = new Date().getFullYear();

