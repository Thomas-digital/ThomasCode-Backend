<?php include 'includes/navbar.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thomas Code - Profile</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* PROFESSIONAL LAYOUT STYLES */
        .profile-container {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .profile-card {
            background-color: #1e1e1e;
            border-radius: 16px;
            padding: 40px;
            border: 1px solid #333;
            display: flex; /* Side-by-side on Desktop */
            align-items: flex-start;
            gap: 40px;
            text-align: left;
            box-shadow: 0 4px 20px rgba(0,0,0,0.5);
        }

        .profile-pic-wrapper {
            width: 160px;
            height: 160px;
            border-radius: 50%;
            border: 3px solid #bb86fc;
            padding: 5px;
            flex-shrink: 0;
            margin-top: 10px;
        }

        .profile-img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
        }

        .profile-info {
            flex: 1;
        }

        /* Skill Tags */
        .skill-tag {
            display: inline-block;
            background: rgba(187, 134, 252, 0.1);
            color: #bb86fc;
            padding: 4px 12px;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: bold;
            margin-right: 8px;
            margin-bottom: 8px;
            border: 1px solid rgba(187, 134, 252, 0.2);
        }

        .bio-text {
            color: #b0b0b0;
            line-height: 1.8;
            margin: 20px 0;
            font-size: 0.95rem;
        }

        .contact-grid {
            display: flex;
            gap: 15px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        /* --- MOBILE RESPONSIVENESS --- */
        @media (max-width: 768px) {
            .profile-card {
                flex-direction: column; /* Stack vertically */
                align-items: center;    /* Center align */
                text-align: center;     /* Center text */
                padding: 30px 20px;
                gap: 20px;
            }
            .profile-pic-wrapper { margin-top: 0; }
            .contact-grid { flex-direction: column; width: 100%; }
            .contact-grid .btn { width: 100%; justify-content: center; }
        }
    </style>
</head>
<body>

    <header class="main-header">
        <a href="index.php" class="profile-icon" style="background: var(--primary); border:none; color: white;">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div class="header-text">
            <h1>Thomas Ozichukwu</h1>
            <p>Admin & Lead Developer</p>
        </div>
    </header>

    <div class="profile-container">
        
        <div class="profile-card">
            
            <div class="profile-pic-wrapper">
                <img src="assets/portfolio_cover.png" alt="Thomas Ozichukwu" class="profile-img">
            </div>

            <div class="profile-info">
                <h2 style="color: #fff; margin: 0 0 10px 0; font-size: 2.2rem;">Thomas Ozichukwu</h2>
                
                <div style="margin-bottom: 15px;">
                    <span class="skill-tag">Flutter & Dart</span>
                    <span class="skill-tag">PHP & MySQL</span>
                    <span class="skill-tag">UI/UX Design</span> <span class="skill-tag">AI-Augmented Dev</span> </div>
                
                <div class="bio-text">
                    <p>
                        <strong>"I build complete products, not just code."</strong>
                    </p>
                    <p>
                        I am a Full-Stack Engineer and <strong>Product Designer</strong>. Unlike standard developers who need a separate design team, I personally design every interface I build (like <em>Dxflix</em> and <em>Hive</em>), ensuring your app looks beautiful from Day 1.
                    </p>
                    <p>
                        <strong>Speed is my specialty.</strong> By combining my custom "Thomas Code" architecture with advanced <strong>AI-augmented workflows</strong>, I compress standard 6-9 month development cycles into just <strong>2-3 months</strong>.
                    </p>
                    <p style="color: #fff; margin-top: 15px;">
                        <strong>Hire me to:</strong><br>
                        • Design & Build your MVP in < 90 days.<br>
                        • Fix broken apps that other developers gave up on.<br>
                        • Deploy high-performance architectures (60fps on any device).
                    </p>
                </div>

                <div class="contact-grid">
                    <a href="https://wa.me/2349131564197" target="_blank" class="btn" style="background: #25D366; color: white; border:none;">
                        <i class="fab fa-whatsapp" style="font-size: 1.2rem;"></i> WhatsApp
                    </a>

                    <a href="https://www.linkedin.com/in/thomas-ozichukwu-40441b304" target="_blank" class="btn" style="background: #0077b5; color: white; border:none;">
                        <i class="fab fa-linkedin" style="font-size: 1.2rem;"></i> LinkedIn
                    </a>
                    
                    <a href="https://github.com/Thomas-digital/ThomasCodePortfolio" target="_blank" class="btn" style="background: #333; color: white; border: 1px solid #555;">
                        <i class="fab fa-github" style="font-size: 1.2rem;"></i> GitHub
                    </a>

                    <a href="mailto:thomaso.digital@gmail.com" class="btn" style="background: #EA4335; color: white; border:none;">
                        <i class="fas fa-envelope" style="font-size: 1.2rem;"></i> Email
                    </a>
                </div>

            </div>
        </div>

    </div>

    <nav class="mobile-nav">
        <a href="index.php" class="nav-item"><i class="fas fa-briefcase"></i><span>Projects</span></a>
        <a href="insights.php" class="nav-item"><i class="fas fa-lightbulb"></i><span>Insights</span></a>
        <a href="contact.php" class="nav-item active"><i class="fas fa-user"></i><span>Profile</span></a>
    </nav>

</body>
</html>