<?php include 'db.php'; if(!isset($_SESSION['user'])) echo "<script>location.href='login.php'</script>"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyTube - Premium Video Platform</title>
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
            position: sticky;
            top: 0;
            z-index: 1000;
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

        .user-info {
            color: #606060;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #ff0000;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: white;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }

        .hero-section {
            text-align: center;
            margin-bottom: 3rem;
            color: #333;
        }

        .hero-section h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #ff0000;
        }

        .hero-section p {
            font-size: 1.2rem;
            color: #606060;
        }

        .video-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .video-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
        }

        .video-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .video-thumbnail {
            position: relative;
            height: 200px;
            overflow: hidden;
        }

        .video-thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .video-card:hover .video-thumbnail img {
            transform: scale(1.05);
        }

        .play-overlay {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: rgba(0, 0, 0, 0.7);
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .video-card:hover .play-overlay {
            opacity: 1;
        }

        .video-info {
            padding: 1rem;
        }

        .video-title {
            font-size: 1.1rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
            color: #333;
            line-height: 1.4;
        }

        .video-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #606060;
            font-size: 0.9rem;
        }

        .uploader {
            color: #606060;
            font-weight: 500;
        }

        .views {
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .upload-btn {
            background: #ff0000;
            color: white;
            padding: 0.8rem 2rem;
            border: none;
            border-radius: 25px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .upload-btn:hover {
            background: #cc0000;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(255, 0, 0, 0.3);
        }

        .stats {
            display: flex;
            justify-content: center;
            gap: 3rem;
            margin: 2rem 0;
            color: #333;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #ff0000;
        }

        .stat-label {
            font-size: 0.9rem;
            color: #606060;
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

            .hero-section h1 {
                font-size: 2rem;
            }

            .video-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .container {
                padding: 1rem;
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
            <div class="user-info">
                <div class="user-avatar">
                    <?= strtoupper(substr($_SESSION['user']['username'], 0, 1)) ?>
                </div>
                <span><?= $_SESSION['user']['username'] ?></span>
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="hero-section">
            <h1>Welcome to MyTube</h1>
            <p>Discover amazing videos from creators around the world</p>
        </div>

        <?php
        $total_videos = $conn->query("SELECT COUNT(*) as count FROM videos")->fetch_assoc()['count'];
        $total_users = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
        $total_views = $conn->query("SELECT SUM(views) as total FROM videos")->fetch_assoc()['total'] ?? 0;
        ?>

        <div class="stats">
            <div class="stat-item">
                <div class="stat-number"><?= $total_videos ?></div>
                <div class="stat-label">Videos</div>
            </div>
            <div class="stat-item">
                <div class="stat-number"><?= $total_users ?></div>
                <div class="stat-label">Users</div>
            </div>
            <div class="stat-item">
                <div class="stat-number"><?= number_format($total_views) ?></div>
                <div class="stat-label">Total Views</div>
            </div>
        </div>

        <div class="video-grid">
            <?php
            $videos = $conn->query("SELECT videos.*, users.username FROM videos JOIN users ON videos.uploader_id=users.id ORDER BY created_at DESC");
            while($v = $videos->fetch_assoc()){
                echo "<div class='video-card' onclick=\"location.href='video.php?id={$v['id']}'\">
                    <div class='video-thumbnail'>
                        <img src='{$v['thumbnail']}' alt='{$v['title']}'>
                        <div class='play-overlay'>
                            <i class='fas fa-play'></i>
                        </div>
                    </div>
                    <div class='video-info'>
                        <div class='video-title'>{$v['title']}</div>
                        <div class='video-meta'>
                            <span class='uploader'><i class='fas fa-user'></i> {$v['username']}</span>
                            <span class='views'><i class='fas fa-eye'></i> " . number_format($v['views']) . " views</span>
                        </div>
                    </div>
                </div>";
            }
            ?>
        </div>
    </div>
</body>
</html>
