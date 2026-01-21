<?php
// Enable Error Reporting
ini_set('display_errors', 1);
error_reporting(E_ALL);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thomas Code Projects</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/driver.js@1.0.1/dist/driver.css"/>
    <script src="https://cdn.jsdelivr.net/npm/driver.js@1.0.1/dist/driver.js.iife.js"></script>

    <style>
        /* --- VISIBILITY LOGIC (Fixed: No !important) --- */
        
        /* DEFAULT (Desktop): Details are visible, Toggle Button is hidden */
        .project-details-wrapper { display: block; }
        .mobile-toggle-btn { display: none; }

        /* MOBILE OVERRIDES (Max Width 768px) */
        @media (max-width: 768px) {
            .project-details-wrapper { display: none; } /* Hidden by default */
            .mobile-toggle-btn { display: flex; } /* Button visible */
        }

        /* --- TOUR CARD CUSTOMIZATION (Fixed Z-Index) --- */
        .driver-popover.driverjs-theme {
            background-color: rgba(20, 20, 20, 0.9);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            color: white;
            border: 1px solid #bb86fc;
            border-radius: 12px;
            padding: 15px;
            z-index: 10000; /* Force it to be on top */
        }

        .driver-popover-title { color: #bb86fc; font-weight: bold; font-size: 1.1rem; }
        .driver-popover-description { color: #ddd; font-size: 0.9rem; margin-top: 5px; }
        
        .driver-popover-footer button {
            background-color: #333; color: white; border: 1px solid #555;
            text-shadow: none; border-radius: 6px; padding: 5px 10px;
        }
        .driver-popover-next-btn {
            background-color: #bb86fc !important; color: black !important; font-weight: bold;
        }
    </style>
</head>
<body>

    <header class="main-header" id="tour-header">
        <a href="contact.php" class="profile-icon" title="Contact Me" id="tour-profile">
            <i class="fas fa-user"></i>
        </a>
        
        <div class="header-text">
            <h1>Thomas Code</h1>
            <p>Full Stack/Mobile App Developer & Blueprint Architect</p>
        </div>

        <nav class="desktop-nav" id="tour-nav-desktop">
            <a href="index.php" style="color: var(--primary);">Projects</a>
            <a href="insights.php">Insights</a>
            <a href="playground.php">Playground</a>
        </nav>
    </header>

    <h2 class="page-title">Projects</h2>

    <div class="container" id="project-list">
        <p style="text-align:center; color: #666;">Loading...</p>
    </div>

    <nav class="mobile-nav" id="tour-nav-mobile">
        <a href="index.php" class="nav-item active"><i class="fas fa-briefcase"></i><span>Projects</span></a>
        <a href="insights.php" class="nav-item"><i class="fas fa-lightbulb"></i><span>Insights</span></a>
        <a href="playground.php" class="nav-item"><i class="fas fa-magic"></i><span>Playground</span></a>
    </nav>

    <script>
        const apiUrl = 'api.php'; 

        fetch(apiUrl)
            .then(res => res.json())
            .then(data => {
                const container = document.getElementById('project-list');
                container.innerHTML = ''; 

                data.forEach((project, index) => {
                    let buttonsHtml = '';

                    // BUTTONS LOGIC
                    if (project.title === 'Thomas Code Portfolio') {
                        buttonsHtml += `
                            <a href="${project.github_link}" target="_blank" class="btn btn-web"><i class="fas fa-globe"></i> Web Code</a>
                            <a href="${project.github_link}" target="_blank" class="btn btn-app-code"><i class="fas fa-mobile-alt"></i> App Code</a>
                            <a href="app-release.apk" download class="btn btn-download"><i class="fas fa-download"></i> Download App</a>
                        `;
                    } else {
                        if (project.github_link) buttonsHtml += `<a href="${project.github_link}" target="_blank" class="btn btn-web"><i class="fas fa-code"></i> View Code</a>`;
                        else if (!project.buy_link) buttonsHtml += `<span class="btn btn-locked"><i class="fas fa-lock"></i> Protected</span>`;
                        
                        if (project.download_link) buttonsHtml += `<a href="${project.download_link}" download class="btn btn-download"><i class="fas fa-download"></i> Download App</a>`;
                        if (project.live_link) buttonsHtml += `<a href="${project.live_link}" target="_blank" class="btn btn-web"><i class="fas fa-rocket"></i> Launch Demo</a>`;
                        if (project.buy_link) buttonsHtml += `<a href="${project.buy_link}" target="_blank" class="btn btn-buy"><i class="fas fa-shopping-cart"></i> Buy Blueprint</a>`;
                    }

                    // ID FOR TOUR STEP 2
                    const cardId = index === 0 ? 'id="first-project"' : '';

                    const card = `
                        <div class="project-card" ${cardId}>
                            <div class="card-header">
                                <img src="${project.image_url}" alt="${project.title}" class="project-img">
                                <div class="header-info">
                                    <h2>${project.title}</h2>
                                    <div class="tech-stack">${project.tech_stack}</div>
                                    <div class="short-desc">${project.description}</div>
                                </div>
                            </div>

                            <div id="details-${index}" class="project-details-wrapper">
                                <div class="full-context">
                                    <div class="context-title">Engineering Context</div>
                                    <div class="context-text">${project.long_description ? project.long_description : project.description}</div>
                                </div>
                                <div class="btn-row">
                                    ${buttonsHtml}
                                </div>
                            </div>

                            <div class="btn-row mobile-toggle-btn">
                                <button class="btn btn-details" onclick="toggleDetails(${index}, this)">
                                    Details <i class="fas fa-arrow-down"></i>
                                </button>
                            </div>
                        </div>
                    `;
                    container.innerHTML += card;
                });

                startTour();
            });

        // --- FIXED TOGGLE FUNCTION ---
        function toggleDetails(id, btn) {
            const section = document.getElementById(`details-${id}`);
            // Force check if it's currently hidden (Mobile default)
            const isHidden = window.getComputedStyle(section).display === "none";

            if (isHidden) {
                section.style.display = "block";
                btn.innerHTML = 'Close <i class="fas fa-arrow-up"></i>';
            } else {
                section.style.display = "none";
                btn.innerHTML = 'Details <i class="fas fa-arrow-down"></i>';
            }
        }

        // --- SMART TOUR LOGIC ---
        function startTour() {
            // Uncomment next line to RESET the tour for testing:
            // localStorage.removeItem('thomas_tour_complete');

            if (localStorage.getItem('thomas_tour_complete')) return;

            // Detect if Desktop or Mobile for correct Navigation Step
            const isDesktop = window.innerWidth > 768;
            const navTarget = isDesktop ? '#tour-nav-desktop' : '#tour-nav-mobile';
            const navText = isDesktop ? 'Top right' : 'Bottom bar';

            const driver = window.driver.js.driver;
            const driverObj = driver({
                showProgress: true,
                animate: true,
                allowClose: true,
                steps: [
                    { 
                        element: '#tour-profile', 
                        popover: { title: 'Hire Me', description: 'Tap to see my Bio & WhatsApp.' } 
                    },
                    { 
                        element: '#first-project', 
                        popover: { title: 'My Code', description: 'These are live projects. Check the details to see the code architecture.' } 
                    },
                    { 
                        element: navTarget, 
                        popover: { title: 'Explore', description: `Use the ${navText} to see my Engineering Blog and UI Playground.` } 
                    }
                ],
                onDestroyStarted: () => {
                    localStorage.setItem('thomas_tour_complete', 'true');
                    driverObj.destroy(); // Force close
                },
            });

            driverObj.drive();
        }
    </script>
</body>
</html>