const navToggle = document.querySelector('.nav-toggle');
const primaryNavigation = document.querySelector('.primary-nav');

navToggle?.addEventListener('click', () => {
    const isOpen = navToggle.getAttribute('aria-expanded') === 'true';
    navToggle.setAttribute('aria-expanded', String(!isOpen));
    navToggle.setAttribute('aria-label', isOpen ? 'Open menu' : 'Close menu');
    primaryNavigation?.classList.toggle('is-open', !isOpen);
});

document.querySelectorAll('.primary-nav a').forEach((link) => {
    link.addEventListener('click', () => {
        navToggle?.setAttribute('aria-expanded', 'false');
        navToggle?.setAttribute('aria-label', 'Open menu');
        primaryNavigation?.classList.remove('is-open');
    });
});

const arrival = document.querySelector('input[name="arrival_on"]');
const departure = document.querySelector('input[name="departure_on"]');

arrival?.addEventListener('change', () => {
    if (!arrival.value || !departure) return;

    const nextDay = new Date(`${arrival.value}T00:00:00`);
    nextDay.setDate(nextDay.getDate() + 1);
    const minimumDeparture = nextDay.toISOString().slice(0, 10);

    departure.min = minimumDeparture;
    if (!departure.value || departure.value <= arrival.value) {
        departure.value = minimumDeparture;
    }
});
