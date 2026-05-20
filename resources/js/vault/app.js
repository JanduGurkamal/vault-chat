import Lenis from '@studio-freight/lenis';
import gsap from 'gsap';

export function initVaultLuxury() {
    const lenis = new Lenis({
        duration: 1.2,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        smoothWheel: true,
    });

    function raf(time) {
        lenis.raf(time);
        requestAnimationFrame(raf);
    }
    requestAnimationFrame(raf);

    gsap.utils.toArray('.vault-fade-in').forEach((el, i) => {
        gsap.fromTo(
            el,
            { opacity: 0, y: 24 },
            { opacity: 1, y: 0, duration: 0.8, delay: i * 0.05, ease: 'power3.out' }
        );
    });
}
