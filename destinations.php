<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Destinations - SkyJourney</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Font Awesome -->
    
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- NAVBAR WITH LOGO & SOCIAL ICONS -->
    <header>
        <div class="logo">
            <img src="logo.png" alt="Logo">
        </div>

        <nav id="nav-menu">
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="destinations.php" class="active">Destinations</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </nav>

        <div class="social-icons">
            <a href="#"><img src="instagram.png" alt="Instagram"></a>
            <a href="#"><img src="facebook.png" alt="Facebook"></a>
            <a href="#"><img src="twitter.png" alt="Twitter"></
            <a href="#"><img src="youtube.png" alt="YouTube"></a>
        </div>
    </header>

   <section class="page-header">
    <div class="page-header-content">
        <h1>Explore All Destinations</h1>
        <p>Discover amazing places around the world with our curated travel experiences.</p>
        </div>
   </section>
   <section class="search-section">
    <div class="search-box">
        <input type="text" placeholder="Search destinations..." id="searchInput">
        <select>
            <option value="">All Countries</option>
            <option value="asia">India</option>
            <option value="europe">Dubai</option>
            <option value="america">Bali</option>
            <option value="america">Maldives</option>
            <option value="america">Switzeraland</option>
            <option value="america">Paris</option>
            <option value="america">Singapore</option>
            <option value="america">thailand</option>
            <option value="america">Japan</option>
            <option value="america">Turkey</option>
            <option value="america">Australia</option>
 </select>
 <button class="search-btn"><i class="fa-solid fa-magnifying-glass"></i>search</button>
    </div>
   </section>
          <div id="carouselExampleControls" class="carousel slide carousel-fade" data-bs-ride="carousel">

    <div class="carousel-inner">

        <!-- Slide 1: Taj Mahal -->
        <div class="carousel-item active">
            <img src="tajmahal.jpeg" class="d-block w-100" alt="Taj Mahal">
            <div class="carousel-caption d-block">
                <h3>Taj Mahal, Agra (India)</h3>
                <p>Explore the iconic symbol of love with our exclusive weekend getaway package including guide and luxury stay.</p>
                <a href="booking.php?destination=Taj Mahal" class="btn-carousel">Enquire / Book Now</a>
            </div>
        </div>

        <!-- Slide 2: Bali -->
        <div class="carousel-item">
            <img src="balibeach.jpeg" class="d-block w-100" alt="Bali Beach">
            <div class="carousel-caption d-block">
                <h3>Bali Beach, Indonesia</h3>
                <p>Relax on pristine tropical beaches and experience vibrant Balinese culture with our 5-day package.</p>
                <a href="booking.php?destination=Bali" class="btn-carousel">Enquire / Book Now</a>
            </div>
        </div>

        <!-- Slide 3: Eiffel Tower -->
        <div class="carousel-item">
            <img src="eiffeltower.jpeg" class="d-block w-100" alt="Eiffel Tower">
            <div class="carousel-caption d-block">
                <h3>Eiffel Tower, Paris</h3>
                <p>Experience the romantic charm of Paris with city tours, cruise, and top-rated accommodation.</p>
                <a href="booking.php?destination=Paris" class="btn-carousel">Enquire / Book Now</a>
            </div>
        </div>

        <!-- Slide 4: Swiss Alps -->
        <div class="carousel-item">
            <img src="swissalps.jpeg" class="d-block w-100" alt="Swiss Alps">
            <div class="carousel-caption d-block">
                <h3>Swiss Alps, Switzerland</h3>
                <p>Discover snow-capped peaks, scenic train rides, and luxury mountain resorts in Switzerland.</p>
                <a href="booking.php?destination=Switzerland" class="btn-carousel">Enquire / Book Now</a>
            </div>
        </div>

        <!-- Slide 5: Singapore -->
        <div class="carousel-item">
            <img src="singapore.jpeg" class="d-block w-100" alt="Singapore">
            <div class="carousel-caption d-block">
                <h3>Gardens by the Bay, Singapore</h3>
                <p>Enjoy futuristic cityscapes, Universal Studios, and world-class shopping experiences.</p>
                <a href="booking.php?destination=Singapore" class="btn-carousel">Enquire / Book Now</a>
            </div>
        </div>

        <!-- Slide 6: Thailand 1 -->
        <div class="carousel-item">
            <img src="thailand1.jpeg" class="d-block w-100" alt="Thailand Islands">
            <div class="carousel-caption d-block">
                <h3>Phuket & Krabi, Thailand</h3>
                <p>Island hopping, crystal clear waters, and nightlife adventures in tropical Thailand.</p>
                <a href="booking.php?destination=Thailand" class="btn-carousel">Enquire / Book Now</a>
            </div>
        </div>

        <!-- Slide 7: Thailand 2 -->
        <div class="carousel-item">
            <img src="thailand2.jpeg" class="d-block w-100" alt="Bangkok City">
            <div class="carousel-caption d-block">
                <h3>Bangkok City, Thailand</h3>
                <p>Explore ancient temples, bustling floating markets, and famous street food stalls.</p>
                <a href="booking.php?destination=Bangkok" class="btn-carousel">Enquire / Book Now</a>
            </div>
        </div>

        <!-- Slide 8: Thailand 3 -->
        <div class="carousel-item">
            <img src="thailand3.jpeg" class="d-block w-100" alt="Chiang Mai">
            <div class="carousel-caption d-block">
                <h3>Chiang Mai, Thailand</h3>
                <p>Serene mountain landscapes, elephant sanctuaries, and rich cultural heritage.</p>
                <a href="booking.php?destination=Chiang Mai" class="btn-carousel">Enquire / Book Now</a>
            </div>
        </div>

        <!-- Slide 9: Japan 1 -->
        <div class="carousel-item">
            <img src="japan1.jpeg" class="d-block w-100" alt="Tokyo Japan">
            <div class="carousel-caption d-block">
                <h3>Tokyo & Mount Fuji, Japan</h3>
                <p>Immerse yourself in high-tech city life, cherry blossoms, and majestic Mount Fuji views.</p>
                <a href="booking.php?destination=Japan" class="btn-carousel">Enquire / Book Now</a>
            </div>
        </div>

        <!-- Slide 10: Japan 2 -->
        <div class="carousel-item">
            <img src="japan2.jpeg" class="d-block w-100" alt="Kyoto Japan">
            <div class="carousel-caption d-block">
                <h3>Kyoto Heritage, Japan</h3>
                <p>Walk through traditional bamboo groves, historic shrines, and tea houses.</p>
                <a href="booking.php?destination=Kyoto" class="btn-carousel">Enquire / Book Now</a>
            </div>
        </div>

        <!-- Slide 11: Turkey 1 -->
        <div class="carousel-item">
            <img src="turkey1.jpeg" class="d-block w-100" alt="Cappadocia Turkey">
            <div class="carousel-caption d-block">
                <h3>Cappadocia, Turkey</h3>
                <p>Fly high in hot-air balloons over breathtaking cave valleys and fairy chimneys.</p>
                <a href="booking.php?destination=Turkey" class="btn-carousel">Enquire / Book Now</a>
            </div>
        </div>

        <!-- Slide 12: Turkey 2 -->
        <div class="carousel-item">
            <img src="turkey2.jpeg" class="d-block w-100" alt="Istanbul Turkey">
            <div class="carousel-caption d-block">
                <h3>Istanbul, Turkey</h3>
                <p>Where East meets West—experience historic mosques, Bosphorus cruises, and Grand Bazaar.</p>
                <a href="booking.php?destination=Istanbul" class="btn-carousel">Enquire / Book Now</a>
            </div>
        </div>

        <!-- Slide 13: Australia 1 -->
        <div class="carousel-item">
            <img src="aus1.jpeg" class="d-block w-100" alt="Sydney Australia">
            <div class="carousel-caption d-block">
                <h3>Sydney Opera House, Australia</h3>
                <p>Iconic harbour views, Bondi beach surfing, and vibrant coastal city life.</p>
                <a href="booking.php?destination=Australia" class="btn-carousel">Enquire / Book Now</a>
            </div>
        </div>

        <!-- Slide 14: Australia 2 -->
        <div class="carousel-item">
            <img src="aus2.jpeg" class="d-block w-100" alt="Great Barrier Reef">
            <div class="carousel-caption d-block">
                <h3>Great Barrier Reef, Australia</h3>
                <p>Dive into world-famous coral reefs and pristine tropical islands of Queensland.</p>
                <a href="booking.php?destination=Great Barrier Reef" class="btn-carousel">Enquire / Book Now</a>
            </div>
        </div>

    </div>

    <!-- Carousel Controls (Next/Prev Buttons) -->
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>

