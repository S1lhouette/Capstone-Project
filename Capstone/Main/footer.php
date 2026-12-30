<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Advent+Pro:ital,wght@0,100..900;1,100..900&family=Josefin+Slab:ital,wght@0,100..700;1,100..700&display=swap" rel="stylesheet">
</head>

<style>
  footer {
    padding: 10px 0;
    display: flex;
    flex-direction: row;
    align-items: center;
    justify-content: center;
    background-color: #091e3f;
    overflow: hidden;
    flex-wrap: wrap;
    position: relative;
    font-family: "Josefin Slab", serif;
    width: 100%;
    box-shadow: 0 -5px 15px rgba(0, 0, 0, 0.3);
}

/* Footer Section */
@media (max-width: 2600px) {
.Footer1, .Footer2, .Footer3 {
    flex: 1; 
    box-sizing: border-box;
    padding: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
}

.Footer2 {
    justify-content: center;
    left: 0;
    position: relative;
}

.Footer1 {
    font-size: 60px;
    display: flex;
    flex-direction: column;
}

.footer-logo {
    display: flex;
    align-items: center;
    flex-direction: row;
}

.logo {
    height: 120px;
    z-index: 1001; 
}

.logo-text {
    z-index: 1001;
    font-family: "Major Mono Display", monospace;
    font-size: 50px;
    color: #E7F6F2;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
}

/* Social Media */ 
.footer-social {
    display: flex;
    gap: 1rem; 
    align-items: center;
    white-space: nowrap;
}

.wrapper {
  display: inline-flex;
  list-style: none;
  height: 65px;
  width: 100%;
}

.wrapper .icon {
  position: relative;
  background: rgba(57, 91, 100, 0.3);
  color: #E7F6F2;
  border-radius: 50%;
  left: 90px;
  top: -10px;
  margin: 8px;
  width: 50px;
  height: 50px;
  font-size: 18px;
  display: flex;
  justify-content: center;
  align-items: center;
  flex-direction: column;
  box-shadow: 0 10px 10px rgba(0, 0, 0, 0.1);
  backdrop-filter: blur(5px);
  border: 1px solid rgba(255, 255, 255, 0.1);
  cursor: pointer;
  transition: all 0.5s;
  z-index: 1001;
}

.wrapper .facebook:hover {
  background: #1877f2;
  color: #fff;
}

.wrapper .twitter:hover {
  background: #1da1f2;
  color: #fff;
}

.wrapper .instagram:hover {
  background: #e4405f;
  color: #fff;
}

/* Footer Link*/
.Footer2 {
    display: flex;
    flex-direction: row;
    justify-content: center;
    align-items: center;
    padding: 0px 0;
    color: #bbdaff;
    z-index: 1001;
    position: relative;
    left: 0;
}

.link1, .link2 {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 0 100px;
}

.link1 h1, .link2 h1 {
    font-size: 45px;
    margin-bottom: 10px;
    color: #fff;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
}

.link1 a, .link2 a {
    font-size: 22px;
    font-weight: 500;
    margin-bottom: 10px;
    text-decoration: none;
    color: #a4fff4;
    transition: all 0.3s ease;
}

.link1 a:hover, .link2 a:hover {
    color: #fff;
    text-shadow: 0 0 10px rgba(255, 255, 255, 0.5);
    text-decoration: underline;
}

/* Apply for tour guide*/
.Footer3 {
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    padding: 20px 0;
}

.Footer3 p {
    font-size: 25px;
    color: #fff;
    margin-bottom: 20px;
    font-weight: 550;
    z-index: 1001; 
}

.Footer3 a {
    text-decoration: none;
    padding: 10px 60px;
    font-size: 18px;
    border-radius: 15px;
    z-index: 1001; 
    background: rgb(10 24 47 / 40%);
    backdrop-filter: blur(5px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: #fff;
    transition: all 0.3s ease;
}

.Footer3 a:hover {
    background: rgba(231, 246, 242, 0.2);
    transform: scale(1.05);
    box-shadow: 0 0 15px rgba(255, 255, 255, 0.3);
}

  /* Vector Image */
  .Footer1 img.img20,
  .Footer3 img.img20 {
      position: absolute;
      z-index: 1; 
      width: 400px;
      pointer-events: none; /* So it doesn't block clicks */
  }

  .Footer1 img.img20 {
      width: 420px; 
  }
      
  .Footer1 img.img20 {
      top: -40px; 
      left: 45px; 
  }

  .Footer3 img.img20 {
      bottom: 5px;
      right: 10px;  
  }
}

@media (max-width: 2000px) {
    .Footer1 img.img20 {
    width: 420px; 
    }

    .Footer1 img.img20 {
        top: -40px; 
        left: 45px; 
    }

    .link1, .link2 {
    padding: 0 40px;
    }

    .link1 a, .link2 a {
    font-size: 18px;
    }

    .link1 h1, .link2 h1 {
    font-size: 35px;
    font-weight: 550;
    text-shadow: #395B64 0px 0px 5px;
    margin-bottom: 5px;
    }
    
    /* Mobile Footer */
    .mobile-footer, .footer-social, .footer-links {
        display: none;
    }
}

@media (max-width: 1300px) {
    .link1 a, .link2 a {
    font-size: 18px;
    }

    .link1 h1, .link2 h1 {
    font-size: 20px;
    font-weight: 500;
    }
}

/* Responsive styles */
@media (max-width: 1200px) {
     .Footer2 h2 {
        font-size: 15px;
    }

    .Footer2 a {
        font-size: 15px;
    }
}

@media (max-width: 1024px) {
    /* Left */
    .Footer1 img.img20 {
        width: 350px; 
        position: absolute; 
        left: -75px; 
    }

    .logo-text {
        font-size: 30px; 
    }

    .logo {
        height: 80px; 
    }

    .wrapper .icon {
        position: relative; 
        top: 8px;
        left: -25px; 
    }

    /* Footer Link*/
    .Footer2 h2 {
        font-size: 15px;
    }

    .Footer2 a {
        font-size: 13px;
    }

    .link1, .link2 {
        padding: 0 30px; 
    }

    /* Become a Tour Guide */
    .Footer3 p {
        font-size: 23px;
    }

    .Footer3 a {
        padding: 10px 50px; 
        font-size: 18px; 
    }

    .Footer3 img.img20 {
        width: 300px; 
        position: absolute; 
        right: -40px; 
        bottom: -10px;
    }
}

/* Mobile Footer */
@media (max-width: 880px) {
    .Footer1, .Footer2, .Footer3 {
        display: none;
    }

    .mobile-footer {
        display: block;
    }

    .footer-links {
        display: flex;
        gap: 20px;
    }

    .mobile-footer {
        display: flex;
        width: 100%;
        justify-content: space-between;
        align-items: center;
        padding: 5px 15px;
    }

    .mobile-footer .mobile-logo {
        height: 30px;
        margin-right: 10px;
    }

    .footer-logo {
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        font-weight: bold;
        color: #E7F6F2;
        font-family: "Josefin Slab", serif;
    }

    .footer-links a {
        color: #E7F6F2;
        text-decoration: none;
        font-size: 16px;
    }

    .footer-links a:hover {
        text-decoration: underline;
    }
}
</style>

<body>
  <footer>

    <div class="Footer1">
      <div class="footer-logo">
        <img src="/Capstone/Image/Logo.png" alt="GoLah" class="logo">
        <span class="logo-text">GoLah!</span>
      </div>
      <img src="/Capstone/Image/vector-left.png" alt="GoLah" class="img20">

      <ul class="wrapper">
        <li class="icon facebook">
          <a href="https://www.facebook.com/" target="_blank" style="color: inherit;">
          <svg
            viewBox="0 0 320 512"
            height="1.2em"
            fill="currentColor"
            xmlns="http://www.w3.org/2000/svg"
          >
            <path
              d="M279.14 288l14.22-92.66h-88.91v-60.13c0-25.35 12.42-50.06 52.24-50.06h40.42V6.26S260.43 0 225.36 0c-73.22 0-121.08 44.38-121.08 124.72v70.62H22.89V288h81.39v224h100.17V288z"
            ></path>
          </svg>
        </li>
      <li class="icon twitter">
        <a href="https://www.facebook.com/" target="_blank" style="color: inherit;">
        <svg
          height="1.8em"
          fill="currentColor"
          viewBox="0 0 48 48"
          xmlns="http://www.w3.org/2000/svg"
          class="twitter"
        >
          <path
            d="M42,12.429c-1.323,0.586-2.746,0.977-4.247,1.162c1.526-0.906,2.7-2.351,3.251-4.058c-1.428,0.837-3.01,1.452-4.693,1.776C34.967,9.884,33.05,9,30.926,9c-4.08,0-7.387,3.278-7.387,7.32c0,0.572,0.067,1.129,0.193,1.67c-6.138-0.308-11.582-3.226-15.224-7.654c-0.64,1.082-1,2.349-1,3.686c0,2.541,1.301,4.778,3.285,6.096c-1.211-0.037-2.351-0.374-3.349-0.914c0,0.022,0,0.055,0,0.086c0,3.551,2.547,6.508,5.923,7.181c-0.617,0.169-1.269,0.263-1.941,0.263c-0.477,0-0.942-0.054-1.392-0.135c0.94,2.902,3.667,5.023,6.898,5.086c-2.528,1.96-5.712,3.134-9.174,3.134c-0.598,0-1.183-0.034-1.761-0.104C9.268,36.786,13.152,38,17.321,38c13.585,0,21.017-11.156,21.017-20.834c0-0.317-0.01-0.633-0.025-0.945C39.763,15.197,41.013,13.905,42,12.429"
          ></path>
        </svg>
      </li>
      <li class="icon instagram">
        <a href="https://www.instagram.com/apu_golah?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" target="_blank" style="color: inherit;">
        <svg
          xmlns="http://www.w3.org/2000/svg"
          height="1.2em"
          fill="currentColor"
          class="bi bi-instagram"
          viewBox="0 0 16 16"
        >
          <path
            d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.917 3.917 0 0 0-1.417.923A3.927 3.927 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.916 3.916 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.926 3.926 0 0 0-.923-1.417A3.911 3.911 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0h.003zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599.28.28.453.546.598.92.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.47 2.47 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.478 2.478 0 0 1-.92-.598 2.48 2.48 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233 0-2.136.008-2.388.046-3.231.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92.28-.28.546-.453.92-.598.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045v.002zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92zm-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217zm0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334z"
          ></path>
        </svg>
      </li>
      </ul>
    </div>

    <div class="Footer2">
      <div class="link1">
        <h1>About Us</h1>
        <a href="/Capstone/Main/about.php">About GoLah!</a>
        <a href="/Capstone/Main/footerLink.php#qna">Q&A</a>
        <a href="/Capstone/Main/footerLink.php#contact">Contact Us</a>
      </div>
      
      <div class="link2">
        <h1>Resources</h1>
        <a href="/Capstone/Main/signup.php">Sign Up</a>
        <a href="/Capstone/Main/footerLink.php#terms">Terms</a>
        <a href="/Capstone/Main/footerLink.php">Privacy & Policy</a>
      </div>
    </div>

    <div class="Footer3">
      <img src="/Capstone/Image/vector-right.png" alt="GoLah" class="img20">
      <p>Become a tour guide</p>
      <a href="/Capstone/Main/tourForm.php" class="guide-btn">Join Us</a>
    </div>

    <!-- These will only show on mobile -->
    <div class="mobile-footer">
        <div class="footer-logo">GoLah!</div>
        <div class="footer-links">
            <a href="/Capstone/Main/about.php">About</a>
            <a href="/Capstone/Main/footerLink.php#contact">Contact</a>
            <a href="/Capstone/Main/footerLink.php#terms">Terms</a>
        </div>
    </div>

  </footer>

<!-- Placeholder for chatbot -->
<?php include $_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/chatbot.php'; ?>
</body>
</html>
