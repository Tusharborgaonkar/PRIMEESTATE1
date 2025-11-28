<?php include 'includes/header.php'; ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.7.0/vanilla-tilt.min.js"></script>

<style type="text/tailwindcss">
    /* Custom Cursors & Utilities */
    body { overflow-x: hidden; }
    
    /* Preloader Styles using Theme Colors */
    #preloader {
        @apply fixed top-0 left-0 w-full h-full z-[9999] flex justify-center items-center bg-secondary text-primary;
    }
    
    /* Marquee Animation */
    .marquee-container { overflow: hidden; white-space: nowrap; }
    .marquee-content { display: inline-block; animation: scroll 20s linear infinite; }
    @keyframes scroll { from { transform: translateX(0); } to { transform: translateX(-50%); } }

    /* Image Reveal Mask */
    .reveal-image-mask {
        clip-path: polygon(0 0, 0 0, 0 100%, 0% 100%); /* Start hidden */
        transition: clip-path 1.2s cubic-bezier(0.77, 0, 0.175, 1);
    }
    .reveal-image-mask.visible {
        clip-path: polygon(0 0, 100% 0, 100% 100%, 0 100%);
    }

    /* Staggered Text */
    .char-split { opacity: 0; transform: translateY(50px); display: inline-block; }
</style>

<div id="preloader">
    <div class="text-center">
        <h1 class="text-4xl md:text-6xl font-bold tracking-widest uppercase mb-2">Prime<span
                class="text-white">Properties</span></h1>
        <div class="w-full h-1 bg-accent mt-4 overflow-hidden rounded">
            <div id="loader-bar" class="h-full bg-primary w-0"></div>
        </div>
    </div>
</div>

<section class="relative h-screen flex items-center overflow-hidden bg-dark">
    <div class="absolute inset-0 z-0">
        <div class="hero-bg-img absolute inset-0 bg-cover bg-center transform scale-110"
            style="background-image: url('https://images.unsplash.com/photo-1512917774080-9991f1c4c750?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80'); opacity: 0.6;">
        </div>
        <div class="absolute inset-0 bg-gradient-to-t from-dark via-transparent to-dark opacity-80"></div>
    </div>

    <div class="container mx-auto px-4 relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-8">
            <div class="overflow-hidden mb-4">
                <p class="hero-subtitle text-primary font-bold tracking-[0.3em] uppercase transform translate-y-full">
                    Premium Real Estate</p>
            </div>
            <h1 class="text-5xl md:text-7xl lg:text-8xl font-bold text-white leading-tight mb-8">
                <span class="hero-line block overflow-hidden"><span
                        class="block transform translate-y-full">Discover</span></span>
                <span class="hero-line block overflow-hidden"><span
                        class="block transform translate-y-full text-primary">Luxury</span></span>
                <span class="hero-line block overflow-hidden"><span
                        class="block transform translate-y-full">Living</span></span>
            </h1>
            <div class="hero-btns opacity-0 transform translate-y-10 flex flex-wrap gap-4">
                <a href="properties.php"
                    class="group relative px-8 py-4 bg-primary text-secondary font-bold uppercase overflow-hidden rounded hover:text-white transition-colors duration-300">
                    <span class="relative z-10">Explore Listings</span>
                    <div
                        class="absolute inset-0 h-full w-full scale-0 rounded transition-all duration-300 group-hover:scale-100 group-hover:bg-accent">
                    </div>
                </a>
                <a href="contact.php"
                    class="group px-8 py-4 border border-white text-white font-bold uppercase rounded hover:bg-white hover:text-secondary transition-all duration-300">
                    Contact Agent
                </a>
            </div>
        </div>

        <div class="lg:col-span-4 hidden lg:block">
            <div
                class="hero-card bg-white/10 backdrop-blur-md p-8 border border-white/20 rounded-2xl transform translate-x-full opacity-0">
                <div class="flex items-center justify-between mb-6 border-b border-white/20 pb-4">
                    <div class="text-white">
                        <span class="block text-3xl font-bold text-primary">150+</span>
                        <span class="text-sm opacity-70">New Listings</span>
                    </div>
                    <i class="fas fa-arrow-right text-white -rotate-45"></i>
                </div>
                <p class="text-gray-300 text-sm">Curated exclusively for the elite. Find your architectural masterpiece
                    today.</p>
            </div>
        </div>
    </div>
