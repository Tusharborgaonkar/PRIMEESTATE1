<?php
// Simple PHP data structure to represent the villas and services
$villas = [
    [
        'name' => 'Oasis Retreat', // CORRECTED: Removed the duplicate 'name' key that caused the parse error.
        'location' => 'Provence, France',
        // The coordinates shown in the video for the first villa are 23°05'12''
        'coords' => "23°05'12''",
        'image' => 'https://images.unsplash.com/photo-1723110994499-df46435aa4b3?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTB8fHJlYWxlc3RhdGV8ZW58MHx8MHx8fDA%3D&auto=format&fit=crop&q=60&w=600',
        'id' => 1
    ],
    [
        'name' => 'Château Elegance',
        'location' => 'Marrakech, Morocco',
        // The coordinates shown in the video for the second villa are 43°31'52''
        'coords' => "43°31'52''",
        'image' => 'https://images.unsplash.com/photo-1613977257363-707ba9348227?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MjN8fHJlYWxlc3RhdGV8ZW58MHx8MHx8fDA%3D&auto=format&fit=crop&q=60&w=600',
        'id' => 2
    ],
    [
        'name' => 'Enchanted Oasis Villa',
        'location' => 'Kyoto, Japan',
        // The coordinates shown in the video for the last one are 31°38'02''
        'coords' => "31°38'02''",
        'image' => 'https://images.unsplash.com/photo-1676500684456-99f21e42a6fe?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MzF8fHJlYWxlc3RhdGV8ZW58MHx8MHx8fDA%3D&auto=format&fit=crop&q=60&w=600',
        'id' => 3
    ]
];

