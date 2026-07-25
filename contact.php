<?php
// 1. Database Connection
$conn = mysqli_connect("localhost", "root", "", "skyjourney_db");

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

$statusMsg = "";
$statusType = ""; // success or error

// 2. Form Submission Handling (POST)
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['send_message'])) {

    // Inputs clean/escape karke clean variables me store karna
    $name    = mysqli_real_escape_string($conn, $_POST['name'] ?? '');
    $email   = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
    $subject = mysqli_real_escape_string($conn, $_POST['subject'] ?? '');
    $message = mysqli_real_escape_string($conn, $_POST['message'] ?? '');

    if (!empty($name) && !empty($email) && !empty($message)) {

        // Insert Query
        $sql = "INSERT INTO contact (name, email, subject, message) 
                VALUES ('$name', '$email', '$subject', '$message')";

        if (mysqli_query($conn, $sql)) {
            $statusMsg = "Thank you! Your message has been sent successfully.";
            $statusType = "success";
        } else {
            $statusMsg = "Failed to send message: " . mysqli_error($conn);
            $statusType = "error";
        }

    } else {
        $statusMsg = "Please fill in all required fields.";
        $statusType = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | SkyJourney Travels</title>
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

    <style>
        /* Specific Styles for Contact Page */
        .contact-hero {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('swissalps.jpeg') center/cover no-repeat;
            height: 35vh;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: #fff;
        }

        .contact-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 25px;
            margin: -40px auto 50px auto;
            position: relative;
            z-index: 10;
        }

        .contact-card {
            background: #fff;
            padding: 30px 20px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease;
        }

        .contact-card:hover {
            transform: translateY(-5px);
        }

        .contact-card .icon-box {
            width: 60px;
            height: 60px;
            background: #e6f0ff;
            color: #007bff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin: 0 auto 15px auto;
        }

        .contact-card h4 {
            color: #2c3e50;
            margin-bottom: 8px;
            font-size: 1.1rem;
        }

        .contact-card p {
            color: #666;
            font-size: 0.9rem;
        }

        /* Form + Map Section */
        .contact-main {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-bottom: 70px;
        }

        .form-container {
            background: #fff;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        }

        .form-container h3 {
            color: #2c3e50;
            font-size: 1.8rem;
            margin-bottom: 10px;
        }

        .form-container p {
            color: #6c757d;
            font-size: 0.95rem;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 0.9rem;
            font-weight: 500;
            color: #444;
            margin-bottom: 8px;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: inherit;
            font-size: 0.95rem;
            outline: none;
            transition: border-color 0.3s ease;
        }

        .form-control:focus {
            border-color: #007bff;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 120px;
        }

        .submit-btn {
            width: 100%;
            padding: 12px;
            background: #007bff;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .submit-btn:hover {
            background: #0056b3;
        }

        .alert-message {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            text-align: center;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .map-container {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            height: 100%;
            min-height: 400px;
        }

        .map-container iframe {
            width: 100%;
            height: 100%;
            border: 0;
        }

        /* FAQ Section */
        .faq-section {
            background: #fff;
            padding: 60px 0;
        }

        .faq-container {
            max-width: 800px;
            margin: 30px auto 0 auto;
        }

        .faq-item {
            border: 1px solid #eee;
            border-radius: 8px;
            margin-bottom: 15px;
            overflow: hidden;
        }

        .faq-question {
            width: 100%;
            padding: 18px 20px;
            background: #f8f9fa;
            border: none;
            text-align: left;
            font-size: 1rem;
            font-weight: 600;
            color: #2c3e50;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
        }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease, padding 0.3s ease;
            padding: 0 20px;
            color: #666;
            font-size: 0.95rem;
            background: #fff;
        }

        .faq-item.active .faq-answer {
            max-height: 200px;
            padding: 15px 20px;
        }

        .faq-item.active .faq-question i {
            transform: rotate(180deg);
        }

        @media (max-width: 992px) {
            .contact-main {
                grid-template-columns: 1fr;
            }
            .map-container {
                min-height: 350px;
            }
        }
    </style>
</head>
<body>

<header>
    <div class="logo">
        <a href="index.php"><img src="logo.png" alt="Logo"></a>
    </div>

    <button class="hamburger" id="hamburger" aria-label="Toggle navigation">
        <i class="fa-solid fa-bars"></i>
    </button>

    <nav id="nav-menu">
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="destinations.php">Destinations</a></li>
            <li><a href="contact.php" style="color: #007bff;">Contact</a></li>
        </ul>
    </nav>

    <div class="social-icons">
        <a href="https://www.instagram.com" target="_blank"><img src="instagram.png" alt="Instagram"></a>
        <a href="https://www.facebook.com" target="_blank"><img src="facebook.png" alt="Facebook"></a>
        <a href="https://www.twitter.com" target="_blank"><img src="twitter.png" alt="Twitter"></a>
        <a href="https://www.youtube.com" target="_blank"><img src="youtube.png" alt="YouTube"></a>
    </div>
</header>

<!-- Hero Banner -->
<section class="contact-hero">
    <div>
        <h1>Get in Touch</h1>
        <p>Have questions or ready to plan your next trip? We're here to help!</p>
    </div>
</section>

<div class="container">
    <!-- Top Contact Cards -->
    <div class="contact-cards">
        <div class="contact-card">
            <div class="icon-box"><i class="fa-solid fa-phone"></i></div>
            <h4>Call Us</h4>
            <p>+91 98765 43210</p>
            <p>+91 12345 67890</p>
        </div>

        <div class="contact-card">
            <div class="icon-box"><i class="fa-solid fa-envelope"></i></div>
            <h4>Email Us</h4>
            <p>info@skyjourney.com</p>
            <p>support@skyjourney.com</p>
        </div>

        <div class="contact-card">
            <div class="icon-box"><i class="fa-solid fa-location-dot"></i></div>
            <h4>Visit Office</h4>
            <p>Navrangpura, Ahmedabad,</p>
            <p>Gujarat, India - 380009</p>
        </div>

        <div class="contact-card">
            <div class="icon-box"><i class="fa-solid fa-clock"></i></div>
            <h4>Working Hours</h4>
            <p>Mon - Sat: 9:00 AM - 7:00 PM</p>
            <p>Sun: Closed (24/7 Phone Line)</p>
        </div>
    </div>

    <!-- Main Section: Form + Map -->
    <div class="contact-main">
        <!-- Form Container -->
        <div class="form-container">
            <h3>Send Us a Message</h3>
            <p>Fill out the form below and our travel experts will respond within 24 hours.</p>

            <?php if (!empty($statusMsg)): ?>
                <div class="alert-message <?php echo ($statusType === 'success') ? 'alert-success' : 'alert-error'; ?>">
                    <i class="fa-solid <?php echo ($statusType === 'success') ? 'fa-circle-check' : 'fa-circle-exclamation'; ?>"></i> 
                    <?php echo $statusMsg; ?>
                </div>
            <?php endif; ?>

            <form action="contact.php" method="POST" id="contactForm">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" class="form-control" placeholder="John Doe" required>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="john@example.com" required>
                </div>

                <div class="form-group">
                    <label for="subject">Subject</label>
                    <input type="text" id="subject" name="subject" class="form-control" placeholder="e.g. Inquiry for Bali Package" required>
                </div>

                <div class="form-group">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" class="form-control" placeholder="Tell us about your trip plans, group size, budget..." required></textarea>
                </div>

                <button type="submit" name="send_message" class="submit-btn">Send Message</button>
            </form>
        </div>

        <!-- Embedded Map -->
        <div class="map-container">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14686.836034177421!2d72.54881182811467!3d23.034458316238875!2m3!1f0!2f0!3f0!2m3!1i1024!2i768!4f13.1!3m3!1m2!1s0x395e84f33d420791%3A0xb36ef85c4900a880!2sNavrangpura%2C%20Ahmedabad%2C%20Gujarat!5e0!3m2!1sen!2sin!4v1700000000000!5m2!1sen!2sin" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>
</div>

<!-- FAQ Section -->
<section class="faq-section">
    <div class="container">
        <div class="text-center">
            <h6 class="text-primary fw-bold">FREQUENTLY ASKED QUESTIONS</h6>
            <h2 style="font-size: 2rem; color: #2c3e50; margin-top: 5px;">Got Questions? We Have Answers</h2>
        </div>

        <div class="faq-container">
            <div class="faq-item">
                <button class="faq-question">
                    How do I book a travel package?
                    <i class="fa-solid fa-chevron-down"></i>
                </button>
                <div class="faq-answer">
                    You can browse our packages on the Destinations page, select your preferred itinerary, and click "Book Package". Alternatively, fill out the contact form above or call our helpline directly.
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-question">
                    Are flight tickets included in the packages?
                    <i class="fa-solid fa-chevron-down"></i>
                </button>
                <div class="faq-answer">
                    Flight inclusions vary depending on the package type. Most of our international luxury packages include flights, while budget itineraries offer flight add-ons upon request.
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-question">
                    What is your cancellation and refund policy?
                    <i class="fa-solid fa-chevron-down"></i>
                </button>
                <div class="faq-answer">
                    Cancellations made 15 days or more prior to departure receive an 85% refund. Cancellations within 7–14 days receive a 50% refund. Please check specific package terms for full details.
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-question">
                    Do you offer customized travel itineraries?
                    <i class="fa-solid fa-chevron-down"></i>
                </button>
                <div class="faq-answer">
                    Yes! We specialize in tailor-made packages for honeymoons, family vacations, and corporate trips. Reach out via the form above with your preferences to get started.
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer Start -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-6 mb-4">
                <h3>SkyJourney Travels</h3>
                <p>Explore the world with confidence. We provide affordable travel packages, exciting destinations, and unforgettable experiences for every traveler.</p>
            </div>

            <div class="col-lg-2 col-md-6 mb-4">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="destinations.php">Destinations</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <h4>Contact Us</h4>
                <p><i class="fa-solid fa-location-dot"></i> Ahmedabad, Gujarat, India</p>
                <p><i class="fa-solid fa-phone"></i> +91 98765 43210</p>
                <p><i class="fa-solid fa-envelope"></i> info@skyjourney.com</p>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <h4>Follow Us</h4>
                <div class="social-icons">
                    <a href="https://www.facebook.com" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://www.instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="https://www.youtube.com" target="_blank"><i class="fab fa-youtube"></i></a>
                    <a href="https://www.twitter.com" target="_blank"><i class="fab fa-twitter"></i></a>
                </div>
            </div>
        </div>
        <hr>
        <div class="text-center copyright">
            © 2026 SkyJourney Travels | All Rights Reserved.
        </div>
    </div>
</footer>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        // FAQ Accordion Toggle
        const faqQuestions = document.querySelectorAll(".faq-question");

        faqQuestions.forEach(question => {
            question.addEventListener("click", () => {
                const faqItem = question.parentElement;
                
                // Close other open FAQ items
                document.querySelectorAll(".faq-item").forEach(item => {
                    if (item !== faqItem) {
                        item.classList.remove("active");
                    }
                });

                // Toggle current FAQ item
                faqItem.classList.toggle("active");
            });
        });
    });
</script>


</body>
</html>
