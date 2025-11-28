<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PrimeProperties - Your Trusted Real Estate Partner</title>
    <meta name="description" content="PrimeProperties offers premium real estate services with a wide selection of properties.">
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#D19000',   // Gold
                        secondary: '#000000', // Black
                        dark: '#050505',      // Deep Black
                        accent: '#1a1a1a',    // Dark Gray
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    }
                }
            }
        }
    </script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <style type="text/tailwindcss">
        /* CUSTOM UTILITIES */
        @layer utilities {
            /* Nav Link Underline Animation - Refactored to use theme colors */
            .nav-link { 
                @apply relative;
            }
            .nav-link::after {
                content: ''; 
                @apply absolute w-0 h-[1px] bottom-[-4px] left-0 bg-primary transition-[width] duration-300 ease-in-out;
            }
            .nav-link:hover::after { 
                @apply w-full; 
            }

            /* Hamburger Animation Classes */
            .hamburger-box { 
                @apply w-[40px] h-[24px] relative cursor-pointer; 
            }
            .hamburger-inner {
                @apply block top-1/2 -mt-[1px] w-full h-[2px] bg-white absolute transition-transform duration-150 ease-out;
            }
            .hamburger-inner::before, .hamburger-inner::after {
                content: ""; 
                @apply block w-full h-[2px] bg-white absolute transition-transform duration-150 ease-out;
            }
            .hamburger-inner::before { @apply -top-[8px]; }
            .hamburger-inner::after { @apply -bottom-[8px]; }

            /* Active Hamburger State using theme colors */
            body.menu-open .hamburger-inner { 
                @apply rotate-45 bg-primary; 
            }
            body.menu-open .hamburger-inner::before { 
                @apply top-0 opacity-0; 
            }
            body.menu-open .hamburger-inner::after { 
                @apply bottom-0 -rotate-90 bg-primary; 
            }

            /* Mobile Overlay */
            .mobile-overlay {
                @apply fixed inset-0 bg-secondary z-40 flex items-center justify-center translate-y-[-100%] transition-transform duration-[600ms] ease-[cubic-bezier(0.7,0,0.3,1)];
            }
            body.menu-open .mobile-overlay { 
                @apply translate-y-0; 
            }
        }
    </style>
</head>
<body class="bg-dark text-white font-sans antialiased">

    <header id="navbar" class="fixed w-full top-0 z-50 transition-all duration-500 py-8">
        <div class="container mx-auto px-6">
            <div class="flex justify-between items-center">
                
               <a href="index.php" class="z-50 relative group">
    <div class="flex items-center gap-2 lg:ml-24">
        <div class="bg-white rounded-xl p-2 shadow-md">
            <img src="./assets/images/logo.png" alt="PrimeProperties" class="w-24 h-auto">
        </div>
    </div>
</a>


                <nav class="hidden md:flex items-center gap-10">
                    <a href="index.php" class="text-sm font-bold uppercase tracking-widest text-gray-300 hover:text-white nav-link transition-colors">Home</a>
                    <a href="about.php" class="text-sm font-bold uppercase tracking-widest text-gray-300 hover:text-white nav-link transition-colors">About</a>
                    <a href="properties.php" class="text-sm font-bold uppercase tracking-widest text-gray-300 hover:text-white nav-link transition-colors">Properties</a>
                    <a href="our-partner.php" class="text-sm font-bold uppercase tracking-widest text-gray-300 hover:text-white nav-link transition-colors">Partners</a>
                    <a href="contact.php" class="text-sm font-bold uppercase tracking-widest text-gray-300 hover:text-white nav-link transition-colors">Contact</a>
                </nav>

                <div class="flex items-center gap-6">
                    <div class="hidden md:block magnetic-wrap">
                        <a href="contact.php" class="magnetic-area px-6 py-3 border border-white/20 rounded-full text-xs font-bold uppercase tracking-widest hover:bg-primary hover:border-primary hover:text-secondary transition-all duration-300">
                            Inquire Now
                        </a>
                    </div>

                    <div class="md:hidden z-50" id="mobile-toggle">
                        <div class="hamburger-box">
                            <div class="hamburger-inner"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="mobile-overlay">
        <div class="text-center space-y-8">
            <div class="overflow-hidden"><a href="index.php" class="mobile-link block text-4xl font-black text-white hover:text-primary transition-colors transform translate-y-full">HOME</a></div>
            <div class="overflow-hidden"><a href="about.php" class="mobile-link block text-4xl font-black text-white hover:text-primary transition-colors transform translate-y-full">ABOUT</a></div>
            <div class="overflow-hidden"><a href="properties.php" class="mobile-link block text-4xl font-black text-white hover:text-primary transition-colors transform translate-y-full">PROPERTIES</a></div>
            <div class="overflow-hidden"><a href="our-partner.php" class="mobile-link block text-4xl font-black text-white hover:text-primary transition-colors transform translate-y-full">PARTNERS</a></div>
            <div class="overflow-hidden"><a href="contact.php" class="mobile-link block text-4xl font-black text-white hover:text-primary transition-colors transform translate-y-full">CONTACT</a></div>
            
            <div class="pt-8 overflow-hidden">
                <a href="contact.php" class="mobile-link inline-block border-b border-primary text-primary pb-1 uppercase tracking-widest text-sm transform translate-y-full">Start a Project</a>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script>
        // Navbar Transition Logic (Updated to use Tailwind Classes)
        window.addEventListener('scroll', () => {
            const nav = document.getElementById('navbar');
            if (window.scrollY > 50) {
                // Scrolled State: Dark background with blur
                nav.classList.remove('py-8');
                nav.classList.add('py-4', 'bg-dark/90', 'backdrop-blur-md', 'border-b', 'border-white/5');
            } else {
                // Top State: Transparent
                nav.classList.add('py-8');
                nav.classList.remove('py-4', 'bg-dark/90', 'backdrop-blur-md', 'border-b', 'border-white/5');
            }
        });

        // Mobile Menu Toggle
        const toggleBtn = document.getElementById('mobile-toggle');
        const body = document.body;
        const mobileLinks = document.querySelectorAll('.mobile-link');

        toggleBtn.addEventListener('click', () => {
            body.classList.toggle('menu-open');
            
            if (body.classList.contains('menu-open')) {
                gsap.to(mobileLinks, {
                    y: 0,
                    duration: 0.8,
                    stagger: 0.1,
                    ease: "power4.out",
                    delay: 0.2
                });
            } else {
                gsap.to(mobileLinks, {
                    y: '100%',
                    duration: 0.5,
                    ease: "power2.in"
                });
            }
        });
    </script>