</section>
<!-- 
<div class="bg-primary py-4 transform -rotate-1 scale-105 shadow-xl relative z-20 border-y-4 border-secondary">
    <div class="marquee-container">
        <div class="marquee-content text-secondary font-black text-2xl uppercase tracking-wider">
            Exquisite Homes &nbsp; • &nbsp; Prime Locations &nbsp; • &nbsp; Luxury Villas &nbsp; • &nbsp; Modern
            Apartments &nbsp; • &nbsp;
            Exquisite Homes &nbsp; • &nbsp; Prime Locations &nbsp; • &nbsp; Luxury Villas &nbsp; • &nbsp; Modern
            Apartments &nbsp; • &nbsp;
            Exquisite Homes &nbsp; • &nbsp; Prime Locations &nbsp; • &nbsp; Luxury Villas &nbsp; • &nbsp; Modern
            Apartments &nbsp; • &nbsp;
        </div>
    </div>
</div> -->

<section class="py-24 bg-gray-100 overflow-hidden">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row justify-between items-end mb-16">
            <div class="max-w-xl">
                <h4 class="text-primary font-bold tracking-widest uppercase mb-2 gs-reveal">Selected Work</h4>
                <h2 class="text-4xl md:text-5xl font-bold text-secondary gs-reveal">Featured Properties</h2>
            </div>
            <a href="properties.php"
                class="hidden md:inline-block border-b-2 border-secondary pb-1 font-bold text-secondary hover:text-primary hover:border-primary transition-colors gs-reveal">View
                All Inventory</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            <div class="tilt-card group perspective-1000" data-tilt data-tilt-max="10" data-tilt-speed="400"
                data-tilt-glare data-tilt-max-glare="0.5">
                <div
                    class="bg-white rounded-2xl overflow-hidden shadow-2xl transform transition-all duration-500 h-full relative">
                    <div class="relative overflow-hidden h-80">
                        <div
                            class="absolute top-4 right-4 z-10 bg-secondary text-white px-4 py-1 rounded-full text-xs font-bold tracking-wider">
                            FOR SALE</div>
                        <img src="https://images.unsplash.com/photo-1613490493576-7fde63acd811?auto=format&fit=crop&w=800&q=80"
                            class="w-full h-full object-cover transform transition-transform duration-700 group-hover:scale-110"
                            alt="Villa">
                        <div class="absolute inset-0 bg-secondary/20 group-hover:bg-secondary/0 transition-colors">
                        </div>
                    </div>
                    <div class="p-8 relative bg-white z-20">
                        <h3 class="text-2xl font-bold mb-2 group-hover:text-primary transition-colors">Beverly Hills
                            Mansion</h3>
                        <p class="text-gray-500 mb-6">Los Angeles, CA</p>
                        <div class="flex justify-between items-center border-t pt-4">
                            <span class="text-2xl font-black text-gray-900">$1,250,000</span>
                            <div
                                class="h-10 w-10 bg-gray-100 rounded-full flex items-center justify-center group-hover:bg-primary group-hover:text-white transition-colors">
                                <i class="fas fa-arrow-right"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tilt-card group perspective-1000" data-tilt data-tilt-max="10" data-tilt-speed="400"
                data-tilt-glare data-tilt-max-glare="0.5">
                <div
                    class="bg-white rounded-2xl overflow-hidden shadow-2xl transform transition-all duration-500 h-full relative">
                    <div class="relative overflow-hidden h-80">
                        <div
                            class="absolute top-4 right-4 z-10 bg-primary text-secondary px-4 py-1 rounded-full text-xs font-bold tracking-wider">
                            RENTAL</div>
                        <img src="https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=800&q=80"
                            class="w-full h-full object-cover transform transition-transform duration-700 group-hover:scale-110"
                            alt="Penthouse">
                    </div>
                    <div class="p-8 relative bg-white z-20">
                        <h3 class="text-2xl font-bold mb-2 group-hover:text-primary transition-colors">Skyline Penthouse
                        </h3>
                        <p class="text-gray-500 mb-6">Manhattan, NY</p>
                        <div class="flex justify-between items-center border-t pt-4">
                            <span class="text-2xl font-black text-gray-900">$8,500<span
                                    class="text-sm font-normal text-gray-500">/mo</span></span>
                            <div
                                class="h-10 w-10 bg-gray-100 rounded-full flex items-center justify-center group-hover:bg-primary group-hover:text-white transition-colors">
                                <i class="fas fa-arrow-right"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tilt-card group perspective-1000" data-tilt data-tilt-max="10" data-tilt-speed="400"
                data-tilt-glare data-tilt-max-glare="0.5">
                <div
                    class="bg-white rounded-2xl overflow-hidden shadow-2xl transform transition-all duration-500 h-full relative">
                    <div class="relative overflow-hidden h-80">
                        <div
                            class="absolute top-4 right-4 z-10 bg-secondary text-white px-4 py-1 rounded-full text-xs font-bold tracking-wider">
                            SOLD</div>
                        <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=800&q=80"
                            class="w-full h-full object-cover transform transition-transform duration-700 group-hover:scale-110"
                            alt="House">
                        <div
                            class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <span
                                class="text-white border-2 border-white px-6 py-2 uppercase font-bold tracking-widest">View
                                Details</span>
                        </div>
                    </div>
                    <div class="p-8 relative bg-white z-20">
                        <h3 class="text-2xl font-bold mb-2 group-hover:text-primary transition-colors">Modern Family
                            Home</h3>
                        <p class="text-gray-500 mb-6">Austin, TX</p>
                        <div class="flex justify-between items-center border-t pt-4">
                            <span class="text-2xl font-black text-gray-900">$850,000</span>
                            <div
                                class="h-10 w-10 bg-gray-100 rounded-full flex items-center justify-center group-hover:bg-primary group-hover:text-white transition-colors">
                                <i class="fas fa-arrow-right"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-0 bg-dark text-white relative overflow-hidden">
    <div class="grid grid-cols-1 lg:grid-cols-2 min-h-screen">
        <div class="p-12 lg:p-24 flex flex-col justify-center relative z-10">
            <div class="w-20 h-1 bg-primary mb-8 gs-slide-right"></div>
            <h2 class="text-5xl md:text-6xl font-bold mb-8 leading-tight gs-fade-up">
                We Don't Just Find Homes, <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-yellow-200">We Architect
                    Lifestyles.</span>
            </h2>
            <p class="text-gray-400 text-lg mb-12 max-w-md leading-relaxed gs-fade-up">
                With over 15 years of market dominance, PrimeProperties utilizes data-driven insights combined with
                white-glove service to secure assets that appreciate in value and quality of life.
            </p>

            <div class="grid grid-cols-2 gap-8 mb-12">
                <div class="gs-fade-up" data-delay="0.1">
                    <h3 class="text-4xl font-bold text-primary counter" data-count="250">0</h3>
                    <p class="text-sm uppercase tracking-wider mt-2">Happy Families</p>
                </div>
                <div class="gs-fade-up" data-delay="0.2">
                    <h3 class="text-4xl font-bold text-primary counter" data-count="120">0</h3>
                    <p class="text-sm uppercase tracking-wider mt-2">Design Awards</p>
                </div>
            </div>

            <a href="about.php"
                class="gs-fade-up inline-flex items-center text-primary font-bold uppercase tracking-widest hover:text-white transition-colors group">
                Read Our Story <i
                    class="fas fa-long-arrow-alt-right ml-4 transform group-hover:translate-x-2 transition-transform"></i>
            </a>
        </div>

        <div class="relative h-[50vh] lg:h-auto overflow-hidden">
            <div class="absolute inset-0 w-full h-full reveal-image-trigger">
                <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80"
                    alt="Interior" class="w-full h-full object-cover reveal-image-mask" style="transform: scale(1.2);">
            </div>
        </div>
    </div>