</div>
    <!-- Previous -->

    <button class="carousel-control-prev" type="button"
        data-bs-target="#carouselExampleControls"
        data-bs-slide="prev">

        <span class="carousel-control-prev-icon"></span>

    </button>

    <!-- Next -->

    <button class="carousel-control-next" type="button"
        data-bs-target="#carouselExampleControls"
        data-bs-slide="next">

        <span class="carousel-control-next-icon"></span>

    </button>

</div>
<section class="packages">
    <h2>Popular Tour Packages</h2>
    <div class="package-container">

    <!-- India -->
    <div class="package-card">
        <img src="tajmahal.jpeg" alt="India Tour">

        <div class="package-content">
            <h3>Golden Triangle Tour</h3>
            <p><i class="fa-solid fa-location-dot"></i> Delhi • Agra • Jaipur</p>
            <p><i class="fa-solid fa-clock"></i> 5 Days / 4 Nights</p>
            <h4>₹24,999 / Person</h4>
            <a href="booking.php?destination=India" class="btn">Book Now</a>
        </div>
    </div>

    <!-- Dubai -->
    <div class="package-card">
        <img src="burjkhalifa.jpeg" alt="Dubai Tour">

        <div class="package-content">
            <h3>Dubai Luxury Tour</h3>
            <p><i class="fa-solid fa-location-dot"></i> Dubai • Abu Dhabi</p>
            <p><i class="fa-solid fa-clock"></i> 5 Days / 4 Nights</p>
            <h4>₹79,999 / Person</h4>
           <a href="booking.php?destination=Dubai" class="btn">Book Now</a>        