$services = [
    ['title' => 'Event Planning', 'description' => 'Seamless and unforgettable events.', 'row' => 1, 'col' => 2, 'id' => 1],
    ['title' => 'Dedicated Concierge Service', 'description' => '24/7 personalized assistance.', 'row' => 1, 'col' => 3, 'id' => 2],
    ['title' => 'Personal Chef', 'description' => 'Gourmet dining experiences at home.', 'row' => 2, 'col' => 1, 'id' => 3],
    ['title' => 'Spa and Wellness', 'description' => 'In-villa treatments and tranquility.', 'row' => 2, 'col' => 2, 'id' => 4],
    ['title' => 'Childcare Services', 'description' => 'Trusted care for your little ones.', 'row' => 3, 'col' => 3, 'id' => 5],
    ['title' => 'Exclusive Tours', 'description' => 'Curated local experiences.', 'row' => 3, 'col' => 1, 'id' => 6],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orna Villas - Living Experiences</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Custom CSS for the clean, minimalist look and animations */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700;900&display=swap');

        :root {
            --primary-color: #1a1a1a;
            --secondary-color: #f7f7f7;
            --transition-duration: 1.2s;
            --cubic-bezier: cubic-bezier(0.86, 0, 0.07, 1); /* Custom, aggressive ease-out for a snappier feel */
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--secondary-color);
            color: var(--primary-color);
            overflow-x: hidden;
            scroll-behavior: smooth;
        }

        /* --- Hero Section Styling (From Original Code) --- */
        #hero-section {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            background-color: #000;
            overflow: hidden;
        }

        #hero-background-visual {
            position: absolute;
            inset: 0;
            background-image: url('https://images.unsplash.com/photo-1580587771525-78b9dba3b914?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1074');
            background-size: cover;
            background-position: center;
            opacity: 0;
            transform: scale(1.1);
            transition: opacity 2s var(--cubic-bezier), transform 2s var(--cubic-bezier);
        }

        .bg-active #hero-background-visual {
            opacity: 0.8;
            transform: scale(1);
        }

        .hero-text {
            font-size: 8vw;
            line-height: 0.9;
            font-weight: 900;
            opacity: 0;
            transition: all 1s var(--cubic-bezier);
            position: absolute;
            color: #fff;
        }

        .stage-1 #text-orna { opacity: 1; transform: translateY(0); }
        .stage-1 #text-villas { opacity: 1; transform: translateY(0); }
        .stage-2 #text-orna, .stage-2 #text-villas {
            opacity: 0;
            transform: translateX(-50vw);
            transition: all 1s var(--cubic-bezier);
        }
        .stage-2 #text-living {
            opacity: 1;
            color: var(--primary-color);
            font-size: 7vw;
            left: 10%;
            top: 30%;
            transform: translateY(0);
        }
        .stage-2 #text-experiences {
            opacity: 1;
            color: var(--primary-color);
            font-size: 7vw;
            right: 10%;
            top: 50%;
            transform: translateY(0);
        }

        #static-hero-content {
            opacity: 0;
            transition: opacity 1s linear 0.5s;
            position: absolute;
            inset: 0;
            color: var(--primary-color);
        }
        .ui-active #static-hero-content {
            opacity: 1;
        }
        .ui-active header {
            color: var(--primary-color) !important;
        }
        header {
            transition: color 1s;
        }
        header a, header span, header svg {
            color: #fff;
            transition: color 1s;
        }
        .ui-active header a, .ui-active header span, .ui-active header svg {
            color: var(--primary-color);
        }
        /* --- End Hero Section Styling --- */


        /* ================================================================
        VILLA SLIDER SECTION STYLING (REDESIGNED FOR CIRCULAR TRANSITION)
        ================================================================
        */
        #villas-section {
            height: 100vh;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            padding: 0;
            border-top: 1px solid #ccc; /* Separator from hero section */
        }

        /* Container for the dynamic number/metadata on the left */
        #villas-metadata {
            position: absolute;
            left: 50px;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            z-index: 20;
        }
        .villa-index-item {
            font-size: 3rem;
            font-weight: 300;
            line-height: 1.2;
            cursor: pointer;
            transition: all 0.5s ease-out;
            opacity: 0.3; /* Default opacity for non-active items */
        }
        .villa-index-item.active {
            opacity: 1 !important;
            font-weight: 500;
        }
        .index-line {
            height: 1px;
            width: 40px;
            background: var(--primary-color);
            margin: 10px 0;
            opacity: 0.5;
        }
        .best-of-month {
            font-size: 0.8rem;
            font-weight: 500;
            position: absolute;
            bottom: -150px;
            opacity: 0.7;
        }

        /* Slider Core - Absolute positioning for content */
        #villas-container-radial {
            width: 100vw;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        /* Central Clip-Path Area (The Circle) */
        #villa-clip-area {
            width: 550px;
            height: 550px;
            overflow: hidden;
            /* Key CSS: Clips the content to a circle */
            clip-path: circle(50% at 50% 50%);
            position: absolute;
            left: 50%;
            transform: translateX(-60%); /* Move the center of the circle to the left for better layout */
            box-shadow: 0 10px 50px rgba(0, 0, 0, 0.1);
            background-color: #333; /* Fallback/transition color */
        }

        /* Individual Image Slides - Fades between them */
        .villa-image-slide {
            position: absolute;
            inset: 0;
            opacity: 0;
            transition: opacity 1s var(--cubic-bezier);
        }
        .villa-image-slide.active {
            opacity: 1;
            z-index: 10;
        }
        .villa-image-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            /* Key CSS: This transform is updated by JS to create the radial spin effect */
            transition: transform 1.2s var(--cubic-bezier);
        }

        /* Villa Info/Text Area */
        .villa-info-text {
            position: absolute;
            left: 50%;
            margin-left: 175px; /* Adjust based on circle size for alignment */
            max-width: 300px;
            transition: opacity 0.8s var(--cubic-bezier), transform 0.8s var(--cubic-bezier);
            opacity: 0;
            transform: translateY(20px);
            z-index: 20;
        }
        .villa-info-text.active {
            opacity: 1;
            transform: translateY(0);
        }
        .villa-info-text h2 {
            font-size: 3.5rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
        }
        .villa-info-text p {
            font-size: 1.5rem;
            color: #777;
        }

        /* Coordinate Line and Text */
        #coords-line-wrapper {
            position: absolute;
            /* Positioned over the circular area */
            left: calc(50% - 60%);
            top: 50%;
            transform: translate(50%, -50%);
            width: 550px;
            height: 550px;
            pointer-events: none;
            overflow: visible;
            z-index: 30;
        }
        #coords-line {
            position: absolute;
            left: 50%;
            top: 50%;
            transform-origin: 0% 50%; /* Rotate from the center of the circle */
            height: 1px;
            width: 350px; /* Length of the line, extending beyond the circle */
            background-color: var(--primary-color);
            transition: transform 0.8s var(--cubic-bezier);
        }
        #coords-text {
            position: absolute;
            bottom: -30px;
            right: -150px; /* Position it relative to the end of the line */
            font-size: 1.8rem;
            font-weight: 400;
            transition: transform 0.8s var(--cubic-bezier), opacity 0.3s; /* Added transform transition */
            color: var(--primary-color);
            transform: rotate(45deg); /* Counter-rotate the text for readability */
            transform-origin: top left;
        }
        .villa-nav-button {
            position: absolute;
            top: 50%;
            right: 50px;
            transform: translateY(-50%);
            z-index: 40;
            border: 1px solid var(--primary-color);
        }

        /* ================================================================
        SERVICES GRID STYLING (MODIFIED FOR ANIMATION & TRANSPARENCY)
        ================================================================
        */
        
        /* Keyframes for Card Entrance Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        #services-section {
            background-image: url('https://images.unsplash.com/photo-1635108199650-8115b597e283?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NDR8fHJlYWxlc3RhdGV8ZW58MHx8MHx8fDA%3D&auto=format&fit=crop&q=60&w=600');
            background-size: cover;
            background-position: center;
            position: relative;
            padding-top: 5vh;
            padding-bottom: 5vh;
            isolation: isolate; 
        }
        #services-section::before {
            content: '';
            position: absolute;
            inset: 0;
            background-color: rgba(0, 0, 0, 0.4); /* Dark overlay */
            z-index: -1;
        }
        
        #services-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            grid-template-rows: repeat(3, 250px);
            gap: 1px;
            background-color: rgba(255, 255, 255, 0.2);
            margin-top: 10vh;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .service-card {
            /* 2. Default: Transparent background, white text */
            background-color: rgba(255, 255, 255, 0.0); /* Fully transparent card */
            padding: 2rem;
            position: relative;
            overflow: hidden;
            transition: all 0.4s ease-out; /* Smooth background transition */
            cursor: pointer;
            color: var(--secondary-color); /* Default text color is LIGHT/WHITE */
            border: 1px solid rgba(255, 255, 255, 0.1); /* Subtle white border */
        }
        
        /* 1. Entrance Animation Initial State */
        .service-card-animated {
            opacity: 0;
            transform: translateY(30px);
        }
        /* 1. Entrance Animation Active State (applied by JS) */
        .service-card.start-animation {
            animation: fadeInUp 0.8s var(--cubic-bezier) forwards;
        }

        /* 3. Hover state: White card, black text */
        .service-card.hover-active {
            background-color: var(--secondary-color); /* White background on hover */
            color: var(--primary-color); /* Dark text on hover */
            border-color: var(--secondary-color);
        }
        
        /* Ensure all text elements change color on hover */
        .service-card.hover-active .title,
        .service-card.hover-active .description-text { 
            color: var(--primary-color) !important; /* Dark text on hover */
        }
        
        /* Heading in the services section remains white */
        #services-section .w-full h2 {
            color: white; 
        }
        
        .service-card .title {
            font-size: 1.5rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
            transition: color 0.4s ease-out;
            color: var(--secondary-color); /* Default title color is LIGHT */
        }

        /* Default description color for readability on the dark background */
        .service-card .description-text { 
            color: rgba(255, 255, 255, 0.7); 
        }
        
        .service-card .details-btn {
            position: absolute;
            bottom: 2rem;
            right: 2rem;
            width: 40px;
            height: 40px;
            border: 1px solid var(--secondary-color); /* Light border by default */
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0.5; /* Always visible but subtle by default */
            transition: all 0.4s;
            color: var(--secondary-color); /* Button icon color is LIGHT by default */
        }

        /* Adjust button for hover state */
        .service-card.hover-active .details-btn {
            opacity: 1;
            border-color: var(--primary-color); /* Dark border on hover */
            color: var(--primary-color); /* Dark icon on hover */
        }

        /* --- Typewriter Animation CSS --- */
        .typing-text-container {
            display: inline-block;
            overflow: hidden;
            white-space: nowrap;
            margin: 0;
            font-weight: 500;
            /* Default: Hidden and transparent text/cursor */
            border-right: 0.15em solid transparent; 
            opacity: 0; 
            width: 0;
            transition: opacity 0.1s;
        }
        
        /* 3. Blinking Cursor Keyframes - Controlled by hover state */
        @keyframes blink-caret {
            from, to { border-color: transparent }
            50% { border-color: var(--primary-color); } /* Blink color is BLACK on hover (white card) */
        }
        
        /* 3. Typing Text Color on Hover */
        .service-card.hover-active .typing-text-container {
            color: var(--primary-color); /* Text color is BLACK on hover */
            border-right: 0.15em solid var(--primary-color); /* Initial cursor is BLACK on hover */
        }
        /* The existing .typing-animation class will inherit these new colors on hover. */
    </style>
