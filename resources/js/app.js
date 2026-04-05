/* ==========================================================
   MediGuide Rwanda — main.js
   ========================================================== */

// ── Page load fade-in ─────────────────────────────────────
document.documentElement.classList.add('js-ready');

// ── Scroll progress bar ───────────────────────────────────
const progressBar = document.createElement('div');
progressBar.className = 'scroll-progress';
document.body.prepend(progressBar);

const updateProgress = () => {
    const scrollTop = window.scrollY;
    const docHeight = document.documentElement.scrollHeight - window.innerHeight;
    progressBar.style.transform = `scaleX(${docHeight > 0 ? scrollTop / docHeight : 0})`;
};

// ── Header scroll state ───────────────────────────────────
const header = document.querySelector('[data-header]');

const syncHeader = () => {
    if (!header) return;
    header.classList.toggle('is-scrolled', window.scrollY > 24);
    updateProgress();
};

syncHeader();
window.addEventListener('scroll', syncHeader, { passive: true });

// ── Mobile menu ───────────────────────────────────────────
const menuButton = document.querySelector('[data-menu-button]');
const menuPanel  = document.querySelector('[data-menu-panel]');

const closeMenu = () => {
    if (!menuButton || !menuPanel) return;
    menuButton.setAttribute('aria-expanded', 'false');
    menuPanel.dataset.open = 'false';
    document.body.style.overflow = '';
};

if (menuButton && menuPanel) {
    menuButton.addEventListener('click', () => {
        const isOpen = menuPanel.dataset.open === 'true';
        menuPanel.dataset.open = isOpen ? 'false' : 'true';
        menuButton.setAttribute('aria-expanded', String(!isOpen));
        document.body.style.overflow = isOpen ? '' : 'hidden';
    });

    menuPanel.querySelectorAll('a').forEach((link) => link.addEventListener('click', closeMenu));

    // Close on outside click
    document.addEventListener('click', (e) => {
        if (menuPanel.dataset.open === 'true' && !header.contains(e.target)) closeMenu();
    });
}

// ── Smooth scroll for anchor links ───────────────────────
document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener('click', (e) => {
        const target = document.querySelector(anchor.getAttribute('href'));
        if (!target) return;
        e.preventDefault();
        closeMenu();
        const offset = (header?.offsetHeight ?? 0) + 16;
        window.scrollTo({ top: target.getBoundingClientRect().top + window.scrollY - offset, behavior: 'smooth' });
    });
});

// ── Scroll-spy: active nav link ───────────────────────────
const sections   = document.querySelectorAll('section[id]');
const navLinks   = document.querySelectorAll('.nav-link');

const spyObserver = new IntersectionObserver(
    (entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            navLinks.forEach((a) => {
                const href = a.getAttribute('href');
                a.classList.toggle('is-section-active', href === `#${entry.target.id}`);
            });
        });
    },
    { rootMargin: '-40% 0px -55% 0px' }
);

sections.forEach((s) => spyObserver.observe(s));

// ── Impact counters ───────────────────────────────────────
const animateCounter = (el) => {
    const raw      = el.textContent.trim();
    const numMatch = raw.match(/[\d,]+/);
    if (!numMatch) return;

    const suffix = raw.replace(numMatch[0], '').trim();
    const target = parseInt(numMatch[0].replace(/,/g, ''), 10);
    if (isNaN(target) || target === 0) return;

    const duration = 1400;
    const start    = performance.now();

    const tick = (now) => {
        const progress = Math.min((now - start) / duration, 1);
        const ease     = 1 - Math.pow(1 - progress, 3);
        el.textContent = Math.round(ease * target).toLocaleString() + suffix;
        if (progress < 1) requestAnimationFrame(tick);
    };

    requestAnimationFrame(tick);
};

const counterObserver = new IntersectionObserver(
    (entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            animateCounter(entry.target);
            counterObserver.unobserve(entry.target);
        });
    },
    { threshold: 0.35 }
);

document.querySelectorAll('.impact-number, .trust-item strong, .hero-stat-bubble strong').forEach(
    (el) => counterObserver.observe(el)
);

// ── Staggered grid children ───────────────────────────────
const STAGGER_SELECTORS = [
    '.services-grid',
    '.services-grid-wide',
    '.impact-grid',
    '.contact-methods-grid',
    '.programs-grid',
    '.stories-grid',
    '.stats-grid',
    '.metrics-grid',
    '.support-grid',
    '.facilities-grid',
    '.values-grid',
    '.team-grid',
    '.partners-row',
    '.journey-steps',
    '.footer-grid',
];

STAGGER_SELECTORS.forEach((sel) => {
    document.querySelectorAll(sel).forEach((grid) => {
        Array.from(grid.children).forEach((child, i) => {
            child.dataset.reveal = child.dataset.reveal ?? '';
            child.style.setProperty('--stagger', i);
        });
    });
});

// ── Scroll reveal ─────────────────────────────────────────
const revealItems = document.querySelectorAll('[data-reveal]');

const revealObserver = new IntersectionObserver(
    (entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('is-visible');
            revealObserver.unobserve(entry.target);
        });
    },
    { threshold: 0.08, rootMargin: '0px 0px -40px 0px' }
);

