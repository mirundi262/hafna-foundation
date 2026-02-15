<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Hafna Foundation - Charity Organization</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@600;700&family=Open+Sans&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;"></div>
    </div>
    <!-- Spinner End -->


  <!-- Top Bar -->
<div class="container-fluid text-white py-2 px-4 d-none d-lg-flex justify-content-between align-items-center"
     style="background-color: #4B3621;">
    
    <div class="topbar-left d-flex align-items-center">
        <!-- Admin Button -->
        <a href="admin/login.php" class="btn btn-sm fw-bold me-3"
           style="background-color: #6f4e37; color: #ffffff; border: none; padding: 0.25rem 0.75rem; border-radius: 0.25rem; transition: background 0.3s;">
           Admin Area
        </a>

        <!-- Email -->
        <small>
            <a href="mailto:info@hafnafoundation.org" class="text-white text-decoration-none">
                <i class="fa fa-envelope me-2"></i>info@hafnafoundation.org
            </a>
        </small>

        <!-- Phone -->
        <small class="ms-3">
            <a href="tel: +1 (857) 247-8880" class="text-white text-decoration-none">
                <i class="fa fa-phone-alt me-2"></i> +1 (857) 247-8880
            </a>
        </small>
    </div>

    <div class="topbar-right">
        <a class="text-white ms-3" href="#"><i class="fab fa-facebook-f"></i></a>
        <a class="text-white ms-3" href="#"><i class="fab fa-twitter"></i></a>
        <a class="text-white ms-3" href="#"><i class="fab fa-instagram"></i></a>
        <a class="text-white ms-3" href="#"><i class="fab fa-linkedin-in"></i></a>
    </div>
</div>
<!-- Top Bar End -->





 

  <!-- Navbar Start -->
<div class="container-fluid px-0 wow fadeIn" data-wow-delay="0.1s" style="background-color: green;">
    <div class="nav-bar">
        <nav class="navbar navbar-expand-lg navbar-dark px-4 py-lg-0"
             style="background-color:green;">

            <!-- Logo (LEFT) -->
            <a href="index.php" class="navbar-brand d-flex align-items-center">
                <img 
                    src="img/Hafnalogo.jpg" 
                    alt="Hafna Foundation Logo" 
                    style="max-height:70px;"
                >
            </a>

            <!-- Mobile Menu Button -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Nav Links (RIGHT) -->
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto">
                    <a href="index.php" class="nav-item nav-link">Home</a>
                    <a href="about.php" class="nav-item nav-link">About</a>
                    <a href="donation.php" class="nav-item nav-link">Donation</a>
                    <a href="contact.php" class="nav-item nav-link active">Contact</a>
                </div>
            </div>

        </nav>
    </div>
</div>
<!-- Navbar End -->




    <!-- Page Header Start -->
    <div class="container-fluid page-header py-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container text-center py-4">
            <h1 class="display-3 animated slideInDown">ContactUs</h1>
         <h3> Contact Hafna Foundation, Just People Helping People </h3>
        </div>
    </div>
    <!-- Page Header End -->


 
    


<script>
const videoModal = document.getElementById('videoModal');
const videoFrame = document.getElementById('videoFrame');

document.querySelectorAll('.btn-play').forEach(button => {
    button.addEventListener('click', function () {
        const videoURL = this.getAttribute('data-video') + "?autoplay=1&modestbranding=1&rel=0";
        videoFrame.src = videoURL;
    });
});

videoModal.addEventListener('hidden.bs.modal', () => {
    videoFrame.src = ""; // Stop video when modal closes
});
</script>

<!-- Floating Success Message -->
<div id="successMessage" class="alert alert-success text-center rounded-3" 
     style="display:none; position: fixed; top: 20px; left: 50%; transform: translateX(-50%); z-index: 1050; width: auto; min-width: 250px;">
   Success! message sent successfully!
</div>


 <!-- Contact Start -->
