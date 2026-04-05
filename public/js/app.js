const header = document.querySelector('[data-header]');
const menuButton = document.querySelector('[data-menu-button]');
const menuPanel = document.querySelector('[data-menu-panel]');
const revealItems = document.querySelectorAll('[data-reveal]');

const syncHeader = () => {
    if (!header) {
        return;
    }

    header.classList.toggle('is-scrolled', window.scrollY > 18);
};

const closeMenu = () => {
    if (!menuButton || !menuPanel) {
        return;
    }

    menuButton.setAttribute('aria-expanded', 'false');
    menuPanel.dataset.open = 'false';
};

if (menuButton && menuPanel) {
    menuButton.addEventListener('click', () => {
        const isOpen = menuPanel.dataset.open === 'true';
        menuPanel.dataset.open = isOpen ? 'false' : 'true';
        menuButton.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
    });

    menuPanel.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', closeMenu);
    });
}

syncHeader();
window.addEventListener('scroll', syncHeader, { passive: true });

const revealObserver = new IntersectionObserver(
    (entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) {
                return;
            }

            entry.target.classList.add('is-visible');
            revealObserver.unobserve(entry.target);
        });
    },
    {
        threshold: 0.18,
    }
);

revealItems.forEach((item) => revealObserver.observe(item));
