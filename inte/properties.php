<?php include 'includes/header.php'; ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
<script src="https://unpkg.com/@studio-freight/lenis@1.0.29/dist/lenis.min.js"></script> 
<script src="https://unpkg.com/split-type"></script>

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
    
    /* REVEAL MASKS */
    .reveal-image-mask {
        clip-path: polygon(0 0, 0 0, 0 100%, 0% 100%); transition: clip-path 1.2s cubic-bezier(0.77, 0, 0.175, 1);
    }
    .reveal-image-mask.visible { clip-path: polygon(0 0, 100% 0, 100% 100%, 0 100%); }

    /* FORM ELEMENTS STYLING */
    /* Using @apply to map #111 to accent and #333 to white/20 */
    .custom-input {
        @apply bg-accent border border-white/20 text-white transition-all duration-300;
    }
    .custom-input:focus {
        border-color: theme('colors.primary');
        outline: none;
        box-shadow: 0 0 15px theme('colors.primary / 0.1'); /* Opacity syntax */
    }
    .custom-select {
        @apply bg-accent border border-white/20 text-white;
    }
    
    /* RANGE SLIDER */
    input[type=range] {
        -webkit-appearance: none; background: transparent;
    }
    input[type=range]::-webkit-slider-thumb {
        -webkit-appearance: none; height: 16px; width: 16px; border-radius: 50%;
        background: theme('colors.primary'); /* Replaced #D19000 */
        cursor: pointer; margin-top: -6px;
    }
    input[type=range]::-webkit-slider-runnable-track {
        width: 100%; height: 4px; cursor: pointer; 
        background: theme('colors.accent'); /* Replaced #333 */
        border-radius: 2px;
    }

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
        <h1 class="text-4xl md:text-8xl font-bold text-white mb-2">INVENTORY</h1>
        <div class="w-full h-1 bg-accent rounded overflow-hidden">
            <div class="h-full bg-primary" id="loader-bar" style="width:0%"></div>
        </div>
    </div>
</div>

