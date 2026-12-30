<?php
// Start the session
session_start();

// Include the database connection file
include($_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/conn.php');  //absolute path (you must enter specific path)

// Check if the user is logged in and has the role of 'Tourist'
if (!isset($_SESSION['userID']) || $_SESSION['role'] != 'Tourist') {
    header("Location: login.php");
    exit();
}

// Fetch attraction spots from DB
$sql = "SELECT spotID, city, description, picture FROM attractionspot";
$result = mysqli_query($dbConn, $sql);
$spots = [];
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $spots[] = $row;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GoLah!</title>
    <link rel="stylesheet" href="/Capstone/Tourist/tourist.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
</head>
<body>
<style>
main {
    min-height: fit-content;
    padding: 20px;
    margin-top: 170px;
}

.carousel-container {
    width: 100%;
    overflow: hidden;
    position: relative;
}

.carousel-slides {
    display: flex;
    transition: transform 0.5s ease;
    width: 100%;
}

.carousel-slide {
    min-width: 100%;
    flex: 0 0 auto;
    display: block !important;
}

@media (max-width: 320px) {
    .hero {
        margin-top: -30px;
    }
    
    .content2-container h2{
        font-size: 25px;
    }

    .content2-cards{
        margin-top: -28px;
        padding: 14px
    }

    .card-text{
        margin-bottom: 7px
    }
}
</style>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/header.php'; ?>
<main>

    <section class="hero">
        <div class="container">
            <h1>Dunno where to go?</h1>
            <p>Just tell it your interests or travel dates, and it will instantly generate a personalized trip plan for you complete with destinations, activities, and a suggested itinerary. It’s the perfect way to discover your next adventure effortlessly!</p>
            <a href="createItinerary.php" class="btn btn-primary">Get Started</a>
        </div>
    </section>

    <?php if (!empty($spots)): ?>
    <!-- Attraction Spot Banner -->
    <section class="ads">
    <div class="advertisement">
        <div class="carousel-container">
            <div class="carousel-slides">
                <?php foreach ($spots as $index => $spot):  ?>
                    <?php $imagePaths = json_decode($spot['picture'], true); ?>

                    <div class="carousel-slide" <?php if($index !== 0) echo 'style="display:none"'; ?>>
                        <img src="<?php echo htmlspecialchars($imagePaths[0]); ?>" alt="Spot <?php echo htmlspecialchars($spot['city']); ?>" style="width:100%; border-radius: 10px 10px 0 0;">
                        <div class="carousel-desc" style="padding: 20px; background: rgba(255,255,255,0.95); border-radius: 0 0 10px 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
                            <h5 style="margin-bottom: 8px;"><?php echo htmlspecialchars($spot['city']); ?></h5>
                            <p style="margin: 0;"><?php echo htmlspecialchars($spot['description']); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="carousel-dots">
            <?php foreach ($spots as $i => $spot): ?>
                <span class="dot<?php if($i === 0) echo ' active'; ?>" onclick="goToSlide(<?php echo $i; ?>)"></span>
            <?php endforeach; ?>
        </div>
    </div>
    <script>
        const slides = document.querySelectorAll('.carousel-slide');
        const slidesContainer = document.querySelector('.carousel-slides');
        const dots = document.querySelectorAll('.dot');
        let currentIndex = 0;
        
        function goToSlide(index) {
            // Update the transform to slide horizontally
            slidesContainer.style.transform = `translateX(-${index * 100}%)`;
            
            // Update active dot
            dots[currentIndex].classList.remove('active');
            currentIndex = index;
            dots[currentIndex].classList.add('active');
        }
        
        function nextSlide() {
            let nextIndex = (currentIndex + 1) % slides.length;
            goToSlide(nextIndex);
        }
        
        function prevSlide() {
            let prevIndex = (currentIndex - 1 + slides.length) % slides.length;
            goToSlide(prevIndex);
        }
        
        // Auto slide every 5 seconds
        let slideInterval = setInterval(nextSlide, 5000);
        
        // Pause auto-slide when hovering over carousel
        document.querySelector('.carousel-container').addEventListener('mouseenter', () => {
            clearInterval(slideInterval);
        });
        
        // Resume auto-slide when mouse leaves carousel
        document.querySelector('.carousel-container').addEventListener('mouseleave', () => {
            slideInterval = setInterval(nextSlide, 5000);
        });
    </script>
    </section>
    <?php endif; ?>

    <!-- Tour Guide Card -->
    <section class="content2">
        <div class="content2-container">
            <h2>Meet Your Guides</h2>
        </div>
        <div class="content2-cards">
            <?php
            // Fetch 3 random tour guides from database
            $guideQuery = "SELECT userID, username, bio, profilePicture, languagesSpoken FROM users 
                        WHERE role = 'Tour Guide' AND approvalStatus = 'Approved'
                        ORDER BY RAND() LIMIT 3";
            $guideResult = mysqli_query($dbConn, $guideQuery);
            
            if ($guideResult && mysqli_num_rows($guideResult) > 0) {
                while ($guide = mysqli_fetch_assoc($guideResult)) {
                    // Determine image source
                    $imgSrc = '';
                    if (!empty($guide['profilePicture']) && file_exists($_SERVER['DOCUMENT_ROOT'] . $guide['profilePicture'])) {
                        $imgSrc = htmlspecialchars($guide['profilePicture']);
                    } else {
                        $imgSrc = '/Capstone/Image/tourGuide.png';
                    }
                    
                    // Format languages spoken
                    $languages = 'N/A';
                    if (!empty($guide['languagesSpoken'])) {
                        $languages = str_replace(',', ', ', $guide['languagesSpoken']);
                        $languages = str_replace("'", "", $languages);
                    }
            ?>
                <div class="card" style="width: 18rem;">
                    <img src="<?php echo $imgSrc; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($guide['username']); ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($guide['username']); ?></h5>
                        <p class="card-text">Languages: <?php echo htmlspecialchars($languages); ?></p>
                        <p class="card-text"><?php echo !empty($guide['bio']) ? htmlspecialchars(substr($guide['bio'], 0, 100)) . '...' : 'No bio available.'; ?></p>
                        <a href="/Capstone/TourGuide/guideProfile.php?userID=<?php echo $guide['userID']; ?>" class="btn btn-primary">View Profile</a>
                    </div>
                </div>
            <?php
                }
            } else {
                // Display placeholder content if no guides are found
                echo '<div class="alert alert-info">No tour guides available at the moment.</div>';
            }
            ?>
        </div>
    </section>

    <section class="state">
        <div class="state-header">
            <h2>State in Malaysia</h2>
        </div>
        <div class="state-grid">
            <a href="/Capstone/Main/search.php?city=Johor&tab=trips" class="state-btn">Johor</a>
            <a href="/Capstone/Main/search.php?city=Kedah&tab=trips" class="state-btn">Kedah</a>
            <a href="/Capstone/Main/search.php?city=Kelantan&tab=trips" class="state-btn">Kelantan</a>
            <a href="/Capstone/Main/search.php?city=Melaka&tab=trips" class="state-btn">Melaka</a>
            <a href="/Capstone/Main/search.php?city=Negeri%20Sembilan&tab=trips" class="state-btn">Negeri Sembilan</a>
            <a href="/Capstone/Main/search.php?city=Pahang&tab=trips" class="state-btn">Pahang</a>
            <a href="/Capstone/Main/search.php?city=Penang&tab=trips" class="state-btn">Penang</a>
            <a href="/Capstone/Main/search.php?city=Perak&tab=trips" class="state-btn">Perak</a>
            <a href="/Capstone/Main/search.php?city=Perlis&tab=trips" class="state-btn">Perlis</a>
            <a href="/Capstone/Main/search.php?city=Selangor&tab=trips" class="state-btn">Selangor</a>
            <a href="/Capstone/Main/search.php?city=Terengganu&tab=trips" class="state-btn">Terengganu</a>
            <a href="/Capstone/Main/search.php?city=Sabah&tab=trips" class="state-btn">Sabah</a>
            <a href="/Capstone/Main/search.php?city=Sarawak&tab=trips" class="state-btn">Sarawak</a>
            <a href="/Capstone/Main/search.php?city=Klang%20Valley&tab=trips" class="state-btn">Klang Valley</a>
        </div>
    </section>
</main>
<!-- Placeholder for footer -->
<?php include $_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/footer.php'; ?>
</body>
</html>