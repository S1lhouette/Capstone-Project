<?php

$current_url = $_SERVER['REQUEST_URI'];
$current_title = basename($_SERVER['PHP_SELF']);
$current_title = ucwords(str_replace(['.php', '-', '_'], ['', ' ', ' '], $current_title));
if ($current_title === 'Index') $current_title = 'Home';

// Set your dashboard/home URLs here
$dashboard_urls = [
    '/Capstone/Admin/admin.php',
    '/Capstone/TourGuide/tourGuide.php',
    '/Capstone/Tourist/tourist.php',
    '/Capstone/index.php'
];

// If on dashboard/home, reset breadcrumb to just Home
if (in_array($current_url, $dashboard_urls)) {
    $_SESSION['breadcrumb_trail'] = [
        [
            'title' => 'Home',
            'url' => $current_url
        ]
    ];
} else {
    // Initialize if not set
    if (!isset($_SESSION['breadcrumb_trail'])) {
        $_SESSION['breadcrumb_trail'] = [
            [
                'title' => 'Home',
                'url' => '/Capstone/index.php'
            ]
        ];
    }

    // Check if the current URL contains a query string
    $base_url = strtok($current_url, '?');
    $query_params = [];
    if (strpos($current_url, '?') !== false) {
        parse_str(parse_url($current_url, PHP_URL_QUERY), $query_params);
    }

    // Remove forward history if user navigates back and then to a new page
    $found = false;
    foreach ($_SESSION['breadcrumb_trail'] as $i => $crumb) {
        // Compare the base URL without query parameters
        $crumb_base_url = strtok($crumb['url'], '?');
        
        // If the base URLs match, consider it the same page
        if ($crumb_base_url === $base_url) {
            $_SESSION['breadcrumb_trail'] = array_slice($_SESSION['breadcrumb_trail'], 0, $i + 1);
            $found = true;
            break;
        }
    }
    
    // Pages to exclude from breadcrumb
    $excluded_pages = ['login.php', 'signup.php', 'tourForm.php'];

    $current_page = basename($current_url);

    // If the current page is in the excluded list, do not add it to the breadcrumb
    if (!in_array($current_page, $excluded_pages)) {
        $found = false;
        foreach ($_SESSION['breadcrumb_trail'] as $i => $crumb) {
            // Compare the base URL without query parameters
            $crumb_base_url = strtok($crumb['url'], '?');
            
            // If the base URLs match, consider it the same page
            if ($crumb_base_url === $base_url) {
                $_SESSION['breadcrumb_trail'] = array_slice($_SESSION['breadcrumb_trail'], 0, $i + 1);
                $found = true;
                break;
            }
        }
        
        if (!$found) {
            $_SESSION['breadcrumb_trail'][] = [
                'title' => $current_title,
                'url' => $current_url
            ];
        }
    }
}

