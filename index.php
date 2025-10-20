<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/image_card.css">
    <link rel="stylesheet" href="vendor/bootstrap-5.3.3-dist/css/bootstrap.css">
    <link rel="stylesheet" href="vendor/bootstrap-5.3.3-dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <script src="vendor/bootstrap-4.6.2-dist/jquery.slim.min.js" type="text/javascript"></script>
    <script src="vendor/bootstrap-5.3.3-dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="vendor/font-awesome/css/font-awesome.min.css">

    <!-- Bootstrap CSS -->
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"> -->

    <!-- jQuery (required for Bootstrap 4, not needed for Bootstrap 5) -->
    <!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->

    <!-- Bootstrap JS -->
    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> -->


    <style>
        /* Page Background color */
        body {
            background-color: rgb(237, 236, 236) !important;
        }

        /*Carousel image text*/
        .text-overlay {
            position: absolute;
            bottom: 20%;
            /* Adjust for the vertical placement of the text */
            left: 5%;
            /* Adjust for the horizontal placement of the text */
            color: white;
            /* Change this color if needed */
            font-size: 30px;
            /* Adjust for text size */
            font-family: sans-serif;
            /* Choose the font that fits your theme */
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);
            /* Add shadow for better visibility */
        }

        .text-overlay p {
            margin: 0;
            line-height: 0.8;
            white-space: pre-line;
            /* Ensures line breaks if any */
        }

        /*why you should place a booking section*/
        .booking-section {
            background-color: #dff8ff;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            max-width: 2080px;
            margin: 50px auto;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .booking-section h2 {
            font-size: 35px;
            margin-bottom: 15px;
            color: #333;
            font-family: Lucida Calligraphy;
        }

        .reasons {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }

        .reason {
            font-size: 1.5em;
            color: #333;
            display: flex;
            align-items: center;
            gap: 10px;
            font-family: Edwardian Script ITC;
        }

        .reason .icon {
            font-size: 1.2em;
            color: #007BFF;
        }

        /* Owner section Style */
        .owner-section {
            background-color: #ebe8e8;
            /* Light background */
        }

        .owner-photo {
            width: 300px;
            /* Adjust the size */
            height: 380px;
            object-fit: cover;
            border: 0px solid #000;
            /* Adds a border */
            border-radius: 100%;
            /* Keeps it circular */
            margin-bottom: 01px;
            /* Adds space below the image */
        }

        .owner-name {
            font-size: 28px;
            font-weight: bold;
            margin-top: 15px;
        }

        .owner-title {
            font-size: 20px;
            color: #777;
            margin-bottom: 15px;
        }

        .owner-description {
            font-size: 18px;
            line-height: 1.8;
            /* Slightly reduced line-height for a more compact look */
            color: #333;
            /* Darker text for better readability */
        }
    </style>

</head>

<body>
    <!--Adding register & Login-->
    <!-- <div class="container-fluid">
        <div class="row">
            <div class="col-xs-12 bb">
                <div class="logo-search">
                    <img src="image/logo.png" alt="" width="15%" height="45%" />
                    <a href="#divOne" type="button" class="auth-link">Register</a>
                    <a href="#loginForm" class="auth-link">Login</a>
                </div>
            </div>
        </div> -->
    <!-- Navbar -->
    <div id="navbar"></div>

    <!-- Main Content -->
    <!--Adding carousel Image-->

    <div class="container-fluid">

        <div id="carouselExample" class="carousel slide">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="image/img1.jpg" class="d-block w-100" alt="...">
                    <!-- <div class="text-overlay">
                        <p>
                            Capturing Moments.<br />
                            Telling Stories – Explore<br />
                            the World Through My Lens
                        </p>
                    </div> -->
                </div>
                <div class="carousel-item">
                    <img src="image/img21.jpg" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item">
                    <img src="image/img31.jpg" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item">
                    <img src="image/img41.jpg" class="d-block w-100" alt="...">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>

    <!-- Owner Section -->
    <section class="owner-section text-center py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <img
                        src="image/ownerimg.jpg"
                        alt="Owner Photo"
                        class="owner-photo img-fluid rounded-circle" />
                </div>
                <div class="col-md-6">
                    <h2 class="owner-name">Sangeeth Samarawickrama</h2>
                    <p class="owner-title">
                        Professional Photographer & Cinematographer
                    </p>
                    <p class="owner-description">
                        "Meet Sangeeth Samarawickrama, a passionate and dedicated
                        professional photographer and cinematographer with years of
                        experience in capturing life’s most cherished moments.
                        Specializing in commercial, wedding, and event photography,
                        Sangeeth blends creativity with technical expertise to produce
                        visually stunning and emotionally engaging images. His keen eye
                        for detail and commitment to excellence make him a trusted name in
                        the industry. Whether behind the camera or in post-production, he
                        ensures that every shot tells a story, creating timeless memories
                        for his clients."
                    </p>
                </div>
            </div>
        </div>
    </section>



    <!-- Adding image Card -->
    <div id="myCarousel" class="carousel slide" data-bs-ride="carousel">
        <!-- Indicators -->
        <!-- <ol class="carousel-indicators">
            <li data-bs-target="#myCarousel" data-bs-slide-to="0" class="active"></li>
            <li data-bs-target="#myCarousel" data-bs-slide-to="1"></li>
            <li data-bs-target="#myCarousel" data-bs-slide-to="2"></li>
            <li data-bs-target="#myCarousel" data-bs-slide-to="3"></li>
        </ol> -->

        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="row">
                    <div class="col-md-4">
                        <div class="thumb-wrapper">
                            <div class="img-box">
                                <img src="image/cd2.jpg" class="img-fluid" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="thumb-wrapper">
                            <div class="img-box">
                                <img src="image/cd1.jpg" class="img-fluid" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="thumb-wrapper">
                            <div class="img-box">
                                <img src="image/I3.jpg" class="img-fluid" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="carousel-item">
                <div class="row">
                    <div class="col-md-4">
                        <div class="thumb-wrapper">
                            <div class="img-box">
                                <img src="image/I2.jpg" class="img-fluid" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="thumb-wrapper">
                            <div class="img-box">
                                <img src="image/card2.jpg" class="img-fluid" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="thumb-wrapper">
                            <div class="img-box">
                                <img src="image/card3.jpg" class="img-fluid" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="carousel-item">
                <div class="row">
                    <div class="col-md-4">
                        <div class="thumb-wrapper">
                            <div class="img-box">
                                <img src="image/p4.jpg" class="img-fluid" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="thumb-wrapper">
                            <div class="img-box">
                                <img src="image/p5.jpg" class="img-fluid" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="thumb-wrapper">
                            <div class="img-box">
                                <img src="image/p6.jpg" class="img-fluid" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="carousel-item">
                <div class="row">
                    <div class="col-md-4">
                        <div class="thumb-wrapper">
                            <div class="img-box">
                                <img src="image/p1.jpg" class="img-fluid" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="thumb-wrapper">
                            <div class="img-box">
                                <img src="image/p2.jpg" class="img-fluid" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="thumb-wrapper">
                            <div class="img-box">
                                <img src="image/p3.jpg" class="img-fluid" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Carousel Controls -->
        <a class="carousel-control-prev" href="#myCarousel" role="button" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next" href="#myCarousel" role="button" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="sr-only">Next</span>
        </a>
    </div>

    <!-- Bootstrap JS -->
    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> -->

    <!-- Footer -->
    <div id="footer"></div>

    <script src="vendor/bootstrap-5.3.3-dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Include Navbar and Footer
        fetch("include/navbar.php")
            .then(response => response.text())
            .then(data => document.getElementById("navbar").innerHTML = data);

        fetch("include/footer.php")
            .then(response => response.text())
            .then(data => document.getElementById("footer").innerHTML = data);
    </script>
</body>

</html>