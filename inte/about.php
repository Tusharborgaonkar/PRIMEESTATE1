<?php include 'includes/header.php'; ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
<script src="https://unpkg.com/@studio-freight/lenis@1.0.29/dist/lenis.min.js"></script> 
<script src="https://unpkg.com/split-type"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.7.0/vanilla-tilt.min.js"></script>

<style type="text/tailwindcss">
    /* CORE STYLES FROM INDEX */
    body::-webkit-scrollbar { display: none; }
    body { 
        -ms-overflow-style: none; 
        scrollbar-width: none; 
        @apply bg-secondary text-white; 
    }
    
 /* Marquee Animation */
    .marquee-container { overflow: hidden; white-space: nowrap; }
    .marquee-content { display: inline-block; animation: scroll 20s linear infinite; }
    @keyframes scroll { from { transform: translateX(0); } to { transform: translateX(-50%); } }

    /* CUSTOM CURSOR */
    @media (min-width: 768px) {
        .cursor-dot, .cursor-outline {
            position: fixed; top: 0; left: 0; transform: translate(-50%, -50%);
            border-radius: 50%; z-index: 9999; pointer-events: none;
        }
        .cursor-dot { 
            width: 8px; height: 8px; 
            @apply bg-primary; 
        }
        .cursor-outline { 
            width: 40px; height: 40px; 
            border: 1px solid theme('colors.primary'); 
            opacity: 0.5;
            transition: width 0.2s, height 0.2s; 
        }
        body.hovering .cursor-outline { 
            width: 80px; height: 80px; 
            background-color: rgba(255,255,255,0.1); 
            border-color: transparent; 
        }
    }

    /* PRELOADER */
    .preloader-overlay {
        position: fixed; inset: 0; 
        @apply bg-secondary; 
        z-index: 10000;
        display: flex; justify-content: center; align-items: center;
        animation: safetyFadeOut 0.5s ease-in-out 3s forwards; 
        pointer-events: all;
    }
    .preloader-active .preloader-overlay { animation: none; }
    @keyframes safetyFadeOut { to { opacity: 0; visibility: hidden; pointer-events: none; } }

    /* UTILS */
    .char { transform: translateY(115%); transition: transform 0.5s; }
    .word { overflow: hidden; display: inline-block; vertical-align: bottom; }
    
    /* REVEAL MASKS */
    .reveal-image-mask {
        clip-path: polygon(0 0, 0 0, 0 100%, 0% 100%);
         transition: clip-path 1.2s cubic-bezier(0.77, 0, 0.175, 1);
    }
    .reveal-image-mask.visible { clip-path: polygon(0 0, 100% 0, 100% 100%, 0 100%); }

    /* MAGNETIC BUTTONS */
    .magnetic-wrap { display: inline-block; }
    .magnetic-area { display: inline-block; transition: transform 0.3s ease-out; }
    
    /* PATTERN DOTS (Used in CTA) */
    .pattern-dots {
        background-image: radial-gradient(theme('colors.secondary') 1px, transparent 1px);
        background-size: 20px 20px;
    }
</style>

<script>document.body.classList.add('preloader-active');</script>

<div class="cursor-dot hidden md:block"></div>
<div class="cursor-outline hidden md:block"></div>

<div class="preloader-overlay">
    <div class="text-center">
        <h1 class="text-4xl md:text-8xl font-bold text-white mb-2">OUR STORY</h1>
        <div class="w-full h-1 bg-accent rounded overflow-hidden">
            <div class="h-full bg-primary" id="loader-bar" style="width:0%"></div>
        </div>
    </div>
</div>