function render_breadcrumb() {
    $trail = $_SESSION['breadcrumb_trail'];
    if (!$trail) return;
    echo '<nav aria-label="breadcrumb"><ol class="breadcrumb">';
    $last = count($trail) - 1;
    foreach ($trail as $i => $crumb) {
        if ($i < $last) {
            echo '<li class="breadcrumb-item"><a href="' . htmlspecialchars($crumb['url']) . '">' . htmlspecialchars($crumb['title']) . '</a></li>';
        } else {
            echo '<li class="breadcrumb-item active" aria-current="page">' . htmlspecialchars($crumb['title']) . '</li>';
        }
    }
    echo '</ol></nav>';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Advent+Pro:ital,wght@0,100..900;1,100..900&family=Major+Mono+Display&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>

<style>
    *{
  margin: 0;
  padding: 0;
}

header {
  position: fixed;
  width: 100%;
  top: 0;
  z-index: 1000;
  backdrop-filter: blur(5px); /* blur effect for a modern look */
  font-family: "Advent Pro", sans-serif;
}

.breadcrumb {
  position: fixed;
  top: 120px; 
  left: 10px;
  z-index: 999;
  padding: 13px 20px;
  backdrop-filter: blur(5px);
  background-color: rgb(216 214 214 / 65%);
  border-radius: 10px;
  max-width: 80%;
  overflow: hidden;
}

.breadcrumb-item a {
    color: #395B64;
    text-decoration: none;
    transition: color 0.3s ease;
}

.breadcrumb-item a:hover {
    color: #2C3333;
    text-decoration: underline;
}

.breadcrumb-item.active {
    color: #2C3333;
    font-weight: 500;
}

.banner {
  width: 100%;
  background-color: rgba(0, 0, 0, 0.65);
}

.navbar {
  width: 85%;
  margin: auto;
  padding: 25px 0;
  display: flex;
  align-items: center;
  justify-content: space-between;
  opacity: 1;
}

.header-logo {
  font-size: 40px;
  font-family: "Major Mono Display", monospace;
  display: flex;
  align-items: center;
  color: #ffffff;
  letter-spacing: 10px;
  font-weight: 200;
  position: relative;
  left: -30px;
  opacity: 1;
}

/* Navbar */
.navbar ul {
  position: relative;
  left: -5px;
  top: 8px;
}

.navbar ul li {
  list-style: none;
  display: inline-block;
  margin: 0 20px;
  position: relative;
}

.navbar ul li a {
  text-decoration: none;
  color: #fff;
  font-size: 18px;
  font-family: "Advent Pro", sans-serif;
  font-weight: 500;
  text-transform: uppercase;
  letter-spacing: 3px;
}

.navbar ul li::after {
  content: '';
  width: 0;
  height: 3px;
  background: #A5C9CA;
  position: absolute;
  left: 0;
  bottom: -10px;
  transition: all 0.5s;
}


.navbar ul li:hover::after {
  width: 100%;
}

/* Search Bar */
.search-bar {
  display: flex;
  align-items: center;
  margin-left: 30px;
}

#search {
  padding: 10px 16px;
  border-radius: 20px;
  width: 260px;
  border: 2px solid #395B64;
  background: rgba(255,255,255,0.95);
  font-size: 16px;
  color: #2C3333;
  transition: border-color 0.3s, box-shadow 0.3s;
  box-shadow: 0 2px 8px rgba(57,91,100,0.08);
  outline: none;
}

#search:focus {
  border-color: #76ABAE;
  box-shadow: 0 0 0 2px #76abae33;
}

/* Mobile Search Bar */
.search-bar-tablet {
  display: none;
  position: fixed;
  top: 120px;
  right: 20px;
  z-index: 100;
  width: 90%;
  max-width: 350px;
  border-radius: 16px;
  box-shadow: 0 2px 8px rgba(57,91,100,0.08);
  padding: 10px;
}

.search-bar-tablet #search {
  width: 100%;
  font-size: 12px;
  padding: 10px 14px;
  border-radius: 16px;
  border: 2px solid #395B64;
  background: #fff;
}

.search-bar-mobile #search {
  width: 230px;
  font-size: 12px;
  padding: 10px 14px;
  border-radius: 16px;
  border: 2px solid #395B64;
  background: #fff;
}

/* proifle */
.profile img{
  width: 55px;
  height: 55px;
  position: relative;
  left: 50px;
  cursor: pointer; 
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  border-radius: 50%; 
}

.profile img:hover {
    transform: scale(1.1); 
    box-shadow: 0 0 10px rgba(165, 201, 202, 0.5); 
}

.profile img:active {
    transform: scale(0.95); 
}

/* Popup styles */
  .popup {
    position: absolute; 
    top: 90px;
    right: -45px;
    width: 200px;
    background-color: #A5C9CA;
    border: 1px solid #ccc;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 20px 0 20px 0;
    z-index: 1050;
  }
    
    .popup.hidden {
    display: none;
    }
    
    .popup-buttons {
      display: flex;
      justify-content: center;
      gap: 8px;
      flex-direction: column;
    }
    
    .popup-buttons button {
      background-color: #395B64;
      padding: 10px 40px; 
      color: #fff;
      font-weight: 550;
      font-size: 14px;
      font-family: "Advent Pro", sans-serif;
      letter-spacing: 2px; 
      cursor: pointer;
      border-radius: 5px; 
      border: 2px solid #2C3333; 
      box-shadow: rgba(50, 50, 93, 0.25) 0px 2px 5px -1px, rgba(0, 0, 0, 0.3) 0px 1px 3px -1px;
      transition: background-color 0.3s, color 0.3s; /* Smooth transition for background and color */
      margin: 5px 0; /* Add spacing between buttons */
    }
    
    .popup-buttons button:hover {
      background-color: #fff;
      color: #2C3333;
    }
    
    .popup-buttons button:active {
      background-color: #FFC8C8;
    }

