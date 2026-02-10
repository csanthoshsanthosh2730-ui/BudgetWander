<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "budgetwander_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch hidden gems from database
$sql = "SELECT * FROM hidden_gems ORDER BY name";
$result = $conn->query($sql);

$gems = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $gems[] = $row;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hidden Gems - BudgetWander</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        :root {
            --primary: #2d5be3;
            --secondary: #ff6b6b;
            --accent: #4ecdc4;
            --dark: #2d3436;
            --light: #f9f9f9;
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light);
            color: var(--dark);
            line-height: 1.6;
        }
        
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        header {
            background: linear-gradient(135deg, var(--primary), #5c7cfa);
            color: white;
            padding: 20px 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: var(--shadow);
        }
        
        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            display: flex;
            align-items: center;
            font-size: 1.8rem;
            font-weight: 700;
            letter-spacing: 1px;
        }
        
        .logo i {
            margin-right: 10px;
            color: var(--accent);
        }
        
        nav ul {
            display: flex;
            list-style: none;
        }
        
        nav ul li {
            margin-left: 30px;
        }
        
        nav ul li a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
            padding: 8px 15px;
            border-radius: 20px;
        }
        
        nav ul li a:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }
        
        .mobile-menu {
            display: none;
            font-size: 1.5rem;
            cursor: pointer;
        }
        
        .page-header {
            margin-top: 100px;
            text-align: center;
            padding: 60px 0 40px;
            background: linear-gradient(135deg, #f9f9f9, #eef2ff);
            border-radius: 0 0 30px 30px;
        }
        
        .page-header h1 {
            font-size: 3rem;
            color: var(--primary);
            margin-bottom: 15px;
        }
        
        .page-header p {
            font-size: 1.2rem;
            color: var(--gray);
            max-width: 700px;
            margin: 0 auto;
        }
        
        .gems-container {
            padding: 60px 0;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
        }
        
        .gem-card {
            background-color: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: all 0.4s;
            position: relative;
        }
        
        .gem-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
        
        .gem-image {
            height: 200px;
            background: linear-gradient(45deg, var(--primary), var(--accent));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 4rem;
        }
        
        .gem-content {
            padding: 25px;
        }
        
        .gem-title {
            font-size: 1.5rem;
            color: var(--primary);
            margin-bottom: 10px;
        }
        
        .gem-location {
            color: var(--secondary);
            font-weight: 600;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }
        
        .gem-location i {
            margin-right: 8px;
        }
        
        .gem-description {
            color: var(--dark);
            margin-bottom: 20px;
            opacity: 0.9;
        }
        
        .gem-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }
        
        .gem-cost {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--secondary);
        }
        
        .gem-category {
            background-color: #eef2ff;
            color: var(--primary);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 500;
        }
        
        footer {
            background-color: var(--dark);
            color: white;
            padding: 60px 0 30px;
            margin-top: 60px;
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }
        
        .footer-logo {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }
        
        .footer-logo i {
            margin-right: 10px;
            color: var(--accent);
        }
        
        .footer-links h3, .footer-contact h3 {
            font-size: 1.3rem;
            margin-bottom: 20px;
            color: var(--accent);
        }
        
        .footer-links ul {
            list-style: none;
        }
        
        .footer-links ul li {
            margin-bottom: 10px;
        }
        
        .footer-links ul li a {
            color: #ddd;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .footer-links ul li a:hover {
            color: var(--accent);
            padding-left: 5px;
        }
        
        .footer-contact p {
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }
        
        .footer-contact p i {
            margin-right: 10px;
            color: var(--accent);
        }
        
        .copyright {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid #444;
            color: #aaa;
            font-size: 0.9rem;
        }
        
        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
                align-items: flex-start;
            }
            
            nav {
                width: 100%;
                margin-top: 20px;
                display: none;
            }
            
            nav.active {
                display: block;
            }
            
            nav ul {
                flex-direction: column;
            }
            
            nav ul li {
                margin: 0 0 10px 0;
            }
            
            .mobile-menu {
                display: block;
                position: absolute;
                top: 25px;
                right: 20px;
            }
            
            .page-header h1 {
                font-size: 2.5rem;
            }
            
            .gems-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container header-container">
            <div class="logo">
                <i class="fas fa-compass"></i> BudgetWander
            </div>
            <div class="mobile-menu">
                <i class="fas fa-bars"></i>
            </div>
            <nav id="mainNav">
                <ul>
                    <li><a href="index.html"><i class="fas fa-home"></i> Home</a></li>
                    <li><a href="index.html#planner"><i class="fas fa-robot"></i> AI Planner</a></li>
                    <li><a href="hidden_gems.php" class="active"><i class="fas fa-gem"></i> Hidden Gems</a></li>
                    <li><a href="deals.php"><i class="fas fa-tag"></i> Deals</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>Hidden Gems of Tamil Nadu</h1>
            <p>Discover off-the-beaten-path destinations that most tourists miss. These hidden treasures offer unique experiences without the crowds.</p>
        </div>
    </section>

    <!-- Gems Grid -->
    <section class="gems-container container">
        <?php if (count($gems) > 0): ?>
            <?php foreach ($gems as $gem): ?>
                <div class="gem-card">
                    <div class="gem-image">
                        <i class="fas fa-mountain"></i>
                    </div>
                    <div class="gem-content">
                        <h3 class="gem-title"><?php echo htmlspecialchars($gem['name']); ?></h3>
                        <div class="gem-location">
                            <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($gem['location']); ?>
                        </div>
                        <p class="gem-description"><?php echo htmlspecialchars($gem['description']); ?></p>
                        <div class="gem-footer">
                            <div class="gem-cost">₹<?php echo number_format($gem['estimated_cost'], 0); ?></div>
                            <div class="gem-category"><?php echo htmlspecialchars($gem['category']); ?></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="grid-column: 1 / -1; text-align: center; padding: 60px; color: var(--gray);">
                No hidden gems found in the database. Please check your database connection.
            </p>
        <?php endif; ?>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-about">
                    <div class="footer-logo">
                        <i class="fas fa-compass"></i> BudgetWander
                    </div>
                    <p>Your AI-powered travel companion for discovering Tamil Nadu's hidden gems without breaking the bank.</p>
                </div>
                
                <div class="footer-links">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="index.html">Home</a></li>
                        <li><a href="index.html#planner">AI Planner</a></li>
                        <li><a href="hidden_gems.php">Hidden Gems</a></li>
                        <li><a href="deals.php">Deals</a></li>
                    </ul>
                </div>
                
                <div class="footer-contact">
                    <h3>Contact Us</h3>
                    <p><i class="fas fa-map-marker-alt"></i> Chennai, Tamil Nadu</p>
                    <p><i class="fas fa-phone"></i> +91 98765 43210</p>
                    <p><i class="fas fa-envelope"></i> info@budgetwander.com</p>
                </div>
            </div>
            
            <div class="copyright">
                <p>&copy; 2026 BudgetWander. All rights reserved. | Travel Smarter, Not More Expensive.</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        document.querySelector('.mobile-menu').addEventListener('click', function() {
            document.getElementById('mainNav').classList.toggle('active');
        });
    </script>
</body>
</html>