<?php include 'includes/header.php'; ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
<script src="https://unpkg.com/@studio-freight/lenis@1.0.29/dist/lenis.min.js"></script>
<script src="https://unpkg.com/split-type"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.7.0/vanilla-tilt.min.js"></script>

<style type="text/tailwindcss">
    /* CORE THEME STYLES */
    body::-webkit-scrollbar { display: none; }
    body { 
        -ms-overflow-style: none; 
        scrollbar-width: none; 
        @apply bg-dark text-white; /* Replaced #050505 */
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
            @apply bg-primary; /* Replaced #D19000 */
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
        @apply bg-secondary; /* Replaced #000 */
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
    
    /* MAGNETIC BUTTONS */
    .magnetic-wrap { display: inline-block; }
    .magnetic-area { display: inline-block; transition: transform 0.3s ease-out; }

    /* PARTNER LOGO FILTER */
    .partner-logo { filter: grayscale(100%) brightness(200%); transition: all 0.5s; opacity: 0.6; }
    .partner-logo:hover { filter: grayscale(0%) brightness(100%); opacity: 1; }

    /* PATTERN DOTS (Used in CTA & Testimonials) */
    .pattern-dots {
        /* Using theme color for the dots */
        background-image: radial-gradient(theme('colors.accent') 1px, transparent 1px);
        background-size: 30px 30px;
    }
</style>

<script>document.body.classList.add('preloader-active');</script>

<div class="cursor-dot hidden md:block"></div>
<div class="cursor-outline hidden md:block"></div>

<div class="preloader-overlay">
    <div class="text-center">
        <h1 class="text-4xl md:text-8xl font-bold text-white mb-2">ALLIANCES</h1>
        <div class="w-full h-1 bg-accent rounded overflow-hidden">
            <div class="h-full bg-primary" id="loader-bar" style="width:0%"></div>
        </div>
    </div>
</div>

<div id="smooth-wrapper">
    <div id="smooth-content">

        <section class="relative h-[70vh] flex items-center justify-center overflow-hidden bg-secondary">
            <div class="absolute inset-0 z-0">
                <img src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?ixlib=rb-4.0.3&auto=format&fit=crop&w=1932&q=80"
                    class="w-full h-full object-cover opacity-40 hero-bg-image scale-110" alt="Handshake">
                <div class="absolute inset-0 bg-gradient-to-b from-secondary/20 via-secondary/50 to-dark"></div>
            </div>

            <div class="container mx-auto px-4 relative z-10 text-center">
                <div class="text-xs md:text-sm text-primary uppercase tracking-[0.3em] mb-4 opacity-0 gs-fade-up">
                    <ul>
                        <li class="inline"><a href="index.php"
                                class="hover:text-white transition-colors cursor-trigger">Home</a></li>
                        <li class="inline mx-2">•</li>
                        <li class="inline">Our Partners</li>
                    </ul>
                </div>
                <h1 class="text-5xl md:text-7xl lg:text-8xl font-black text-white mb-6 split-text">
                    STRATEGIC <br>
                    <span
                        class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-yellow-100">SYNERGY</span>
                </h1>
                <p class="text-gray-300 text-lg md:text-xl max-w-2xl mx-auto opacity-0 gs-fade-up" data-delay="1">
                    Building a network of excellence to deliver unparalleled real estate solutions.
                </p>
            </div>
        </section>

        <section class="py-24 bg-dark border-b border-white/5">
            <div class="container mx-auto px-4">
                <div class="max-w-4xl mx-auto text-center">
                    <h2 class="text-3xl md:text-5xl font-bold text-white mb-8 gs-fade-up">The Foundation of Success</h2>
                    <p class="text-lg text-gray-400 leading-relaxed gs-fade-up" data-delay="0.1">
                        At <span class="text-white font-bold">Keyhouse</span>, we believe that strong partnerships are
                        the bedrock of exceptional service. By collaborating with industry leaders—from developers to
                        financial institutions—we create an ecosystem that empowers our clients to make decisions with
                        absolute confidence.
                    </p>
                    <div class="w-24 h-1 bg-primary mx-auto mt-12 gs-slide-right"></div>
                </div>
            </div>
        </section>

        <section class="py-24 bg-secondary relative">
            <div class="absolute top-0 right-0 w-96 h-96 bg-primary rounded-full filter blur-[150px] opacity-10"></div>

            <div class="container mx-auto px-4 relative z-10">
                <div class="mb-16">
                    <h4 class="text-primary font-bold tracking-widest uppercase mb-2 gs-fade-up">Network</h4>
                    <h2 class="text-4xl md:text-5xl font-bold text-white gs-fade-up">Featured Partners</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div class="tilt-card cursor-trigger" data-tilt data-tilt-max="10" data-tilt-speed="400"
                        data-tilt-glare data-tilt-max-glare="0.1">
                        <div
                            class="bg-accent border border-white/10 rounded-2xl overflow-hidden h-full hover:border-primary/50 transition-colors duration-300">
                            <div
                                class="h-48 bg-accent/50 flex items-center justify-center p-6 relative overflow-hidden group">
                                <div
                                    class="absolute inset-0 bg-primary opacity-0 group-hover:opacity-10 transition-opacity duration-500">
                                </div>
                                <img src="https://images.unsplash.com/photo-1599305445671-ac291c95aaa9?ixlib=rb-4.0.3&auto=format&fit=crop&w=1169&q=80"
                                    alt="Elite" class="h-20 object-contain filter invert opacity-80">
                            </div>
                            <div class="p-8">
                                <h3 class="text-xl font-bold text-white mb-3">Elite Properties</h3>
                                <p class="text-gray-500 mb-6 text-sm">Leading luxury real estate developers with over 20
                                    years of experience in creating premium spaces.</p>
                                <div class="flex items-center text-xs text-primary font-bold uppercase tracking-widest">
                                    <i class="fas fa-globe mr-2"></i> Pan-India Presence
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tilt-card cursor-trigger" data-tilt data-tilt-max="10" data-tilt-speed="400"
                        data-tilt-glare data-tilt-max-glare="0.1">
                        <div
                            class="bg-accent border border-white/10 rounded-2xl overflow-hidden h-full hover:border-primary/50 transition-colors duration-300">
                            <div
                                class="h-48 bg-accent/50 flex items-center justify-center p-6 relative overflow-hidden group">
                                <div
                                    class="absolute inset-0 bg-primary opacity-0 group-hover:opacity-10 transition-opacity duration-500">
                                </div>
                                <img src="https://images.unsplash.com/photo-1560179707-f14e90ef3623?ixlib=rb-4.0.3&auto=format&fit=crop&w=1173&q=80"
                                    alt="GreenBuild" class="h-20 object-contain filter invert opacity-80">
                            </div>
                            <div class="p-8">
                                <h3 class="text-xl font-bold text-white mb-3">GreenBuild Developers</h3>
                                <p class="text-gray-500 mb-6 text-sm">Sustainable development specialists focused on
                                    eco-friendly construction and green certifications.</p>
                                <div class="flex items-center text-xs text-primary font-bold uppercase tracking-widest">
                                    <i class="fas fa-leaf mr-2"></i> Eco-Certified
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tilt-card cursor-trigger" data-tilt data-tilt-max="10" data-tilt-speed="400"
                        data-tilt-glare data-tilt-max-glare="0.1">
                        <div
                            class="bg-accent border border-white/10 rounded-2xl overflow-hidden h-full hover:border-primary/50 transition-colors duration-300">
                            <div
                                class="h-48 bg-accent/50 flex items-center justify-center p-6 relative overflow-hidden group">
                                <div
                                    class="absolute inset-0 bg-primary opacity-0 group-hover:opacity-10 transition-opacity duration-500">
                                </div>
                                <img src="https://images.unsplash.com/photo-1551830893-b57bfc0f43e9?ixlib=rb-4.0.3&auto=format&fit=crop&w=1170&q=80"
                                    alt="Urban" class="h-20 object-contain filter invert opacity-80">
                            </div>
                            <div class="p-8">
                                <h3 class="text-xl font-bold text-white mb-3">Urban Spaces</h3>
                                <p class="text-gray-500 mb-6 text-sm">Innovative urban planning and architecture firm
                                    creating modern, functional living spaces.</p>
                                <div class="flex items-center text-xs text-primary font-bold uppercase tracking-widest">
                                    <i class="fas fa-building mr-2"></i> Metro Focus
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tilt-card cursor-trigger" data-tilt data-tilt-max="10" data-tilt-speed="400"
                        data-tilt-glare data-tilt-max-glare="0.1">
                        <div
                            class="bg-accent border border-white/10 rounded-2xl overflow-hidden h-full hover:border-primary/50 transition-colors duration-300">
                            <div
                                class="h-48 bg-accent/50 flex items-center justify-center p-6 relative overflow-hidden group">
                                <div
                                    class="absolute inset-0 bg-primary opacity-0 group-hover:opacity-10 transition-opacity duration-500">
                                </div>
                                <img src="https://images.unsplash.com/photo-1556228453-efd6c1ff04f6?ixlib=rb-4.0.3&auto=format&fit=crop&w=1170&q=80"
                                    alt="SecureHome" class="h-20 object-contain filter invert opacity-80">
                            </div>
                            <div class="p-8">
                                <h3 class="text-xl font-bold text-white mb-3">SecureHome Finance</h3>
                                <p class="text-gray-500 mb-6 text-sm">Premier mortgage and financing partner offering
                                    competitive rates and personalized home loan solutions.</p>
                                <div class="flex items-center text-xs text-primary font-bold uppercase tracking-widest">
                                    <i class="fas fa-coins mr-2"></i> Finance
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tilt-card cursor-trigger" data-tilt data-tilt-max="10" data-tilt-speed="400"
                        data-tilt-glare data-tilt-max-glare="0.1">
                        <div
                            class="bg-accent border border-white/10 rounded-2xl overflow-hidden h-full hover:border-primary/50 transition-colors duration-300">
                            <div
                                class="h-48 bg-accent/50 flex items-center justify-center p-6 relative overflow-hidden group">
                                <div
                                    class="absolute inset-0 bg-primary opacity-0 group-hover:opacity-10 transition-opacity duration-500">
                                </div>
                                <img src="https://images.unsplash.com/photo-1556228578-8c89e6adf883?ixlib=rb-4.0.3&auto=format&fit=crop&w=1169&q=80"
                                    alt="Legal" class="h-20 object-contain filter invert opacity-80">
                            </div>
                            <div class="p-8">
                                <h3 class="text-xl font-bold text-white mb-3">LegalAssure Partners</h3>
                                <p class="text-gray-500 mb-6 text-sm">Expert legal consultants specializing in real
                                    estate transactions, documentation, and regulatory compliance.</p>
                                <div class="flex items-center text-xs text-primary font-bold uppercase tracking-widest">
                                    <i class="fas fa-gavel mr-2"></i> Legal
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tilt-card cursor-trigger" data-tilt data-tilt-max="10" data-tilt-speed="400"
                        data-tilt-glare data-tilt-max-glare="0.1">
                        <div
                            class="bg-accent border border-white/10 rounded-2xl overflow-hidden h-full hover:border-primary/50 transition-colors duration-300">
                            <div
                                class="h-48 bg-accent/50 flex items-center justify-center p-6 relative overflow-hidden group">
                                <div
                                    class="absolute inset-0 bg-primary opacity-0 group-hover:opacity-10 transition-opacity duration-500">
                                </div>
                                <img src="https://images.unsplash.com/photo-1551830893-39d13f8622bd?ixlib=rb-4.0.3&auto=format&fit=crop&w=1170&q=80"
                                    alt="Care" class="h-20 object-contain filter invert opacity-80">
                            </div>
                            <div class="p-8">
                                <h3 class="text-xl font-bold text-white mb-3">PropertyCare Services</h3>
                                <p class="text-gray-500 mb-6 text-sm">Comprehensive property management and maintenance
                                    services for residential and commercial properties.</p>
                                <div class="flex items-center text-xs text-primary font-bold uppercase tracking-widest">
                                    <i class="fas fa-tools mr-2"></i> Management
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-24 bg-dark">
            <div class="container mx-auto px-4">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-bold text-white mb-4 gs-fade-up">Client Benefits</h2>
                    <p class="text-gray-500">How our ecosystem creates value for you</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="bg-secondary p-8 border border-white/5 rounded-xl hover:border-primary transition-all duration-300 gs-fade-up"
                        data-delay="0.1">
                        <div class="flex items-start">
                            <div
                                class="w-14 h-14 bg-accent rounded-full flex items-center justify-center text-primary mr-6 shrink-0 border border-white/10">
                                <i class="fas fa-handshake text-2xl"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white mb-2">Comprehensive Solutions</h3>
                                <p class="text-gray-500">End-to-end support ranging from financing to legal services,
                                    ensuring a seamless transaction lifecycle.</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-secondary p-8 border border-white/5 rounded-xl hover:border-primary transition-all duration-300 gs-fade-up"
                        data-delay="0.2">
                        <div class="flex items-start">
                            <div
                                class="w-14 h-14 bg-accent rounded-full flex items-center justify-center text-primary mr-6 shrink-0 border border-white/10">
                                <i class="fas fa-award text-2xl"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white mb-2">Quality Assurance</h3>
                                <p class="text-gray-500">We partner only with industry leaders who maintain the highest
                                    standards of quality and professionalism.</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-secondary p-8 border border-white/5 rounded-xl hover:border-primary transition-all duration-300 gs-fade-up"
                        data-delay="0.3">
                        <div class="flex items-start">
                            <div
                                class="w-14 h-14 bg-accent rounded-full flex items-center justify-center text-primary mr-6 shrink-0 border border-white/10">
                                <i class="fas fa-clock text-2xl"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white mb-2">Streamlined Process</h3>
                                <p class="text-gray-500">Established communication channels ensure swift coordination
                                    and timely completion of all procedures.</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-secondary p-8 border border-white/5 rounded-xl hover:border-primary transition-all duration-300 gs-fade-up"
                        data-delay="0.4">
                        <div class="flex items-start">
                            <div
                                class="w-14 h-14 bg-accent rounded-full flex items-center justify-center text-primary mr-6 shrink-0 border border-white/10">
                                <i class="fas fa-shield-alt text-2xl"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white mb-2">Trust & Reliability</h3>
                                <p class="text-gray-500">Count on vetted partners who share our commitment to integrity,
                                    transparency, and client satisfaction.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-24 bg-secondary relative overflow-hidden">
            <div class="absolute inset-0 opacity-10 pattern-dots"></div>

            <div class="container mx-auto px-4 relative z-10">
                <div class="text-center mb-12">
                    <h2 class="text-4xl font-bold text-white mb-4">Partner Voices</h2>
                    <div class="w-20 h-1 bg-primary mx-auto"></div>
                </div>

                <div class="swiper partnerTestimonialSwiper max-w-4xl mx-auto">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="bg-accent p-10 rounded-2xl border border-white/10 text-center">
                                <div class="mb-6 flex justify-center">
                                    <div class="w-20 h-20 rounded-full border-2 border-primary p-1">
                                        <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=687&q=80"
                                            class="w-full h-full rounded-full object-cover filter grayscale">
                                    </div>
                                </div>
                                <h4 class="text-xl font-bold text-white">Robert Chen</h4>
                                <p class="text-primary text-sm uppercase tracking-widest mb-6">CEO, Elite Properties</p>
                                <p class="text-gray-400 italic text-lg leading-relaxed">
                                    "Working with Keyhouse has been a game-changer. Their market insights and
                                    client-centric approach have helped us deliver properties that truly meet buyer
                                    expectations."
                                </p>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="bg-accent p-10 rounded-2xl border border-white/10 text-center">
                                <div class="mb-6 flex justify-center">
                                    <div class="w-20 h-20 rounded-full border-2 border-primary p-1">
                                        <img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=761&q=80"
                                            class="w-full h-full rounded-full object-cover filter grayscale">
                                    </div>
                                </div>
                                <h4 class="text-xl font-bold text-white">Priya Sharma</h4>
                                <p class="text-primary text-sm uppercase tracking-widest mb-6">Director, GreenBuild</p>
                                <p class="text-gray-400 italic text-lg leading-relaxed">
                                    "Keyhouse understands the importance of sustainable development. Their team has been
                                    instrumental in connecting us with environmentally-conscious buyers."
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-pagination mt-8"></div>
                </div>
            </div>
        </section>

        <section class="py-16 bg-dark border-t border-white/10">
            <div class="container mx-auto px-4">
                <div class="swiper partnerLogoSwiper">
                    <div class="swiper-wrapper items-center">
                        <div class="swiper-slide flex justify-center"><img
                                src="https://images.unsplash.com/photo-1599305445671-ac291c95aaa9?auto=format&fit=crop&w=200&q=80"
                                class="h-12 object-contain partner-logo"></div>
                        <div class="swiper-slide flex justify-center"><img
                                src="https://images.unsplash.com/photo-1560179707-f14e90ef3623?auto=format&fit=crop&w=200&q=80"
                                class="h-12 object-contain partner-logo"></div>
                        <div class="swiper-slide flex justify-center"><img
                                src="https://images.unsplash.com/photo-1551830893-b57bfc0f43e9?auto=format&fit=crop&w=200&q=80"
                                class="h-12 object-contain partner-logo"></div>
                        <div class="swiper-slide flex justify-center"><img
                                src="https://images.unsplash.com/photo-1556228453-efd6c1ff04f6?auto=format&fit=crop&w=200&q=80"
                                class="h-12 object-contain partner-logo"></div>
                        <div class="swiper-slide flex justify-center"><img
                                src="https://images.unsplash.com/photo-1556228578-8c89e6adf883?auto=format&fit=crop&w=200&q=80"
                                class="h-12 object-contain partner-logo"></div>
                        <div class="swiper-slide flex justify-center"><img
                                src="https://images.unsplash.com/photo-1551830893-39d13f8622bd?auto=format&fit=crop&w=200&q=80"
                                class="h-12 object-contain partner-logo"></div>
                    </div>
                </div>
            </div>
        </section>

        <section class="h-[60vh] flex items-center justify-center bg-primary relative overflow-hidden">
            <div class="absolute inset-0 opacity-10 pattern-dots"></div>
            <div class="text-center z-10 px-4">
                <h2
                    class="text-black text-3xl md:text-6xl font-black mb-8 uppercase leading-none mix-blend-overlay opacity-80 cursor-trigger">
                    Join The Elite
                </h2>
                <div class="magnetic-wrap cursor-trigger">
                    <a href="contact.php"
                        class="magnetic-area inline-block bg-secondary text-white px-12 py-5 rounded-full text-lg font-bold uppercase tracking-wider hover:bg-white hover:text-secondary hover:scale-110 transition-all duration-300">
                        Partner With Us
                    </a>
                </div>
            </div>
        </section>

    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        // 1. REGISTER GSAP
        gsap.registerPlugin(ScrollTrigger);

        // 2. PRELOADER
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
            // 4. HERO ANIMATION
            try {
                const splitText = document.querySelectorAll('.split-text');
                if (splitText.length > 0) {
                    const typeSplit = new SplitType('.split-text', { types: 'lines, words' });
                    gsap.from(typeSplit.words, {
                        y: '100%', opacity: 0, duration: 1, stagger: 0.05, ease: 'power3.out', delay: 1.5
                    });
                }
            } catch (err) { console.log("SplitText error:", err); }

            // Parallax Bg
            gsap.to(".hero-bg-image", {
                scale: 1, scrollTrigger: { trigger: "section", start: "top top", end: "bottom top", scrub: true }
            });

            // 5. STAGGER REVEALS
            gsap.utils.toArray('.gs-fade-up').forEach(el => {
                let delay = el.getAttribute('data-delay') || 0;
                gsap.from(el, {
                    y: 50, opacity: 0, duration: 0.8, delay: delay, ease: "power2.out",
                    scrollTrigger: { trigger: el, start: "top 90%" }
                });
            });

            gsap.utils.toArray('.gs-slide-right').forEach(el => {
                let delay = el.getAttribute('data-delay') || 0;
                gsap.from(el, {
                    width: 0, duration: 1, ease: "power2.out",
                    scrollTrigger: { trigger: el, start: "top 85%" }
                });
            });

            // 6. CARD STAGGER
            gsap.from(".tilt-card", {
                y: 50, opacity: 0, duration: 0.8, stagger: 0.1, ease: "back.out(1.7)",
                scrollTrigger: { trigger: ".tilt-card", start: "top 85%" }
            });

            // 7. SWIPER INIT
            if (typeof Swiper !== 'undefined') {
                new Swiper(".partnerLogoSwiper", {
                    slidesPerView: 2, spaceBetween: 30, loop: true,
                    autoplay: { delay: 1500, disableOnInteraction: false },
                    breakpoints: {
                        640: { slidesPerView: 3, spaceBetween: 20 },
                        768: { slidesPerView: 4, spaceBetween: 40 },
                        1024: { slidesPerView: 5, spaceBetween: 50 },
                    },
                });

                new Swiper(".partnerTestimonialSwiper", {
                    slidesPerView: 1, spaceBetween: 30, loop: true,
                    autoplay: { delay: 5000 },
                    pagination: { el: ".swiper-pagination", clickable: true },
                });
            }

            // 8. CUSTOM CURSOR
            const cursorDot = document.querySelector('.cursor-dot');
            const cursorOutline = document.querySelector('.cursor-outline');
            if (cursorDot && cursorOutline) {
                window.addEventListener("mousemove", (e) => {
                    gsap.set(cursorDot, { x: e.clientX, y: e.clientY });
                    gsap.to(cursorOutline, { x: e.clientX, y: e.clientY, duration: 0.2 });
                });
                document.querySelectorAll('a, button, input, .cursor-trigger').forEach(el => {
                    el.addEventListener('mouseenter', () => document.body.classList.add('hovering'));
                    el.addEventListener('mouseleave', () => document.body.classList.remove('hovering'));
                });
            }

            // 9. MAGNETIC BUTTONS
            const magnets = document.querySelectorAll('.magnetic-area');
            magnets.forEach((magnet) => {
                magnet.addEventListener('mousemove', (e) => {
                    const position = magnet.getBoundingClientRect();
                    const x = e.clientX - position.left - position.width / 2;
                    const y = e.clientY - position.top - position.height / 2;
                    gsap.to(magnet, { x: x * 0.3, y: y * 0.3, duration: 0.3, ease: "power2.out" });
                });
                magnet.addEventListener('mouseleave', (e) => {
                    gsap.to(magnet, { x: 0, y: 0, duration: 0.5, ease: "elastic.out(1, 0.3)" });
                });
            });

            setTimeout(removePreloader, 500);

        } catch (e) {
            console.error("Animation script error:", e);
            removePreloader();
        }
    });
</script>

<?php include 'includes/footer.php'; ?>