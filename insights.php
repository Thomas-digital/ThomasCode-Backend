<?php 
ini_set('display_errors', 1);
error_reporting(E_ALL);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thomas Code - Insights</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <header class="main-header">
        <a href="contact.php" class="profile-icon"><i class="fas fa-user"></i></a>
        <div class="header-text">
            <h1>Engineering Mindset</h1>
            <p>Architecture, Database Decisions & Code Style</p>
        </div>
        <nav class="desktop-nav">
            <a href="index.php">Projects</a>
            <a href="insights.php" style="color: var(--primary);">Insights</a>
            <a href="#">Playground</a>
        </nav>
    </header>

    <div class="container" id="insight-list">
        <p style="text-align:center; color: #666;">Loading Insights...</p>
    </div>

    <nav class="mobile-nav">
        <a href="index.php" class="nav-item"><i class="fas fa-briefcase"></i><span>Projects</span></a>
        <a href="insights.php" class="nav-item active"><i class="fas fa-lightbulb"></i><span>Insights</span></a>
        <a href="#" class="nav-item"><i class="fas fa-magic"></i><span>Playground</span></a>
    </nav>

    <script>
        const apiUrl = 'api.php?type=insights'; 

        fetch(apiUrl)
            .then(res => res.json())
            .then(data => {
                const container = document.getElementById('insight-list');
                container.innerHTML = ''; 

                if(data.length === 0) {
                    container.innerHTML = '<p style="text-align:center;">No insights found.</p>';
                    return;
                }

                data.forEach(item => {
                    let iconClass = 'fa-lightbulb';
                    let iconColor = '#ffc107'; 
                    
                    if(item.icon_name === 'storage') { iconClass = 'fa-database'; iconColor = '#03dac6'; } 
                    if(item.icon_name === 'compare_arrows') { iconClass = 'fa-exchange-alt'; iconColor = '#bb86fc'; } 
                    if(item.icon_name === 'monetization_on') { iconClass = 'fa-coins'; iconColor = '#cf6679'; } 
                    if(item.icon_name === 'code') { iconClass = 'fa-code'; iconColor = '#2979FF'; } 

                    // CLICKABLE CARD: Links to insight_detail.php?id=...
                    const card = `
                        <a href="insight_detail.php?id=${item.id}" style="text-decoration: none;">
                            <div class="project-card" style="flex-direction: row; align-items: center; gap: 20px; padding: 25px; margin-bottom: 20px; transition: transform 0.2s;">
                                
                                <div style="width: 50px; height: 50px; background: ${iconColor}20; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 1px solid ${iconColor}; flex-shrink: 0;">
                                    <i class="fas ${iconClass}" style="color: ${iconColor}; font-size: 1.4rem;"></i>
                                </div>

                                <div style="flex: 1;">
                                    <h3 style="margin: 0 0 5px 0; color: #fff; font-size: 1.2rem;">${item.title}</h3>
                                    <p style="margin: 0; color: #b0b0b0; font-size: 0.95rem; line-height: 1.5;">${item.subtitle}</p>
                                </div>

                                <i class="fas fa-chevron-right" style="color: #444;"></i>
                            </div>
                        </a>
                    `;
                    container.innerHTML += card;
                });
            })
            .catch(err => console.error(err));
    </script>
</body>
</html>