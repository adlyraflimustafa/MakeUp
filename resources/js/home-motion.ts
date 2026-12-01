import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

function initializeHomeMotion(): void {
    const root = document.querySelector<HTMLElement>('[data-gsap-home]');

    if (!root || root.dataset.gsapInitialized === 'true') {
        return;
    }

    root.dataset.gsapInitialized = 'true';

    const revealItems = gsap.utils.toArray<HTMLElement>(
        '[data-rise], [data-reveal]',
        root,
    );

    const prefersReducedMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)',
    ).matches;

    if (prefersReducedMotion) {
        revealItems.forEach((element) => {
            element.classList.add('is-visible');
        });

        return;
    }

    const hoverCleanups: Array<() => void> = [];
    const context = gsap.context(() => {
        const hero = root.querySelector<HTMLElement>('[data-gsap-hero]');

        gsap.set(revealItems, {
            autoAlpha: 0,
            y: 36,
            scale: 0.985,
            filter: 'blur(7px)',
        });
        document.documentElement.classList.add('gsap-ready');

        if (hero) {
            const badge = hero.querySelector<HTMLElement>('[data-gsap-badge]');
            const title = hero.querySelector<HTMLElement>('[data-gsap-title]');
            const titleLines = gsap.utils.toArray<HTMLElement>(
                '.home-title-inner',
                hero,
            );
            const heroExtras = gsap.utils
                .toArray<HTMLElement>('[data-rise]', hero)
                .filter((element) => {
                    return (
                        element !== badge &&
                        element !== title &&
                        !element.contains(title)
                    );
                });

            if (title) {
                gsap.set(title, {
                    autoAlpha: 1,
                    y: 0,
                    scale: 1,
                    filter: 'blur(0px)',
                });
            }

            gsap.set(titleLines, {
                yPercent: 118,
                rotateX: -32,
                transformOrigin: '50% 100%',
                transformPerspective: 1100,
            });

            const intro = gsap.timeline({
                defaults: {
                    ease: 'power3.out',
                },
            });

            if (badge) {
                intro.fromTo(
                    badge,
                    {
                        autoAlpha: 0,
                        y: 24,
                        scale: 0.92,
                        filter: 'blur(8px)',
                    },
                    {
                        autoAlpha: 1,
                        y: 0,
                        scale: 1,
                        filter: 'blur(0px)',
                        duration: 0.72,
                    },
                    0.12,
                );
            }

            if (titleLines.length) {
                intro.to(
                    titleLines,
                    {
                        yPercent: 0,
                        rotateX: 0,
                        duration: 1.18,
                        stagger: 0.14,
                        ease: 'power4.out',
                    },
                    0.28,
                );
            }

            if (heroExtras.length) {
                intro.to(
                    heroExtras,
                    {
                        autoAlpha: 1,
                        y: 0,
                        scale: 1,
                        filter: 'blur(0px)',
                        duration: 0.82,
                        stagger: 0.09,
                        ease: 'power3.out',
                    },
                    0.72,
                );
            }

            const orbs = gsap.utils.toArray<HTMLElement>(
                '[data-gsap-orb]',
                hero,
            );

            orbs.forEach((orb, index) => {
                gsap.to(orb, {
                    x: index % 2 === 0 ? 24 : -20,
                    y: index % 2 === 0 ? -22 : 18,
                    rotation: index % 2 === 0 ? 5 : -4,
                    duration: 7 + index * 1.2,
                    repeat: -1,
                    yoyo: true,
                    ease: 'sine.inOut',
                    delay: index * 0.35,
                });
            });

            const floatingElements = gsap.utils.toArray<HTMLElement>(
                '[data-gsap-float]',
                hero,
            );

            floatingElements.forEach((element, index) => {
                gsap.to(element, {
                    y: '-=11',
                    rotation: index % 2 === 0 ? '+=3' : '-=3',
                    duration: 2.8 + index * 0.35,
                    repeat: -1,
                    yoyo: true,
                    ease: 'sine.inOut',
                    delay: 1.9 + index * 0.22,
                });
            });

            const viewportMotion = gsap.matchMedia(hero);

            viewportMotion.add('(min-width: 769px)', () => {
                gsap.to(hero, {
                    y: 58,
                    scale: 0.965,
                    rotateX: 1.4,
                    transformPerspective: 1300,
                    transformOrigin: '50% 0%',
                    ease: 'none',
                    scrollTrigger: {
                        trigger: hero,
                        start: 'top top',
                        end: 'bottom top',
                        scrub: 1.15,
                    },
                });
            });

            viewportMotion.add('(max-width: 768px)', () => {
                gsap.to(hero, {
                    y: 26,
                    scale: 0.985,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: hero,
                        start: 'top top',
                        end: 'bottom top',
                        scrub: 1.2,
                    },
                });
            });
        }

        const videoSection = root.querySelector<HTMLElement>('[data-video-pin]');
        const videoStage = videoSection?.querySelector<HTMLElement>('[data-video-stage]');
        const videoCard = videoSection?.querySelector<HTMLElement>('[data-video-card]');
        const video = videoSection?.querySelector<HTMLVideoElement>('[data-scroll-video]');
        const videoIntro = videoSection?.querySelector<HTMLElement>('[data-video-intro]');
        const videoOverlay = videoSection?.querySelector<HTMLElement>('[data-video-overlay]');
        const videoHint = videoSection?.querySelector<HTMLElement>('[data-video-scroll-hint]');

        if (
            videoSection &&
            videoStage &&
            videoCard &&
            video instanceof HTMLVideoElement &&
            videoIntro &&
            videoOverlay &&
            videoHint
        ) {
            const playVideo = (): void => {
                if (!video.paused) {
                    return;
                }

                void video.play()
                    .then(() => {
                        // A pending play request may resolve after scrolling has stopped.
                        if (!isVideoVisible || !isScrolling) {
                            video.pause();
                        }
                    })
                    .catch(() => {
                        // Autoplay can be blocked by the browser; keep the poster visible.
                    });
            };

            const pauseVideo = (): void => {
                video.pause();
            };

            // Play only while the page is actively scrolling and the video card is visible.
            let isVideoVisible = false;
            let isScrolling = false;
            let scrollStopTimer: number | undefined;

            const handleScroll = (): void => {
                if (!isVideoVisible) {
                    return;
                }

                isScrolling = true;
                playVideo();

                if (scrollStopTimer !== undefined) {
                    window.clearTimeout(scrollStopTimer);
                }

                // Pause shortly after the final scroll event (including touch momentum).
                scrollStopTimer = window.setTimeout(() => {
                    isScrolling = false;
                    pauseVideo();
                }, 140);
            };

            const playbackObserver = new IntersectionObserver(
                ([entry]) => {
                    isVideoVisible = entry.isIntersecting && entry.intersectionRatio >= 0.12;

                    if (!isVideoVisible) {
                        isScrolling = false;
                        if (scrollStopTimer !== undefined) {
                            window.clearTimeout(scrollStopTimer);
                            scrollStopTimer = undefined;
                        }
                        pauseVideo();
                    }
                },
                {
                    threshold: [0, 0.12],
                },
            );

            playbackObserver.observe(videoCard);
            window.addEventListener('scroll', handleScroll, { passive: true });

            const videoViewportMotion = gsap.matchMedia(videoSection);

            videoViewportMotion.add('(min-width: 769px)', () => {
                const videoTimeline = gsap.timeline({
                    scrollTrigger: {
                        trigger: videoSection,
                        start: 'top top',
                        end: 'bottom bottom',
                        scrub: 1.35,
                        pin: videoStage,
                        pinSpacing: false,
                        anticipatePin: 1,
                        invalidateOnRefresh: true,
                    },
                });

                videoTimeline
                    .to(
                        videoCard,
                        {
                            width: '100vw',
                            maxWidth: 'none',
                            height: '100vh',
                            scale: 1,
                            borderRadius: '0px',
                            marginTop: '0px',
                            borderWidth: 0,
                            boxShadow: 'none',
                            ease: 'none',
                        },
                        0,
                    )
                    .to(
                        videoIntro,
                        {
                            autoAlpha: 0,
                            y: -38,
                            ease: 'none',
                        },
                        0.12,
                    )
                    .to(
                        videoHint,
                        {
                            autoAlpha: 0,
                            y: 18,
                            ease: 'none',
                        },
                        0.02,
                    )
                    .to(
                        videoOverlay,
                        {
                            autoAlpha: 0.2,
                            ease: 'none',
                        },
                        0.68,
                    );

                return () => {
                    videoTimeline.scrollTrigger?.kill();
                    videoTimeline.kill();
                };
            });

            videoViewportMotion.add('(max-width: 768px)', () => {
                const videoTimeline = gsap.timeline({
                    scrollTrigger: {
                        trigger: videoSection,
                        start: 'top top',
                        end: 'bottom bottom',
                        scrub: 0.9,
                        invalidateOnRefresh: true,
                    },
                });

                videoTimeline
                    .to(
                        videoCard,
                        {
                            width: '100vw',
                            maxWidth: 'none',
                            height: '100vh',
                            scale: 1,
                            borderRadius: '0px',
                            marginTop: '0px',
                            borderWidth: 0,
                            boxShadow: 'none',
                            ease: 'none',
                        },
                        0,
                    )
                    .to(
                        videoIntro,
                        {
                            autoAlpha: 0,
                            y: -24,
                            ease: 'none',
                        },
                        0.12,
                    )
                    .to(
                        videoHint,
                        {
                            autoAlpha: 0,
                            ease: 'none',
                        },
                        0,
                    );

                return () => {
                    videoTimeline.scrollTrigger?.kill();
                    videoTimeline.kill();
                };
            });

            hoverCleanups.push(() => {
                playbackObserver.disconnect();
                window.removeEventListener('scroll', handleScroll);
                if (scrollStopTimer !== undefined) {
                    window.clearTimeout(scrollStopTimer);
                }
                isScrolling = false;
                videoViewportMotion.revert();
                pauseVideo();
            });

            if (video.readyState >= 2) {
                video.currentTime = 0;
            }
        }

        // PORTFOLIO: clean sequential overlap cards (restored from the previous version).
        const portfolioSection = root.querySelector<HTMLElement>('[data-portfolio-rail-section]');
        const portfolioViewport = portfolioSection?.querySelector<HTMLElement>('[data-portfolio-rail-viewport]');
        const portfolioRail = portfolioSection?.querySelector<HTMLElement>('[data-portfolio-rail]');

        if (portfolioSection && portfolioViewport && portfolioRail) {
            const portfolioCards = gsap.utils.toArray<HTMLElement>('[data-portfolio-card]', portfolioRail);
            const portfolioMotion = gsap.matchMedia(portfolioSection);

            const setupPortfolioRail = (cardWidth: number): (() => void) => {
                const viewportWidth = portfolioViewport.clientWidth;
                const overlap = cardWidth * 0.5;
                const previousPerspective = portfolioRail.style.perspective;
                const previousTransformStyle = portfolioRail.style.transformStyle;
                portfolioRail.style.perspective = '1900px';
                portfolioRail.style.transformStyle = 'flat';
                portfolioCards.forEach((card, index) => {
                    gsap.set(card, {
                        width: cardWidth,
                        marginLeft: index === 0 ? 0 : -overlap,
                        // Later cards must always sit above the cards that entered before them.
                        zIndex: 100 + index,
                        transformOrigin: '50% 50%',
                    });
                });

                const entryDistance = viewportWidth * 0.72;
                const sequence = gsap.timeline({
                    scrollTrigger: {
                        trigger: portfolioSection,
                        start: 'top top',
                        end: () => `+=${Math.max(portfolioCards.length * viewportWidth * 0.28, viewportWidth * 0.75)}`,
                        scrub: 0.7,
                        pin: portfolioSection,
                        anticipatePin: 1,
                        invalidateOnRefresh: true,
                    },
                });

                // Keep a clearly visible 3D pose even after each card has settled.
                portfolioCards.forEach((card, index) => {
                    const image = card.querySelector<HTMLElement>('img');
                    const title = card.querySelector<HTMLElement>('h3');
                    const beat = index * 0.9;

                    gsap.set(card, {
                        x: entryDistance,
                        y: 24,
                        z: -40,
                        rotationY: -17,
                        rotationX: 2.5,
                        rotationZ: -1.5,
                        scale: 0.9,
                        autoAlpha: 0,
                        transformOrigin: '50% 50%',
                        filter: 'brightness(.76)',
                    });
                    if (image) gsap.set(image, { scale: 1.12, filter: 'saturate(.84)' });
                    if (title) gsap.set(title, { y: 18, autoAlpha: 0 });

                    sequence.to(card, {
                        x: 0,
                        y: 0,
                        z: -18,
                        rotationY: -7,
                        rotationX: 1.8,
                        rotationZ: -0.8,
                        scale: 0.985,
                        autoAlpha: 1,
                        filter: 'brightness(1)',
                        duration: 0.8,
                        ease: 'power3.out',
                    }, beat);
                    if (image) sequence.to(image, { scale: 1.04, filter: 'saturate(1.08)', duration: 0.8, ease: 'power2.out' }, beat);
                    if (title) sequence.to(title, { y: 0, autoAlpha: 1, duration: 0.45, ease: 'power2.out' }, beat + 0.18);
                });

                return () => {
                    sequence.scrollTrigger?.kill();
                    sequence.kill();
                    gsap.set(portfolioCards, { clearProps: 'transform' });
                    portfolioRail.style.perspective = previousPerspective;
                    portfolioRail.style.transformStyle = previousTransformStyle;
                };
            };

            portfolioMotion.add('(min-width: 769px)', () => setupPortfolioRail(Math.min(portfolioViewport.clientWidth * 0.48, 560)));
            portfolioMotion.add('(max-width: 768px)', () => setupPortfolioRail(Math.min(portfolioViewport.clientWidth * 0.82, 560)));
            hoverCleanups.push(() => portfolioMotion.revert());
        }

        const headings = gsap.utils.toArray<HTMLElement>(
            '[data-gsap-heading]',
            root,
        );

        headings.forEach((heading) => {
            gsap.fromTo(
                heading,
                {
                    autoAlpha: 0,
                    y: 34,
                    clipPath: 'inset(0 0 100% 0)',
                },
                {
                    autoAlpha: 1,
                    y: 0,
                    clipPath: 'inset(0 0 0% 0)',
                    duration: 1.05,
                    ease: 'power3.out',
                    scrollTrigger: {
                        trigger: heading,
                        start: 'top 88%',
                        once: true,
                    },
                },
            );
        });

        const grids = gsap.utils.toArray<HTMLElement>(
            '[data-gsap-grid]',
            root,
        );

        grids.forEach((grid) => {
            const cards = gsap.utils.toArray<HTMLElement>(
                '[data-gsap-card]',
                grid,
            );

            if (!cards.length) {
                return;
            }

            gsap.fromTo(
                cards,
                {
                    autoAlpha: 0,
                    y: 62,
                    rotateX: 5,
                    scale: 0.965,
                    filter: 'blur(8px)',
                    transformPerspective: 900,
                    transformOrigin: '50% 100%',
                },
                {
                    autoAlpha: 1,
                    y: 0,
                    rotateX: 0,
                    scale: 1,
                    filter: 'blur(0px)',
                    duration: 0.95,
                    stagger: 0.12,
                    ease: 'power3.out',
                    // Keep blur(0) inline after completion; the global reveal CSS
                    // still applies blur(5px) when this property is cleared.
                    onComplete: () => {
                        cards.forEach((card) => card.classList.add('is-visible'));
                    },
                    scrollTrigger: {
                        trigger: grid,
                        start: 'top 86%',
                        once: true,
                    },
                },
            );
        });

        const parallaxImages = gsap.utils.toArray<HTMLElement>(
            '[data-gsap-parallax]',
            root,
        );

        parallaxImages.forEach((image) => {
            const trigger = image.closest<HTMLElement>('[data-gsap-card]');

            gsap.fromTo(
                image,
                {
                    yPercent: -5,
                    scale: 1.1,
                },
                {
                    yPercent: 5,
                    scale: 1.035,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: trigger ?? image,
                        start: 'top bottom',
                        end: 'bottom top',
                        scrub: 0.9,
                    },
                },
            );
        });

        const hoverTargets = gsap.utils.toArray<HTMLElement>(
            '[data-gsap-hover]',
            root,
        );

        hoverTargets.forEach((target) => {
            const handlePointerEnter = (): void => {
                gsap.to(target, {
                    filter: 'brightness(1.08)',
                    duration: 0.28,
                    ease: 'power2.out',
                    overwrite: 'auto',
                });
            };

            const handlePointerLeave = (): void => {
                gsap.to(target, {
                    filter: 'brightness(1)',
                    duration: 0.38,
                    ease: 'power2.out',
                    overwrite: 'auto',
                });
            };

            target.addEventListener('pointerenter', handlePointerEnter);
            target.addEventListener('pointerleave', handlePointerLeave);
            hoverCleanups.push(() => {
                target.removeEventListener('pointerenter', handlePointerEnter);
                target.removeEventListener('pointerleave', handlePointerLeave);
            });
        });

        const cta = root.querySelector<HTMLElement>('[data-gsap-cta]');

        if (cta) {
            gsap.fromTo(
                cta,
                {
                    clipPath: 'inset(7% 5% 7% 5% round 40px)',
                },
                {
                    clipPath: 'inset(0% 0% 0% 0% round 40px)',
                    duration: 1.15,
                    ease: 'power3.out',
                    scrollTrigger: {
                        trigger: cta,
                        start: 'top 92%',
                        once: true,
                    },
                },
            );
        }

        ScrollTrigger.refresh();
    }, root);

    window.addEventListener(
        'pagehide',
        () => {
            hoverCleanups.forEach((cleanup) => cleanup());
            context.revert();
        },
        { once: true },
    );

    window.addEventListener(
        'load',
        () => {
            ScrollTrigger.refresh();
        },
        { once: true },
    );
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeHomeMotion, {
        once: true,
    });
} else {
    initializeHomeMotion();
}
