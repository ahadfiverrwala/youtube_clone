<?php include 'db.php'; if(!isset($_SESSION['user'])) echo "<script>location.href='login.php'</script>";
$id = $_GET['id']; $conn->query("UPDATE videos SET views=views+1 WHERE id=$id");
$v = $conn->query("SELECT videos.*, users.username FROM videos JOIN users ON videos.uploader_id=users.id WHERE videos.id=$id")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $v['title'] ?> - MyTube</title>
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
            max-width: 1200px;
            margin: 2rem auto;
            padding: 2rem;
        }

        .video-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            position: relative;
        }

        .video-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: #ff0000;
        }

        .video-player {
            width: 100%;
            max-height: 600px;
            background: #000;
            position: relative;
        }

        .video-player video {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .video-info {
            padding: 2rem;
        }

        .video-title {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 1rem;
            color: #333;
            line-height: 1.3;
        }

        .video-stats {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #f0f0f0;
        }

        .uploader-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .uploader-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: #ff0000;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: white;
            font-size: 1.2rem;
        }

        .uploader-details h4 {
            color: #ff0000;
            font-size: 1.1rem;
            margin-bottom: 0.2rem;
        }

        .uploader-details p {
            color: #606060;
            font-size: 0.9rem;
        }

        .video-metrics {
            display: flex;
            align-items: center;
            gap: 2rem;
        }

        .metric {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #606060;
            font-weight: 500;
        }

        .metric i {
            color: #ff0000;
        }

        .like-btn {
            background: #ff0000;
            color: white;
            padding: 0.8rem 2rem;
            border: none;
            border-radius: 25px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .like-btn:hover {
            background: #cc0000;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(255, 0, 0, 0.3);
        }

        .like-btn.liked {
            background: #28a745;
        }

        .video-description {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            line-height: 1.6;
            color: #555;
        }

        .comments-section {
            margin-top: 2rem;
        }

        .comments-header {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 1.5rem;
            color: #333;
        }

        .comment-form {
            margin-bottom: 2rem;
        }

        .comment-input {
            width: 100%;
            padding: 1rem;
            border: 2px solid #e5e5e5;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
            resize: vertical;
            min-height: 100px;
            font-family: inherit;
        }

        .comment-input:focus {
            outline: none;
            border-color: #ff0000;
            box-shadow: 0 0 0 3px rgba(255, 0, 0, 0.1);
        }

        .comment-btn {
            background: #ff0000;
            color: white;
            padding: 0.8rem 2rem;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1rem;
        }

        .comment-btn:hover {
            background: #cc0000;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(255, 0, 0, 0.3);
        }

        .comments-list {
            max-height: 500px;
            overflow-y: auto;
        }

        .comment {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-left: 4px solid #ff0000;
        }

        .comment-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
        }

        .comment-author {
            font-weight: bold;
            color: #ff0000;
            font-size: 1.1rem;
        }

        .comment-time {
            color: #999;
            font-size: 0.9rem;
        }

        .comment-text {
            color: #555;
            line-height: 1.5;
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

            .video-info {
                padding: 1.5rem;
            }

            .video-title {
                font-size: 1.5rem;
            }

            .video-stats {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }

            .video-metrics {
                gap: 1rem;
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
        <div class="video-container">
            <div class="video-player">
                <video controls src="<?= $v['filename'] ?>"></video>
            </div>
            
            <div class="video-info">
                <h1 class="video-title"><?= $v['title'] ?></h1>
                
                <div class="video-stats">
                    <div class="uploader-info">
                        <div class="uploader-avatar">
                            <?= strtoupper(substr($v['username'], 0, 1)) ?>
                        </div>
                        <div class="uploader-details">
                            <h4><?= $v['username'] ?></h4>
                            <p>Uploaded on <?= date('M d, Y', strtotime($v['created_at'])) ?></p>
                        </div>
                    </div>
                    
                    <div class="video-metrics">
                        <div class="metric">
                            <i class="fas fa-eye"></i>
                            <span><?= number_format($v['views']) ?> views</span>
                        </div>
                        <div class="metric">
                            <i class="fas fa-heart"></i>
                            <span id="likecount"><?= $conn->query("SELECT * FROM likes WHERE video_id=$id")->num_rows ?></span> likes
                        </div>
                        <button class="like-btn" onclick="likeVideo()">
                            <i class="fas fa-heart"></i> Like
                        </button>
                    </div>
                </div>
                
                <div class="video-description">
                    <h4><i class="fas fa-info-circle"></i> Description</h4>
                    <p><?= nl2br($v['description']) ?></p>
                </div>
                
                <div class="comments-section">
                    <h3 class="comments-header">
                        <i class="fas fa-comments"></i> Comments
                    </h3>
                    
                    <div class="comment-form">
                        <textarea id="cmt" class="comment-input" placeholder="Add a comment..." rows="3"></textarea>
                        <button class="comment-btn" onclick="postComment()">
                            <i class="fas fa-paper-plane"></i> Post Comment
                        </button>
                    </div>
                    
                    <div id="comments" class="comments-list"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function likeVideo(){
            fetch('like.php?id=<?= $id ?>')
                .then(res => res.text())
                .then(data => { 
                    document.getElementById("likecount").innerText = data;
                    const btn = document.querySelector('.like-btn');
                    btn.classList.add('liked');
                    btn.innerHTML = '<i class="fas fa-heart"></i> Liked';
                });
        }

        function postComment(){
            let text = document.getElementById("cmt").value;
            if(text.trim() === '') return;
            
            fetch("comment.php", {
                method: "POST",
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: "id=<?= $id ?>&text=" + encodeURIComponent(text)
            })
            .then(res => res.text())
            .then(html => {
                document.getElementById("comments").innerHTML = html;
                document.getElementById("cmt").value = "";
            });
        }

        // Load comments on page load
        window.onload = () => postComment();

        // Allow Enter key to post comment
        document.getElementById("cmt").addEventListener("keypress", function(e) {
            if (e.key === "Enter" && !e.shiftKey) {
                e.preventDefault();
                postComment();
            }
        });
    </script>
</body>
</html>