<div id="smooth-wrapper">
    <div id="smooth-content">

        <section class="relative h-[60vh] flex items-center justify-center overflow-hidden bg-secondary">
            <div class="absolute inset-0 z-0">
                <img src="https://images.unsplash.com/photo-1486325212027-8081e485255e?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80" 
                     class="w-full h-full object-cover opacity-50 hero-bg-image scale-110" alt="Skyline">
                <div class="absolute inset-0 bg-gradient-to-b from-secondary/30 via-secondary/60 to-dark"></div>
            </div>
            
            <div class="container mx-auto px-4 relative z-10 text-center">
                <div class="text-xs md:text-sm text-primary uppercase tracking-[0.3em] mb-4 opacity-0 gs-fade-up">
                    <ul>
                        <li class="inline"><a href="index.php" class="hover:text-white transition-colors cursor-trigger">Home</a></li> 
                        <li class="inline mx-2">•</li>
                        <li class="inline">Properties List</li>
                    </ul>
                </div>
                <h1 class="text-5xl md:text-7xl lg:text-8xl font-black text-white mb-6 split-text">
                    CURATED <br> 
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-yellow-100">COLLECTION</span>
                </h1>
            </div>
        </section>

        <section class="py-16 bg-dark relative">
            <div class="container mx-auto px-4">
                <div class="flex flex-col lg:flex-row gap-12">
                    
                    <div class="lg:w-1/3">
                        <div class="sticky top-12 z-20 gs-slide-right" data-delay="0.2">
                            <div class="bg-accent border border-white/10 rounded-2xl p-8 shadow-2xl backdrop-blur-sm">
                                <h3 class="text-2xl font-bold text-white mb-6 flex items-center">
                                    <i class="fas fa-sliders-h text-primary mr-3"></i> Filter Assets
                                </h3>
                                
                                <form class="space-y-6">
                                    <div>
                                        <label class="block text-gray-500 text-xs font-bold uppercase tracking-widest mb-2">Keyword</label>
                                        <input type="text" placeholder="Address, ID, or Name..." class="w-full px-4 py-3 rounded-lg custom-input">
                                    </div>
                                    
                                    <div>
                                        <label class="block text-gray-500 text-xs font-bold uppercase tracking-widest mb-2">Location</label>
                                        <input type="text" placeholder="City or Neighborhood" class="w-full px-4 py-3 rounded-lg custom-input">
                                    </div>
                                    
                                    <div>
                                        <label class="block text-gray-500 text-xs font-bold uppercase tracking-widest mb-2 flex justify-between">
                                            <span>Radius</span>
                                            <span class="text-primary"><span id="distanceValue">50</span> miles</span>
                                        </label>
                                        <input type="range" min="1" max="100" value="50" class="w-full" id="distanceRange">
                                    </div>
                                    
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-gray-500 text-xs font-bold uppercase tracking-widest mb-2">Status</label>
                                            <select class="w-full px-4 py-3 rounded-lg custom-select">
                                                <option value="">Any</option>
                                                <option value="sale">For Sale</option>
                                                <option value="rent">For Rent</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-gray-500 text-xs font-bold uppercase tracking-widest mb-2">Type</label>
                                            <select class="w-full px-4 py-3 rounded-lg custom-select">
                                                <option value="">Any</option>
                                                <option value="apartment">Apartment</option>
                                                <option value="villa">Villa</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-gray-500 text-xs font-bold uppercase tracking-widest mb-2">Max Budget</label>
                                        <div class="flex items-center justify-between text-sm text-gray-400 mb-2">
                                            <span>₹0</span>
                                            <span class="text-white font-bold">₹3 Cr+</span>
                                        </div>
                                        <input type="range" min="0" max="30000000" value="30000000" class="w-full" id="priceRange">
                                    </div>
                                    
                                    <div class="pt-4 cursor-trigger">
                                        <button type="submit" class="w-full bg-primary text-secondary py-4 rounded-lg font-bold uppercase tracking-widest hover:bg-white transition-colors duration-300">
                                            Update Results
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <div class="lg:w-2/3">
                        <div class="bg-accent border border-white/10 rounded-xl p-6 mb-8 flex flex-col md:flex-row justify-between items-center gs-fade-up">
                            <div class="mb-4 md:mb-0">
                                <h2 class="text-xl font-bold text-white">Inventory List</h2>
                                <p class="text-gray-500 text-sm">3 properties found</p>
                            </div>
                            <div class="relative">
                                <select class="bg-black text-white px-4 py-2 border border-white/20 rounded-lg focus:outline-none focus:border-primary">
                                    <option>Newest Added</option>
                                    <option>Price: High to Low</option>
                                    <option>Price: Low to High</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="group bg-accent rounded-2xl overflow-hidden border border-white/5 hover:border-primary/50 transition-all duration-500 mb-8 gs-fade-up">
                            <div class="flex flex-col md:flex-row">
                                <div class="md:w-2/5 relative h-64 md:h-auto overflow-hidden reveal-image-trigger">
                                    <div class="absolute top-4 left-4 z-10 bg-primary text-secondary px-3 py-1 rounded font-bold text-xs uppercase tracking-wider">For Sale</div>
                                    <img src="https://images.unsplash.com/photo-1568605114967-8130f3a36994?ixlib=rb-4.0.3&auto=format&fit=crop&w=1170&q=80" 
                                         alt="DNR Highline" 
                                         class="w-full h-full object-cover reveal-image-mask transition-transform duration-700 group-hover:scale-110">
                                </div>
                                
                                <div class="md:w-3/5 p-8 relative">
                                    <div class="flex justify-between items-start mb-4">
                                        <div>
                                            <span class="text-gray-500 text-xs font-bold uppercase tracking-widest">Apartment</span>
                                            <h3 class="text-2xl font-bold text-white mt-1 group-hover:text-primary transition-colors">DNR Highline</h3>
                                            <p class="text-gray-400 text-sm mt-1 flex items-center">
                                                <i class="fas fa-map-marker-alt text-primary mr-2"></i> Okalipuram, Bangalore
                                            </p>
                                        </div>
                                        <span class="text-2xl font-bold text-primary">₹2.8 Cr</span>
                                    </div>
                                    
                                    <div class="grid grid-cols-4 gap-2 mb-6 py-4 border-y border-white/10">
                                        <div class="text-center">
                                            <i class="fas fa-bed text-gray-500 mb-1"></i>
                                            <p class="text-white text-sm font-bold">3</p>
                                        </div>
                                        <div class="text-center">
                                            <i class="fas fa-bath text-gray-500 mb-1"></i>
                                            <p class="text-white text-sm font-bold">3</p>
                                        </div>
                                        <div class="text-center">
                                            <i class="fas fa-car text-gray-500 mb-1"></i>
                                            <p class="text-white text-sm font-bold">2</p>
                                        </div>
                                        <div class="text-center">
                                            <i class="fas fa-expand text-gray-500 mb-1"></i>
                                            <p class="text-white text-sm font-bold">1850</p>
                                        </div>
                                    </div>
                                    
                                    <p class="text-gray-500 text-sm mb-6 line-clamp-2">
                                        Luxurious apartments in the heart of Bangalore with modern amenities, spacious rooms, and premium finishes.
                                    </p>
                                    
                                    <div class="flex justify-between items-center cursor-trigger">
                                        <span class="text-xs text-gray-600">Listed 9 months ago</span>
                                        <a href="#" class="inline-flex items-center text-white font-bold text-sm uppercase tracking-wider hover:text-primary transition-colors group-hover:translate-x-2 duration-300">
                                            View Details <i class="fas fa-arrow-right ml-2"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="group bg-accent rounded-2xl overflow-hidden border border-white/5 hover:border-primary/50 transition-all duration-500 mb-8 gs-fade-up">
                            <div class="flex flex-col md:flex-row">
                                <div class="md:w-2/5 relative h-64 md:h-auto overflow-hidden reveal-image-trigger">
                                    <div class="absolute top-4 left-4 z-10 bg-white text-black px-3 py-1 rounded font-bold text-xs uppercase tracking-wider">For Rent</div>
                                    <img src="https://images.unsplash.com/photo-1613977257363-707ba9348227?ixlib=rb-4.0.3&auto=format&fit=crop&w=1170&q=80" 
                                         alt="Prestige" 
                                         class="w-full h-full object-cover reveal-image-mask transition-transform duration-700 group-hover:scale-110">
                                </div>
                                <div class="md:w-3/5 p-8 relative">
                                    <div class="flex justify-between items-start mb-4">
                                        <div>
                                            <span class="text-gray-500 text-xs font-bold uppercase tracking-widest">Residences</span>
                                            <h3 class="text-2xl font-bold text-white mt-1 group-hover:text-primary transition-colors">Prestige Tech Park</h3>
                                            <p class="text-gray-400 text-sm mt-1 flex items-center">
                                                <i class="fas fa-map-marker-alt text-primary mr-2"></i> Marathahalli, Bangalore
                                            </p>
                                        </div>
                                        <span class="text-2xl font-bold text-primary">₹45k<span class="text-sm text-gray-500">/mo</span></span>
                                    </div>
                                    <div class="grid grid-cols-4 gap-2 mb-6 py-4 border-y border-white/10">
                                        <div class="text-center"><i class="fas fa-bed text-gray-500 mb-1"></i><p class="text-white text-sm font-bold">2</p></div>
                                        <div class="text-center"><i class="fas fa-bath text-gray-500 mb-1"></i><p class="text-white text-sm font-bold">2</p></div>
                                        <div class="text-center"><i class="fas fa-car text-gray-500 mb-1"></i><p class="text-white text-sm font-bold">1</p></div>
                                        <div class="text-center"><i class="fas fa-expand text-gray-500 mb-1"></i><p class="text-white text-sm font-bold">1200</p></div>
                                    </div>
                                    <div class="flex justify-between items-center cursor-trigger">
                                        <span class="text-xs text-gray-600">Listed 3 months ago</span>
                                        <a href="#" class="inline-flex items-center text-white font-bold text-sm uppercase tracking-wider hover:text-primary transition-colors group-hover:translate-x-2 duration-300">
                                            View Details <i class="fas fa-arrow-right ml-2"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="group bg-accent rounded-2xl overflow-hidden border border-white/5 hover:border-primary/50 transition-all duration-500 mb-8 gs-fade-up">
                            <div class="flex flex-col md:flex-row">
                                <div class="md:w-2/5 relative h-64 md:h-auto overflow-hidden reveal-image-trigger">
                                    <div class="absolute top-4 left-4 z-10 bg-primary text-secondary px-3 py-1 rounded font-bold text-xs uppercase tracking-wider">For Sale</div>
                                    <img src="https://images.unsplash.com/photo-1613490493576-7fde63acd811?ixlib=rb-4.0.3&auto=format&fit=crop&w=1170&q=80" 
                                         alt="Sobha" 
                                         class="w-full h-full object-cover reveal-image-mask transition-transform duration-700 group-hover:scale-110">
                                </div>
                                <div class="md:w-3/5 p-8 relative">
                                    <div class="flex justify-between items-start mb-4">
                                        <div>
                                            <span class="text-gray-500 text-xs font-bold uppercase tracking-widest">Villa</span>
                                            <h3 class="text-2xl font-bold text-white mt-1 group-hover:text-primary transition-colors">Sobha Dream Acres</h3>
                                            <p class="text-gray-400 text-sm mt-1 flex items-center">
                                                <i class="fas fa-map-marker-alt text-primary mr-2"></i> Sarjapur, Bangalore
                                            </p>
                                        </div>
                                        <span class="text-2xl font-bold text-primary">₹3.5 Cr</span>
                                    </div>
                                    <div class="grid grid-cols-4 gap-2 mb-6 py-4 border-y border-white/10">
                                        <div class="text-center"><i class="fas fa-bed text-gray-500 mb-1"></i><p class="text-white text-sm font-bold">4</p></div>
                                        <div class="text-center"><i class="fas fa-bath text-gray-500 mb-1"></i><p class="text-white text-sm font-bold">3</p></div>
                                        <div class="text-center"><i class="fas fa-car text-gray-500 mb-1"></i><p class="text-white text-sm font-bold">2</p></div>
                                        <div class="text-center"><i class="fas fa-expand text-gray-500 mb-1"></i><p class="text-white text-sm font-bold">2800</p></div>
                                    </div>
                                    <div class="flex justify-between items-center cursor-trigger">
                                        <span class="text-xs text-gray-600">Listed 6 months ago</span>
                                        <a href="#" class="inline-flex items-center text-white font-bold text-sm uppercase tracking-wider hover:text-primary transition-colors group-hover:translate-x-2 duration-300">
                                            View Details <i class="fas fa-arrow-right ml-2"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex justify-center mt-12 cursor-trigger">
                            <div class="flex space-x-2">
                                <button class="w-10 h-10 rounded-full bg-accent border border-white/10 text-gray-500 hover:border-primary hover:text-primary transition-colors flex items-center justify-center">
                                    <i class="fas fa-chevron-left"></i>
                                </button>
                                <button class="w-10 h-10 rounded-full bg-primary text-secondary font-bold flex items-center justify-center">1</button>
                                <button class="w-10 h-10 rounded-full bg-accent border border-white/10 text-white hover:border-primary hover:text-primary transition-colors flex items-center justify-center">2</button>
                                <button class="w-10 h-10 rounded-full bg-accent border border-white/10 text-white hover:border-primary hover:text-primary transition-colors flex items-center justify-center">3</button>
                                <button class="w-10 h-10 rounded-full bg-accent border border-white/10 text-gray-500 hover:border-primary hover:text-primary transition-colors flex items-center justify-center">
                                    <i class="fas fa-chevron-right"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="h-[60vh] flex items-center justify-center bg-primary relative overflow-hidden">
            <div class="absolute inset-0 opacity-10 pattern-dots"></div> 
            <div class="text-center z-10 px-4">
                <h2 class="text-black text-3xl md:text-6xl font-black mb-8 uppercase leading-none mix-blend-overlay opacity-80 cursor-trigger">
                    Not Finding It?
                </h2>
                <div class="magnetic-wrap cursor-trigger">
                    <a href="contact.php" class="magnetic-area inline-block bg-secondary text-white px-12 py-5 rounded-full text-lg font-bold uppercase tracking-wider hover:bg-white hover:text-secondary hover:scale-110 transition-all duration-300">
                        Contact An Agent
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

        // 5. SIDEBAR SLIDE
        gsap.utils.toArray('.gs-slide-right').forEach(el => {
            gsap.from(el, { x: -50, opacity: 0, duration: 1, ease: "power2.out", delay: 1 });
        });

        // 6. LISTING CARDS REVEAL
        gsap.utils.toArray('.gs-fade-up').forEach(el => {
            gsap.from(el, {
                y: 50, opacity: 0, duration: 0.8, ease: "power2.out",
                scrollTrigger: { trigger: el, start: "top 90%" }
            });
        });

        // 7. IMAGE REVEAL (MASK)
        gsap.utils.toArray('.reveal-image-trigger').forEach(trigger => {
            let image = trigger.querySelector('.reveal-image-mask');
            ScrollTrigger.create({
                trigger: trigger, start: "top 75%",
                onEnter: () => image.classList.add('visible')
            });
        });

        // 8. RANGE SLIDER VISUALS
        const distanceRange = document.getElementById('distanceRange');
        const distanceValue = document.getElementById('distanceValue');
        if (distanceRange) {
            distanceRange.addEventListener('input', function() { distanceValue.textContent = this.value; });
        }

        // 9. CUSTOM CURSOR
        const cursorDot = document.querySelector('.cursor-dot');
        const cursorOutline = document.querySelector('.cursor-outline');
        if(cursorDot && cursorOutline) {
            window.addEventListener("mousemove", (e) => {
                gsap.set(cursorDot, {x: e.clientX, y: e.clientY});
                gsap.to(cursorOutline, {x: e.clientX, y: e.clientY, duration: 0.2});
            });
            document.querySelectorAll('a, button, input, select, .cursor-trigger').forEach(el => {
                el.addEventListener('mouseenter', () => document.body.classList.add('hovering'));
                el.addEventListener('mouseleave', () => document.body.classList.remove('hovering'));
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
            magnet.addEventListener('mouseleave', (e) => {
                gsap.to(magnet, {x: 0, y: 0, duration: 0.5, ease: "elastic.out(1, 0.3)"});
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