/* Login and Signup buttons */
.Auth {
    display: flex;
    gap: 20px;
    margin-right: 10px;
}

.Auth a {
    text-decoration: none;
    background: #4F46E5;
    padding: 10px 28px;
    color: #fff;
    font-size: 18px;
    border-radius: 5px;
    transition: all 0.5s;
    position: relative;
    left: 50px;
    text-transform: uppercase;
    letter-spacing: 2px;
}

.Auth a:hover {
    background: #C7D2FE;
    color: #1E293B;
}

.login, .signup {
    margin: 0 !important;
}
  
.search-bar-tablet {
    display: none; 
    position: fixed;
    top: 120px; 
    right: 0;
    margin-right: 100px;
    z-index: 1000;
}

/* Trip Dropdown */
.dropdown {
    position: relative;
}

.dropdown-menu {
    display: none;
    position: absolute;
    background-color: rgba(57, 91, 100, 1);
    min-width: 250px;
    z-index: 1003;
    border-radius: 8px;
    margin-top: 15px;
    padding: 8px 0;
    left: 50%;            
    opacity: 0;
    visibility: hidden;
    transform: translateX(-50%) translateY(-10px);
    transition: opacity 0.3s ease, transform 0.3s ease, visibility 0.3s;
    display: block; 
}

.dropdown-toggle {
    position: relative;
    padding-right: 15px !important;
}

.dropdown-toggle::after {
    font-size: 12px;
    margin-left: 4px;
    display: inline-block;
    vertical-align: middle;
    transition: transform 0.3s ease;
}

.dropdown:hover .dropdown-toggle::after {
    transform: rotate(180deg);
}

.dropdown-menu a {
    color: white;
    padding: 12px 20px;
    text-decoration: none;
    display: block;
    text-align: left;
    font-size: 12px;
    font-weight: 400;
    letter-spacing: 1px;
    transition: all 0.2s ease;
    border-left: 3px solid transparent;
}

.dropdown-menu a:hover {
    background-color: rgba(165, 201, 202, 1);
    color: #2C3333;
    border-left: 3px solid #fff;
    padding-left: 25px;
}

.dropdown:hover .dropdown-menu {
    opacity: 1;
    visibility: visible;
    transform: translateX(-50%) translateY(0);
}

/* Icons in Dropdown */
.dropdown-menu a i.fas.fa-heart {
    color: #fff; /* Default color */
    transition: color 0.3s, transform 0.3s;
}

.dropdown-menu a:hover i.fas.fa-heart {
    color: #ff4d6d; /* Red heart on hover */
    transform: scale(1.2);
}



/* Responsive Design */
@media (max-width: 1400px) {
  .navbar {
    width: 88%;
  }

  .navbar ul li {
    margin: 0 15px;
  }

  .navbar ul li a {
    font-size: 15px;
  }

  .header-logo {
    font-size: 30px;
    letter-spacing: 8px;
  }

  .profile img {
    width: 50px;
    height: 50px;
  }
}

@media (max-width: 1180px) {
  .navbar ul {
    position: relative;
    left: -10px;
  }

  .navbar ul li {
    margin: 0 10px;
  }

  .header-logo {
    font-size: 30px;
    letter-spacing: 4px;
  }

  .profile img {
    width: 40px;
    height: 40px;
  }

  .search-bar {
    display: none; 
  }

  .search-bar-tablet {
    display: block;
    z-index: 100
  }

  #search {
    padding: 8px 8px;
    border-radius: 10px;
    width: 240px;
    border: 2px solid #2C3333;
  }

  /* Login and Signup buttons */
  .Auth a {
      padding: 8px 19px;
      font-size: 15px;
      display: flex;
      align-items: center;
      justify-content: center;
  }
    
  .login {
      margin-right: 10px;
  }
    
  .signup {
      margin-left: 8px;
  }
  
}