</head>
<body class="bg-black">

    <header class="fixed top-0 left-0 right-0 z-50 p-6 flex justify-between items-center bg-transparent">
        <nav class="flex space-x-8 text-sm font-medium">
            <a href="#services-section" class="hover:opacity-70 transition">Services</a>
            <a href="#villas-section" class="hover:opacity-70 transition">Destinations</a>
            <span class="text-white opacity-50 transition">Orna Villas</span>
        </nav>
        <div class="flex items-center space-x-6 text-sm font-medium">
            <span>32 countries</span>
            <span>650 villas</span>
            <span>21 architects</span>
            <div class="flex space-x-3 ml-6">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
        </div>
    </header>

    <section id="hero-section" class="stage-0">

        <div id="hero-background-visual"></div>

        <div id="text-orna" class="hero-text left-1/4 top-1/4 translate-y-[20px]">Orna</div>
        <div id="text-villas" class="hero-text left-1/4 top-1/2 translate-y-[20px]">Villas</div>
        <div id="text-living" class="hero-text left-1/4 top-3/4 translate-y-[20px]">Living</div>
        <div id="text-experiences" class="hero-text right-1/4 top-1/2 translate-y-[20px]">Experiences</div>

        <div id="static-hero-content">
            <a href="#" class="absolute bottom-20 left-20 text-sm font-medium flex items-center space-x-2 hover:opacity-70 transition">
                <span class="border border-current rounded-full p-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </span>
                <span>Meet Our Team</span>
            </a>

            <p class="absolute bottom-20 left-[20%] max-w-sm text-sm text-gray-700">
                From the moment you arrive, you'll be captivated by the awe-inspiring architecture, breathtaking views, and the tranquil ambience that envelops each villa.
            </p>

            <button class="absolute top-1/2 right-20 transform -translate-y-1/2 bg-gray-900 text-white px-8 py-3 rounded-full text-sm font-medium hover:bg-gray-700 transition">
                Book your Stay
            </button>

            <div class="absolute bottom-20 right-20 flex items-center space-x-2 text-sm font-medium">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                <span>California</span>
                <span class="text-gray-500">(All Destinations)</span>
            </div>
        </div>
    </section>


    <section id="villas-section">

        <div id="coords-line-wrapper">
            <div id="coords-line" class="coords-line transform rotate-0">
                <span id="coords-text" class="coords-text text-gray-900">
                    <?php echo htmlspecialchars($villas[0]['coords']); ?>
                </span>
            </div>
        </div>

        <div id="villas-metadata">
            <div class="flex flex-col items-start">
                <?php foreach ($villas as $i => $villa): ?>
                    <span class="villa-index-item <?php echo $i === 0 ? 'active' : ''; ?>"
                        data-index="<?php echo $i; ?>" onclick="changeSlideTo(<?php echo $i; ?>)">
                        0<?php echo $i + 1; ?>
                    </span>
                    <?php if ($i === 0): ?>
                        <div class="index-line"></div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
            <span class="best-of-month">Best of the Month</span>
        </div>

        <div id="villas-container-radial">

            <div id="villa-clip-area">
                <?php foreach ($villas as $index => $villa): ?>
                    <div class="villa-image-slide <?php echo $index === 0 ? 'active' : ''; ?>" data-slide-index="<?php echo $index; ?>">
                        <img id="villa-img-<?php echo $index; ?>" src="<?php echo htmlspecialchars($villa['image']); ?>" alt="<?php echo htmlspecialchars($villa['name']); ?>">
                    </div>
                <?php endforeach; ?>
            </div>

            <?php foreach ($villas as $index => $villa): ?>
                <div class="villa-info-text <?php echo $index === 0 ? 'active' : ''; ?>" id="info-<?php echo $index; ?>">
                    <h2 class="font-light"><?php echo htmlspecialchars($villa['name']); ?></h2>
                    <p class="text-gray-500"><?php echo htmlspecialchars($villa['location']); ?></p>
                    <button class="mt-8 bg-gray-900 text-white px-8 py-3 rounded-none text-sm font-medium hover:bg-gray-700 transition">
                        Book this Villa
                    </button>
                </div>
            <?php endforeach; ?>

            <button onclick="changeSlide(1)" class="villa-nav-button p-3 rounded-full hover:bg-gray-200 transition z-30">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </button>

        </div>
    </section>

    <section id="services-section" class="py-20 px-20">
        <div class="w-full max-w-6xl mx-auto">
            <h2 class="text-3xl font-bold mb-12">Services</h2>
            <div id="services-grid">
                <?php foreach ($services as $service): ?>
                    <div class="service-card service-card-animated"
                         data-text="<?php echo htmlspecialchars($service['title']); ?>"
                         style="grid-row: <?php echo $service['row']; ?>; grid-column: <?php echo $service['col']; ?>;">

                                            <div class="title">
                            <span class="typing-text-container" data-full-text="<?php echo htmlspecialchars($service['title']); ?>">
                                <?php echo htmlspecialchars($service['title']); ?>
                            </span>
                        </div>

                        <p class="text-sm description-text mb-4"><?php echo htmlspecialchars($service['description']); ?></p>

                        <div class="details-btn">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <script>
        // --- Setup ---
        const heroSection = document.getElementById('hero-section');
        const body = document.body;

        // --- Intro Animation Script (Kept for continuity) ---
        function startIntroAnimation() {
            setTimeout(() => {
                heroSection.classList.add('stage-1');
            }, 50);

            setTimeout(() => {
                body.classList.remove('bg-black');
                body.classList.add('bg-white');
                heroSection.classList.remove('stage-1');
                heroSection.classList.add('stage-2', 'bg-active');
            }, 1800);

            setTimeout(() => {
                heroSection.classList.add('ui-active');

                // Final text adjustments for the static hero look
                document.getElementById('text-living').style.left = 'unset';
                document.getElementById('text-living').style.top = 'unset';
                document.getElementById('text-living').style.right = '40%';
                document.getElementById('text-living').style.bottom = '40%';
                document.getElementById('text-living').style.fontSize = '3vw';
                document.getElementById('text-living').style.fontWeight = '700';

                document.getElementById('text-experiences').style.left = 'unset';
                document.getElementById('text-experiences').style.top = 'unset';
                document.getElementById('text-experiences').style.right = '20%';
                document.getElementById('text-experiences').style.bottom = '20%';
                document.getElementById('text-experiences').style.fontSize = '3vw';
                document.getElementById('text-experiences').style.fontWeight = '700';
            }, 3000);
        }

        // --- Villa Slider Script (RADIAL TRANSITION) ---
        const coordsLine = document.getElementById('coords-line');
        const coordsText = document.getElementById('coords-text');
        const villaIndexItems = document.querySelectorAll('.villa-index-item');
        const villaImageSlides = document.querySelectorAll('.villa-image-slide');
        const villaInfoTexts = document.querySelectorAll('.villa-info-text');
        const villas = <?php echo json_encode($villas); ?>;
        let currentSlide = 0;
        const totalSlides = villas.length;
        let accumulatedRotation = 0; // Tracks the total rotation of the image
        let autoSlideInterval;
        const AUTOSLIDE_DELAY = 4000;
        const RADIAL_STEP = 90; // The degree the image rotates on each step

        // Rotation angles for the line to match the visual flow (Adjusted to closely match video look)
        // Values chosen to position the text at different points around the circle.
        const LINE_ROTATION_ANGLES = [45, 10, -50];

        // This function handles all visual updates when the slide changes
        function updateSlider(newIndex) {
            const previousIndex = currentSlide;

            // Clamp and calculate direction
            if (newIndex < 0) newIndex = totalSlides - 1;
            if (newIndex >= totalSlides) newIndex = 0;
            currentSlide = newIndex;

            // Determine if we moved forward or backward
            const direction = (newIndex > previousIndex || (newIndex === 0 && previousIndex === totalSlides - 1)) ? 1 : -1;

            // 1. Radial Image Rotation
            // Apply the rotation to ALL images so the transition is smooth
            // We use 90 degrees as the step for a crisp, rotating feel
            accumulatedRotation += (direction * RADIAL_STEP);

            villaImageSlides.forEach((slide, i) => {
                const img = slide.querySelector('img');

                if (i === currentSlide) {
                    slide.classList.add('active');
                } else {
                    slide.classList.remove('active');
                }

                // Apply the accumulated rotation to the image for the spinning effect
                img.style.transform = `scale(1.05) rotate(${accumulatedRotation}deg)`;
            });

            // 2. Update Coordinates and Line Rotation
            const currentVilla = villas[currentSlide];
            coordsText.textContent = currentVilla.coords;

            const rotationAngle = LINE_ROTATION_ANGLES[currentSlide % totalSlides];
            coordsLine.style.transform = `rotate(${rotationAngle}deg)`;
            // Counter-rotate text on the line so it remains horizontal relative to the screen
            coordsText.style.transform = `rotate(${-rotationAngle}deg)`;


            // 3. Update Slide Index Visuals
            villaIndexItems.forEach(item => {
                item.classList.remove('active');
                if (parseInt(item.getAttribute('data-index')) === currentSlide) {
                    item.classList.add('active');
                }
            });

            // 4. Update text visibility
             villaInfoTexts.forEach((info, i) => {
                info.classList.remove('active');
                if (i === currentSlide) {
                    info.classList.add('active');
                }
            });

            // 5. Reset the auto-slide timer whenever the slide changes (including manual change)
            resetAutoSlide();
        }

        // Public function for manual slide change (used by buttons)
        window.changeSlide = function(direction) {
            updateSlider(currentSlide + direction);
        }

        // Public function for direct slide change (used by index numbers)
        window.changeSlideTo = function(index) {
            // Calculate the shortest number of steps to maintain a continuous rotation feel
            let steps = index - currentSlide;
            if (Math.abs(steps) > totalSlides / 2) {
                steps = (steps > 0) ? steps - totalSlides : steps + totalSlides;
            }
            accumulatedRotation += (steps * RADIAL_STEP);
            updateSlider(index);
        }

        // Function to set up and reset the automatic slide transition
        function startAutoSlide() {
            autoSlideInterval = setInterval(() => {
                changeSlide(1); // Move to the next slide automatically
            }, AUTOSLIDE_DELAY);
        }

        function resetAutoSlide() {
            clearInterval(autoSlideInterval);
            startAutoSlide();
        }

        // --- Service Card Entrance Animation (Intersection Observer) ---
        const serviceCardsAnimated = document.querySelectorAll('.service-card-animated');

        const observerOptions = {
            root: null, // viewport
            rootMargin: '0px',
            threshold: 0.1 // Trigger when 10% of the element is visible
        };

        const serviceCardObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const card = entry.target;
                    // Stagger the animation based on its position in the NodeList
                    const delay = Array.from(serviceCardsAnimated).indexOf(card) * 150; // 150ms delay
                    
                    setTimeout(() => {
                        card.classList.add('start-animation');
                    }, delay);
                    
                    observer.unobserve(card); // Stop observing once animated
                }
            });
        }, observerOptions);

        serviceCardsAnimated.forEach(card => {
            serviceCardObserver.observe(card);
        });

        // --- Service Card Hover Animation ---
        const serviceCards = document.querySelectorAll('.service-card');

        serviceCards.forEach(card => {
            const typingTextContainer = card.querySelector('.typing-text-container');
            const titleElement = card.querySelector('.title');
            const fullText = typingTextContainer.getAttribute('data-full-text');

            // Keyframes for the typewriter effect are calculated dynamically based on text length
            const charCount = fullText.length;
            const animationDuration = Math.max(0.5, charCount * 0.05); // Min 0.5s, 50ms per character

            // Create a dynamic keyframes rule
            let styleSheet = null;
            for(let i = 0; i < document.styleSheets.length; i++) {
                if (document.styleSheets[i].ownerNode.id === 'custom-styles') {
                    styleSheet = document.styleSheets[i];
                    break;
                }
                if (document.styleSheets[i].href === null || document.styleSheets[i].href.indexOf('tailwind') > -1) {
                    styleSheet = document.styleSheets[i];
                    break; 
                }
            }
            const keyframeName = `typing-${charCount}`;
            let keyframesRule = null;
            try {
                for (let i = 0; i < styleSheet.cssRules.length; i++) {
                    if (styleSheet.cssRules[i].name === keyframeName) {
                        keyframesRule = styleSheet.cssRules[i];
                        break;
                    }
                }
                if (!keyframesRule) {
                    const newKeyframes = `@keyframes ${keyframeName} {
                        from { width: 0 }
                        to { width: 100% }
                    }`;
                    styleSheet.insertRule(newKeyframes, styleSheet.cssRules.length);
                }
            } catch (e) {
                 // Ignore if insertion fails
            }


            card.addEventListener('mouseenter', () => {
                card.classList.add('hover-active');

                // Hide the static title text to reveal the typing animation container
                titleElement.style.color = 'transparent';
                
                // Set text for typing animation
                typingTextContainer.textContent = fullText;
                typingTextContainer.style.opacity = '1';

                // Apply the typing animation dynamically
                // Note: The new blink-caret and text color are handled via CSS classes on .service-card.hover-active
                typingTextContainer.style.animation = `${keyframeName} ${animationDuration}s steps(${charCount}, end) forwards, blink-caret 0.75s step-end infinite`;
            });

            card.addEventListener('mouseleave', () => {
                card.classList.remove('hover-active');

                // Immediately stop the animation and reset styling
                typingTextContainer.style.animation = 'none';
                typingTextContainer.style.width = 'auto'; // Revert width
                typingTextContainer.style.opacity = '0'; // Hide the container
                titleElement.style.color = ''; // Revert to default color (handled by main CSS for light text)
            });
        });

        // Initialize the slider and start the intro animation on page load
        document.addEventListener('DOMContentLoaded', () => {
            // Start the synchronized dramatic intro animation
            startIntroAnimation();

            // Initialize slider to the first slide
            updateSlider(0);

            // Start the automatic slide transition
            startAutoSlide();
        });
    </script>

</body>
</html>