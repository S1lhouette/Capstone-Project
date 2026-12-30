<?php
session_start();

// Check if user accessed this page after logout
if (isset($_SESSION['just_logged_out'])) {
    unset($_SESSION['just_logged_out']);
    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Cache-Control: post-check=0, pre-check=0", false);
    header("Pragma: no-cache");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>GoLah!</title>
  <link rel="stylesheet" href="/Capstone/Main/main.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Advent+Pro:ital,wght@0,100..900;1,100..900&family=Major+Mono+Display&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<style>
    header {
        background-color: rgb(216 214 214 / 35%);
    }

    .breadcrumb {
        display: none !important;
    }
</style>

<?php require_once $_SERVER['DOCUMENT_ROOT'].'/Capstone/Main/header.php'; ?>

<main>
    <section class="hero-main">
        <div class="banner-image">
            <img src="/Capstone/Image/banner-img-1.jpg" alt="Banner Image" class="banner-img">
        </div>
        <div class="banner-text">
            <h1>GoLah!</h1>
            <p>Your Travel Companion</p>
            <a href="/Capstone/Main/login.php" class="btn">Get Started</a>
        </div>
        </div>
    </section>

    <section class="ads">
        <div class="advertisement">
            <div class="carousel-container">
                <div class="carousel-slides">
                    <div class="carousel-slide">
                        <img src="/Capstone/Image/ads-img-6.jpg" alt="Ad 1">
                        <button onclick="location.href='/Capstone/Main/login.php'" class="know-more-btn">Know More</button>
                    </div>
                    <div class="carousel-slide">
                        <img src="/Capstone/Image/Sarawak1.png" alt="Ad 2">
                        <button onclick="location.href='/Capstone/Main/login.php'" class="know-more-btn">Know More</button>
                    </div>
                    <div class="carousel-slide">
                        <img src="/Capstone/Image/ads-img-5.jpg" alt="Ad 3">
                        <button onclick="location.href='/Capstone/Main/login.php'" class="know-more-btn">Know More</button>
                    </div>
                </div>
            </div>
          
            <div class="carousel-dots">
                <span class="dot active" onclick="goToSlide(0)"></span>
                <span class="dot" onclick="goToSlide(1)"></span>
                <span class="dot" onclick="goToSlide(2)"></span>
            </div>
        </div>
          
        <script>
            const slides = document.querySelector('.carousel-slides');
            const dots = document.querySelectorAll('.dot');
            let currentIndex = 0;
          
            function goToSlide(index) {
              currentIndex = index;
              slides.style.transform = `translateX(-${index * 100}%)`;
              dots.forEach(dot => dot.classList.remove('active'));
              dots[index].classList.add('active');
            }
          
            // Auto slide every 5 seconds
            setInterval(() => {
              currentIndex = (currentIndex + 1) % 3;
              goToSlide(currentIndex);
            }, 5000);
          </script>
    </section>

    <section class="content">
        <div class="content-container">

            <div class="image1">
                <img src="/Capstone/Image/Main-Img-1.jpg" alt="img1" class="img1">
            </div>

            <div class="image2">
                <img src="/Capstone/Image/Main-Img-2.jpg" alt="img2" class="img2">
                <img src="/Capstone/Image/Main-Img-3.webp" alt="img3" class="img2">
            </div>
            
            <div class="font">
            <h2>Discover Malaysia with GoLah!</h2>
            <p>Whether you’re craving the excitement of a vibrant city break or the tranquility of a nature escape, GoLah is here to make your travel dreams a reality with curated experiences, seamless planning, and unforgettable adventures tailored just for you.</p>
            <a href="/Capstone/Main/login.php" class="btn">🌍 Ready to explore?</a>
            </div>

        </div>
    </section>

    <section class="content2">
        <div class="content2-container">
            <h2>Meet Your Guides</h2>
        </div>
        <div class="content2-cards">
            <div class="card" style="width: 18rem;">
                <img src="/Capstone/Image/Main-card-1.jpeg" class="card-img-top" alt="...">
                <div class="card-body">
                  <h5 class="card-title">Emma Chen</h5>
                  <p class="card-text">Passionate nature guide helping you discover the wonders of butterflies up close.</p>
                </div>
            </div>

            <div class="card" style="width: 18rem;">
                <img src="/Capstone/Image/Main-card-2.jpg" class="card-img-top" alt="...">
                <div class="card-body">
                  <h5 class="card-title">Daniel Wong</h5>
                  <p class="card-text">Exploring city streets, Daniel shares historical tales and hidden stories from the past with visitors.</p>
                </div>
            </div>

            <div class="card" style="width: 18rem;">
                <img src="/Capstone/Image/main-card-3.jpg" class="card-img-top" alt="...">
                <div class="card-body">
                  <h5 class="card-title">Sophia Lim</h5>
                  <p class="card-text">Guides visitors through lush gardens, sharing unique plants and vibrant blooms</p>
                </div>
            </div>
        </div>
    </section>

    <section class="content3">
        <div class="content3-text">
            <h2>Become a Tour Guides</h2>
        </div>
        <div class="content3-container">
            <div class="tour-image">
                <img src="/Capstone/Image/bottom-1.jpg" alt="Tour Image" class="tour-img">
            </div>
            <div class="tour-info">
                <h2>Join Our Community</h2>
                <p>Connect with fellow travelers, share your experiences, and discover new adventures.</p>
                <a href="/Capstone/Main/tourForm.php" class="btn">Join Us</a>
            </div>
        </div>
    </section>
</main>

<!-- Placeholder for footer -->
<?php require_once $_SERVER['DOCUMENT_ROOT'].'/Capstone/Main/footer.php'; ?>

</body>
</html>

