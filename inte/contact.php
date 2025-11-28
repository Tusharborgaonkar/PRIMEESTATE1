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

    /* FORM STYLING */
    .premium-input {
        background: transparent;
        border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        border-top: none; border-left: none; border-right: none;
        border-radius: 0;
        color: white;
        transition: all 0.3s;
    }
    .premium-input:focus {
        border-bottom: 1px solid theme('colors.primary'); /* Replaced #D19000 */
        box-shadow: none;
        outline: none;
    }
    .premium-input::placeholder { color: #555; }
    
    /* FAQ ACCORDION */
    .faq-content { max-height: 0; overflow: hidden; transition: max-height 0.5s cubic-bezier(0, 1, 0, 1); }
    .faq-item.active .faq-content { max-height: 200px; transition: max-height 0.5s ease-in-out; }
    .faq-item.active .faq-icon { 
        @apply rotate-180 text-primary; /* Replaced #D19000 */
    }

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
        <h1 class="text-4xl md:text-8xl font-bold text-white mb-2">CONCIERGE</h1>
        <div class="w-full h-1 bg-accent rounded overflow-hidden">
            <div class="h-full bg-primary" id="loader-bar" style="width:0%"></div>
        </div>
    </div>
</div>

<div id="smooth-wrapper">
    <div id="smooth-content">

        <section class="relative h-[60vh] flex items-center justify-center overflow-hidden bg-secondary">
            <div class="absolute inset-0 z-0">
                <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" 
                     class="w-full h-full object-cover opacity-40 hero-bg-image scale-110" alt="Office">
                <div class="absolute inset-0 bg-gradient-to-b from-secondary/20 via-secondary/50 to-dark"></div>
            </div>
            
            <div class="container mx-auto px-4 relative z-10 text-center">
                <div class="text-xs md:text-sm text-primary uppercase tracking-[0.3em] mb-4 opacity-0 gs-fade-up">
                    <ul>
                        <li class="inline"><a href="index.php" class="hover:text-white transition-colors cursor-trigger">Home</a></li> 
                        <li class="inline mx-2">•</li>
                        <li class="inline">Contact Us</li>
                    </ul>
                </div>
                <h1 class="text-5xl md:text-7xl lg:text-8xl font-black text-white mb-6 split-text">
                    GET IN <br> 
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-yellow-100">TOUCH</span>
                </h1>
                <p class="text-gray-300 text-lg md:text-xl max-w-2xl mx-auto opacity-0 gs-fade-up" data-delay="1">
                    Our expert team is ready to curate your real estate journey.
                </p>
            </div>
        </section>

        <section class="py-24 bg-dark relative">
            <div class="container mx-auto px-4">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-16">
                    
                    <div class="lg:col-span-4 space-y-8">
                        <h2 class="text-3xl font-bold text-white mb-8 gs-fade-up">Direct Lines</h2>
                        
                        <div class="tilt-card cursor-trigger" data-tilt data-tilt-max="5" data-tilt-speed="400">
                            <div class="bg-accent border border-white/10 p-8 rounded-xl hover:border-primary/50 transition-all duration-300 gs-slide-right">
                                <i class="fas fa-phone text-primary text-2xl mb-4"></i>
                                <h3 class="text-lg font-bold text-white mb-2">Phone</h3>
                                <p class="text-gray-400 mb-1 hover:text-white transition-colors">+1 (555) 123-4567</p>
                                <p class="text-gray-400 hover:text-white transition-colors">+1 (555) 987-6543</p>
                            </div>
                        </div>

                        <div class="tilt-card cursor-trigger" data-tilt data-tilt-max="5" data-tilt-speed="400">
                            <div class="bg-accent border border-white/10 p-8 rounded-xl hover:border-primary/50 transition-all duration-300 gs-slide-right" data-delay="0.1">
                                <i class="fas fa-envelope text-primary text-2xl mb-4"></i>
                                <h3 class="text-lg font-bold text-white mb-2">Email</h3>
                                <p class="text-gray-400 mb-1 hover:text-white transition-colors">info@primeproperties.com</p>
                                <p class="text-gray-400 hover:text-white transition-colors">vip@primeproperties.com</p>
                            </div>
                        </div>

                        <div class="tilt-card cursor-trigger" data-tilt data-tilt-max="5" data-tilt-speed="400">
                            <div class="bg-accent border border-white/10 p-8 rounded-xl hover:border-primary/50 transition-all duration-300 gs-slide-right" data-delay="0.2">
                                <i class="fas fa-map-marker-alt text-primary text-2xl mb-4"></i>
                                <h3 class="text-lg font-bold text-white mb-2">Headquarters</h3>
                                <p class="text-gray-400">123 Property Street,<br>Real Estate City, RE 12345</p>
                            </div>
                        </div>

                        <div class="pt-8 gs-fade-up">
                            <h4 class="text-sm font-bold text-gray-500 uppercase tracking-widest mb-4">Follow Us</h4>
                            <div class="flex space-x-4">
                                <a href="#" class="w-12 h-12 border border-white/20 rounded-full flex items-center justify-center text-white hover:bg-primary hover:border-primary hover:text-secondary transition-all duration-300 cursor-trigger">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="#" class="w-12 h-12 border border-white/20 rounded-full flex items-center justify-center text-white hover:bg-primary hover:border-primary hover:text-secondary transition-all duration-300 cursor-trigger">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                <a href="#" class="w-12 h-12 border border-white/20 rounded-full flex items-center justify-center text-white hover:bg-primary hover:border-primary hover:text-secondary transition-all duration-300 cursor-trigger">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-8">
                        <div class="bg-accent p-10 md:p-16 rounded-2xl border border-white/5 gs-fade-up">
                            <h2 class="text-4xl font-bold text-white mb-2">Send a Request</h2>
                            <p class="text-gray-500 mb-12">Our agents typically respond within 2 hours.</p>
                            
                            <form class="space-y-12">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                                    <div class="group">
                                        <label class="block text-primary text-xs font-bold uppercase tracking-widest mb-2">First Name</label>
                                        <input type="text" class="w-full premium-input py-3" placeholder="John">
                                    </div>
                                    <div class="group">
                                        <label class="block text-primary text-xs font-bold uppercase tracking-widest mb-2">Last Name</label>
                                        <input type="text" class="w-full premium-input py-3" placeholder="Doe">
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                                    <div class="group">
                                        <label class="block text-primary text-xs font-bold uppercase tracking-widest mb-2">Email Address</label>
                                        <input type="email" class="w-full premium-input py-3" placeholder="john@example.com">
                                    </div>
                                    <div class="group">
                                        <label class="block text-primary text-xs font-bold uppercase tracking-widest mb-2">Phone</label>
                                        <input type="tel" class="w-full premium-input py-3" placeholder="+1 (555) 000-0000">
                                    </div>
                                </div>

                                <div class="group">
                                    <label class="block text-primary text-xs font-bold uppercase tracking-widest mb-2">Inquiry Subject</label>
                                    <select class="w-full premium-input py-3 bg-accent cursor-pointer">
                                        <option>Property Inquiry</option>
                                        <option>Schedule Viewing</option>
                                        <option>List My Property</option>
                                        <option>Partnership</option>
                                    </select>
                                </div>

                                <div class="group">
                                    <label class="block text-primary text-xs font-bold uppercase tracking-widest mb-2">Message</label>
                                    <textarea rows="4" class="w-full premium-input py-3 resize-none" placeholder="Tell us about your requirements..."></textarea>
                                </div>

                                <div class="pt-4 magnetic-wrap cursor-trigger">
                                    <button type="submit" class="magnetic-area w-full md:w-auto bg-primary text-secondary px-12 py-4 rounded-full font-bold uppercase tracking-widest hover:bg-white transition-colors duration-300">
                                        Send Message
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-24 bg-secondary border-t border-white/10">
            <div class="container mx-auto px-4">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
                    
                    <div class="gs-fade-up">
                        <h2 class="text-3xl font-bold text-white mb-8">Common Questions</h2>
                        <div class="space-y-4">
                            <div class="faq-item border-b border-white/10 pb-4">
                                <button class="w-full flex justify-between items-center text-left py-2 cursor-trigger" onclick="toggleFAQ(this)">
                                    <span class="text-lg font-medium text-gray-200">How do I schedule a viewing?</span>
                                    <i class="fas fa-chevron-down text-gray-500 faq-icon transition-transform duration-300"></i>
                                </button>
                                <div class="faq-content">
                                    <p class="text-gray-500 py-4">You can schedule a viewing directly through our property pages or by contacting our concierge team via the form above. We offer both in-person and virtual tours.</p>
                                </div>
                            </div>
                            <div class="faq-item border-b border-white/10 pb-4">
                                <button class="w-full flex justify-between items-center text-left py-2 cursor-trigger" onclick="toggleFAQ(this)">
                                    <span class="text-lg font-medium text-gray-200">Do you handle international clients?</span>
                                    <i class="fas fa-chevron-down text-gray-500 faq-icon transition-transform duration-300"></i>
                                </button>
                                <div class="faq-content">
                                    <p class="text-gray-500 py-4">Yes, specialized in assisting international investors with legal compliance, currency transfer guidance, and remote property management.</p>
                                </div>
                            </div>
                            <div class="faq-item border-b border-white/10 pb-4">
                                <button class="w-full flex justify-between items-center text-left py-2 cursor-trigger" onclick="toggleFAQ(this)">
                                    <span class="text-lg font-medium text-gray-200">What are your agency fees?</span>
                                    <i class="fas fa-chevron-down text-gray-500 faq-icon transition-transform duration-300"></i>
                                </button>
                                <div class="faq-content">
                                    <p class="text-gray-500 py-4">Our fees are transparent and competitive. For buyers, our services are often covered by the seller. For sellers, we offer tiered packages based on marketing needs.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="gs-fade-up" data-delay="0.2">
                        <h2 class="text-3xl font-bold text-white mb-8">Visit HQ</h2>
                        <div class="relative h-[400px] w-full bg-accent rounded-2xl overflow-hidden group cursor-trigger border border-white/10">
                            <img src="https://images.unsplash.com/photo-1524661135-423995f22d0b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1748&q=80" 
                                 class="w-full h-full object-cover opacity-30 grayscale group-hover:grayscale-0 group-hover:opacity-50 transition-all duration-500" alt="Map">
                            
                            <div class="absolute inset-0 flex flex-col items-center justify-center">
                                <div class="w-16 h-16 bg-primary rounded-full flex items-center justify-center text-black text-2xl mb-4 shadow-[0_0_30px_theme('colors.primary')] animate-bounce">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <h3 class="text-2xl font-bold text-white">Real Estate City</h3>
                                <p class="text-gray-400">Open Mon-Fri, 9am - 6pm</p>
                                <a href="#" class="mt-6 bg-white text-black px-8 py-3 rounded-full font-bold uppercase text-xs tracking-widest hover:bg-primary transition-colors">
                                    Get Directions
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <section class="py-24 bg-primary relative overflow-hidden">
            <div class="absolute inset-0 opacity-10 pattern-dots"></div> 
            <div class="container mx-auto px-4 text-center relative z-10">
                <h2 class="text-black text-4xl md:text-6xl font-black mb-8 uppercase leading-none mix-blend-overlay opacity-80 gs-fade-up">
                    Your Dream Home <br> Awaits
                </h2>
                <div class="magnetic-wrap cursor-trigger gs-fade-up">
                    <a href="properties.php" class="magnetic-area inline-block bg-secondary text-white px-16 py-6 rounded-full text-xl font-bold uppercase tracking-wider hover:bg-white hover:text-secondary hover:scale-110 transition-all duration-300">
                        View Inventory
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

        gsap.to(".hero-bg-image", {
            scale: 1, scrollTrigger: { trigger: "section", start: "top top", end: "bottom top", scrub: true }
        });

        // 5. SCROLL REVEALS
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
                x: -50, opacity: 0, duration: 0.8, delay: delay, ease: "power2.out",
                scrollTrigger: { trigger: el, start: "top 90%" }
            });
        });

        // 6. CARD TILT
        // Handled automatically by vanilla-tilt.js library

        // 7. CUSTOM CURSOR
        const cursorDot = document.querySelector('.cursor-dot');
        const cursorOutline = document.querySelector('.cursor-outline');
        if(cursorDot && cursorOutline) {
            window.addEventListener("mousemove", (e) => {
                gsap.set(cursorDot, {x: e.clientX, y: e.clientY});
                gsap.to(cursorOutline, {x: e.clientX, y: e.clientY, duration: 0.2});
            });
            document.querySelectorAll('a, button, input, select, textarea, .cursor-trigger').forEach(el => {
                el.addEventListener('mouseenter', () => document.body.classList.add('hovering'));
                el.addEventListener('mouseleave', () => document.body.classList.remove('hovering'));
            });
        }
        
        // 8. MAGNETIC BUTTONS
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

// FAQ Logic
function toggleFAQ(btn) {
    const item = btn.parentElement;
    item.classList.toggle('active');
}
</script>

<?php include 'includes/footer.php'; ?>