<?php include 'db.php'; if(!isset($_SESSION['user'])) echo "<script>location.href='login.php'</script>"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Video - MyTube</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f9f9f9;
            min-height: 100vh;
            color: #333;
        }

        .navbar {
            background: #ffffff;
            border-bottom: 1px solid #e5e5e5;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .logo {
            font-size: 2rem;
            font-weight: bold;
            color: #ff0000;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .nav-links a {
            color: #606060;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .nav-links a:hover {
            background: #f2f2f2;
            color: #ff0000;
            transform: translateY(-2px);
        }

        .container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 2rem;
        }

        .upload-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
            padding: 3rem;
            position: relative;
            overflow: hidden;
        }

        .upload-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: #ff0000;
        }

        .upload-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .upload-title {
            font-size: 2.5rem;
            font-weight: bold;
            color: #ff0000;
            margin-bottom: 0.5rem;
        }

        .upload-subtitle {
            color: #606060;
            font-size: 1.1rem;
        }

        .form-group {
            margin-bottom: 2rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
            color: #333;
            font-size: 1.1rem;
        }

        .form-input {
            width: 100%;
            padding: 1rem;
            border: 2px solid #e5e5e5;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
        }

        .form-input:focus {
            outline: none;
            border-color: #ff0000;
            box-shadow: 0 0 0 3px rgba(255, 0, 0, 0.1);
            transform: translateY(-2px);
        }

        .form-textarea {
            width: 100%;
            padding: 1rem;
            border: 2px solid #e5e5e5;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
            resize: vertical;
            min-height: 120px;
            font-family: inherit;
        }

        .form-textarea:focus {
            outline: none;
            border-color: #ff0000;
            box-shadow: 0 0 0 3px rgba(255, 0, 0, 0.1);
            transform: translateY(-2px);
        }

        .file-upload {
            position: relative;
            display: inline-block;
            width: 100%;
        }

        .file-upload input[type=file] {
            position: absolute;
            left: -9999px;
            opacity: 0;
        }

        .file-upload-label {
            display: block;
            padding: 2rem;
            border: 3px dashed #e5e5e5;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #f9f9f9;
            position: relative;
        }

        .file-upload-label:hover {
            border-color: #ff0000;
            background: rgba(255, 0, 0, 0.05);
            transform: translateY(-2px);
        }

        .file-upload-label i {
            font-size: 3rem;
            color: #606060;
            margin-bottom: 1rem;
            display: block;
        }

        .file-upload-label span {
            font-size: 1.1rem;
            color: #606060;
            font-weight: 500;
        }

        .file-selected {
            border-color: #28a745 !important;
            background: rgba(40, 167, 69, 0.1) !important;
        }

        .file-selected i {
            color: #28a745 !important;
        }

        .file-selected span {
            color: #28a745 !important;
        }

        .upload-btn {
            width: 100%;
            background: #ff0000;
            color: white;
            padding: 1.2rem;
            border: none;
            border-radius: 8px;
            font-size: 1.2rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1rem;
        }

        .upload-btn:hover {
            background: #cc0000;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(255, 0, 0, 0.3);
        }

        .upload-btn:active {
            transform: translateY(-1px);
        }

        .upload-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .upload-info {
            background: rgba(255, 0, 0, 0.05);
            border: 1px solid rgba(255, 0, 0, 0.2);
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 2rem;
        }

        .upload-info h4 {
            color: #ff0000;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .upload-info ul {
            list-style: none;
            padding-left: 0;
        }

        .upload-info li {
            padding: 0.3rem 0;
            color: #606060;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .upload-info li i {
            color: #ff0000;
            width: 16px;
        }

        .success-message {
            background: #28a745;
            color: white;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            text-align: center;
            font-weight: bold;
        }

        .error-message {
            background: #ff0000;
            color: white;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            text-align: center;
            font-weight: bold;
        }

        .file-preview {
            margin-top: 1rem;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 8px;
            border: 1px solid #e5e5e5;
        }

        .file-preview h5 {
            color: #333;
            margin-bottom: 0.5rem;
        }

        .file-preview p {
            color: #606060;
            font-size: 0.9rem;
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 1rem;
                flex-direction: column;
                gap: 1rem;
            }

            .nav-links {
                gap: 1rem;
            }

            .container {
                padding: 1rem;
                margin: 1rem;
            }

            .upload-card {
                padding: 2rem;
            }

            .upload-title {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo">
            <i class="fab fa-youtube"></i> MyTube
        </div>
        <div class="nav-links">
            <a href="index.php"><i class="fas fa-home"></i> Home</a>
            <a href="upload.php"><i class="fas fa-upload"></i> Upload</a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="upload-card">
            <div class="upload-header">
                <div class="upload-title">
                    <i class="fas fa-cloud-upload-alt"></i> Upload Video
                </div>
                <div class="upload-subtitle">Share your content with the world</div>
            </div>

            <div class="upload-info">
                <h4><i class="fas fa-info-circle"></i> Upload Guidelines</h4>
                <ul>
                    <li><i class="fas fa-check"></i> Maximum file size: 100MB</li>
                    <li><i class="fas fa-check"></i> Supported formats: MP4, AVI, MOV</li>
                    <li><i class="fas fa-check"></i> Thumbnail: JPG, PNG (Max 5MB)</li>
                    <li><i class="fas fa-check"></i> Keep content appropriate and original</li>
                </ul>
            </div>

            <?php
            if(isset($_POST['upload'])){
                $title = $_POST['title'];
                $desc = $_POST['desc'];
                $thumb = $_FILES['thumbnail'];
                $video = $_FILES['video'];

                if($video['size'] > 100*1024*1024) {
                    echo "<div class='error-message'><i class='fas fa-exclamation-triangle'></i> Maximum file size is 100MB!</div>";
                } else {
                    $tn = 'uploads/thumb_'.time().'.jpg';
                    $vf = 'uploads/vid_'.time().'.mp4';

                    if(move_uploaded_file($thumb['tmp_name'], $tn) && move_uploaded_file($video['tmp_name'], $vf)) {
                        $uid = $_SESSION['user']['id'];
                        $result = $conn->query("INSERT INTO videos(title, description, thumbnail, filename, uploader_id, created_at, views) VALUES('$title', '$desc', '$tn', '$vf', $uid, NOW(), 0)");
                        
                        if($result) {
                            echo "<div class='success-message'><i class='fas fa-check-circle'></i> Video uploaded successfully! Redirecting to home...</div>";
                            echo "<script>setTimeout(() => location.href='index.php', 2000)</script>";
                        } else {
                            echo "<div class='error-message'><i class='fas fa-exclamation-triangle'></i> Error uploading video!</div>";
                        }
                    } else {
                        echo "<div class='error-message'><i class='fas fa-exclamation-triangle'></i> Error moving uploaded files!</div>";
                    }
                }
            }
            ?>

            <form method="POST" enctype="multipart/form-data" id="uploadForm">
                <div class="form-group">
                    <label class="form-label">Video Title</label>
                    <input type="text" name="title" class="form-input" placeholder="Enter an engaging title for your video" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea name="desc" class="form-textarea" placeholder="Describe your video content..." required></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Thumbnail Image</label>
                    <div class="file-upload">
                        <input type="file" name="thumbnail" accept="image/*" required id="thumbnailInput">
                        <label class="file-upload-label" for="thumbnailInput">
                            <i class="fas fa-image"></i>
                            <span>Click to select thumbnail image</span>
                        </label>
                        <div class="file-preview" id="thumbnailPreview" style="display: none;">
                            <h5>Selected Thumbnail:</h5>
                            <p id="thumbnailInfo"></p>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Video File</label>
                    <div class="file-upload">
                        <input type="file" name="video" accept="video/*" required id="videoInput">
                        <label class="file-upload-label" for="videoInput">
                            <i class="fas fa-video"></i>
                            <span>Click to select video file</span>
                        </label>
                        <div class="file-preview" id="videoPreview" style="display: none;">
                            <h5>Selected Video:</h5>
                            <p id="videoInfo"></p>
                        </div>
                    </div>
                </div>

                <button type="submit" name="upload" class="upload-btn" id="uploadBtn">
                    <i class="fas fa-cloud-upload-alt"></i> Upload Video
                </button>
            </form>
        </div>
    </div>

    <script>
        // File upload preview functionality
        document.getElementById('thumbnailInput').addEventListener('change', function() {
            const file = this.files[0];
            const label = this.nextElementSibling;
            const preview = document.getElementById('thumbnailPreview');
            const info = document.getElementById('thumbnailInfo');
            
            if (file) {
                // Update label
                label.classList.add('file-selected');
                label.innerHTML = `<i class="fas fa-check-circle"></i><span>${file.name}</span>`;
                
                // Show preview
                const fileSize = (file.size / 1024 / 1024).toFixed(2);
                info.textContent = `Name: ${file.name} | Size: ${fileSize} MB | Type: ${file.type}`;
                preview.style.display = 'block';
            } else {
                // Reset label
                label.classList.remove('file-selected');
                label.innerHTML = `<i class="fas fa-image"></i><span>Click to select thumbnail image</span>`;
                preview.style.display = 'none';
            }
        });

        document.getElementById('videoInput').addEventListener('change', function() {
            const file = this.files[0];
            const label = this.nextElementSibling;
            const preview = document.getElementById('videoPreview');
            const info = document.getElementById('videoInfo');
            
            if (file) {
                // Update label
                label.classList.add('file-selected');
                label.innerHTML = `<i class="fas fa-check-circle"></i><span>${file.name}</span>`;
                
                // Show preview
                const fileSize = (file.size / 1024 / 1024).toFixed(2);
                info.textContent = `Name: ${file.name} | Size: ${fileSize} MB | Type: ${file.type}`;
                preview.style.display = 'block';
                
                // Check file size
                if (file.size > 100 * 1024 * 1024) {
                    alert('Video file is too large! Maximum size is 100MB.');
                    this.value = '';
                    label.classList.remove('file-selected');
                    label.innerHTML = `<i class="fas fa-video"></i><span>Click to select video file</span>`;
                    preview.style.display = 'none';
                }
            } else {
                // Reset label
                label.classList.remove('file-selected');
                label.innerHTML = `<i class="fas fa-video"></i><span>Click to select video file</span>`;
                preview.style.display = 'none';
            }
        });

        // Form validation
        document.getElementById('uploadForm').addEventListener('submit', function(e) {
            const thumbnail = document.getElementById('thumbnailInput').files[0];
            const video = document.getElementById('videoInput').files[0];
            const title = document.querySelector('input[name="title"]').value.trim();
            const desc = document.querySelector('textarea[name="desc"]').value.trim();
            
            if (!title) {
                alert('Please enter a video title');
                e.preventDefault();
                return;
            }
            
            if (!desc) {
                alert('Please enter a video description');
                e.preventDefault();
                return;
            }
            
            if (!thumbnail) {
                alert('Please select a thumbnail image');
                e.preventDefault();
                return;
            }
            
            if (!video) {
                alert('Please select a video file');
                e.preventDefault();
                return;
            }
            
            // Show loading state
            const btn = document.getElementById('uploadBtn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Uploading...';
        });
    </script>
</body>
</html>