/* Mobile Header and Burger Menu */
.mobile-header {
  display: none;
  padding: 15px;
  background-color: rgba(0, 0, 0, 0.65);
  align-items: center;
  justify-content: space-between;
}

.burger-menu {
  cursor: pointer;
  padding: 10px;
  z-index: 1002;
}

.burger-menu i {
  font-size: 24px;
  color: #ffffff;
}

/* Sidebar Navigation */
.sidebar-nav {
  position: fixed;
  top: 0;
  left: -300px; 
  width: 280px;
  height: 100vh;
  background-color: #ffffff;
  z-index: 1500;
  transition: left 0.3s ease-in-out;
  box-shadow: 2px 0 10px rgba(0, 0, 0, 0.2);
  overflow-y: auto;
}

.sidebar-nav.active {
  left: 0;
  height: 100vh; 
}

.sidebar-header {
  background-color:rgb(16, 27, 70); 
  padding: 20px;
  color: #333;
  display: flex;
  flex-direction: column;
  align-items: center;
}

.user-info {
  display: flex;
  align-items: center;
  width: 100%;
}

.profile-img img {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  margin-right: 15px;
}

.user-name {
  display: flex;
  flex-direction: row;
  color: #fff;
  gap: 100px;
  align-items: center;
  font-size: 16px;
  font-weight: 600;
}

.sign-out {
  font-size: 14px;
  color: #fff;
  cursor: pointer;
  margin-top: 5px;
}

.login-buttons {
  width: 100%;
  display: flex;
  justify-content: space-between;
}

.sidebar-login, .sidebar-signup {
  text-decoration: none;
  color: #333;
  font-weight: 500;
  padding: 5px 15px;
}

.sidebar-content {
  padding: 20px 0;
}

.sidebar-menu {
  list-style-type: none;
  padding: 0;
  margin: 0;
}

.sidebar-menu .menu-item {
  padding: 15px 20px;
  display: flex;
  align-items: center;
  transition: background-color 0.3s;
  cursor: pointer;
}

.sidebar-menu .menu-item:hover {
  background-color: #f5f5f5;
}

.sidebar-menu .menu-item i {
  margin-right: 15px;
  width: 20px;
  text-align: center;
  color: #333;
}

.sidebar-menu .menu-item a {
  text-decoration: none;
  color: #333;
  flex-grow: 1;
  font-size: 16px;
}

.submenu {
  list-style-type: none;
  padding-left: 35px;
  display: none;
  margin: 5px 0 0 0;
}

.submenu li {
  padding: 10px 0;
}

.submenu li a {
  text-decoration: none;
  color: #555;
  font-size: 14px;
  display: flex;
  align-items: center;
}

.submenu li a i {
  margin-right: 10px;
  width: 16px;
  font-size: 14px;
}

.menu-item.active .submenu {
  display: block;
}

/* Overlay */
.sidebar-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100vh;
  background-color: rgba(0, 0, 0, 0.5);
  z-index: 1400;
  display: none;
}

.sidebar-overlay.active {
  display: block;
}

