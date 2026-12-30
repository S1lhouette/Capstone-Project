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

<style>
  html {
    scroll-behavior: smooth;
    width: 100%; 
  }

  main {
        background: linear-gradient(
          -45deg,
        #1B2E4F,   
        #2B4773,    
        #385886,
        #2F4E80,
        #1B2E4F,    
        #23395F,    
        #2B4773,
        #385886
        );
        background-size: 400% 400%;
        animation: gradient 15s ease infinite;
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

  .scroll-progress-container {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: rgba(255, 255, 255, 0.1);
    z-index: 9999; 
  }

  .scroll-progress-bar {
    height: 100%;
    background: linear-gradient(to right,rgb(181, 181, 255),rgb(225, 201, 255));
    width: 0%;
    box-shadow: 0 0 10px rgba(126, 234, 238, 0.5);
    transition: width 0.1s ease-out;
  }

  .raindrop {
    position: absolute;
    width: 2px;
    background: linear-gradient(to bottom, rgba(255, 255, 255, 0), rgba(255, 255, 255, 0.7));
    border-radius: 0 0 5px 5px;
    pointer-events: none;
    opacity: 0.4;
  }

  /* Rain container should be behind the progress bar but above other elements */
  .rain-container {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100vh;
    overflow: hidden;
    z-index: 5;
    pointer-events: none;
  }
</style>

<script>
  // Animate About Us text on page load
  window.addEventListener('DOMContentLoaded', function() {
    document.querySelector('.about-title').classList.add('visible');
  });

  document.addEventListener('DOMContentLoaded', () => {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                console.log('Element visible:', entry.target); // debug
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '50px'
    });

    // Observe squares
    document.querySelectorAll('.about-square .square').forEach(square => {
        observer.observe(square);
    });

    // Scroll progress indicator
    const scrollProgressBar = document.querySelector('.scroll-progress-bar');
    
    function updateScrollProgress() {
      const scrollTop = window.scrollY;
      const docHeight = document.body.scrollHeight - window.innerHeight;
      const scrollPercent = (scrollTop / docHeight) * 100;
      scrollProgressBar.style.width = scrollPercent + '%';
    }
    
    window.addEventListener('scroll', updateScrollProgress);
    window.addEventListener('resize', updateScrollProgress);
    
    // Initial call to set the progress
    updateScrollProgress();

    // Rain effect
  function createRain() {
    const container = document.getElementById('rain-container');
    const windowWidth = window.innerWidth;
    const windowHeight = window.innerHeight;
    
    // Create raindrops
    const raindropCount = Math.floor(windowWidth / 5); // Adjust density
    
    for (let i = 0; i < raindropCount; i++) {
      const drop = document.createElement('div');
      drop.classList.add('raindrop');
      
      // Randomize raindrop properties
      const width = Math.random() * 1 + 1; // Width between 1-2px
      const height = Math.random() * 20 + 15; // Height between 15-35px
      const left = Math.random() * windowWidth;
      const duration = Math.random() * 0.5 + 0.7; // Duration between 0.7-1.2s
      const delay = Math.random() * 5; // Random delay for natural effect
      const opacity = Math.random() * 0.4 + 0.2; // Opacity between 0.2-0.6
      
      // Apply styles
      drop.style.width = `${width}px`;
      drop.style.height = `${height}px`;
      drop.style.left = `${left}px`;
      drop.style.opacity = opacity;
      drop.style.animation = `rainFall ${duration}s linear ${delay}s infinite`;
      
      container.appendChild(drop);
    }
    
    // Add the rainFall animation if it doesn't exist in the document
    if (!document.getElementById('rainAnimation')) {
      const style = document.createElement('style');
      style.id = 'rainAnimation';
      style.textContent = `
        @keyframes rainFall {
          0% {
            transform: translateY(-100px);
          }
          100% {
            transform: translateY(${windowHeight + 100}px);
          }
        }
      `;
      document.head.appendChild(style);
    }
  }

  // Initialize and handle resize
  createRain();
  window.addEventListener('resize', () => {
    const container = document.getElementById('rain-container');
    container.innerHTML = ''; // Clear existing raindrops
    createRain(); // Recreate for new window size
  });
});
</script>

<body>
<div class="rain-container" id="rain-container"></div>
<div class="scroll-progress-container">
  <div class="scroll-progress-bar"></div>
</div>

<!-- Placeholder for header -->
<?php include 'header.php'; ?>

