<?php include 'includes/navbar.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thomas Code - Playground</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* PLAYGROUND SPECIFIC STYLES */
        .experiment-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-top: 20px;
        }

        .experiment-card {
            background-color: #1e1e1e;
            border-radius: 16px;
            padding: 25px;
            border: 1px solid #333;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            height: 100%;
        }

        .canvas-area {
            width: 100%;
            height: 150px;
            background-color: #121212;
            border-radius: 12px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            border: 1px dashed #444;
        }

        .exp-title { color: white; font-size: 1.1rem; margin-bottom: 5px; }
        .exp-desc { color: #888; font-size: 0.85rem; margin-bottom: 15px; }

        /* --- ANIMATION 1: HIVE PULSE (CSS Version) --- */
        .hive-btn {
            width: 60px; height: 60px;
            background: linear-gradient(45deg, #FFC107, #FF9800);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 0 0 0 rgba(255, 193, 7, 0.7);
            animation: pulse-gold 2s infinite;
            cursor: pointer;
        }
        @keyframes pulse-gold {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(255, 193, 7, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 20px rgba(255, 193, 7, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(255, 193, 7, 0); }
        }

        /* --- ANIMATION 2: DXFLIX SHIMMER (Skeleton Loader) --- */
        .skeleton-card {
            width: 120px; height: 80px;
            background: #2a2a2a;
            border-radius: 8px;
            position: relative;
            overflow: hidden;
        }
        .skeleton-card::after {
            content: "";
            position: absolute; top: 0; right: 0; bottom: 0; left: 0;
            transform: translateX(-100%);
            background-image: linear-gradient(
                90deg,
                rgba(255, 255, 255, 0) 0,
                rgba(255, 255, 255, 0.1) 20%,
                rgba(255, 255, 255, 0.2) 60%,
                rgba(255, 255, 255, 0)
            );
            animation: shimmer 2s infinite;
        }
        @keyframes shimmer {
            100% { transform: translateX(100%); }
        }

        /* --- ANIMATION 3: NEON BUTTON --- */
        .neon-btn {
            padding: 10px 20px;
            color: #bb86fc;
            border: 2px solid #bb86fc;
            border-radius: 5px;
            text-transform: uppercase;
            font-weight: bold;
            box-shadow: 0 0 5px #bb86fc, 0 0 10px #bb86fc inset;
            transition: 0.3s;
        }
        .neon-btn:hover {
            background: #bb86fc;
            color: #000;
            box-shadow: 0 0 20px #bb86fc, 0 0 10px #bb86fc inset;
        }
    </style>
</head>
<body>

    <header class="main-header">
        <a href="contact.php" class="profile-icon"><i class="fas fa-user"></i></a>
        <div class="header-text">
            <h1>UI Playground</h1>
            <p>Experimental Lab & Animations</p>
        </div>
        <nav class="desktop-nav">
            <a href="index.php">Projects</a>
            <a href="insights.php">Insights</a>
            <a href="playground.php" style="color: var(--primary);">Playground</a>
        </nav>
    </header>

    <div class="container">
        
        <div class="experiment-grid">
            
            <div class="experiment-card">
                <div class="canvas-area">
                    <div class="hive-btn"><i class="fas fa-bolt" style="color:white; font-size:1.5rem;"></i></div>
                </div>
                <div class="exp-title">Hive Mining Pulse</div>
                <div class="exp-desc">CSS keyframes recreating the Flutter 'AvatarGlow' effect used in the Hive game.</div>
                <button class="btn btn-web" onclick="alert('Animation Code: @keyframes pulse-gold { ... }')">View CSS</button>
            </div>

            <div class="experiment-card">
                <div class="canvas-area">
                    <div class="skeleton-card"></div>
                    <div class="skeleton-card" style="width:80px; height:80px; border-radius:50%; margin-left:15px;"></div>
                </div>
                <div class="exp-title">Skeleton Loader</div>
                <div class="exp-desc">The "Shimmer" loading state used in Dxflix while fetching MySQL data via API.</div>
                <button class="btn btn-web" onclick="alert('Technique: Linear Gradient moving across the X-axis.')">View Logic</button>
            </div>

            <div class="experiment-card">
                <div class="canvas-area">
                    <div class="neon-btn">Cyberpunk</div>
                </div>
                <div class="exp-title">Neon Glow</div>
                <div class="exp-desc">Experimenting with box-shadows to create a futuristic UI element for dark mode.</div>
                <button class="btn btn-web">Interact</button>
            </div>

            <div class="experiment-card">
                <div class="canvas-area">
                    <h2 id="counter" style="font-size: 2.5rem; color: #03dac6; margin:0;">0</h2>
                </div>
                <div class="exp-title">JS State Counter</div>
                <div class="exp-desc">Simple JavaScript state management test. Click + to increment.</div>
                <div style="display:flex; gap:10px;">
                    <button class="btn btn-locked" onclick="document.getElementById('counter').innerText--">-</button>
                    <button class="btn btn-buy" onclick="document.getElementById('counter').innerText++">+</button>
                </div>
            </div>

        </div>

    </div>

    <nav class="mobile-nav">
        <a href="index.php" class="nav-item"><i class="fas fa-briefcase"></i><span>Projects</span></a>
        <a href="insights.php" class="nav-item"><i class="fas fa-lightbulb"></i><span>Insights</span></a>
        <a href="playground.php" class="nav-item active"><i class="fas fa-magic"></i><span>Playground</span></a>
    </nav>

</body>
</html>