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

navLinks?.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => {
  navLinks.classList.remove('open');
  menuButton?.setAttribute('aria-expanded', 'false');
  menuButton?.setAttribute('aria-label', 'Open navigation');
}));

const setTheme = (theme) => {
  document.body.dataset.theme = theme;
  const isDark = theme === 'dark';
  themeButton?.setAttribute('aria-label', isDark ? 'Switch to light theme' : 'Switch to dark theme');
  themeColor?.setAttribute('content', isDark ? '#101310' : '#f5f7f3');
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

const yangonClock = document.querySelector('#yangon-clock');
if (yangonClock) {
  const yangonDateTime = new Intl.DateTimeFormat('en-GB', {
    timeZone: 'Asia/Yangon',
    day: '2-digit',
    month: 'short',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
    second: '2-digit',
    hourCycle: 'h23',
  });

  const updateYangonClock = () => {
    const now = new Date();
    yangonClock.textContent = `${yangonDateTime.format(now).replace(',', ' ·').toUpperCase()} MMT`;
    yangonClock.dateTime = now.toISOString();
  };

  updateYangonClock();
  window.setInterval(updateYangonClock, 1000);
}