<main>
  <!-- Scenic Header -->
  <section class="about-header">
    <a class="about-title">
      <span>A</span><span>b</span><span>o</span><span>u</span><span>t</span>
      <span style="width:0.5em;display:inline-block;"></span>
      <span>U</span><span>s</span>
    </a>
  </section>
   
  <!-- Shapes -->
  <section class="about-square">
    <div class="square"></div>
    <div class="square"></div>
    <div class="square"></div>
    <div class="square"></div>
    <div class="square"></div>
    <div class="square"></div>
    <div class="square"></div>
    <div class="square"></div>
    <div class="square"></div>  
    <div class="square"></div>
    <div class="square"></div>
    <div class="square"></div>
    <div class="square"></div>
    <div class="square"></div>
    <div class="square"></div>
  </section>

<!-- About Us Section -->
<section class="about-intro">
    <div class="intro-text">
      <h2>- Background -</h2>
      <p>GoLah! is your key to authentic Malaysian adventures. We specialize in off-the-beaten-path experiences from bustling night markets to serene rainforest treks. Our locally-led tours immerse you in Malaysia’s rich culture, mouthwatering cuisine, and breathtaking landscapes. Whether you crave urban excitement or nature escapes, we craft unforgettable journeys that connect you with the heart of this diverse nation. Let’s GoLah!</p>
    </div>
</section>

<br><br><br>

<section class="about-mission">
      <div class="about-image">
        <img src="/Capstone/Image/Wau.jpg" alt="Adventure" />
      </div>
      <div class="mission-text" style="position: relative; left: -10px;">
        <h2>- Our Mission -</h2>
        <p>We are dedicated to redefining travel in Malaysia by combining cutting-edge technology with authentic local expertise. Our platform empowers both domestic and international travelers with AI-powered personalized itineraries, real-time connections to trusted local guides, and collaborative trip planning tools making travel seamless, flexible, and stress free.</p>
        <p>Whether you're craving bustling city adventures, tranquil rainforest escapes, or immersive cultural experiences, GoLah! crafts journeys tailored to your interests. We bridge the gap between travelers and Malaysia’s hidden gems, ensuring every trip is as unique as you are.</p>
      </div>
</section>

<br><br><br>

<section class="about-mission">
    <div class="mission-text" style="position: relative; left: 10px;">
        <h2>- Our Story -</h2>
        <p>Born from a love of Malaysia's rich culture and breathtaking landscapes, GoLah! was created to transform how travelers experience this vibrant nation. We noticed visitors missing authentic local gems while sticking to tourist trails, and passionate guides struggling to share their expertise.</p>
        <p>GoLah! bridges this gap by combining smart technology with genuine local knowledge. Our platform crafts personalized adventures from hidden street food spots to off-the-beaten-path nature trails while supporting Malaysian communities. We're more than an itinerary planner; we're your local connection to Malaysia's true heart.</p>
        <p>Every journey we create celebrates authentic experiences, meaningful connections, and sustainable travel. Because the best trips aren't just about places they're about the people you meet and stories you collect along the way.</p>
      </div>
      <div class="about-image">
        <img src="/Capstone/Image/cam.jpg" alt="Adventure" />
      </div>
</section>

<br><br><br>

<section class="about-mission">
      <div class="about-image">
        <img src="/Capstone/Image/Bird.webp" alt="Adventure" />
      </div>
      <div class="mission-text" style="position: relative; left: -10px;">
        <h2>- Our Vision -</h2>
        <p>Our vision is to become Malaysia’s leading tourism platform, empowering travelers from around the world to explore the country in a way that is authentic, immersive, and impactful. We aim to redefine the travel experience by promoting not just famous landmarks, but also the hidden gems, local cultures, and untold stories that make Malaysia truly unique.</p>
        <p>We envision a future where travel contributes to the growth of local communities, supports eco-friendly practices, and fosters cultural understanding among people of different backgrounds. By bridging the gap between travelers and local experiences, we strive to build a tourism ecosystem that is inclusive, sustainable, and community-driven.</p>
      </div>
</section>

<br><br><br>

  <!-- 4 Image Layout -->
<section class="about-gallery">
    <div class="gallery-text">
      <h2>- Gallery -</h2>
    </div>
    <div class="gallery-box">
        <div class="gallery-1">
            <div class="gallery-left">
                <img src="/Capstone/Image/Hole.avif" alt="Adventure" />
            </div>
        </div>
        <div class="gallery-2">
            <div class="gallery-top">
                <img src="/Capstone/Image/KLCC.png" alt="Nature" />
            </div>
            <div class="gallery-bottom">
                <img src="/Capstone/Image/Stair.jpg" alt="Explore" />
            </div>
        </div>
        <div class="gallery-3">
            <div class="gallery-right">
                <img src="/Capstone/Image/Building.avif" alt="Vertical Adventure" />
            </div>
        </div>
    </div>
</section>

<br><br><br>
</main>

<!-- Placeholder for footer -->
<?php include $_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/footer.php'; ?>
</body>
</html>

