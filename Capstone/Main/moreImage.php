<?php
session_start();
include($_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/conn.php');

// Get tripID from URL
$tripID = isset($_GET['tripID']) ? ($_GET['tripID']) : '';

// Fetch trip details
$trip = null;
$images = [];

if ($tripID > 0) {
    $stmt = $dbConn->prepare("SELECT * FROM itineraryrequests WHERE tripID = ?");
    $stmt->bind_param("s", $tripID);
    $stmt->execute();
    $result = $stmt->get_result();
    $trip = $result->fetch_assoc();
    $stmt->close();
    
    // Get images from trip's picture field
    if ($trip && !empty($trip['picture'])) {
        $imagePathArray = json_decode($trip['picture'], true);
        if (is_array($imagePathArray)) {
            $images = $imagePathArray;
        }
    }
}

// If no images found, use default
if (empty($images)) {
    $images = ['/Capstone/Image/bird.webp', '/Capstone/Image/art.jpg'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Trip Gallery - GoLah!</title>
  <link rel="stylesheet" href="tripDetail.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous"> 
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    main {
        padding: 180px 20px 20px;
    }
    
    .gallery-container {
      padding: 20px;
    }
    
    .gallery-header {
      margin-bottom: 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    
    .back-button {
      text-decoration: none;
      color: #333;
      display: flex;
      align-items: center;
      gap: 5px;
    }
    
    .image-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
      gap: 20px;
    }
    
    .image-item {
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      transition: transform 0.3s;
      aspect-ratio: 16/9;
      cursor: pointer;
    }
    
    .image-item:hover {
      transform: scale(1.03);
    }
    
    .image-item img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }
    
    .preview-modal {
        display: none; 
        position: fixed;
        z-index: 1010;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0,0,0,0.9);
        padding: 40px;
        box-sizing: border-box;
        justify-content: center;
        align-items: center;
        }
    
    .modal-content {
      margin: auto;
      display: block;
      max-width: 90%;
      max-height: 90%;
      width: auto;
      height: auto;
      object-fit: contain;
      position: relative;
      box-shadow: 0 0 20px rgba(0,0,0,0.3);
      z-index: 1020;
      animation: fadeIn 0.3s;
    }
    
    @keyframes fadeIn {
      from {opacity: 0;}
      to {opacity: 1;}
    }
    
    .close-modal {
      position: absolute;
      top: 15px;
      right: 35px;
      color: #f1f1f1;
      font-size: 40px;
      font-weight: bold;
      transition: 0.3s;
      cursor: pointer;
      z-index: 1030;
    }
    
    .close-modal:hover {
      color: #bbb;
    }
    
    .no-images {
      text-align: center;
      padding: 30px;
      background-color: #f8f9fa;
      border-radius: 8px;
      color: #6c757d;
    }
  </style>
</head>
<body>

<!-- Placeholder for header -->
<?php include 'header.php'; ?>

<main>
  <div class="gallery-container">
    <div class="gallery-header">
      <h1><?php echo $trip ? htmlspecialchars($trip['title']) : 'Trip'; ?> - Photo Gallery</h1>
      <a href="tripDetail.php?tripID=<?php echo $tripID; ?>" class="back-button">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left" viewBox="0 0 16 16">
          <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
        </svg>
        Back to Trip Details
      </a>
    </div>
    
    <?php if (count($images) > 0): ?>
      <div class="image-grid">
        <?php foreach ($images as $index => $image): ?>
          <?php if (!empty($image)): // Make sure image path is not empty ?>
            <div class="image-item" onclick="openPreview('<?php echo htmlspecialchars(rtrim($image, '/')); ?>')">
              <img src="<?php echo htmlspecialchars(rtrim($image, '/')); ?>" alt="Trip Photo <?php echo $index + 1; ?>">
            </div>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="no-images">
        <h3>No images available for this trip</h3>
        <p>Check back later for updated photos</p>
      </div>
    <?php endif; ?>
  </div>
  
  <!-- Image Preview Modal -->
  <div id="imagePreviewModal" class="preview-modal">
    <span class="close-modal" onclick="closePreview()">&times;</span>
    <img class="modal-content" id="previewImage">
  </div>
</main>

<!-- Placeholder for footer -->
<?php include $_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/footer.php'; ?> 

<script>
  function openPreview(imgSrc) {
    const modal = document.getElementById('imagePreviewModal');
    const previewImg = document.getElementById('previewImage');
    
    // Set src
    previewImg.src = imgSrc;
    
    // Show the modal with display flex to center the image
    modal.style.display = 'flex';
    
    // Prevent scrolling on the body when modal is open
    document.body.style.overflow = 'hidden';
    
    // Close on clicking anywhere in the modal
    modal.onclick = function(e) {
      if (e.target !== previewImg) {
        closePreview();
      }
    };
  }
  
  function closePreview() {
    document.getElementById('imagePreviewModal').style.display = 'none';
    document.body.style.overflow = 'auto'; // Restore scrolling
  }
  
  // Close with escape key
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
      closePreview();
    }
  });
</script>
</body>
</html>