</section>


<section id="horizontal-cards" class="relative w-full h-screen overflow-hidden bg-dark text-white">
    <div class="absolute inset-0 bg-dark z-0"></div>

    <div class="sticky top-0 h-screen flex flex-col justify-center z-10">

        <div class="absolute top-12 left-0 w-full px-8 md:px-20 z-20">
            <h4 class="text-primary font-bold tracking-widest uppercase mb-2 text-sm">Our Philosophy</h4>
            <h2 class="text-3xl md:text-5xl font-bold text-white">Why Choose Prime</h2>
        </div>

        <div class="horizontal-wrapper flex gap-8 px-8 md:px-20 items-center h-full">

            <div
                class="group relative h-[500px] w-[400px] min-w-[350px] bg-secondary rounded-3xl overflow-hidden shadow-2xl border border-white/10">
                <div class="absolute inset-0 w-full h-full overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1558036117-15d82a90b9b1?auto=format&fit=crop&w=800&q=80"
                        alt="Smart Home"
                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110 opacity-80">
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-black via-black/50 to-transparent opacity-90"></div>

                <div
                    class="absolute bottom-0 left-0 w-full p-8 translate-y-2 group-hover:translate-y-0 transition-transform duration-500">
                    <div
                        class="w-12 h-12 rounded-full bg-primary/20 flex items-center justify-center mb-4 text-primary backdrop-blur-sm group-hover:bg-primary group-hover:text-secondary transition-colors">
                        <i class="fas fa-wifi text-xl"></i>
                    </div>
                    <h3 class="text-3xl font-bold mb-3 text-white">Smart Living</h3>
                    <p class="text-gray-300 leading-relaxed text-sm">Fully integrated home automation systems
                        controlling climate, security, and ambiance with a single touch.</p>
                </div>
            </div>

            <div
                class="group relative h-[500px] w-[400px] min-w-[350px] bg-secondary rounded-3xl overflow-hidden shadow-2xl border border-white/10">
                <div class="absolute inset-0 w-full h-full overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1477959858617-67f85cf4f1df?auto=format&fit=crop&w=800&q=80"
                        alt="City View"
                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110 opacity-80">
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-black via-black/50 to-transparent opacity-90"></div>

                <div
                    class="absolute bottom-0 left-0 w-full p-8 translate-y-2 group-hover:translate-y-0 transition-transform duration-500">
                    <div
                        class="w-12 h-12 rounded-full bg-primary/20 flex items-center justify-center mb-4 text-primary backdrop-blur-sm group-hover:bg-primary group-hover:text-secondary transition-colors">
                        <i class="fas fa-map-marker-alt text-xl"></i>
                    </div>
                    <h3 class="text-3xl font-bold mb-3 text-white">Prime Spots</h3>
                    <p class="text-gray-300 leading-relaxed text-sm">Handpicked locations offering world-class
                        surroundings, privacy, and immediate accessibility to the city.</p>
                </div>
            </div>

            <div
                class="group relative h-[500px] w-[400px] min-w-[350px] bg-secondary rounded-3xl overflow-hidden shadow-2xl border border-white/10">
                <div class="absolute inset-0 w-full h-full overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=800&q=80"
                        alt="Investment"
                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110 opacity-80">
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-black via-black/50 to-transparent opacity-90"></div>

                <div
                    class="absolute bottom-0 left-0 w-full p-8 translate-y-2 group-hover:translate-y-0 transition-transform duration-500">
                    <div
                        class="w-12 h-12 rounded-full bg-primary/20 flex items-center justify-center mb-4 text-primary backdrop-blur-sm group-hover:bg-primary group-hover:text-secondary transition-colors">
                        <i class="fas fa-chart-line text-xl"></i>
                    </div>
                    <h3 class="text-3xl font-bold mb-3 text-white">High Returns</h3>
                    <p class="text-gray-300 leading-relaxed text-sm">Smart real estate assets historically proven to
                        appreciate in value, securing your financial legacy.</p>
                </div>
            </div>

            <div
                class="group relative h-[500px] w-[400px] min-w-[350px] bg-secondary rounded-3xl overflow-hidden shadow-2xl border border-white/10">
                <div class="absolute inset-0 w-full h-full overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&w=800&q=80"
                        alt="Interior Design"
                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110 opacity-80">
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-black via-black/50 to-transparent opacity-90"></div>

                <div
                    class="absolute bottom-0 left-0 w-full p-8 translate-y-2 group-hover:translate-y-0 transition-transform duration-500">
                    <div
                        class="w-12 h-12 rounded-full bg-primary/20 flex items-center justify-center mb-4 text-primary backdrop-blur-sm group-hover:bg-primary group-hover:text-secondary transition-colors">
                        <i class="fas fa-drafting-compass text-xl"></i>
                    </div>
                    <h3 class="text-3xl font-bold mb-3 text-white">Elite Design</h3>
                    <p class="text-gray-300 leading-relaxed text-sm">Architecture designed for lifestyle—balancing
                        aesthetic class with ergonomic comfort and elegance.</p>
                </div>
            </div>

            <div
                class="group relative h-[500px] w-[400px] min-w-[350px] bg-secondary rounded-3xl overflow-hidden shadow-2xl border border-white/10">
                <div class="absolute inset-0 w-full h-full overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=800&q=80"
                        alt="Concierge"
                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110 opacity-80">
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-black via-black/50 to-transparent opacity-90"></div>

                <div
                    class="absolute bottom-0 left-0 w-full p-8 translate-y-2 group-hover:translate-y-0 transition-transform duration-500">
                    <div
                        class="w-12 h-12 rounded-full bg-primary/20 flex items-center justify-center mb-4 text-primary backdrop-blur-sm group-hover:bg-primary group-hover:text-secondary transition-colors">
                        <i class="fas fa-concierge-bell text-xl"></i>
                    </div>
                    <h3 class="text-3xl font-bold mb-3 text-white">VIP Service</h3>
                    <p class="text-gray-300 leading-relaxed text-sm">24/7 dedicated concierge service handling
                        everything from maintenance to lifestyle management.</p>
                </div>
            </div>

            <div
                class="group relative h-[500px] w-[400px] min-w-[350px] bg-secondary rounded-3xl overflow-hidden shadow-2xl border border-white/10">
                <div class="absolute inset-0 w-full h-full overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1518780664697-55e3ad937233?auto=format&fit=crop&w=800&q=80"
                        alt="Eco Home"
                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110 opacity-80">
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-black via-black/50 to-transparent opacity-90"></div>

                <div
                    class="absolute bottom-0 left-0 w-full p-8 translate-y-2 group-hover:translate-y-0 transition-transform duration-500">
                    <div
                        class="w-12 h-12 rounded-full bg-primary/20 flex items-center justify-center mb-4 text-primary backdrop-blur-sm group-hover:bg-primary group-hover:text-secondary transition-colors">
                        <i class="fas fa-leaf text-xl"></i>
                    </div>
                    <h3 class="text-3xl font-bold mb-3 text-white">Eco-Centric</h3>
                    <p class="text-gray-300 leading-relaxed text-sm">Sustainable materials and energy-efficient designs
                        that protect the planet without compromising on luxury.</p>
                </div>
            </div>

            <div
                class="group relative h-[500px] w-[400px] min-w-[350px] bg-secondary rounded-3xl overflow-hidden shadow-2xl border border-white/10">
                <div class="absolute inset-0 w-full h-full overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1600047509807-ba8f99d2cdde?auto=format&fit=crop&w=800&q=80"
                        alt="Private Estate"
                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110 opacity-80">
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-black via-black/50 to-transparent opacity-90"></div>

                <div
                    class="absolute bottom-0 left-0 w-full p-8 translate-y-2 group-hover:translate-y-0 transition-transform duration-500">
                    <div
                        class="w-12 h-12 rounded-full bg-primary/20 flex items-center justify-center mb-4 text-primary backdrop-blur-sm group-hover:bg-primary group-hover:text-secondary transition-colors">
                        <i class="fas fa-user-shield text-xl"></i>
                    </div>
                    <h3 class="text-3xl font-bold mb-3 text-white">Ultimate Privacy</h3>
                    <p class="text-gray-300 leading-relaxed text-sm">Gated communities and secluded estates ensuring
                        complete anonymity and peace of mind for you and your family.</p>
                </div>
            </div>

            <div
                class="group relative h-[500px] w-[400px] min-w-[350px] bg-secondary rounded-3xl overflow-hidden shadow-2xl border border-white/10">
                <div class="absolute inset-0 w-full h-full overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1576013551627-0cc20b96c2a7?auto=format&fit=crop&w=800&q=80"
                        alt="Wellness Spa"
                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110 opacity-80">
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-black via-black/50 to-transparent opacity-90"></div>

                <div
                    class="absolute bottom-0 left-0 w-full p-8 translate-y-2 group-hover:translate-y-0 transition-transform duration-500">
                    <div
                        class="w-12 h-12 rounded-full bg-primary/20 flex items-center justify-center mb-4 text-primary backdrop-blur-sm group-hover:bg-primary group-hover:text-secondary transition-colors">
                        <i class="fas fa-spa text-xl"></i>
                    </div>
                    <h3 class="text-3xl font-bold mb-3 text-white">Wellness Focus</h3>
                    <p class="text-gray-300 leading-relaxed text-sm">Private spas, state-of-the-art home gyms, and
                        infinity pools designed specifically for your physical well-being.</p>
                </div>
            </div>
            <div
                class="group relative h-[500px] w-[400px] min-w-[350px] bg-secondary rounded-3xl overflow-hidden shadow-2xl border border-white/10">
                <div class="absolute inset-0 w-full h-full overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1464146072230-91cabc968266?auto=format&fit=crop&w=800&q=80"
                        alt="Historic Building"
                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110 opacity-80">
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-black via-black/50 to-transparent opacity-90"></div>

                <div
                    class="absolute bottom-0 left-0 w-full p-8 translate-y-2 group-hover:translate-y-0 transition-transform duration-500">
                    <div
                        class="w-12 h-12 rounded-full bg-primary/20 flex items-center justify-center mb-4 text-primary backdrop-blur-sm group-hover:bg-primary group-hover:text-secondary transition-colors">
                        <i class="fas fa-landmark text-xl"></i>
                    </div>
                    <h3 class="text-3xl font-bold mb-3 text-white">Timeless Heritage</h3>
                    <p class="text-gray-300 leading-relaxed text-sm">Exclusive access to properties with historical
                        significance and architectural pedigree that tell a unique story.</p>
                </div>
            </div>

            <div
                class="group relative h-[500px] w-[400px] min-w-[350px] bg-secondary rounded-3xl overflow-hidden shadow-2xl border border-white/10">
                <div class="absolute inset-0 w-full h-full overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1533105079780-92b9be482077?auto=format&fit=crop&w=800&q=80"
                        alt="City Nightlife"
                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110 opacity-80">
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-black via-black/50 to-transparent opacity-90"></div>

                <div
                    class="absolute bottom-0 left-0 w-full p-8 translate-y-2 group-hover:translate-y-0 transition-transform duration-500">
                    <div
                        class="w-12 h-12 rounded-full bg-primary/20 flex items-center justify-center mb-4 text-primary backdrop-blur-sm group-hover:bg-primary group-hover:text-secondary transition-colors">
                        <i class="fas fa-glass-cheers text-xl"></i>
                    </div>
                    <h3 class="text-3xl font-bold mb-3 text-white">Vibrant Lifestyle</h3>
                    <p class="text-gray-300 leading-relaxed text-sm">Locations offering immediate access to the city's
                        finest dining, exclusive clubs, and high-end cultural landmarks.</p>
                </div>
            </div>
            <div class="h-[500px] w-[400px] min-w-[350px] flex flex-col justify-center items-start p-10">
                <h3 class="text-4xl font-bold text-white mb-6">Experience the <span
                        class="text-primary">Difference</span>.</h3>
                <a href="contact.php"
                    class="px-8 py-4 bg-primary text-secondary font-bold uppercase rounded hover:bg-white transition-colors">
                    Get in Touch
                </a>
            </div>

        </div>
    </div>