revealItems.forEach((el) => revealObserver.observe(el));

// ── Hero parallax ─────────────────────────────────────────
const heroSection = document.querySelector('.hero');
const heroVisual  = document.querySelector('.hero-visual');

if (heroVisual) {
    const parallax = () => {
        if (window.scrollY > window.innerHeight) return;
        heroVisual.style.transform = `translateY(${window.scrollY * 0.18}px)`;
    };
    window.addEventListener('scroll', parallax, { passive: true });
}

// ── Stat bubble entrance ──────────────────────────────────
if (heroSection) {
    setTimeout(() => {
        heroSection.querySelectorAll('.hero-stat-bubble').forEach((el, i) => {
            el.style.transition = `opacity 500ms ease ${300 + i * 160}ms, transform 500ms cubic-bezier(.34,1.56,.64,1) ${300 + i * 160}ms`;
            el.classList.add('bubble-in');
        });
    }, 80);
}

// ── Ripple on buttons ─────────────────────────────────────
document.querySelectorAll('.button, .nav-btn-donate, .nav-btn-guidance, .button-donate').forEach((btn) => {
    btn.addEventListener('click', function (e) {
        const rect   = btn.getBoundingClientRect();
        const ripple = document.createElement('span');
        ripple.className = 'ripple';
        ripple.style.cssText = `left:${e.clientX - rect.left}px;top:${e.clientY - rect.top}px`;
        btn.appendChild(ripple);
        ripple.addEventListener('animationend', () => ripple.remove());
    });
});

// ── Services filter tabs ──────────────────────────────────
(function () {
    const filterTabs   = document.querySelectorAll('.filter-tab');
    const serviceCards = document.querySelectorAll('#services-grid .service-card[data-category]');

    if (!filterTabs.length || !serviceCards.length) return;

    filterTabs.forEach((tab) => {
        tab.addEventListener('click', function () {
            const filter = this.dataset.filter;

            // Update active state
            filterTabs.forEach((t) => t.classList.remove('active'));
            this.classList.add('active');

            // Reset animation class on all cards first
            serviceCards.forEach((card) => {
                card.classList.remove('filter-enter');
                card.style.animation = 'none';
            });

            // Show / hide by category
            let visibleIdx = 0;
            serviceCards.forEach((card) => {
                const matches = filter === 'all' || card.dataset.category === filter;
                if (matches) {
                    card.style.display = '';
                    card.style.setProperty('--stagger', visibleIdx++);
                } else {
                    card.style.display = 'none';
                }
            });

            // Trigger entrance animation on visible cards (double rAF to let display/animation reset settle)
            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    serviceCards.forEach((card) => {
                        if (card.style.display !== 'none') {
                            card.style.animation = '';
                            card.classList.add('filter-enter');
                        }
                    });
                });
            });
        });
    });
})();

// ── Word-split animation for headings ────────────────────
(function () {
    // Safe plain-text only selectors (no child-HTML elements in these h2s)
    const H2_SELECTORS = [
        '.section-heading h2',
        '.section-copy h2',
        '.cta-panel h2',
    ];

    H2_SELECTORS.forEach((sel) => {
        document.querySelectorAll(sel).forEach((el) => {
            // Skip if already processed or has child elements (e.g. <em>)
            if (el.classList.contains('words-split')) return;
            if (el.children.length > 0) return;

            const words = el.textContent.trim().split(/\s+/);
            el.innerHTML = words
                .map((w, i) =>
                    `<span class="word"><span class="word-inner" style="--word-i:${i}">${w}</span></span>`
                )
                .join(' ');
            el.classList.add('words-split');
        });
    });

    // Hero h1: only run on the plain text nodes (skip <em> children)
    document.querySelectorAll('.hero-copy h1').forEach((h1) => {
        if (h1.classList.contains('words-split')) return;
        // Collect text nodes and em nodes in order
        const nodes = Array.from(h1.childNodes);
        let wordIndex = 0;
        const parts = nodes.map((node) => {
            if (node.nodeType === Node.TEXT_NODE) {
                const words = node.textContent.split(/(\s+)/);
                return words.map((chunk) => {
                    if (/^\s+$/.test(chunk) || chunk === '') return chunk;
                    return `<span class="word"><span class="word-inner" style="--word-i:${wordIndex++}">${chunk}</span></span>`;
                }).join('');
            }
            if (node.nodeType === Node.ELEMENT_NODE && node.tagName === 'EM') {
                // Wrap em content too
                const inner = node.textContent;
                const words = inner.split(/(\s+)/);
                const wrapped = words.map((chunk) => {
                    if (/^\s+$/.test(chunk) || chunk === '') return chunk;
                    return `<span class="word"><span class="word-inner" style="--word-i:${wordIndex++}">${chunk}</span></span>`;
                }).join('');
                return `<em>${wrapped}</em>`;
            }
            return node.textContent;
        });
        h1.innerHTML = parts.join('');
        h1.classList.add('words-split');
    });
})();

// ── Panel card stagger ────────────────────────────────────
document.querySelectorAll('.panel-stack').forEach((stack) => {
    Array.from(stack.children).forEach((card, i) => {
        card.style.setProperty('--stagger', i);
    });
});