<div id="smooth-wrapper">
    <div id="smooth-content">

        <section class="relative h-[80vh] flex items-center justify-center overflow-hidden bg-secondary">
            <div class="absolute inset-0 z-0">
                <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80" 
                     class="w-full h-full object-cover opacity-40 hero-bg-image scale-125" alt="Architecture">
                <div class="absolute inset-0 bg-gradient-to-b from-secondary/20 via-secondary/50 to-secondary"></div>
            </div>
            
            <div class="relative z-10 text-center container mx-auto px-4">
                <p class="text-primary text-sm md:text-lg uppercase tracking-[0.5em] mb-6 split-text">Who We Are</p>
                <h1 class="text-5xl md:text-7xl lg:text-8xl font-black text-white leading-tight mb-8 split-text">
                    WE ARCHITECT <br> 
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-yellow-200">DREAMS</span>
                </h1>
                <p class="text-gray-300 text-lg md:text-xl max-w-2xl mx-auto opacity-0 gs-fade-up" data-delay="1">
                    Building legacies, one property at a time.
                </p>
            </div>
        </section>

        <section class="py-24 bg-secondary text-white overflow-hidden">
            <div class="container mx-auto px-4">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                    <div class="order-2 lg:order-1">
                        <div class="w-20 h-1 bg-primary mb-8 gs-slide-right"></div>
                        <h2 class="text-4xl md:text-5xl font-bold mb-8 leading-tight gs-fade-up">
                            More Than Just <br> Real Estate.
                        </h2>
                        <div class="prose prose-lg prose-invert text-gray-400 gs-fade-up">
                            <p class="mb-6">
                                At <span class="text-white font-bold">PrimeProperties</span>, every property tells a unique story. Whether you are a first-time buyer or a seasoned investor, we provide the white-glove service required to navigate the complex landscape of luxury real estate.
                            </p>
                            <p class="mb-6">
                                We don't just close deals; we build relationships. Our portfolio spans residential masterpieces and high-yield commercial assets, curated to match your specific financial and lifestyle goals.
                            </p>
                            
                            <div class="border-l-4 border-primary pl-6 py-2 my-8 bg-accent/50 rounded-r-lg">
                                <p class="text-sm text-gray-500 uppercase tracking-widest mb-1">RERA Registered</p>
                                <p class="font-mono text-primary">PRM/KA/RERA/1250/303/AG/240518/004772</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="order-1 lg:order-2 relative h-[600px] ">
                         <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=800&q=80" 
                              alt="Meeting" 
                              class="w-full h-full object-cover ">
                    </div>
                </div>
            </div>
        </section>

        <section class="py-24 bg-secondary">
            <div class="container mx-auto px-4">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-bold text-white mb-4 gs-fade-up">Why Choose Us</h2>
                    <div class="w-24 h-1 bg-primary mx-auto"></div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="p-8 border border-white/10 hover:border-primary transition-colors duration-300 group gs-fade-up">
                        <i class="fas fa-shield-alt text-4xl text-primary mb-6"></i>
                        <h3 class="text-xl font-bold text-white mb-3">RERA Certified</h3>
                        <p class="text-gray-500 group-hover:text-gray-300 transition-colors">Complete transparency and legal compliance in every transaction.</p>
                    </div>
                    <div class="p-8 border border-white/10 hover:border-primary transition-colors duration-300 group gs-fade-up" data-delay="0.1">
                        <i class="fas fa-users text-4xl text-primary mb-6"></i>
                        <h3 class="text-xl font-bold text-white mb-3">Expert Team</h3>
                        <p class="text-gray-500 group-hover:text-gray-300 transition-colors">Decades of combined experience at your disposal.</p>
                    </div>
                    <div class="p-8 border border-white/10 hover:border-primary transition-colors duration-300 group gs-fade-up" data-delay="0.2">
                        <i class="fas fa-chart-line text-4xl text-primary mb-6"></i>
                        <h3 class="text-xl font-bold text-white mb-3">Market Insight</h3>
                        <p class="text-gray-500 group-hover:text-gray-300 transition-colors">Data-driven valuations and investment analysis.</p>
                    </div>
                    <div class="p-8 border border-white/10 hover:border-primary transition-colors duration-300 group gs-fade-up">
                        <i class="fas fa-home text-4xl text-primary mb-6"></i>
                        <h3 class="text-xl font-bold text-white mb-3">Curated Portfolio</h3>
                        <p class="text-gray-500 group-hover:text-gray-300 transition-colors">Only the finest properties make it to our listings.</p>
                    </div>
                    <div class="p-8 border border-white/10 hover:border-primary transition-colors duration-300 group gs-fade-up" data-delay="0.1">
                        <i class="fas fa-handshake text-4xl text-primary mb-6"></i>
                        <h3 class="text-xl font-bold text-white mb-3">Long-term Vision</h3>
                        <p class="text-gray-500 group-hover:text-gray-300 transition-colors">We build relationships that last generations.</p>
                    </div>
                    <div class="p-8 border border-white/10 hover:border-primary transition-colors duration-300 group gs-fade-up" data-delay="0.2">
                        <i class="fas fa-award text-4xl text-primary mb-6"></i>
                        <h3 class="text-xl font-bold text-white mb-3">Award Winning</h3>
                        <p class="text-gray-500 group-hover:text-gray-300 transition-colors">Recognized globally for excellence in service.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-24 bg-accent">
            <div class="container mx-auto px-4">
                <div class="flex justify-between items-end mb-16">
                    <div>
                        <h4 class="text-primary font-bold tracking-widest uppercase mb-2 gs-fade-up">The Experts</h4>
                        <h2 class="text-4xl md:text-5xl font-bold text-white gs-fade-up">Leadership</h2>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <div class="tilt-card" data-tilt data-tilt-max="15" data-tilt-speed="400" data-tilt-glare data-tilt-max-glare="0.2">
                        <div class="relative overflow-hidden rounded-xl bg-secondary group">
                            <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=687&q=80" 
                                     class="w-full h-96 object-cover filter grayscale group-hover:grayscale-0 transition-all duration-500" alt="Sarah">
                            <div class="absolute bottom-0 left-0 w-full p-6 bg-gradient-to-t from-secondary to-transparent">
                                <h3 class="text-xl font-bold text-white">Sarah Johnson</h3>
                                <p class="text-primary text-sm font-bold uppercase tracking-wider">Founder & CEO</p>
                            </div>
                        </div>
                    </div>

                    <div class="tilt-card" data-tilt data-tilt-max="15" data-tilt-speed="400" data-tilt-glare data-tilt-max-glare="0.2">
                        <div class="relative overflow-hidden rounded-xl bg-secondary group">
                            <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=1170&q=80" 
                                     class="w-full h-96 object-cover filter grayscale group-hover:grayscale-0 transition-all duration-500" alt="Michael">
                            <div class="absolute bottom-0 left-0 w-full p-6 bg-gradient-to-t from-secondary to-transparent">
                                <h3 class="text-xl font-bold text-white">Michael Chen</h3>
                                <p class="text-primary text-sm font-bold uppercase tracking-wider">Senior Consultant</p>
                            </div>
                        </div>
                    </div>

                    <div class="tilt-card" data-tilt data-tilt-max="15" data-tilt-speed="400" data-tilt-glare data-tilt-max-glare="0.2">
                        <div class="relative overflow-hidden rounded-xl bg-secondary group">
                            <img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=761&q=80" 
                                     class="w-full h-96 object-cover filter grayscale group-hover:grayscale-0 transition-all duration-500" alt="Emily">
                            <div class="absolute bottom-0 left-0 w-full p-6 bg-gradient-to-t from-secondary to-transparent">
                                <h3 class="text-xl font-bold text-white">Emily Rodriguez</h3>
                                <p class="text-primary text-sm font-bold uppercase tracking-wider">Client Relations</p>
                            </div>
                        </div>
                    </div>

                    <div class="tilt-card" data-tilt data-tilt-max="15" data-tilt-speed="400" data-tilt-glare data-tilt-max-glare="0.2">
                        <div class="relative overflow-hidden rounded-xl bg-secondary group">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=687&q=80" 
                                     class="w-full h-96 object-cover filter grayscale group-hover:grayscale-0 transition-all duration-500" alt="David">
                            <div class="absolute bottom-0 left-0 w-full p-6 bg-gradient-to-t from-secondary to-transparent">
                                <h3 class="text-xl font-bold text-white">David Wilson</h3>
                                <p class="text-primary text-sm font-bold uppercase tracking-wider">Legal Head</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-16 bg-white overflow-hidden">
            <div class="container mx-auto px-4">
                <p class="text-center text-gray-400 text-sm uppercase tracking-widest mb-8">Trusted by Industry Leaders</p>
                <div class="swiper partnerSwiper w-full">
                    <div class="swiper-wrapper items-center">
                         <div class="swiper-slide flex justify-center"><img src="https://images.unsplash.com/photo-1599305445671-ac291c95aaa9?auto=format&fit=crop&w=200&q=80" class="h-12 object-contain grayscale hover:grayscale-0 transition-all opacity-70 hover:opacity-100"></div>
                         <div class="swiper-slide flex justify-center"><img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=800&q=80" class="h-12 object-contain grayscale hover:grayscale-0 transition-all opacity-70 hover:opacity-100"></div>
                         <div class="swiper-slide flex justify-center"><img src="https://images.unsplash.com/photo-1551830893-b57bfc0f43e9?auto=format&fit=crop&w=200&q=80" class="h-12 object-contain grayscale hover:grayscale-0 transition-all opacity-70 hover:opacity-100"></div>
                         <div class="swiper-slide flex justify-center"><img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=800&q=80" class="h-12 object-contain grayscale hover:grayscale-0 transition-all opacity-70 hover:opacity-100"></div>
                         <div class="swiper-slide flex justify-center"><img src="https://images.unsplash.com/photo-1556228578-8c89e6adf883?auto=format&fit=crop&w=200&q=80" class="h-12 object-contain grayscale hover:grayscale-0 transition-all opacity-70 hover:opacity-100"></div>
                         <div class="swiper-slide flex justify-center"><img src="https://images.unsplash.com/photo-1599305445671-ac291c95aaa9?auto=format&fit=crop&w=200&q=80" class="h-12 object-contain grayscale hover:grayscale-0 transition-all opacity-70 hover:opacity-100"></div>
                    </div>
                </div>
            </div>
        </section>

        <section class="h-[70vh] flex items-center justify-center bg-primary relative overflow-hidden">
            <div class="absolute inset-0 opacity-10 pattern-dots"></div> 
            <div class="text-center z-10 px-4">
                <h2 class="text-black text-4xl md:text-7xl font-black mb-12 uppercase leading-none cursor-trigger mix-blend-overlay opacity-80 hover:opacity-100 transition-opacity">
                    Let's Write <br> Your Story
                </h2>
                <div class="magnetic-wrap cursor-trigger">
                    <a href="contact.php" class="magnetic-area inline-block bg-secondary text-white px-16 py-6 rounded-full text-xl font-bold uppercase tracking-wider hover:bg-white hover:text-secondary hover:scale-110 transition-all duration-300">
                        Get In Touch
                    </a>
                </div>
            </div>
        </section>

    </div>
