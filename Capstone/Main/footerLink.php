<?php
session_start();

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>GoLah!</title>
  <link rel="stylesheet" href="about.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Advent+Pro:ital,wght@0,100..900;1,100..900&family=Josefin+Slab:ital,wght@0,100..700;1,100..700&display=swap" rel="stylesheet">
</head>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const fadeEls = document.querySelectorAll('.scroll-fade');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if(entry.isIntersecting){
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15 });

    fadeEls.forEach(el => observer.observe(el));

    // Initialize enhanced meteor shower with options for customization
    createEnhancedMeteors({
        starCount: 250,        // Increased star count 
        initialMeteors: 15,    // More initial meteors
        maxBurst: 5,           // Maximum meteors per burst
        meteorDensity: 'high', // Meteor shower density
        specialEffects: true   // Enable special effects like explosions
    });
});

// Enhanced meteor shower effect with options
function createEnhancedMeteors(options = {}) {
    // Default options
    const settings = {
        starCount: options.starCount || 200,
        initialMeteors: options.initialMeteors || 12,
        maxBurst: options.maxBurst || 4,
        meteorDensity: options.meteorDensity || 'medium',
        specialEffects: options.specialEffects !== undefined ? options.specialEffects : true
    };
    
    // Remove any existing meteor containers
    const existingContainer = document.querySelector('.meteors-container');
    if (existingContainer) {
        existingContainer.remove();
    }
    
    const meteorsContainer = document.createElement('div');
    meteorsContainer.className = 'meteors-container effect-container';
    document.body.prepend(meteorsContainer);
    
    // Create starfield background with parallax layers for depth
    createStarfield(meteorsContainer, settings.starCount);
    
    // Initial meteor burst
    for (let i = 0; i < settings.initialMeteors; i++) {
        setTimeout(() => {
            createMeteor(meteorsContainer, true);
        }, i * 250); // Staggered start for more natural effect
    }
    
    // Special event: Add occasional meteor storms
    let stormTimeout = null;
    function createMeteorStorm() {
        // Create a dramatic meteor storm (15-30 meteors in quick succession)
        const stormSize = 15 + Math.floor(Math.random() * 15);
        
        for (let i = 0; i < stormSize; i++) {
            setTimeout(() => {
                // Create meteors with similar trajectories for storm effect
                const baseAngle = Math.random() * 30 + 30;
                const angleVariation = 10;
                
                const meteor = createMeteor(meteorsContainer, false, {
                    angle: baseAngle + (Math.random() * angleVariation - angleVariation/2),
                    bright: Math.random() > 0.7, // More bright meteors in storm
                    speed: 0.8 + Math.random() * 0.4 // Similar speeds
                });
                
                // 20% chance for a "special" meteor in the storm
                if (settings.specialEffects && Math.random() > 0.8) {
                    createSpecialMeteor(meteorsContainer, {
                        type: Math.random() > 0.5 ? 'exploding' : 'fireball'
                    });
                }
            }, i * 100); // Closer together than normal meteors
        }
        
        // Schedule next storm (8-15 minutes)
        const nextStormDelay = (8 * 60 * 1000) + (Math.random() * 7 * 60 * 1000);
        stormTimeout = setTimeout(createMeteorStorm, nextStormDelay);
    }
    
    // Schedule first meteor storm (3-8 minutes after page load)
    if (settings.specialEffects) {
        stormTimeout = setTimeout(createMeteorStorm, (3 * 60 * 1000) + (Math.random() * 5 * 60 * 1000));
    }
    
    // Continuous meteor generation with variable timing
    function meteorLoop() {
        // Only continue if container still exists in DOM
        if (document.querySelector('.meteors-container')) {
            // Determine burst size based on meteor density setting
            let maxBurst;
            switch(settings.meteorDensity) {
                case 'low': maxBurst = 2; break;
                case 'high': maxBurst = settings.maxBurst; break;
                default: maxBurst = 4; // medium density
            }
            
            // Create 1-maxBurst meteors for a more natural shower effect
            const burstCount = 1 + Math.floor(Math.random() * maxBurst);
            
            for (let i = 0; i < burstCount; i++) {
                setTimeout(() => {
                    // 10% chance for a special meteor if enabled
                    if (settings.specialEffects && Math.random() > 0.9) {
                        createSpecialMeteor(meteorsContainer);
                    } else {
                        createMeteor(meteorsContainer);
                    }
                }, i * 200); // Small delay between meteors in a burst
            }
            
            // Schedule next meteor burst - timing depends on density
            let minDelay, maxDelay;
            switch(settings.meteorDensity) {
                case 'low':
                    minDelay = 2500;
                    maxDelay = 5000;
                    break;
                case 'high':
                    minDelay = 800;
                    maxDelay = 2000;
                    break;
                default: // medium
                    minDelay = 1500;
                    maxDelay = 3000;
            }
            
            const nextBurstDelay = Math.random() * (maxDelay - minDelay) + minDelay;
            setTimeout(meteorLoop, nextBurstDelay);
        }
    }
    
    // Start the loop with initial delay
    setTimeout(meteorLoop, 2000);
    
    // Add interactive meteor effect on click (if special effects enabled)
    if (settings.specialEffects) {
        document.addEventListener('click', function(e) {
            // Only create meteors for clicks within the main content area
            if (e.target.closest('button') || e.target.closest('a') || e.target.closest('input')) {
                return; // Don't create meteors when clicking interactive elements
            }
            
            // Create 3-6 meteors from click position
            const clickBurst = 3 + Math.floor(Math.random() * 4);
            for (let i = 0; i < clickBurst; i++) {
                setTimeout(() => {
                    const meteor = document.createElement('div');
                    meteor.className = 'meteor click-meteor';
                    
                    // Position at click coordinates
                    const x = e.clientX;
                    const y = e.clientY;
                    meteor.style.left = x + 'px';
                    meteor.style.top = y + 'px';
                    
                    // Random direction (full 360 degrees)
                    const angle = Math.random() * 360;
                    meteor.style.setProperty('--angle', `${angle}deg`);
                    
                    // Random speed
                    const duration = 0.5 + Math.random() * 1;
                    meteor.style.animationDuration = duration + 's';
                    
                    // Create tail
                    const tail = document.createElement('div');
                    tail.className = 'meteor-tail';
                    tail.style.width = (30 + Math.random() * 20) + 'px';
                    meteor.appendChild(tail);
                    
                    meteorsContainer.appendChild(meteor);
                    
                    // Remove after animation completes
                    setTimeout(() => {
                        if (meteor && meteor.parentNode) {
                            meteor.parentNode.removeChild(meteor);
                        }
                    }, duration * 1000);
                }, i * 50);
            }
        });
    }
    
    // Add cleanup function for page unload
    window.addEventListener('beforeunload', function() {
        if (stormTimeout) {
            clearTimeout(stormTimeout);
        }
    });
}