<div class="container-fluid py-5 bg-light">
    <div class="container" style="max-width: 1100px;">

        <!-- Section Title -->
        <div class="text-center mb-5">
            <p class="section-title bg-white text-danger d-inline-block px-3">Contact</p>
            <h1 class="display-6 mt-3 text-success">Contact For Any Query</h1>
        </div>

        <div class="row g-4">

            <!-- Left Side: Contact Info -->
            <div class="col-lg-5 wow fadeIn" data-wow-delay="0.1s">

                <!-- Phone -->
                <div class="text-center mb-3 p-3 shadow-sm rounded-4 bg-white">
                    <i class="fa fa-phone-alt text-danger fs-2 mb-2"></i>
                    <h5 class="text-success mb-1">Phone</h5>
                    <a href="tel:+256776942762" class="text-dark fs-6 d-block">±256 702 942 763 </a>
                </div>

                <!-- Email -->
                <div class="text-center mb-3 p-3 shadow-sm rounded-4 bg-white">
                    <i class="fa fa-envelope-open text-danger fs-2 mb-2"></i>
                    <h5 class="text-success mb-1">Email</h5>
                    <a href="mailto:info@hafnafamilyfarm.com" class="text-dark fs-6 d-block">
                        info@hafnafamilyfarm.com
                    </a>
                </div>

                <!-- Location -->
                <div class="text-center mb-3 p-3 shadow-sm rounded-4 bg-white">
                    <i class="fa fa-map-marker-alt text-danger fs-2 mb-2"></i>
                    <h5 class="text-success mb-1">Address</h5>
                    <p class="text-dark fs-6 mb-0">Hafna Family Farm<br>Kampala, Uganda</p>
                </div>

                <!-- Working Hours -->
                <div class="text-center mb-3 p-3 shadow-sm rounded-4 bg-white">
                    <i class="fa fa-clock text-danger fs-2 mb-2"></i>
                    <h5 class="text-success mb-1">Working Hours</h5>
                    <p class="text-dark fs-6 mb-0">Mon – Sat: 8:00 AM – 6:00 PM</p>
                </div>

            </div>

            <!-- Right Side: Contact Form -->
           <div class="col-lg-7 wow fadeIn" data-wow-delay="0.3s">
    <h4 class="lh-base mb-4 text-center text-success">
        Send us a message and we’ll reply as soon as possible.
    </h4>


<form id="contactForm" class="p-3 shadow-sm rounded-4 bg-white">
        <div class="row g-3">

            <!-- Name -->
            <div class="col-md-6">
                <div class="form-floating">
                    <input type="text" class="form-control rounded-3" id="name" name="name" placeholder="Your Name" required>
                    <label for="name">Your Name</label>
                </div>
            </div>

            <!-- Email -->
            <div class="col-md-6">
                <div class="form-floating">
                    <input type="email" class="form-control rounded-3" id="email" name="email" placeholder="Your Email" required>
                    <label for="email">Your Email</label>
                </div>
            </div>

            <!-- Subject -->
            <div class="col-12">
                <div class="form-floating">
                    <input type="text" class="form-control rounded-3" id="subject" name="subject" placeholder="Subject" required>
                    <label for="subject">Subject</label>
                </div>
            </div>

            <!-- Message -->
            <div class="col-12">
                <div class="form-floating">
                    <textarea class="form-control rounded-3" id="message" name="message" style="height: 150px" placeholder="Message" required></textarea>
                    <label for="message">Message</label>
                </div>
            </div>

            <!-- Submit -->
            <div class="col-12 text-center">
                <button class="btn btn-danger py-3 px-5 rounded-pill" type="submit">
                    Send Message
                </button>
            </div>

        </div>
    </form>
</div>


        </div>
    </div>
</div>
<!-- Contact End -->




   <!-- Floating Success Message -->
<div id="newsletterSuccess" class="alert alert-success position-fixed top-0 end-0 m-3 d-none" style="z-index: 9999;">
    Thank you for subscribing to our newsletter!
</div>

<!-- Newsletter Start -->
<div class="container-fluid bg-danger py-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7 text-center wow fadeIn" data-wow-delay="0.5s">
                <h1 class="display-6 mb-4 text-white">Subscribe the Newsletter</h1>
                <div class="position-relative w-100 mb-2">
                    <input id="newsletterEmail" class="form-control border-0 w-100 ps-4 pe-5" type="email"
                        placeholder="Enter Your Email" style="height: 60px;" required>
                    <button id="subscribeBtn" type="button" class="btn btn-lg-square shadow-none position-absolute top-0 end-0 mt-2 me-2">
                        <i class="fa fa-paper-plane text-primary fs-4"></i>
                    </button>
                </div>
                <p class="mb-0 text-white">Don't worry, we won't spam you with emails.</p>
            </div>
        </div>
    </div>
