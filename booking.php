<?php
include "db_connect.php";

if(isset($_POST['book_now']))
{
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $destination = $_POST['destination'];
    $travel_date = $_POST['travel_date'];
    $guests = $_POST['guests'];
    $package_type = $_POST['package_type'];
    $message = $_POST['message'];

    $sql = "INSERT INTO bookings
    (first_name,last_name,email,phone,destination,travel_date,guests,package_type,message)
    VALUES
    ('$first_name','$last_name','$email','$phone','$destination','$travel_date','$guests','$package_type','$message')";

    if(mysqli_query($conn,$sql))
    {
        echo "<script>alert('Booking Successful');</script>";
    }
    else
    {
        echo mysqli_error($conn);
    }
}
?>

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
            <a href="#"><img src="twitter.png" alt="Twitter"></a>
            <a href="#"><img src="youtube.png" alt="YouTube"></a>
        </div>
    </header>

   <main class="booking-page">
    <!-- Banner Section -->
    <section class="booking-hero">
        <div class="container">
            <h1>Book Your Journey</h1>
            <p>Fill in the details below to complete your booking with SkyJourney Travels.</p>
        </div>
    </section>

    <!-- Main Content Section -->
    <section class="booking-container">
        <div class="booking-grid">
            
            <!-- Left Side: Form Section -->
            <div class="booking-form-card">
                <h2>Traveler Information</h2>
                <form action="booking.php" method="POST">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="firstName">First Name</label>
                            <input type="text" id="firstName"  name="first_name" placeholder="Enter first name" required>
                        </div>
                        <div class="form-group">
                            <label for="lastName">Last Name</label>
                            <input type="text" id="lastName" name="last_name" placeholder="Enter last name" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" placeholder="name@example.com" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" placeholder="+91 98765 43210" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="destination">Select Destination</label>
                            <select id="destination" name="destination" required>
                                <option value="" disabled selected>Choose destination...</option>
                                <option value="goa">Goa, India</option>
                                <option value="manali">Manali, Himachal Pradesh</option>
                                <option value="kerala">Kerala Backwaters</option>
                                <option value="dubai">Dubai, UAE</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="travelDate">Travel Date</label>
                            <input type="date" id="travelDate" name="travel_date" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="guests">Number of Guests</label>
                            <input type="number" id="guests" name="guests" min="1" max="20" value="1" required>
                        </div>
                        <div class="form-group">
                            <label for="packageType">Package Type</label>
                            <select id="packageType" name="package_type">
                                <option value="standard">Standard Package</option>
                                <option value="deluxe">Deluxe Package</option>
                                <option value="luxury">Luxury Package</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group full-width">
                        <label for="requests">Special Requests (Optional)</label>
                        <textarea id="requests" name="message" rows="3" placeholder="Dietary needs, room preferences, etc."></textarea>
                    </div>

                    <button type="submit" name="book_now"class="btn-submit">Confirm & Proceed to Payment</button>
                </form>
            </div>

            <!-- Right Side: Summary Sidebar -->
            <div class="booking-summary-card">
                <h3>Booking Summary</h3>
                <div class="summary-details">
                    <div class="summary-item">
                        <span>Selected Package:</span>
                        <strong>Custom Trip</strong>
                    </div>
                    <div class="summary-item">
                        <span>Base Price:</span>
                        <span>₹25,000</span>
                    </div>
                    <div class="summary-item">
                        <span>Taxes & Fees (18% GST):</span>
                        <span>₹4,500</span>
                    </div>
                    <hr>
                    <div class="summary-item total">
                        <span>Total Amount:</span>
                        <span>₹29,500</span>
                    </div>
                </div>

                <div class="support-box">
                    <i class="fas fa-headset"></i>
                    <div>
                        <h4>Need Assistance?</h4>
                        <p>Call us at +91 98765 43210</p>
                    </div>
                </div>
            </div>

        </div>
    </section>
</main>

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