// Create beautiful starfield background with parallax effect
function createStarfield(container, count) {
    // Create three layers of stars for parallax effect
    const layers = 3;
    const starsPerLayer = Math.floor(count / layers);
    
    for (let layer = 0; layer < layers; layer++) {
        for (let i = 0; i < starsPerLayer; i++) {
            const star = document.createElement('div');
            star.className = `meteor-star layer-${layer + 1}`;
            
            // Random positioning
            star.style.left = Math.random() * 100 + 'vw';
            star.style.top = Math.random() * 100 + 'vh';
            
            // Different sizes for stars with twinkle effect
            const size = Math.random() * (2 + layer * 0.5) + 0.5;
            star.style.width = size + 'px';
            star.style.height = size + 'px';
            
            // Vary star brightness
            star.style.opacity = (Math.random() * 0.7) + 0.3;
            
            // Add color variation to some stars
            if (Math.random() > 0.85) {
                const hue = Math.floor(Math.random() * 60) + 200; // Blue-ish
                star.style.backgroundColor = `hsl(${hue}, 100%, 90%)`;
            } else if (Math.random() > 0.85) {
                const hue = Math.floor(Math.random() * 60); // Red/orange-ish
                star.style.backgroundColor = `hsl(${hue}, 100%, 85%)`;
            }
            
            // Add twinkle effect to some stars
            if (Math.random() > 0.5) {
                const duration = 3 + Math.random() * 5;
                star.style.animation = `twinkle ${duration}s infinite ease-in-out`;
                star.style.animationDelay = Math.random() * 5 + 's';
            }
            
            container.appendChild(star);
        }
    }
    
    // Add subtle parallax effect on mouse move
    document.addEventListener('mousemove', function(e) {
        if (!container.parentNode) return; // Check if container still exists
        
        const mouseX = e.clientX / window.innerWidth;
        const mouseY = e.clientY / window.innerHeight;
        
        // Move each layer at different speeds
        container.querySelectorAll('.layer-1').forEach(star => {
            star.style.transform = `translate(${mouseX * 5}px, ${mouseY * 5}px)`;
        });
        
        container.querySelectorAll('.layer-2').forEach(star => {
            star.style.transform = `translate(${mouseX * 10}px, ${mouseY * 10}px)`;
        });
        
        container.querySelectorAll('.layer-3').forEach(star => {
            star.style.transform = `translate(${mouseX * 15}px, ${mouseY * 15}px)`;
        });
    });
}

