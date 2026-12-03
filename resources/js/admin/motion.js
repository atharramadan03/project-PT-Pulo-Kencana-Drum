import gsap from 'gsap';

/**
 * GSAP Smooth Motion Engine (PKDI Owner & Gudang UI)
 * - Uses GPU-composited transforms (y, scale) and autoAlpha only.
 * - Respects `prefers-reduced-motion` via gsap.matchMedia().
 * - Cleans up cleanly on Livewire SPA navigation to avoid stray tweens.
 */

let pageMatchMedia = null;
let modalObserver = null;

function animatePageEntrance() {
    if (pageMatchMedia) {
        pageMatchMedia.revert();
        pageMatchMedia = null;
    }

    const root = document.getElementById('page-root');
    if (!root) return;

    pageMatchMedia = gsap.matchMedia();

    pageMatchMedia.add(
        {
            allowMotion: '(prefers-reduced-motion: no-preference)',
            reduceMotion: '(prefers-reduced-motion: reduce)',
        },
        (context) => {
            const { reduceMotion } = context.conditions;

            const headerEl = root.querySelector('[data-gsap-header]');
            const cards = root.querySelectorAll('[data-gsap-card]');
            const panels = root.querySelectorAll('[data-gsap-panel]');

            if (reduceMotion) {
                gsap.set([headerEl, ...cards, ...panels].filter(Boolean), {
                    clearProps: 'transform,opacity,visibility',
                });
                return;
            }

            const tl = gsap.timeline({
                defaults: { ease: 'power2.out', overwrite: 'auto' },
            });

            if (headerEl) {
                tl.from(headerEl, {
                    y: 10,
                    autoAlpha: 0,
                    duration: 0.34,
                    clearProps: 'transform,opacity,visibility',
                });
            }

            if (cards.length > 0) {
                tl.from(
                    cards,
                    {
                        y: 14,
                        autoAlpha: 0,
                        duration: 0.38,
                        stagger: 0.055,
                        clearProps: 'transform,opacity,visibility',
                    },
                    headerEl ? '-=0.22' : 0,
                );
            }

            if (panels.length > 0) {
                tl.from(
                    panels,
                    {
                        y: 16,
                        autoAlpha: 0,
                        duration: 0.42,
                        stagger: 0.07,
                        clearProps: 'transform,opacity,visibility',
                    },
                    cards.length > 0 ? '-=0.24' : '-=0.18',
                );
            }
        },
        root,
    );
}

function animateModal(modalEl) {
    if (!modalEl || modalEl.dataset.gsapAnimated === '1') return;
    modalEl.dataset.gsapAnimated = '1';

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    gsap.from(modalEl, {
        y: 10,
        scale: 0.97,
        autoAlpha: 0,
        duration: 0.24,
        ease: 'power2.out',
        clearProps: 'transform,opacity,visibility',
    });
}

function bindModalObserver() {
    if (modalObserver) {
        modalObserver.disconnect();
    }

    const root = document.getElementById('page-root');
    if (!root) return;

    modalObserver = new MutationObserver((mutations) => {
        for (const m of mutations) {
            for (const node of m.addedNodes) {
                if (!(node instanceof HTMLElement)) continue;
                if (node.matches('[data-gsap-modal]')) {
                    animateModal(node);
                } else {
                    const nested = node.querySelector('[data-gsap-modal]');
                    if (nested) animateModal(nested);
                }
            }
        }
    });

    modalObserver.observe(root, { childList: true, subtree: true });
}

function initMotion() {
    animatePageEntrance();
    bindModalObserver();
}

document.addEventListener('DOMContentLoaded', initMotion);
document.addEventListener('livewire:navigated', initMotion);
