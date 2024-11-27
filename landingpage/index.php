<?php
// Start the session (if not already started)
session_start();

// Function to check if user is logged in
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

// Function to redirect to signin page
function redirect_to_signin() {
    header("Location: ../signin/index.php");
    exit();
}

// Check if any button is clicked
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!is_logged_in()) {
        redirect_to_signin();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Study Mate JIIT - Your Ultimate Study Companion</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Additional styles for the footer */
        footer {
            background-color: #2d3748;
            color: #ffffff;
            padding: 2rem 0;
            margin-top: 2rem;
        }
        .footer-content {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
        }
        .footer-section {
            flex: 1;
            margin: 1rem;
            min-width: 200px;
        }
        .footer-section h3 {
            margin-bottom: 1rem;
        }
        .footer-section ul {
            list-style-type: none;
            padding: 0;
        }
        .footer-section ul li {
            margin-bottom: 0.5rem;
        }
        .footer-bottom {
            text-align: center;
            margin-top: 2rem;
            padding-top: 1rem;
            border-top: 1px solid #4a5568;
        }
    </style>
</head>
<body>
    <nav id="navbar">
        <div class="container">
            <a href="#" class="logo">Study Mate JIIT</a>
            <ul class="nav-links">
                <li><a href="#hero">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#services">Services</a></li>
            </ul>
            <form method="post">
                <button type="submit" name="contact" class="contact-btn">Login/Sigin</button>
            </form>
        </div>
    </nav>

    <main>
        <section id="hero" class="section">
            <div class="container">
                <h1>Study Mate</h1>
                <p>Your Ultimate Study Companion</p>
                <form method="post">
                    <button type="submit" name="get_started" class="cta-btn">Get Started</button>
                </form>
            </div>
        </section>

        <section id="learn-smarter" class="section">
            <div class="container">
                <div class="content">
                    <h2>Learn smarter</h2>
                    <p>Designed specifically for students of Jaypee Institute of Information Technology, StudyMate JIIT offers personalized study materials, semester-based resources, and interactive learning tools to help you excel in your academics. Access lecture notes, previous year papers, mock tests, expert insights, and more—all in one place. Stay organized, track your progress, and collaborate with peers to maximize your learning potential. With StudyMate JIIT, success is just a study session away! Start mastering your coursework today.</p>
                    <form method="post">
                        <button type="submit" name="get_in_touch" class="cta-btn">Get in touch</button>
                    </form>
                </div>
                <div class="image">
                    <img src="images/student-studing.jpg" alt="Students studying">
                </div>
            </div>
        </section>

        <section id="materials-hub" class="section">
            <div class="container">
                <h2>Study Materials hub</h2>
                <div class="cards">
                    <div class="card">
                        <img src="images/previousyear.jpg" alt="Lecture notes">
                        <h3>Lecture notes</h3>
                        <p>Access comprehensive lecture notes for your courses</p>
                        <form method="post">
                            <button type="submit" name="access_notes" class="cta-btn">Access Notes</button>
                        </form>
                    </div>
                    <div class="card">
                        <img src="images/questions.jpg" alt="Previous years' questions">
                        <h3>Previous years' questions</h3>
                        <p>Practice with past exam papers and solutions</p>
                        <form method="post">
                            <button type="submit" name="access_questions" class="cta-btn">Access Questions</button>
                        </form>
                    </div>
                    <div class="card">
                        <img src="images/studymaterial.jpg" alt="Practice questions">
                        <h3>Practice questions</h3>
                        <p>Enhance your understanding with targeted practice questions</p>
                        <form method="post">
                            <button type="submit" name="access_practice" class="cta-btn">Access Practice</button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>About Us</h3>
                    <p>Study Mate is your ultimate companion for academic success, providing tailored study materials and resources.</p>
                </div>
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="#hero">Home</a></li>
                        <li><a href="#about">About</a></li>
                        <li><a href="#services">Services</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Contact Us</h3>
                    <p>Email: info@studymate.com</p>
                    <p>Phone: (123) 456-7890</p>
                    <p>Address: 123 Study St, Education City, 12345</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2023 Study Mate. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>