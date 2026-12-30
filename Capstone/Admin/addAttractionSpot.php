<?php
// Start the session
session_start();

// Include the database connection file
include($_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/conn.php');  //absolute path (you must enter specific path)

// Check if the user is logged in and has the role of 'Admin'
if (!isset($_SESSION['userID']) || $_SESSION['role'] != 'Admin') {
    header("Location: /Capstone/Main/login.php");
    exit();
}

?>

<!-- header -->
<?php include '../Main/header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GoLah!</title>
    <style>
        .container {
            max-width: 80%;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            padding: 0;
        }

        .header {
            display: flex;
            background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%);
            color: white;
            padding: 24px;
        }
        

        .header h1 {
            font-size: 24px;
            font-weight: bold;
            align-items: center;
            margin-bottom: 4px;
            margin-top: 1%
        }

        .header p {
            color: #ddd6fe;
            font-size: 14px;
        }

        .icon-container {
            padding: 3%;
            display: flex;
            align-items: center;
            margin-left: -2.5%;
            margin-top: -2%;
        }

        .icon {
            width: 24px;
            height: 24px;
            stroke: white;
            stroke-width: 2;
            fill: none;
        }

        .form-container {
            padding: 24px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            color: #374151;
            margin-bottom: 8px;
        }

        .form-select,
        .form-textarea {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.2s ease;
            outline: none;
        }

        .form-textarea {
            resize: vertical;
            min-height: 18px;
        }

        .form-select:focus,
        .form-textarea:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .char-counter {
            text-align: right;
            font-size: 12px;
            color: #6b7280;
            margin-top: 4px;
        }

        .upload-area {
            border: 2px dashed #d1d5db;
            border-radius: 8px;
            padding: 48px 24px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s ease;
            position: relative;
        }

        .upload-area:hover {
            border-color: #3b82f6;
            background-color: #f8fafc;
        }

        .upload-icon {
            width: 48px;
            height: 48px;
            margin: 0 auto 16px;
            color: #9ca3af;
        }

        .upload-text {
            color: #4b5563;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .upload-subtext {
            color: #9ca3af;
            font-size: 14px;
        }

        #photo-input {
            position: absolute;
        }

        .photo-preview {
            position: relative;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .photo-preview img {
            width: 100%;
            height: 250px;
            object-fit: cover;  /* make sure the photo not strecth */
        }

        .remove-photo {
            position: absolute;
            top: 8px;
            right: 8px;
            background: #ef4444;
            color: white;
            border: none;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.2s ease;
        }

        .remove-photo:hover {
            background: #dc2626;
        }

        .photo-name {
            position: absolute;
            bottom: 8px;
            left: 8px;
            background: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
        }

        .submit-btn {
            width: 100%;
            padding: 16px;
            background: #3b82f6;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .submit-btn:hover:not(:disabled) {
            background: #2563eb;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        .submit-btn:disabled {
            background: #d1d5db;
            color: #9ca3af;
            cursor: not-allowed;
            transform: none;
        }

        .hidden {
            display: none;
        }

        @media (max-width: 768px) {
            .container{
                margin-top: -6%
            }}

        @media (max-width: 468px) {
            .container{
                margin-top: -10%
            }

            .header{
                padding: 8px 16px 1px;
                height: 20%;
            }
            .header h1 {
                font-size: 18px;
            }
            .header p {
                font-size: 12px;
            }

            .icon{
                width: 20px;
                height: 20px;
            }

            .form-label, {
                font-size: 14px;
            }

            .form-select, .form-textarea, .upload-text,.upload-subtext {
                font-size: 13px;
            }

            .upload-icon {
                width: 36px;
                height: 36px;
            }

            .upload-area {
                padding: 28px 16px;
            }

            .submit-btn{
                font-size: 13px;
                padding: 12px;
            }

            .submit-btn svg {
                width: 16px;
                height: 16px;
            }
        }
    </style>

    
</head>
<body>
    <br><br><br><br><br><br><br><br>

    <div class="container">
        <div class="admin-panel">
            <!-- Header -->
            <div class="header">
                <div class="icon-container">
                    <svg class="icon" viewBox="0 0 24 24">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                        <circle cx="12" cy="10" r="3"></circle>
                    </svg>
                </div>
                <div class="header-text">
                    <h1>Add Attraction Spot</h1>
                    <p>Upload new attraction spot details and photo</p>
                </div>
            </div>

            <!-- Form -->
            <form action="saveAttraction.php" method="POST" enctype="multipart/form-data" class="form-container">
                <!-- Destination Dropdown -->
                <div class="form-group">
                    <label class="form-label" for="destination">Destination <span style="color: #dc2626;">*</span></label>
                    <select class="form-select" id="destination" name="city" required>
                        <option value="">- Select a state -</option>
                        <option value="Johor">Johor</option>
                        <option value="Kedah">Kedah</option>
                        <option value="Kelantan">Kelantan</option>
                        <option value="Melaka">Melaka</option>
                        <option value="Negeri Sembilan">Negeri Sembilan</option>
                        <option value="Pahang">Pahang</option>
                        <option value="Penang">Penang</option>
                        <option value="Perak">Perak</option>
                        <option value="Perlis">Perlis</option>
                        <option value="Sabah">Sabah</option>
                        <option value="Sarawak">Sarawak</option>
                        <option value="Klang Valley">Klang Valley</option>
                        <option value="Terengganu">Terengganu</option>
                        <option value="Labuan">Labuan</option>
                    </select>
                </div>

                <!-- Description -->
                <div class="form-group">
                    
                    <label class="form-label" for="description">Description <span style="color: #dc2626;">*</span></label>
                    <textarea class="form-textarea" id="description" name="description" required></textarea>
                    <div class="char-counter" id="char-counter">0 characters</div>
                </div>

                <!-- Photo Upload -->
                <div class="form-group">
                    <label class="form-label">Attraction Spot Photo <span style="color: #dc2626;">*</span></label>
                    <div class="upload-area" id="upload-area">
                        <svg class="upload-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                        </svg>
                        <div class="upload-text">Click to upload a photo</div>
                        <input type="file" id="picture" name="picture" accept="image/*" required style="display: none;">
                    </div>
                    <div class="photo-preview hidden" id="photo-preview">
                        <img id="preview-img" src="" alt="Preview">
                        <button class="remove-photo" id="remove-photo">×</button>
                        <div class="photo-name" id="photo-name"></div>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="submit-btn" id="submit-btn" disabled>
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3-3m0 0l-3 3m3-3v12"/>
                    </svg>
                    Save Attraction Spot
                </button>
            </form>
        </div>
    </div>


    <script>
        // DOM elements
        const destination = document.getElementById('destination');
        const description = document.getElementById('description');
        const charCount = document.getElementById('char-counter');
        const uploadArea = document.getElementById('upload-area');
        const photoInput = document.getElementById('picture');
        const photoPreview = document.getElementById('photo-preview');
        const previewImage = document.getElementById('preview-img');
        const fileName = document.getElementById('photo-name');
        const removeBtn = document.getElementById('remove-photo');
        const submitBtn = document.getElementById('submit-btn');

        let selectedFile = null; // To store the selected file object

        // Function to check form validity and enable/disable submit button
        function checkFormValidity() {
            const isDestinationSelected = destination.value !== '';
            const isDescriptionFilled = description.value.trim().length > 0;
            const isPhotoUploaded = selectedFile !== null;

            if (isDestinationSelected && isDescriptionFilled && isPhotoUploaded) {
                submitBtn.removeAttribute('disabled');
            } else {
                submitBtn.setAttribute('disabled', 'true');
            }
        }

        // Event Listeners

        // Character counter
        description.addEventListener('input', function() {
            charCount.textContent = `${this.value.length} characters`;
            checkFormValidity(); // Check validity on description change
        });

        // Destination dropdown change
        destination.addEventListener('change', function() {
            checkFormValidity(); // Check validity on destination change
        });

        // Upload area click
        uploadArea.addEventListener('click', function() {
            photoInput.click();
        });

        // File input change
        photoInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Validate file type
                if (!file.type.startsWith('image/')) {
                    alert('Please upload an image file (PNG, JPG).');
                    photoInput.value = ''; // Clear the input
                    selectedFile = null;
                    checkFormValidity(); // Re-check validity
                    return;
                }

                selectedFile = file;

                // Show preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    fileName.textContent = file.name;
                    uploadArea.classList.add('hidden'); // Hide upload area
                    photoPreview.classList.remove('hidden'); // Show photo preview (remove 'hidden')
                };
                reader.readAsDataURL(file);
            } else {
                // If no file is selected (e.g., user cancels file dialog)
                selectedFile = null;
                uploadArea.classList.remove('hidden'); // Show upload area
                photoPreview.classList.add('hidden'); // Hide photo preview
            }
            checkFormValidity(); // Check validity after file input changes
        });

        // Remove photo
        removeBtn.addEventListener('click', function() {
            selectedFile = null;
            photoInput.value = ''; // Clear the file input
            uploadArea.classList.remove('hidden'); // Show upload area
            photoPreview.classList.add('hidden'); // Hide photo preview
            checkFormValidity(); // Check validity after removing photo
        });
    </script>

        <br><br><br>
</body>
</html>


<!-- Placeholder for footer -->
<?php include '../Main/footer.php'; ?>