</section>

<section class="relative py-32 flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&w=1920&q=80"
            class="w-full h-full object-cover parallax-img" alt="Background">
        <div class="absolute inset-0 bg-dark opacity-70"></div>
    </div>

    <div class="container mx-auto px-4 relative z-10 text-center">
        <h2 class="text-4xl md:text-7xl font-bold text-white mb-8 cta-title transform translate-y-20 opacity-0">Let's
            Find Your Place</h2>
        <div class="cta-btn-wrapper transform translate-y-20 opacity-0">
            <a href="contact.php"
                class="inline-block bg-primary text-secondary px-12 py-5 rounded-full font-bold text-lg hover:bg-white transition-all duration-300 shadow-[0_0_30px_theme('colors.primary')] hover:shadow-[0_0_50px_rgba(255,255,255,0.5)]">
                Start The Journey
            </a>
        </div>
    </div>
</section>

<script>
    // Register GSAP Plugins
    gsap.registerPlugin(ScrollTrigger);

    // 1. Preloader Sequence
    window.addEventListener("load", () => {
        const tl = gsap.timeline();

        // Fill the bar
        tl.to("#loader-bar", { width: "100%", duration: 1.5, ease: "power2.inOut" })
            .to("#preloader .tracking-widest", { y: -20, opacity: 0, duration: 0.5 })
            .to("#preloader", { y: "-100%", duration: 1, ease: "power4.inOut" })
            .from(".hero-subtitle", { y: "100%", opacity: 0, duration: 0.8 }, "-=0.5")
            .from(".hero-line span", { y: "100%", duration: 1, stagger: 0.15, ease: "power4.out" }, "-=0.6")
            .to(".hero-btns", { y: 0, opacity: 1, duration: 0.8 }, "-=0.4")
            .to(".hero-card", { x: 0, opacity: 1, duration: 1, ease: "power2.out" }, "-=0.8");
    });

    // Update this part in your script tag
    const wrapper = document.querySelector(".horizontal-wrapper");

    // Calculate the total scroll amount dynamically
    function getScrollAmount() {
        let wrapperWidth = wrapper.scrollWidth;
        return -(wrapperWidth - window.innerWidth);
    }

    const tween = gsap.to(wrapper, {
        x: getScrollAmount, // use function for responsiveness
        ease: "none",
        scrollTrigger: {
            trigger: "#horizontal-cards",
            start: "top top",
            end: () => `+=${getScrollAmount() * -1}`, // Dynamically calculate end duration
            scrub: 1, // Smoother scrubbing
            pin: true,
            invalidateOnRefresh: true, // Recalculate on resize
            anticipatePin: 1
        }
    });

    // 2. Parallax Hero Image
    gsap.to(".hero-bg-img", {
        yPercent: 20,
        ease: "none",
        scrollTrigger: {
            trigger: ".hero-bg-img",
            start: "top top",
            end: "bottom top",
            scrub: true
        }
    });

    // 3. Featured Properties Tilt - Logic handled by vanilla-tilt.js automatically via data-tilt attributes

    // 4. Section Titles Reveal
    gsap.utils.toArray('.gs-reveal').forEach(element => {
        gsap.from(element, {
            y: 50,
            opacity: 0,
            duration: 1,
            ease: "power3.out",
            scrollTrigger: {
                trigger: element,
                start: "top 85%"
            }
        });
    });

    // 5. Card Stagger Animation
    gsap.from(".tilt-card", {
        y: 100,
        opacity: 0,
        duration: 0.8,
        stagger: 0.2,
        ease: "back.out(1.7)",
        scrollTrigger: {
            trigger: ".tilt-card",
            start: "top 80%"
        }
    });

    // 6. Image Mask Reveal (The "Curtain" effect)
    gsap.utils.toArray('.reveal-image-trigger').forEach(trigger => {
        let image = trigger.querySelector('.reveal-image-mask');

        ScrollTrigger.create({
            trigger: trigger,
            start: "top 60%",
            onEnter: () => image.classList.add('visible')
        });
    });

    // 7. General Fade Up elements
    gsap.utils.toArray('.gs-fade-up').forEach(element => {
        let delay = element.getAttribute('data-delay') || 0;
        gsap.from(element, {
            y: 40,
            opacity: 0,
            duration: 1,
            delay: delay,
            ease: "power2.out",
            scrollTrigger: {
                trigger: element,
                start: "top 85%"
            }
        });
    });

    // 8. CTA Parallax & Reveal
    gsap.to(".cta-title", { y: 0, opacity: 1, duration: 1, scrollTrigger: { trigger: ".cta-title", start: "top 80%" } });
    gsap.to(".cta-btn-wrapper", { y: 0, opacity: 1, duration: 1, delay: 0.2, scrollTrigger: { trigger: ".cta-title", start: "top 80%" } });

    gsap.to(".parallax-img", {
        yPercent: 30,
        ease: "none",
        scrollTrigger: {
            trigger: ".parallax-img",
            start: "top bottom",
            end: "bottom top",
            scrub: true
        }
    });

    // 9. Re-initialize jQuery CounterUp (from footer) manually for the new elements
    // We wait for a moment to ensure jQuery is loaded from footer
    setTimeout(function () {
        if (typeof $ !== 'undefined' && $.fn.counterUp) {
            $('.counter').counterUp({
                delay: 10,
                time: 2000
            });
        }
    }, 1000);

</script>

<?php include 'includes/footer.php'; ?>