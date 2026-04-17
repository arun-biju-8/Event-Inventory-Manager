<?php
// about.php
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>About - StageKit</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="about.css">
</head>

<body>

    <div class="container">

        <!-- NAVBAR -->
        <div class="topbar">
            <div class="left-links">
                <img class="navb-img" src="logoo.png">
                <a href="#" class="brand">StageKit</a>
                <a href="index.php">Equipment</a>
                <a href="add.php">Add Equipment</a>
            </div>
            <div class="right-links">
                <a href="about.php" class="active">About</a>
            </div>
        </div>

        <!-- HERO SECTION -->
        <div class="hero enhanced-hero">
            <img src="logoo.png">
            <h1>About StageKit</h1>
            <p class="lead">
                A simple, elegant inventory manager built for event backline equipment.
            </p>
        </div>

        <!-- ABOUT CONTENT -->

        <div class="about-card">

            <!-- WHAT IS STAGEKIT -->
            <div class="about-highlight">
                <h2 class="highlight-title">What is StageKit?</h2>
                <p class="highlight-text">
                    StageKit is a lightweight inventory management tool designed for
                    handling sound, light, and stage equipment. It helps event teams
                    track items, quantities, conditions, and booking data effortlessly.
                </p>
            </div>

            <!-- FEATURES -->
            <div class="about-highlight">
                <h2 class="highlight-title">Features</h2>
                <ul class="highlight-list">
                    <li>Add, edit, and delete equipment</li>
                    <li>Clean and modern UI</li>
                    <li>Simple category and subcategory system</li>
                    <li>Condition tracking (New, Good, Fair, Need Service)</li>
                </ul>
            </div>

            <!-- TECHNOLOGY -->
            <div class="about-highlight">
                <h2 class="highlight-title">Technology Used</h2>
                <ul class="highlight-list">
                    <li>PHP (procedural)</li>
                    <li>MySQL database</li>
                    <li>HTML, CSS, JavaScript</li>
                    <li>Lightweight, fast, and beginner-friendly structure</li>
                </ul>
            </div>

            <!-- PURPOSE -->
            <div class="about-highlight">
                <h2 class="highlight-title">Purpose</h2>
                <p class="highlight-text">
                    This system was built as an academic project/internal-use tool,
                    focusing on simplicity, clean UI design, and easy maintainability.
                </p>
            </div>

        </div>

    </div>

    <!-- FOOTER -->
    <footer class="stagekit-footer">
        <div class="footer-content">
            <p class="footer-title">Contact</p>
            <p>Email: arunbiju.t87@gmail.com</p>
            <p>Phone: +91 75104 62177</p>

            <hr class="footer-line">

            <p class="footer-copy">© <?php echo date("Y"); ?> T87. All rights reserved.</p>
        </div>
    </footer>


</body>

</html>