// Function to create a single meteor with enhanced styling
function createMeteor(container, isInitial = false, options = {}) {
    const meteor = document.createElement('div');
    meteor.className = 'meteor';
    
    // Random meteor characteristics (or use provided options)
    const brightMeteor = options.bright !== undefined ? options.bright : Math.random() > 0.85;
    const sizeMultiplier = brightMeteor ? (Math.random() * 1.5) + 2 : (Math.random() * 0.8) + 0.8;
    
    // Set meteor size
    meteor.style.width = (2.5 * sizeMultiplier) + 'px';
    meteor.style.height = (2.5 * sizeMultiplier) + 'px';
    
    // Create glow effect for meteor head
    const glow = Math.random() * 8 + (brightMeteor ? 10 : 4);
    meteor.style.boxShadow = `0 0 ${glow}px ${glow/2}px rgba(255, 255, 255, ${brightMeteor ? 0.8 : 0.6})`;
    
    // Create meteor tail element for better visual effect
    const tail = document.createElement('div');
    tail.className = 'meteor-tail';
    
    // Adjust tail length based on meteor size and random factor
    const tailLength = 50 + (sizeMultiplier * 35) + (Math.random() * 40);
    tail.style.width = tailLength + 'px';
    
    // Add subtle color to some meteors
    if (Math.random() > 0.7) {
        const hue = Math.floor(Math.random() * 60); // Warm colors
        const saturation = Math.floor(Math.random() * 30) + 10;
        meteor.style.backgroundColor = `hsl(${hue}, ${saturation}%, 95%)`;
        tail.style.background = `linear-gradient(to right, hsla(${hue}, ${saturation}%, 95%, 1), hsla(${hue}, ${saturation}%, 95%, 0))`;
    }
    
    meteor.appendChild(tail);
    
    // Position meteor (use options if provided, otherwise random)
    if (options.position) {
        meteor.style.top = options.position.top + 'vh';
        meteor.style.left = options.position.left + 'vw';
    } else {
        // Create a wider range of starting positions for more coverage
        const startZone = Math.random();
        let top, left;
        
        if (startZone < 0.6) {
            // Top edge (60% chance)
            top = -10;
            left = Math.random() * 90 + 5;
        } else if (startZone < 0.9) {
            // Left edge (30% chance)
            top = Math.random() * 30;
            left = -10;
        } else {
            // Right edge (10% chance, shorter paths)
            top = Math.random() * 15;
            left = Math.random() * 20 + 80;
        }
        
        meteor.style.top = top + 'vh';
        meteor.style.left = left + 'vw';
    }
    
    // Direction angle varies for more natural effect
    let angle;
    if (options.angle !== undefined) {
        angle = options.angle;
    } else {
        const left = parseFloat(meteor.style.left);
        if (left < 0) {
            // From left edge: 15° to 45°
            angle = Math.random() * 30 + 15;
        } else if (left > 80) {
            // From right edge: 135° to 165°
            angle = Math.random() * 30 + 135;
        } else {
            // From top: 30° to 150°
            angle = Math.random() * 120 + 30;
        }
    }
    
    meteor.style.setProperty('--angle', `${angle}deg`);
    
    // Animation duration - use options if provided
    const speed = options.speed !== undefined ? options.speed : 1;
    const baseDuration = brightMeteor ? 1 : 1.5;
    const duration = (baseDuration + Math.random() * 1) / (sizeMultiplier * 0.7 * speed);
    meteor.style.animationDuration = duration + 's';
    
    // Add animation delay for initial meteors
    if (isInitial) {
        meteor.style.animationDelay = Math.random() * 2 + 's';
    }
    
    container.appendChild(meteor);
    
    // Remove meteor after animation completes
    setTimeout(() => {
        if (meteor && meteor.parentNode) {
            meteor.parentNode.removeChild(meteor);
        }
    }, (isInitial ? 2000 : 0) + (duration * 1000));
    
    return meteor;
}

