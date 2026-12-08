import './bootstrap';
import { animate, stagger, splitText } from 'animejs';

const headingLines = document.querySelectorAll('.hero h1 .hero-title-animated');
const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

if (headingLines.length && !prefersReducedMotion) {
    const chars = Array.from(headingLines).flatMap((line) => (
        splitText(line, { words: false, chars: true }).chars
    ));

    if (!document.documentElement.classList.contains('recipe-index-page')) {
        document.querySelectorAll('.hero-title-accent').forEach((accentEl) => {
            const accentChars = accentEl.querySelectorAll('[data-char], span:not([style*="position:absolute"])');
            const total = Math.max(1, accentChars.length - 1);
            accentChars.forEach((ch, idx) => {
                if (ch.style.position === 'absolute') return;
                const useAmber = idx / total > 0.55;
                ch.style.color = useAmber ? 'var(--accent-amber)' : 'var(--accent-orange)';
                ch.style.webkitTextFillColor = useAmber ? 'var(--accent-amber)' : 'var(--accent-orange)';
            });
        });
    }

    animate(chars, {
        y: [
            { to: '-0.25rem', ease: 'outExpo', duration: 350 },
            { to: 0, ease: 'outBounce', duration: 550, delay: 50 },
        ],
        rotate: {
            from: '-0.02turn',
            to: '0turn',
            duration: 450,
            delay: 0,
        },
        delay: stagger(22),
        ease: 'inOutCirc',
    });
}

const recipeIndex = document.querySelector('body.recipe-index-page');

if (recipeIndex && !prefersReducedMotion) {
    const revealItems = document.querySelectorAll('.anime-reveal');

    if (revealItems.length) {
        animate(revealItems, {
            opacity: [0, 1],
            y: ['18px', '0px'],
            delay: stagger(100),
            duration: 650,
            ease: 'outExpo',
        });
    }

    document.querySelectorAll('body.recipe-index-page button:not(:disabled), body.recipe-index-page .btn:not(.disabled)')
        .forEach((button) => {
            button.addEventListener('pointerdown', () => {
                animate(button, {
                    scale: [1, 0.94, 1],
                    duration: 280,
                    ease: 'outBack',
                });
            });
        });
}
