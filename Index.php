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

<section class="hero">
    <div class="hero-content">
        <h1>Explore the World</h1>
        <p>
            Discover breathtaking destinations, unforgettable adventures,
            and create memories that last a lifetime. Start your journey with us today.
        </p>
        <a href="#" class="btn">Explore Now</a>
    </div>
</section>

<section id="destinations">
    <h2>Popular Destinations</h2>
    <p>Explore our most loved travel destinations.</p>

    <div class="destination-container">
        <div class="card">
            <img src="tajmahal.jpeg" alt="India">
            <h3>India</h3>
            <p>Explore the vibrant culture, majestic forts, peaceful mountains, beautiful beaches, and iconic landmarks of India. Experience unforgettable adventures with our carefully planned travel packages</p>
            
        </div>

        <div class="card">
            <img src="burjkhalifa.jpeg" alt="Dubai">
            <h3>Dubai</h3>
            <p>Experience the luxury of Dubai with its iconic skyscrapers, exciting desert safaris, world-class shopping, and breathtaking attractions. Create unforgettable memories in one of the world's most vibrant cities</p>
           
        </div>

        <div class="card">
            <img src="balibeach.jpeg" alt="Bali">
            <h3>Bali</h3>
            <p>Escape to the tropical paradise of Bali, where pristine beaches, ancient temples, lush green rice terraces, and peaceful resorts offer the perfect vacation experience</p>
            
        </div>

        <div class="card">
            <img src="watervilla.jpeg" alt="Maldives">
            <h3>Maldives</h3>
            <p>Escape to the tropical paradise of the Maldives, where crystal-clear waters, overwater bungalows, and vibrant marine life create an unforgettable tropical experience</p>
            
        </div>

        <div class="card">
            <img src="swissalps.jpeg" alt="Switzerland">
            <h3>Switzerland</h3>
            <p>Explore the breathtaking Swiss Alps, peaceful lakes, charming villages, and scenic train journeys in one of the world's most beautiful destinations</p>
            
        </div>

        <div class="card">
            <img src="eiffeltower.jpeg" alt="Paris">
            <h3>Paris</h3>
            <p>Experience the romance of Paris with the iconic Eiffel Tower, world-famous museums, charming cafés, and beautiful streets full of history and culture</p>
           
        </div>
    </div>
</section>

<!-- WHY CHOOSE US START -->
<section class="why-choose py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h6 class="text-primary fw-bold">WHY CHOOSE US</h6>
            <h2 class="fw-bold display-5">Why Travel With SkyJourney?</h2>
            <p class="text-muted">
                We provide the best travel experience with affordable packages,
                expert guidance, and 24×7 customer support.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="why-card text-center">
                    <div class="icon"><i class="fa-solid fa-suitcase-rolling"></i></div>
                    <h4>Best Packages</h4>
                    <p>Carefully designed domestic and international travel packages at affordable prices.</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="why-card text-center">
                    <div class="icon"><i class="fa-solid fa-tags"></i></div>
                    <h4>Affordable Price</h4>
                    <p>Enjoy transparent pricing with no hidden charges and exclusive travel deals.</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="why-card text-center">
                    <div class="icon"><i class="fa-solid fa-headset"></i></div>
                    <h4>24×7 Support</h4>
                    <p>Our travel experts are available anytime to assist you before and during your journey.</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="why-card text-center">
                    <div class="icon"><i class="fa-solid fa-shield-heart"></i></div>
                    <h4>Safe Travel</h4>
                    <p>Travel with confidence through trusted partners, secure bookings, and reliable services.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- WHY CHOOSE US END -->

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
                    <li><a href="index.html">Home</a></li>
                    <li><a href="about.html">About</a></li>
                    <li><a href="destinations.html">Destinations</a></li>
                    <li><a href="contact.html">Contact</a></li>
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

<!-- JavaScript File -->

</body>
</html>
