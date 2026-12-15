import Lenis from 'lenis';
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { SplitText } from 'gsap/SplitText';

/**
 * Restrained, GPU-friendly motion: only transform, opacity, and clip-path are animated.
 * Everything is skipped when the user prefers reduced motion; content is visible without JS.
 */
const EASE = 'expo.out';

export function initMotion() {
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
    if (reduced.matches) return;

    gsap.registerPlugin(ScrollTrigger, SplitText);

    initSmoothScroll();
    revealHairlines();
    revealClips();
    revealStaggers();
    parallax();
    magnetic();

    document.fonts?.ready.then(() => {
        revealHeadlines();
        ScrollTrigger.refresh();
    });

    // If the user switches reduced motion on mid-session, stop everything.
    reduced.addEventListener?.('change', (event) => {
        if (!event.matches) return;
        window.lenis?.destroy();
        window.lenis = undefined;
        ScrollTrigger.getAll().forEach((trigger) => trigger.kill(true));
        gsap.globalTimeline.clear();
        gsap.set('[data-stagger-item], [data-clip], [data-clip-inner], [data-hairline], [data-parallax], [data-magnetic]', {
            clearProps: 'all',
        });
    });
}

function initSmoothScroll() {
    const headerOffset = () => -(parseFloat(getComputedStyle(document.documentElement).getPropertyValue('--spacing-header')) * 16 || 76) - 16;

    const lenis = new Lenis({
        lerp: 0.1,
        smoothWheel: true,
        anchors: { offset: headerOffset() },
    });

    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add((time) => lenis.raf(time * 1000));
    gsap.ticker.lagSmoothing(0);

    window.lenis = lenis;
}

const once = (trigger, start = 'top 88%') => ({ trigger, start, once: true });

/** Section dividers draw from left to right. */
function revealHairlines() {
    gsap.utils.toArray('[data-hairline]').forEach((line) => {
        gsap.fromTo(line, { scaleX: 0 }, { scaleX: 1, duration: 1.4, ease: EASE, scrollTrigger: once(line, 'top 94%') });
    });
}

/** Image-like blocks open with a clip-path inset and a subtle zoom-out. */
function revealClips() {
    gsap.utils.toArray('[data-clip]').forEach((block) => {
        const inner = block.querySelector('[data-clip-inner]');
        const timeline = gsap.timeline({ scrollTrigger: once(block, 'top 85%') });

        timeline.fromTo(
            block,
            { clipPath: 'inset(14% 10% 14% 10%)' },
            { clipPath: 'inset(0% 0% 0% 0%)', duration: 1.5, ease: EASE },
        );

        if (inner) {
            timeline.fromTo(inner, { scale: 1.08 }, { scale: 1, duration: 1.8, ease: EASE }, 0);
        }
    });
}

/** Feed rows rise in one after another, 50 ms apart. */
function revealStaggers() {
    gsap.utils.toArray('[data-stagger]').forEach((list) => {
        const items = list.querySelectorAll(':scope > [data-stagger-item], :scope > * > [data-stagger-item]');
        if (!items.length) return;

        gsap.from(items, {
            y: 18,
            autoAlpha: 0,
            duration: 0.9,
            ease: EASE,
            stagger: 0.05,
            scrollTrigger: once(list),
        });
    });
}

/** Section headlines: masked, line-by-line reveal (re-splits on resize). */
function revealHeadlines() {
    gsap.utils.toArray('[data-reveal]').forEach((heading) => {
        SplitText.create(heading, {
            type: 'lines',
            mask: 'lines',
            autoSplit: true,
            onSplit: (self) =>
                gsap.from(self.lines, {
                    yPercent: 105,
                    duration: 1.1,
                    ease: EASE,
                    stagger: 0.09,
                    scrollTrigger: once(heading, 'top 86%'),
                }),
        });
    });
}

/** Background layers drift at a different speed from the page. */
function parallax() {
    gsap.utils.toArray('[data-parallax]').forEach((layer) => {
        const amount = parseFloat(layer.dataset.parallax) || 10;
        gsap.to(layer, {
            yPercent: amount,
            ease: 'none',
            scrollTrigger: {
                trigger: layer.closest('section, footer') ?? layer,
                start: 'top top',
                end: 'bottom top',
                scrub: true,
            },
        });
    });
}

/** Buttons that lean towards the cursor (fine pointers only). */
function magnetic() {
    if (!window.matchMedia('(pointer: fine)').matches) return;

    gsap.utils.toArray('[data-magnetic]').forEach((element) => {
        const strength = 0.3;
        const toX = gsap.quickTo(element, 'x', { duration: 0.6, ease: 'power3.out' });
        const toY = gsap.quickTo(element, 'y', { duration: 0.6, ease: 'power3.out' });

        element.addEventListener('pointermove', (event) => {
            const rect = element.getBoundingClientRect();
            toX((event.clientX - rect.left - rect.width / 2) * strength);
            toY((event.clientY - rect.top - rect.height / 2) * strength);
        });

        element.addEventListener('pointerleave', () => {
            gsap.to(element, { x: 0, y: 0, duration: 0.9, ease: 'elastic.out(1, 0.4)' });
        });
    });
}