/* Responsive adjustments */
@media (max-width: 768px) {
  .mobile-header {
    display: flex !important; 
    align-items: center;
    justify-content: space-between;
  }
  
  .burger-menu {
    display: flex;
    align-items: center;
    height: 40px;
  }
  
  .mobile-header .Auth {
    margin-left: auto;
    margin-right: 10px;
  }
  
  .mobile-header .Auth a {
    left: 0;
    position: relative;
    padding: 8px 16px;
  }

  .breadcrumb {
    top: 85px; 
    left: 5px;
    padding: 8px 15px;
  }

  .profile {
    display: none;
  }

  .search-bar-tablet {
    display: none;
  }

  .mobile-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  
  .mobile-header .profile img {
    width: 35px;
    height: 35px;
    position: relative;
    left: 0;
  }
  
  .banner {
    display: none; 
  }

  .Auth {
    margin-right: 50px;
  }

  .sidebar-login, .sidebar-signup {
    font-size: 14px;
    color: #fff;
  }
}
</style>
<body>
    <header>
        <div class="banner">
            <div class="navbar">
                <div class="header-logo">GoLah!</div>
                <ul>
                    <?php if (isset($_SESSION['role'])): ?>
                    <?php 
                      $role = strtolower($_SESSION['role']);
                      switch ($role) {
                          case 'admin':
                              echo '<li><a href="/Capstone/Admin/admin.php">Home</a></li>';
                              break;
                          case 'tour guide':
                              echo '<li><a href="/Capstone/TourGuide/tourGuide.php">Home</a></li>';
                              break;
                          case 'tourist':
                              echo '<li><a href="/Capstone/Tourist/tourist.php">Home</a></li>';
                              break;
                        }
                        ?>
                    <?php else: ?>
                        <li><a href="/Capstone/index.php">Home</a></li>
                    <?php endif; ?>

                    <li><a href="/Capstone/Main/about.php">About Us</a></li>
                    <li><a href="/Capstone/Main/footerLink.php">Support</a></li>

                    <?php if (isset($_SESSION['role'])): ?>
                        <li class="dropdown">
                          <a href="#" class="dropdown-toggle">Trips</a>
                          <div class="dropdown-menu">
                              <?php 
                              $role = strtolower($_SESSION['role']);
                              switch ($role) {
                                  case 'admin':
                                      echo '<a href="/Capstone/Admin/approveTrip.php"><i class="fas fa-eye"></i> View All Trips</a>';
                                      echo '<a href="/Capstone/Admin/manageAttractionSpot.php"><i class="fas fa-cogs"></i> Manage Attraction Spot</a>';
                                      break;
                                  case 'tour guide':
                                      echo '<a href="/Capstone/TourGuide/manageTrip.php"><i class="fas fa-route"></i> My Trips</a>';
                                      echo '<a href="/Capstone/TourGuide/createTrip.php"><i class="fas fa-plus-circle"></i> Create Trip</a>';
                                      break;
                                  case 'tourist':
                                      echo '<a href="/Capstone/Main/search.php?city=All&tab=trips"><i class="fas fa-search"></i> Explore Trips</a>';
                                      echo '<a href="/Capstone/Tourist/createItinerary.php"><i class="fas fa-bookmark"></i> Create Itinerary</a>';
                                      break;
                              }
                              ?>
                          </div>
                      </li>
                    <?php endif; ?>
                </ul>

                <!-- Search Bar and Profile/Auth Section -->
                <?php if (isset($_SESSION['role'])): ?>
    
                <!-- Show search bar and profile icon for logged in users -->
                <div class="search-bar">
                    <form method="GET" action="/Capstone/Main/search.php">
                        <input type="text" name="query" id="search" class="form-control" placeholder="🔍 Search for Trips or Users">
                    </form>
                </div>
                
                <!-- Profile Icon and Popup -->
                <div class="profile">
                    <img src="/Capstone/Image/profile.png" alt="Profile" class="profile-icon"> 
                    <div id="profile-popup" class="popup hidden">
                        <div class="popup-buttons">
                            <?php
                            $role = strtolower($_SESSION['role']);
                            switch ($role) {
                                case 'admin':
                                    echo '<button onclick="location.href=\'/Capstone/Admin/adminEditProfile.php\'" class="edit-profile">Edit Profile</button>';
                                    break;
                                case 'tour guide':
                                    echo '<button onclick="location.href=\'/Capstone/TourGuide/guideEditProfile.php\'" class="edit-profile">Edit Profile</button>';
                                    break;
                                case 'tourist':
                                    echo '<style>.popup { width: 240px; }</style>';
                                    echo '<button onclick="location.href=\'/Capstone/Tourist/bookingHistory.php\'" class="edit-profile">Booking History</button>';
                                    echo '<button onclick="location.href=\'/Capstone/Tourist/dashboard.php\'" class="edit-profile">My Dashboard</button>';
                                    echo '<button onclick="location.href=\'/Capstone/Tourist/touristEditProfile.php\'" class="edit-profile">Edit Profile</button>';
                                    break;
                            }
                            echo '<button onclick="handleLogout()" class="sign-out">Sign Out</button>';
                            ?>
                        </div>
                    </div>
                </div>
                <?php else: ?>
                <!-- Show only login/signup buttons for guests -->
                <div class="Auth" style="margin-left: auto;">
                    <?php
                    $current_page = basename($_SERVER['PHP_SELF']);
                    if ($current_page === 'login.php'): ?>
                        <a href="/Capstone/Main/signup.php" class="signup">Sign Up</a>
                    <?php elseif ($current_page === 'signup.php'): ?>
                        <a href="/Capstone/Main/login.php" class="login">Login</a>
                    <?php else: ?>
                        <a href="/Capstone/Main/login.php" class="login">Login</a>
                        <a href="/Capstone/Main/signup.php" class="signup">Sign Up</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
          </div>
        </div>

        <!-- Mobile Header -->
        <div class="mobile-header">
            <div class="burger-menu">
                <i class="fas fa-bars"></i>
            </div>
            <!-- Sidebar Navigation Menu -->
            <div class="sidebar-nav">
                <div class="sidebar-header">
                    <div class="user-info">
                        <?php if (isset($_SESSION['role'])): ?>
                            <div class="profile-img">
                                <img src="/Capstone/Image/profile.png" alt="Profile">
                            </div>
                            <div class="user-name">
                                <?php echo isset($_SESSION['username']) ? $_SESSION['username'] : 'User'; ?>
                                <span class="sign-out" onclick="handleLogout()">Sign out</span>
                            </div>
                        <?php else: ?>
                            <div class="login-buttons">
                                <a href="/Capstone/Main/login.php" class="sidebar-login">Login</a>
                                <a href="/Capstone/Main/signup.php" class="sidebar-signup">Sign Up</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="sidebar-content">
                    <ul class="sidebar-menu">
                        <li class="menu-item">
                            <i class="fas fa-home"></i>
                            <a href="<?php echo isset($_SESSION['role']) ? 
                                (strtolower($_SESSION['role']) == 'admin' ? '/Capstone/Admin/admin.php' : 
                                (strtolower($_SESSION['role']) == 'tour guide' ? '/Capstone/TourGuide/tourGuide.php' : 
                                '/Capstone/Tourist/tourist.php')) : '/Capstone/index.php'; ?>">Home</a>
                        </li>
                        <li class="menu-item">
                            <i class="fas fa-info-circle"></i>
                            <a href="/Capstone/Main/about.php">About Us</a>
                        </li>
                        <?php if (isset($_SESSION['role'])): ?>
                        <li class="menu-item">
                            <i class="fas fa-route"></i>
                            <a href="#">Trips</a>
                            <ul class="submenu">
                                <?php 
                                if (isset($_SESSION['role'])) {
                                    $role = strtolower($_SESSION['role']);
                                    switch ($role) {
                                        case 'admin':
                                            echo '<li><a href="/Capstone/Admin/approveTrip.php"><i class="fas fa-eye"></i> View All Trips</a></li>';
                                            echo '<li><a href="/Capstone/Admin/manageAttractionSpot.php"><i class="fas fa-cogs"></i> Manage Attraction Spot</a></li>';
                                            break;
                                        case 'tour guide':
                                            echo '<li><a href="/Capstone/TourGuide/manageTrip.php"><i class="fas fa-route"></i> My Trips</a></li>';
                                            echo '<li><a href="/Capstone/TourGuide/createTrip.php"><i class="fas fa-plus-circle"></i> Create Trip</a></li>';
                                            break;
                                        case 'tourist':
                                            echo '<li><a href="/Capstone/Main/search.php?city=All&tab=trips"><i class="fas fa-search"></i> Explore Trips</a></li>';
                                            echo '<li><a href="#"><i class="fas fa-bookmark"></i> AI Plan Trip</a></li>';
                                            break;
                                    }
                                } else {
                                    // Options for guests
                                    echo '<li><a href="/Capstone/Main/search.php?city=All&tab=trips"><i class="fas fa-search"></i> Sign Up</a></li>';
                                    echo '<li><a href="/Capstone/Main/login.php"><i class="fas fa-sign-in-alt"></i> Login</a></li>';
                                }
                                ?>
                            </ul>
                        </li>
                        <?php endif; ?>

                        <li class="menu-item">
                            <i class="fas fa-question-circle"></i>
                            <a href="/Capstone/Main/footerLink.php">Support</a>
                        </li>

                        <?php if (isset($_SESSION['role'])): ?>
                          <?php 
                              $role = strtolower($_SESSION['role']);
                              switch ($role) {
                                  case 'tourist':
                                      echo '
                                          <li class="menu-item">
                                              <i class="fas fa-user-circle"></i>
                                              <a href="/Capstone/Tourist/dashboard.php">My Profile</a>
                                          </li>';
                                      break;
                              }
                          ?>

                          <li class="menu-item">
                              <i class="fas fa-user-edit"></i>
                              <?php 
                              $role = strtolower($_SESSION['role']);
                              switch ($role) {
                                  case 'admin':
                                      echo '<a href="/Capstone/Admin/adminEditProfile.php">Edit Profile</a>';
                                      break;
                                  case 'tour guide':
                                      echo '<a href="/Capstone/TourGuide/guideEditProfile.php">Edit Profile</a>';
                                      break;
                                  case 'tourist':
                                      echo '<a href="/Capstone/Tourist/touristEditProfile.php">Edit Profile</a>';
                                      break;
                                  default:
                                      echo '<a href="#">Edit Profile</a>';
                              }
                              ?>
                          </li>
                      <?php endif; ?>
                    </ul>
                </div>
            </div>

            <div class="sidebar-overlay"></div>

            <!-- Show search bar and profile icon for logged in users -->
            <?php if (isset($_SESSION['role'])): ?>
            <div class="search-bar-mobile">
                <form method="GET" action="/Capstone/Main/search.php">
                    <input type="text" name="query" id="search" class="form-control" placeholder="🔍 Search for Trips or Users">
                </form>
            </div>
            <?php else: ?>
                <!-- Show only login/signup buttons for guests -->
                <div class="Auth" style="margin-left: auto;">
                    <?php
                    $current_page = basename($_SERVER['PHP_SELF']);
                    if ($current_page === 'login.php'): ?>
                        <a href="/Capstone/Main/signup.php" class="signup">Sign Up</a>
                    <?php elseif ($current_page === 'signup.php'): ?>
                        <a href="/Capstone/Main/login.php" class="login">Login</a>
                    <?php else: ?>
                        <a href="/Capstone/Main/login.php" class="login">Login</a>
                        <a href="/Capstone/Main/signup.php" class="signup">Sign Up</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </header>

    <?php render_breadcrumb(); ?>

    <!-- Show search bar and profile icon for logged in users -->
    <div class="search-bar-tablet">
        <form method="GET" action="/Capstone/Main/search.php">
              <input type="text" name="query" id="search" class="form-control" placeholder="🔍 Search for Trips or Users">
        </form>
    </div>

    <script>
    // Add event listeners for the profile popup after the header is loaded
    const profileIcon = document.querySelector('.profile-icon');
    const profilePopup = document.getElementById('profile-popup');

