<nav class="desktop-nav">
    <div class="brand">Thomas Code</div>
    <div class="nav-links">
        <a href="index.php" class="<?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">Projects</a>
        <a href="insights.php" class="<?= basename($_SERVER['PHP_SELF']) == 'insights.php' ? 'active' : '' ?>">Insights</a>
        <a href="playground.php">Playground</a>
    </div>
</nav>

<nav class="mobile-nav">
    <a href="index.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">
        <i class="fas fa-briefcase"></i>
        <span>Projects</span>
    </a>
    <a href="insights.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) == 'insights.php' ? 'active' : '' ?>">
        <i class="fas fa-lightbulb"></i>
        <span>Insights</span>
    </a>
    <a href="playground.php" class="nav-item">
        <i class="fas fa-magic"></i>
        <span>Playground</span>
    </a>
</nav>