// Create special meteor effects (fireballs, explosions, etc)
function createSpecialMeteor(container, options = {}) {
    // Determine meteor type if not specified
    const type = options.type || (Math.random() > 0.5 ? 'fireball' : 'exploding');
    
    if (type === 'fireball') {
        // Create a large, bright, colorful meteor with a long trail
        const meteor = createMeteor(container, false, {
            bright: true,
            speed: 0.5 + Math.random() * 0.3 // Slower to be more visible
        });
        
        // Add special fireball class for styling
        meteor.classList.add('fireball');
        
        // Add pulsating effect
        meteor.style.animation = `meteor-fly linear forwards, pulse 0.5s infinite alternate`;
        
        // Add special color
        const hue = Math.floor(Math.random() * 40); // Red/orange range
        meteor.style.backgroundColor = `hsl(${hue}, 100%, 70%)`;
        meteor.style.boxShadow = `0 0 20px 10px hsla(${hue}, 100%, 60%, 0.8)`;
        
        // Make tail extra long and colorful
        const tail = meteor.querySelector('.meteor-tail');
        tail.style.width = (150 + Math.random() * 100) + 'px';
        tail.style.height = '3px';
        tail.style.background = `linear-gradient(to right, hsla(${hue}, 100%, 70%, 1), hsla(${hue}, 100%, 50%, 0.3), hsla(${hue}, 100%, 50%, 0))`;
        
    } else if (type === 'exploding') {
        // Create a meteor that will "explode"
        const meteor = createMeteor(container, false, {
            bright: true
        });
        
        // Adjust this meteor to explode mid-flight
        const duration = parseFloat(meteor.style.animationDuration);
        const explosionTime = duration * 0.6 * 1000; // Explode at 60% of the way through
        
        setTimeout(() => {
            if (!meteor.parentNode) return; // Check if meteor still exists
            
            // Get current position of the meteor
            const rect = meteor.getBoundingClientRect();
            const x = rect.left + rect.width / 2;
            const y = rect.top + rect.height / 2;
            
            // Create explosion
            createExplosion(container, x, y);
            
            // Remove the original meteor
            meteor.parentNode.removeChild(meteor);
            
        }, explosionTime);
    }
}