</div>
    </div>

    <!-- Bali -->
    <div class="package-card">
        <img src="balibeach.jpeg" alt="Bali Tour">

        <div class="package-content">
            <h3>Bali Honeymoon Package</h3>
            <p><i class="fa-solid fa-location-dot"></i> Ubud • Kuta • Nusa Dua</p>
            <p><i class="fa-solid fa-clock"></i> 5 Days / 4 Nights</p>
            <h4>₹59,999 / Person</h4>
           <a href="booking.php?destination=Bali" class="btn">Book Now</a>
        </div>
    </div>

    <!-- Japan -->
    <div class="package-card">
        <img src="japan1.jpeg" alt="Japan Tour">

        <div class="package-content">
            <h3>Japan Explorer</h3>
            <p><i class="fa-solid fa-location-dot"></i> Tokyo • Kyoto • Osaka</p>
            <p><i class="fa-solid fa-clock"></i> 7 Days / 6 Nights</p>
            <h4>₹1,49,999 / Person</h4>
            <a href="booking.php?destination=Japan" class="btn">Book Now</a>
        </div>
    </div>

    <!-- Singapore -->
    <div class="package-card">
        <img src="singapore.jpeg" alt="Singapore Tour">

        <div class="package-content">
            <h3>Singapore Getaway</h3>
            <p><i class="fa-solid fa-location-dot"></i> Marina Bay • Sentosa Island</p>
            <p><i class="fa-solid fa-clock"></i> 4 Days / 3 Nights</p>
            <h4>₹69,999 / Person</h4>
            <a href="booking.php?destination=Singapore" class="btn">Book Now</a>
        </div>
    </div>

    <!-- Turkey -->
    <div class="package-card">
        <img src="turkey1.jpeg" alt="Turkey Tour">

        <div class="package-content">
            <h3>Turkey Delight</h3>
            <p><i class="fa-solid fa-location-dot"></i> Istanbul • Cappadocia</p>
            <p><i class="fa-solid fa-clock"></i> 6 Days / 5 Nights</p>
            <h4>₹99,999 / Person</h4>
            <a href="booking.php?destination=Turkey" class="btn">Book Now</a>
        </div>
    </div>

</div>
</section>

    <!-- Footer Start -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-5 col-md-6 mb-4">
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

            <div class="col-lg-3 col-md-6 mb-4 contact">
                <h4>Contact Us</h4>
                <p><i class="fa-solid fa-location-dot"></i> Ahmedabad, Gujarat, India</p>
                <p><i class="fa-solid fa-phone"></i> +91 98765 43210</p>
                <p><i class="fa-solid fa-envelope"></i> info@skyjourney.com</p>
            </div>

            <div class="col-lg-2 col-md-6 mb-4">
                <h4>Follow Us</h4>
                <div class="social-icons">
                    <a href="https://www.facebook.com" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://www.instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="https://www.twitter.com" target="_blank"><i class="fab fa-x-twitter"></i></a>
                    <a href="https://www.youtube.com" target="_blank"><i class="fab fa-youtube"></i></a>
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


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