</div>


<script>
document.addEventListener("DOMContentLoaded", () => {
    // 1. REGISTER GSAP
    if (typeof gsap !== "undefined" && typeof ScrollTrigger !== "undefined") {
        gsap.registerPlugin(ScrollTrigger);
    }

    // 2. PRELOADER & SETUP
    function removePreloader() {
        const tl = gsap.timeline();
        tl.to("#loader-bar", { width: "100%", duration: 0.5 })
          .to(".preloader-overlay", { y: "-100%", duration: 1, ease: "power2.inOut" })
          .set("body", { className: "-=preloader-active" });
    }

    try {
        // 3. LENIS SMOOTH SCROLL (SAFE)
        let lenis;
        if (typeof Lenis !== "undefined") {
            lenis = new Lenis({ duration: 1.2, smooth: true });

            function raf(time) {
                lenis.raf(time);
                requestAnimationFrame(raf);
            }
            requestAnimationFrame(raf);
        } else {
            console.warn("Lenis is not defined – smooth scroll disabled on this page.");
        }

        // 4. TEXT SPLITTING (HERO)
        try {
            const splitText = document.querySelectorAll('.split-text');
            if (splitText.length > 0 && typeof SplitType !== "undefined") {
                const typeSplit = new SplitType('.split-text', { types: 'lines, words' });
                gsap.from(typeSplit.words, {
                    y: '100%', opacity: 0, duration: 1, stagger: 0.05, ease: 'power3.out', delay: 1.5
                });
            }
        } catch (err) { console.log("Text split error:", err); }

        // 5. PARALLAX HERO IMAGE
        if (typeof gsap !== "undefined" && typeof ScrollTrigger !== "undefined") {
            gsap.to(".hero-bg-image", {
                scale: 1,
                scrollTrigger: {
                    trigger: "section", start: "top top", end: "bottom top", scrub: true
                }
            });
        }

        // 6. IMAGE REVEAL (MASK)
        if (typeof ScrollTrigger !== "undefined") {
            gsap.utils.toArray('.reveal-image-trigger').forEach(trigger => {
                let image = trigger.querySelector('.reveal-image-mask');
                ScrollTrigger.create({
                    trigger: trigger,
                    start: "top 70%",
                    onEnter: () => image.classList.add('visible')
                });
            });
        }

        // 7. FADE UP ELEMENTS
        if (typeof gsap !== "undefined" && typeof ScrollTrigger !== "undefined") {
            gsap.utils.toArray('.gs-fade-up').forEach(element => {
                let delay = element.getAttribute('data-delay') || 0;
                gsap.from(element, {
                    y: 50, opacity: 0, duration: 1, delay: delay, ease: "power2.out",
                    scrollTrigger: { trigger: element, start: "top 85%" }
                });
            });

            // 8. SLIDE RIGHT LINES
            gsap.utils.toArray('.gs-slide-right').forEach(element => {
                gsap.from(element, {
                    width: 0, duration: 1, ease: "power2.out",
                    scrollTrigger: { trigger: element, start: "top 85%" }
                });
            });

            // 9. TEAM CARDS STAGGER
            gsap.from(".tilt-card", {
                y: 50, opacity: 0, duration: 0.8, stagger: 0.1, ease: "back.out(1.7)",
                scrollTrigger: { trigger: ".tilt-card", start: "top 85%" }
            });
        }

        // 10. MAGNETIC BUTTONS
        const magnets = document.querySelectorAll('.magnetic-area');
        magnets.forEach((magnet) => {
            magnet.addEventListener('mousemove', (e) => {
                const position = magnet.getBoundingClientRect();
                const x = e.clientX - position.left - position.width / 2;
                const y = e.clientY - position.top - position.height / 2;
                gsap.to(magnet, {x: x * 0.3, y: y * 0.3, duration: 0.3, ease: "power2.out"});
            });
            magnet.addEventListener('mouseleave', () => {
                gsap.to(magnet, {x: 0, y: 0, duration: 0.5, ease: "elastic.out(1, 0.3)"});
            });
        });

        // 11. CUSTOM CURSOR
        const cursorDot = document.querySelector('.cursor-dot');
        const cursorOutline = document.querySelector('.cursor-outline');
        if (cursorDot && cursorOutline && typeof gsap !== "undefined") {
            window.addEventListener("mousemove", (e) => {
                gsap.set(cursorDot, {x: e.clientX, y: e.clientY});
                gsap.to(cursorOutline, {x: e.clientX, y: e.clientY, duration: 0.2});
            });
            document.querySelectorAll('a, button, .cursor-trigger').forEach(el => {
                el.addEventListener('mouseenter', () => document.body.classList.add('hovering'));
                el.addEventListener('mouseleave', () => document.body.classList.remove('hovering'));
            });
        }

        // 12. SWIPER (Partners) – now safe
        if (typeof Swiper !== 'undefined') {
            new Swiper(".partnerSwiper", {
                slidesPerView: 2,
                spaceBetween: 30,
                loop: true,
                autoplay: { delay: 2500, disableOnInteraction: false },
                breakpoints: {
                    640: { slidesPerView: 3, spaceBetween: 20 },
                    768: { slidesPerView: 4, spaceBetween: 40 },
                    1024: { slidesPerView: 5, spaceBetween: 50 },
                },
            });
        } else {
            console.warn("Swiper not found – partner slider disabled.");
        }

        // Remove preloader
        setTimeout(removePreloader, 500);

    } catch (e) {
        console.error("Animation script error:", e);
        removePreloader();
    }
});
</script>


<?php include 'includes/footer.php'; ?>