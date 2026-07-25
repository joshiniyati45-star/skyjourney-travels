<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel Website</title>
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <div class="logo">
        <img src="logo.png" alt="Logo">
    </div>

    <!-- Hamburger Toggle Button -->
    <button class="hamburger" id="hamburger" aria-label="Toggle navigation">
        <i class="fa-solid fa-bars"></i>
    </button>

    <nav id="nav-menu">
        <ul>
            <li><a href="Index.php">Home</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="destinations.php">Destinations</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>
    </nav>

    <div class="social-icons">
        <a href="https://www.instagram.com" target="_blank"><img src="instagram.png" alt="Instagram"></a>
        <a href="https://www.facebook.com" target="_blank"><img src="facebook.png" alt="Facebook"></a>
        <a href="https://www.twitter.com" target="_blank"><img src="twitter.png" alt="Twitter"></a>
        <a href="https://www.youtube.com" target="_blank"><img src="youtube.png" alt="YouTube"></a>
    </div>
</header>


<!-- Page Header / Inner Banner -->
<section class="page-header">
    <div class="page-header-content">
        <h1>About SkyJourney</h1>
        <p>Connecting people with unforgettable places around the globe.</p>
    </div>
</section>

<!-- Our Story Section -->
<section class="about-story">
    <div class="container grid-2-col">
        <div class="story-image">
            <img src="photo.jpeg" alt="Traveler looking at mountains">
            <div class="experience-badge">
                <h3>10+</h3>
                <p>Years Experience</p>
            </div>
        </div>
        <div class="story-text">
            <h6>WHO WE ARE</h6>
            <h2>We Help You Explore The World With Confidence</h2>
            <p>Founded in 2016, <strong>SkyJourney Travels</strong> started with a simple vision: to make world travel accessible, seamless, and memorable for everyone. Whether you're seeking tropical beaches, historical landmarks, or high-mountain treks, we curate journeys tailored to your dreams.</p>
            <p>Our team of local experts and global travel enthusiasts work around the clock to bring you top-rated packages, transparent pricing, and 24/7 personal support.</p>
            
            <div class="story-features">
                <div class="feature-item">
                    <i class="fa-solid fa-compass"></i>
                    <span>Tailored Itineraries</span>
                </div>
                <div class="feature-item">
                    <i class="fa-solid fa-handshake"></i>
                    <span>Trusted Partners</span>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- Achievement Stats Counter -->
<!-- Achievement Stats Counter -->
<section class="stats-section">
    <div class="container stats-grid">
        <div class="stat-card">
            <img src="users.png" alt="Happy Travelers" class="stat-icon">
            <h3 class="counter" data-target="25000">25,000</h3>
            <p>Happy Travelers</p>
        </div>
        <div class="stat-card">
            <img src="globe.png" alt="global" class="stat-icon">
            <h3 class="counter" data-target="150">150</h3>
            <p>Destinations</p>
        </div>
        <div class="stat-card">
            <img src="award.png" alt="Travel Awards" class="stat-icon">
            <h3 class="counter" data-target="18">18</h3>
            <p>Travel Awards</p>
        </div>
        <div class="stat-card">
            <img src="smile.png" alt="satisfaction" class="stat-icon">
            <h3 class="counter" data-target="99">90%</h3>
            <p>Satisfaction %</p>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="team-section">
    <div class="section-title text-center">
        <h6>MEET OUR TEAM</h6>
        <h2>The Experts Behind Your Journey</h2>
    </div>

    <div class="team-grid">
        <div class="team-card">
            <div class="team-img">
                <img src="bussinessmen.jpg" alt="Rahul Sharma">
            </div>
            <div class="team-info">
                <h3>Rahul Sharma</h3>
                <span>Founder & CEO</span>
            </div>
        </div>

        <div class="team-card">
            <div class="team-img">
                <img src="bussinesswomen.jpg" alt="Priya Patel">
            </div>
            <div class="team-info">
                <h3>Priya Patel</h3>
                <span>Lead Tour Director</span>
            </div>
        </div>

        <div class="team-card">
            <div class="team-img">
                <img src="DestinationSpecialist.jpg" alt="sima Verma">
            </div>
            <div class="team-info">
                <h3>sima Verma</h3>
                <span>Destination Specialist</span>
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
<!-- Footer End -->



</body>
</html>