</div>
<!-- Newsletter End -->


<script>
document.getElementById('subscribeBtn').addEventListener('click', function() {
    const emailInput = document.getElementById('newsletterEmail');
    const email = emailInput.value.trim();

    // Basic email validation
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        alert('Please enter a valid email address.');
        return;
    }

    // Prepare data
    const formData = new FormData();
    formData.append('email', email);

    // Send to backend
    fetch('newsletter_process.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        const message = document.getElementById('newsletterSuccess');

        if (data === 'Success') {
            // Show floating message
            message.classList.remove('d-none');

            // Clear input
            emailInput.value = '';

            // Hide after 5 seconds
            setTimeout(() => {
                message.classList.add('d-none');
            }, 5000);
        } else {
            // Show error as alert (can be styled as floating message too)
            alert(data);
        }
    })
    .catch(error => {
        alert('There was an error subscribing. Please try again.');
        console.error(error);
    });
});
</script>




  <!-- Footer Start -->
    <div class="container-fluid footer py-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container">
            <div class="row g-5 py-5">
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-4">Our Office</h4>
                    <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>Kampala,Uganda</p>
                     <p class="mb-2"><i class="fa fa-phone-alt me-3"></i><a href="tel:+256702942763" class="text-light">+256702942763</a></p>
                     <p class="mb-2"><i class="fa fa-envelope me-3"></i><a href="mailto:info@hafnafamilyfarm.com" class="text-light">info@hafnafamilyfarm.com</a></p>
                    <div class="d-flex pt-3">
                        <a class="btn btn-square btn-danger me-2" href=""><i class="fab fa-x-twitter"></i></a>
                        <a class="btn btn-square btn-danger me-2" href=""><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-square btn-danger me-2" href=""><i class="fab fa-youtube"></i></a>
                        <a class="btn btn-square btn-danger me-2" href=""><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-4">Quick Links</h4>
                    <a class="btn btn-link" href="about.php">About Us</a>
                    <a class="btn btn-link" href="contact.php">Contact Us</a>
                    <a class="btn btn-link" href="donation.php">Donation</a>
                    <a class="btn btn-link" href="home.php">Home</a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-4">Business Hours</h4>
                    <p class="mb-1">Monday - Friday</p>
                    <h6 class="text-light">08:00 am - 05:00 pm</h6>
                    <p class="mb-1">Saturday</p>
                    <h6 class="text-light">08:00 am - 12:00 pm</h6>
                    <p class="mb-1">Sunday</p>
                    <h6 class="text-light">Closed</h6>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-4">Gallery</h4>
                    <div class="row g-2">
                        <div class="col-4">
                            <img class="img-fluid w-100" src="img/gallery-1.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid w-100" src="img/gallery-2.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid w-100" src="img/gallery-3.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid w-100" src="img/gallery-4.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid w-100" src="img/gallery-5.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid w-100" src="img/gallery-6.jpg" alt="">
                        </div>
                    </div>
                </div>
            </div>
            <div class="copyright pt-5">
                <div class="row">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        &copy; <a class="fw-semi-bold text-danger" href="#">Hafna Foundation</a>, All Right Reserved.
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <!--/*** The author’s attribution link must remain intact in the template. ***/-->
                        <!--/*** If you wish to remove this credit link, please purchase the Pro Version . ***/-->
                        Powered By <a class="fw-semi-bold text-danger" href="https://eurosatgroup.com">Eurosat Group</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-danger btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>

    <!-- Template Javascript -->
   <!-- Template Javascript -->
<script src="js/main.js"></script>

<!-- Custom Script -->
<script>
$(document).ready(function() {
    $('#contactForm').on('submit', function(e) {
        e.preventDefault(); // prevent normal form submission

        var formData = $(this).serialize();

        $.ajax({
            url: 'contact_process.php',
            type: 'POST',
            data: formData,
            success: function(response) {
                $('#successMessage').fadeIn();
                setTimeout(function() {
                    $('#successMessage').fadeOut();
                }, 3000);
                $('#contactForm')[0].reset();
            },
            error: function() {
                alert('Something went wrong. Please try again.');
            }
        });
    });
});
</script>

</body>

</html>