// Create explosion effect at specified coordinates
function createExplosion(container, x, y) {
    // Create explosion container
    const explosion = document.createElement('div');
    explosion.className = 'explosion';
    explosion.style.left = x + 'px';
    explosion.style.top = y + 'px';
    container.appendChild(explosion);
    
    // Add explosion pieces
    const particleCount = 15 + Math.floor(Math.random() * 10);
    
    for (let i = 0; i < particleCount; i++) {
        const particle = document.createElement('div');
        particle.className = 'explosion-particle';
        
        // Random size
        const size = 1 + Math.random() * 2;
        particle.style.width = size + 'px';
        particle.style.height = size + 'px';
        
        // Random direction
        const angle = Math.random() * 360;
        const distance = 50 + Math.random() * 50;
        particle.style.setProperty('--angle', angle + 'deg');
        particle.style.setProperty('--distance', distance + 'px');
        
        // Random duration
        const duration = 0.5 + Math.random() * 0.5;
        particle.style.animationDuration = duration + 's';
        
        explosion.appendChild(particle);
    }
    
    // Remove explosion after animation completes
    setTimeout(() => {
        if (explosion.parentNode) {
            explosion.parentNode.removeChild(explosion);
        }
    }, 2000);
}
</script>

<style>
body {
    background: linear-gradient(-45deg, #9290C3, #6A689D, #424077, #1B1A55, #070F2B, #2E3759, #535C91, #7A82B9);
    animation: gradient 15s ease infinite;
    background-size: 400% 400%;
    color: #eaf6fb;
    margin: 0;
    padding: 0;
    overflow-x: hidden;
}

/* Effect Container */
.effect-container {
    position: fixed;
    width: 100%;
    height: 100vh;
    top: 0;
    left: 0;
    pointer-events: none;
    z-index: 999;
    overflow: hidden;
}

/* Improved starfield styling with parallax layers */
.meteor-star {
    position: absolute;
    background-color: #ffffff;
    border-radius: 50%;
    z-index: 999;
    transition: transform 0.5s ease-out;
}

/* Layer-specific styling for parallax effect */
.layer-1 {
    z-index: 997;
    opacity: 0.7;
}

.layer-2 {
    z-index: 998;
}

.layer-3 {
    z-index: 999;
}

/* Twinkle animation for stars */
@keyframes twinkle {
    0% { opacity: 0.1; }
    50% { opacity: 1; }
    100% { opacity: 0.1; }
}

/* Enhanced meteor styling */
.meteor {
    position: absolute;
    background-color: #ffffff;
    border-radius: 50%;
    z-index: 1000;
    transform-origin: center;
    animation: meteor-fly linear forwards;
}

/* Fireball styling */
.fireball {
    z-index: 1001;
}

/* Pulsating effect for fireballs */
@keyframes pulse {
    0% { transform: scale(1) rotate(var(--angle, 45deg)); }
    100% { transform: scale(1.2) rotate(var(--angle, 45deg)); }
}

/* Click meteor styling */
.click-meteor {
    animation: click-meteor-fly 0.8s linear forwards;
}

/* Meteor tail styling */
.meteor-tail {
    position: absolute;
    height: 1.5px;
    background: linear-gradient(to right, rgba(255, 255, 255, 1), rgba(255, 255, 255, 0));
    transform: translateX(-99%) rotate(180deg);
    left: 0;
    top: 50%;
    margin-top: -0.75px;
    border-radius: 0 1px 1px 0;
    z-index: 999;
}

/* Explosion styling */
.explosion {
    position: fixed;
    pointer-events: none;
    z-index: 1002;
}

.explosion-particle {
    position: absolute;
    width: 2px;
    height: 2px;
    background-color: #fff;
    border-radius: 50%;
    transform: translate(-50%, -50%);
    animation: explode forwards;
    box-shadow: 0 0 3px 1px rgba(255, 255, 255, 0.7);
}

/* Animation for explosion particles */
@keyframes explode {
    0% {
        opacity: 1;
        transform: translate(-50%, -50%) scale(1);
    }
    100% {
        opacity: 0;
        transform: translate(
            calc(cos(var(--angle)) * var(--distance)), 
            calc(sin(var(--angle)) * var(--distance))
        ) scale(0);
    }
}

/* Enhanced meteor animation with improved trajectory */
@keyframes meteor-fly {
    0% {
        opacity: 0;
        transform: rotate(var(--angle, 45deg)) translateX(0);
    }
    5% {
        opacity: 1;
    }
    80% {
        opacity: 1;
    }
    100% {
        opacity: 0;
        transform: rotate(var(--angle, 45deg)) translateX(200vh);
    }
}

/* Animation for click-triggered meteors */
@keyframes click-meteor-fly {
    0% {
        opacity: 1;
        transform: scale(1) rotate(var(--angle)) translateX(0);
    }
    100% {
        opacity: 0;
        transform: scale(0.5) rotate(var(--angle)) translateX(100px);
    }
}

@keyframes gradient {
    0% {
        background-position: 0% 50%;
    }
    50% {
        background-position: 100% 50%;
    }
    100% {
        background-position: 0% 50%;
    }
}


html {
    scroll-behavior: smooth;
    scroll-padding-top: 75px; 
}

section[id] {
    scroll-margin-top: 100px; /* Should match the scroll-padding-top value */
}

/* Meteor shower styling */
.meteor-star {
    position: absolute;
    background-color: #ffffff;
    border-radius: 50%;
    opacity: 0.7;
}

.meteor {
    position: absolute;
    width: 2px;
    height: 2px;
    background: linear-gradient(to bottom right, rgba(255, 255, 255, 0), rgba(255, 255, 255, 1) 50%, rgba(255, 255, 255, 1));
    transform: rotate(45deg);
    animation: meteor linear;
    animation-fill-mode: forwards;
    z-index: 999;
}

.meteor::before {
    content: '';
    position: absolute;
    width: 50px;
    height: 1px;
    background: linear-gradient(to right, rgba(255, 255, 255, 1), rgba(255, 255, 255, 0));
    transform: translateY(0px) translateX(-100%);
}

@keyframes meteor {
    0% {
        opacity: 1;
        transform: scale(1) rotate(45deg) translate(0, 0);
    }
    100% {
        opacity: 0;
        transform: scale(0.5) rotate(45deg) translate(500px, 500px);
    }
}



@keyframes gradient {
            0% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
            100% {
                background-position: 0% 50%;
            }
        }

main {
    max-width: 1000px;
    margin: 10px auto 10px auto;
    padding: 190px 30px 8px;
    font-family: "Josefin Slab", serif;
}

@media (max-width: 500px) {
    main {
        padding: 130px 20px 20px;
    }
}
</style>

<body>

<!-- Placeholder for header -->
<?php include 'header.php'; ?>

<main>
    <!-- Privacy Policy -->
    <section class="privacy scroll-fade" id="privacy">
        <div class="transparentbox">
            <h2>Privacy Policy</h2>
            <p>At GoLah!, your privacy is important to us. This Privacy Policy explains how we collect, use, disclose, and safeguard your personal information when you use our website and services. By using GoLah!, you agree to the practices described below :</p>

            <h3>Information Collection</h3>
            <p>We collect personal information when you register, make a booking, or contact us.</p>

            <h3>Sharing Your Information</h3>
            <p>We do not sell or rent your personal data. We may share your information with:</p>
            <ul>
                <li>Trusted partners such as travel service providers ( e.g., hotels, tour operators )</li>
                <li>Third-party vendors who help us operate our platform ( e.g., payment processors, analytics )</li>
                <li>Government or legal authorities, if required by law or to protect our rights</li>
            </ul><br>
            <p>All third parties are required to handle your data securely and only for the purposes we’ve agreed upon.</p>

            <h3>Data Protection</h3>
            <p>We take appropriate technical and organizational measures to protect your personal data from loss, misuse, unauthorized access, disclosure, alteration, or destruction.</p>
        </div>
    </section>

    <!-- Terms of Service -->
    <section class="term scroll-fade" id="terms">
        <div class="transparentbox">
            <h2>Terms & Conditions</h2>
            <p>By using GoLah!, you agree to our terms and conditions. Please read them carefully.</p>

            <h3>User Accounts</h3>
            <p>To access certain features, you may need to register for a user account. You agree to:</p>
            <ul>
                <li>Provide accurate, current, and complete information</li>
                <li>Maintain the confidentiality of your account credentials</li>
                <li>Be responsible for all activities that occur under your account</li>
            </ul><br>
            <p>We reserve the right to suspend or terminate accounts that breach these terms or misuse the platform.</p>

            <h3>Cancellations & Refunds</h3>
            <p>Cancellation and refund policies depend on the terms of the individual service providers (e.g., hotels, tours). Users are encouraged to review these terms before booking. GoLah! will assist in facilitating communication between users and providers when necessary but does not control third-party policies.</p>

            <h3>Third-Party Links</h3>
            <p>GoLah! may include links to third-party websites. We are not responsible for the content, policies, or practices of those sites. Your use of those sites is at your own risk.</p>

            <h3>Limitation of Liability</h3>
            <p>GoLah! is not liable for any direct, indirect, incidental, special, consequential, or punitive damages arising from your use of the platform or services. We do not guarantee the accuracy, reliability, or availability of any content or services provided through GoLah!.</p>

            <h3>Changes to Terms</h3>
            <p>We may update these terms from time to time. We will notify users of significant changes via email or through the platform. Continued use of GoLah! after such changes constitutes your acceptance of the new terms.</p>
        </div>
    </section>

    <!-- FAQ / Q&A -->
    <section class="qna scroll-fade" id="qna">
        <div class="transparentbox">
            <h2>Frequently Asked Questions</h2>

            <h3>How do I book a trip?</h3>
            <p>Simply register or log in, browse available trips, and follow the booking instructions on each trip page.</p>

            <h3>Can I cancel or change my booking?</h3>
            <p>Yes, you can manage your bookings from your account dashboard. Cancellation policies may apply.</p>

            <h3>How do I become a tour guide?</h3>
            <p>Visit our <a href="/Capstone/Main/tourForm.php">Join Us</a> page and fill out the application form to get started.</p>

            <h3>What kind of experiences can I find on GoLah!?</h3>
            <p>We offer a wide range of experiences including adventure tours, food trails, island escapes, cultural workshops, eco-tourism packages, and more all across Malaysia.</p>

            <h3>Is GoLah! available in languages other than English?</h3>
            <p>Currently, our platform is available in English only, and we are working to include more language options to support international users.</p>
            
            <h3>Is transportation included in the experiences?</h3>
            <p>ome experiences include transport, while others do not. Please check the experience description for details.</p> 

            <h3>Can I review an experience after going on it?</h3>
            <p>Absolutely! We encourage you to leave honest reviews to help other travelers and improve the quality of our listings.</p>
        </div>
    </section>

    <!-- Contact Us -->
    <section class="contact scroll-fade" id="contact">
        <div class="contact-info transparentbox">
            <h2>Contact Us</h2>
            <p>If you have any questions or feedback, feel free to reach out to us!</p>
            <h3>Email: <a style="color: #fff; font-size: 17px; letter-spacing: 1px;">golahhhhh@gmail.com</a></h3>
            <h3>Phone: <a style="color: #fff; font-size: 17px; letter-spacing: 1px;">012 345 6789</a></h3>
            <h3>Instagram: <a style="color: #fff; font-size: 17px; letter-spacing: 1px;" onclick="location.href='https://www.instagram.com/apu_golah?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw=='">@apu_golah</a></h3> 
        </div>
    </section>
</main>

<!-- Placeholder for footer -->
<?php include $_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/footer.php'; ?>

</body>
</html>