if (profileIcon && profilePopup) {
    profileIcon.addEventListener('click', () => {
        profilePopup.classList.toggle('hidden');
    });

    // Hide the popup when clicking outside of it
    window.addEventListener('click', (event) => {
        if (!profileIcon.contains(event.target) && !profilePopup.contains(event.target)) {
            profilePopup.classList.add('hidden');
        }
    });
}

// Log`out function
    function handleLogout() {
        if (confirm('Are you sure you want to sign out?')) {
            // Prevent back button after logout
            window.location.replace('/Capstone/Main/logout.php');
        }
    }

    // dropdown menu interaction
    document.addEventListener('DOMContentLoaded', function() {
        const dropdowns = document.querySelectorAll('.dropdown');
        
        dropdowns.forEach(dropdown => {
            const toggle = dropdown.querySelector('.dropdown-toggle');
            const menu = dropdown.querySelector('.dropdown-menu');
            
            // Add transition class when loaded
            setTimeout(() => {
                menu.classList.add('transition-ready');
            }, 100);
            
            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                // Close all other dropdowns
                dropdowns.forEach(otherDropdown => {
                    if (otherDropdown !== dropdown && otherDropdown.classList.contains('active')) {
                        otherDropdown.classList.remove('active');
                        otherDropdown.querySelector('.dropdown-menu').style.display = 'none';
                    }
                });
                
                // Toggle current dropdown
                dropdown.classList.toggle('active');
                menu.style.display = dropdown.classList.contains('active') ? 'block' : 'none';
            });
        });
        
        // Close dropdowns when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.dropdown')) {
                dropdowns.forEach(dropdown => {
                    dropdown.classList.remove('active');
                    dropdown.querySelector('.dropdown-menu').style.display = 'none';
                });
            }
        });
        
        // Add hover intent 
        dropdowns.forEach(dropdown => {
            let timeout;
            
            dropdown.addEventListener('mouseenter', () => {
                clearTimeout(timeout);
                
                // Close all other dropdowns
                dropdowns.forEach(otherDropdown => {
                    if (otherDropdown !== dropdown) {
                        otherDropdown.classList.remove('active');
                        otherDropdown.querySelector('.dropdown-menu').style.display = 'none';
                    }
                });
                
                dropdown.classList.add('active');
                dropdown.querySelector('.dropdown-menu').style.display = 'block';
            });
            
            dropdown.addEventListener('mouseleave', () => {
                timeout = setTimeout(() => {
                    dropdown.classList.remove('active');
                    dropdown.querySelector('.dropdown-menu').style.display = 'none';
                }, 200);
            });
        });
    });

    // burger menu functionality
    document.addEventListener('DOMContentLoaded', function() {
        const burgerMenu = document.querySelector('.burger-menu');
        const sidebarNav = document.querySelector('.sidebar-nav');
        const overlay = document.querySelector('.sidebar-overlay');
        const profileIconMobile = document.querySelector('.profile-icon-mobile');
        
        // Toggle sidebar when burger icon is clicked
        burgerMenu.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            sidebarNav.classList.toggle('active');
            overlay.classList.toggle('active');
            document.body.classList.toggle('sidebar-open'); // Prevent background scrolling
        });
        
        // Close sidebar when clicking overlay
        overlay.addEventListener('click', function() {
            sidebarNav.classList.remove('active');
            overlay.classList.remove('active');
            document.body.classList.remove('sidebar-open');
        });
        
        // Handle mobile profile click if it exists
        if (profileIconMobile) {
            profileIconMobile.addEventListener('click', () => {
                profilePopup.classList.toggle('hidden');
            });
        }
        
        // Better submenu handling for touch devices
        const menuItems = document.querySelectorAll('.menu-item');
        menuItems.forEach(item => {
            const hasSubmenu = item.querySelector('.submenu');
            const link = item.querySelector('a');
            
            if (hasSubmenu && link) {
                // Add special handling for menu items with submenus
                link.addEventListener('click', function(e) {
                    // Only prevent default if it's a parent menu item
                    if (this.getAttribute('href') === '#') {
                        e.preventDefault();
                    }
                    
                    item.classList.toggle('active');
                    
                    // Close other open submenus
                    menuItems.forEach(otherItem => {
                        if (otherItem !== item && otherItem.classList.contains('active')) {
                            otherItem.classList.remove('active');
                        }
                    });
                    
                    e.stopPropagation();
                });
            }
        });
        
        // Close sidebar when clicking a direct link
        const directLinks = document.querySelectorAll('.submenu a[href]:not([href="#"])');
        directLinks.forEach(link => {
            link.addEventListener('click', function() {
                sidebarNav.classList.remove('active');
                overlay.classList.remove('active');
                document.body.classList.remove('sidebar-open');
            });
        });
    });
    </script>
    
</body>
</html>
