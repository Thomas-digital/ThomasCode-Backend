<?php 
include 'includes/navbar.php'; 

// Get the ID from the URL (e.g., insight_detail.php?id=1)
$insight_id = isset($_GET['id']) ? $_GET['id'] : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insight - Thomas Code</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <header class="main-header">
        <a href="insights.php" class="profile-icon" style="background: var(--primary); border:none;">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div class="header-text">
            <h1>Reading Insight</h1>
            <p>Thomas Code Engineering Blog</p>
        </div>
    </header>

    <div class="container" id="detail-container" style="max-width: 800px;">
        <p style="text-align:center; color: #666;">Loading Article...</p>
    </div>

    <nav class="mobile-nav">
        <a href="index.php" class="nav-item"><i class="fas fa-briefcase"></i><span>Projects</span></a>
        <a href="insights.php" class="nav-item active"><i class="fas fa-lightbulb"></i><span>Insights</span></a>
        <a href="#" class="nav-item"><i class="fas fa-magic"></i><span>Playground</span></a>
    </nav>

    <script>
        // Fetch specific insight by ID
        const insightId = "<?php echo $insight_id; ?>";
        const apiUrl = `api.php?type=insights&id=${insightId}`; 

        // We need to modify api.php slightly to handle single ID fetching, 
        // OR we can just fetch all and find the one we need (Easier for now)
        fetch('api.php?type=insights')
            .then(res => res.json())
            .then(data => {
                // Find the specific insight matching our ID
                // Note: Database IDs are usually strings or numbers, so we use '==' to be safe
                const insight = data.find(item => item.id == insightId);
                
                const container = document.getElementById('detail-container');

                if (!insight) {
                    container.innerHTML = '<p style="text-align:center;">Article not found.</p>';
                    return;
                }

                // Icon Logic
                let iconClass = 'fa-lightbulb';
                let iconColor = '#ffc107';
                if(insight.icon_name === 'storage') { iconClass = 'fa-database'; iconColor = '#03dac6'; }
                if(insight.icon_name === 'compare_arrows') { iconClass = 'fa-exchange-alt'; iconColor = '#bb86fc'; }
                if(insight.icon_name === 'monetization_on') { iconClass = 'fa-coins'; iconColor = '#cf6679'; }
                if(insight.icon_name === 'code') { iconClass = 'fa-code'; iconColor = '#2979FF'; }

                container.innerHTML = `
                    <div class="project-card" style="padding: 40px;">
                        
                        <div style="text-align: center; margin-bottom: 30px;">
                            <div style="
                                width: 80px; height: 80px; 
                                background: ${iconColor}20; 
                                border-radius: 50%; 
                                display: inline-flex; align-items: center; justify-content: center;
                                border: 2px solid ${iconColor};
                                margin-bottom: 20px;
                            ">
                                <i class="fas ${iconClass}" style="color: ${iconColor}; font-size: 2rem;"></i>
                            </div>
                            <h1 style="color: white; margin: 0; font-size: 2rem;">${insight.title}</h1>
                            <p style="color: var(--text-muted); margin-top: 10px;">${insight.subtitle}</p>
                        </div>

                        <hr style="border: 0; border-top: 1px solid #333; margin: 30px 0;">

                        <div class="context-text" style="font-size: 1.1rem; line-height: 1.8;">
                            ${insight.body ? insight.body : 'No content available for this insight yet.'}
                        </div>

                    </div>
                `;
            })
            .catch(err => console.error(err));
    </script>
</body>
</html>