<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title></title>
    <link rel="stylesheet" href="vendor/bootstrap-5.3.3-dist/css/bootstrap.css">
    <link rel="stylesheet" href="vendor/bootstrap-5.3.3-dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <script src="vendor/bootstrap-4.6.2-dist/jquery.slim.min.js" type="text/javascript"></script>
    <script src="vendor/bootstrap-5.3.3-dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="vendor/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/navbar.css">



    <style>
        /* Page Background color */
        body {
            background-color: rgb(237, 236, 236) !important;
        }

        /* Adding Style for Image Cards */
        .image-cards {
            display: flex;
            justify-content: center;
            gap: 20px;
            padding: 20px;
            transition: transform 0.3s ease-in-out;

        }

        /* Hover Effect */
        .custom-card:hover {
            transform: scale(1.03);
        }

        .card {
            flex: 1;
            max-width: 600px;
            overflow: hidden;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .card img {
            width: 100%;
            height: auto;
            display: block;
            border-radius: 10px;
        }

        /* Ensure all card images are the same height */
        .custom-card .card-img-top {
            height: 200px;
            object-fit: cover;
            /* Ensures images maintain aspect ratio */
        }

        /* Card Body - Flexible Layout */
        .custom-card .card-body {
            flex-grow: 1;
            /* Makes sure body takes available space */
        }

        /* Card Title */
        .custom-card .card-title {
            color: rgb(14, 14, 14);
            /* Blue Title */
            font-weight: bold;
        }

        /* Price Styling */
        .custom-card .price {
            font-size: 1.2rem;
            font-weight: bold;
            color: rgb(26, 29, 27);
            /* Green Price */
        }

        /* Card Footer - Button Alignment */
        .custom-card .card-footer {
            background: transparent;
            border-top: none;
            text-align: center;
            padding: 10px;
            margin-top: auto;
            /* Pushes footer to bottom */
        }

        /* Custom Button */
        .custom-btn {
            background-color: #007bff !important;
            /* Force Primary Blue */
            color: white !important;
            width: 100%;
            padding: 12px;
            font-size: 1rem;
            font-weight: bold;
            border-radius: 10px;
            text-decoration: none;
            display: inline-block;
            border: none;
            transition: background 0.3s ease-in-out, transform 0.2s;
            text-align: center;
            cursor: pointer;
        }

        /* Button Hover Effect */
        .custom-btn:hover {
            background-color: #0056b3 !important;
            /* Force Darker Blue */
            transform: scale(1.05);
        }

        /* Row Styling - Ensures Equal Height Cards */
        .row-cols-md-3 .col {
            display: flex;
        }

        /* Section Title and Description Styling */
        .photography-section {
            background-color: rgb(237, 236, 236) !important;
            /* Light Gray Background */
            padding: 40px 0;
            /* Top and Bottom Padding */
            text-align: center;
            /* Center Align Text */
            margin-bottom: 40px;
            /* Space before cards */
        }

        .photography-section h2 {
            font-size: 2.5rem;
            color: #333;
            /* Dark Gray Text */
            font-weight: bold;
            margin-bottom: 20px;
        }

        .photography-section p {
            font-size: 1.2rem;
            color: #555;
            /* Lighter Gray Text */
            line-height: 1.5;
            max-width: 800px;
            margin: 0 auto;
            /* Center Align Paragraph */
        }
    </style>
</head>

<body>

    <!-- Navbar (include the navbar.php) -->
    <?php
    // include('../include/navbar.php'); 
    ?>

    <div id="navbar"></div>
    <!-- Package Section -->
    <!-- Cinematography Commercial Packages Section -->
    <div class="photography-section">
        <h2>Cinematography - Commercial Packages</h2>
        <p>
            Create high-quality cinematic videos for your business, brand, or personal projects. From short
            promotional clips to detailed storytelling, we offer professional videography tailored to your needs.
        </p>
    </div>

    <!-- Carousel Wrapper -->
    <div id="carouselPackages" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <!-- First Slide -->
            <div class="carousel-item active">
                <div class="container">
                    <div class="row row-cols-1 row-cols-md-3 g-4">

                        <!-- Package 1 -->
                        <div class="col">
                            <div class="card custom-card">
                                <img src="image/commercial1.jpg" class="card-img-top" alt="pc1" />
                                <div class="card-body">
                                    <h5 class="card-title">
                                        PACKAGE 01 – Short Clip (30 Seconds)
                                    </h5>
                                    <p class="card-text"></p>
                                    <ul>
                                        <li>
                                            <strong>Duration: </strong> 30 seconds
                                        </li>

                                        <li>
                                            <strong>Ideal For:</strong> Social media ads,
                                            quick promotional videos, product highlights
                                        </li>
                                    </ul>

                                    <p class="price">Rs. 40,000/-</p>
                                </div>
                                <div class="card-footer">
                                    <a href="https://wa.me/94778283393" class="btn custom-btn">Book Now</a>
                                </div>
                            </div>
                        </div>

                        <!-- Package 2 -->
                        <div class="col">
                            <div class="card custom-card">
                                <img src="image/commercial2.jpg" class="card-img-top" alt="pc2" />
                                <div class="card-body">
                                    <h5 class="card-title">
                                        PACKAGE 02 – Standard Video (1 Minute)
                                    </h5>
                                    <p class="card-text"></p>
                                    <ul>
                                        <li>
                                            <strong>Duration: </strong> 1 minute
                                        </li>

                                        <li>
                                            <strong>Ideal For:</strong> Business promotions,
                                            brand awareness, creative storytelling
                                        </li>
                                    </ul>

                                    <p class="price">Rs. 50,000/-</p>
                                </div>
                                <div class="card-footer">
                                    <a href="https://wa.me/94778283393" class="btn custom-btn">Book Now</a>
                                </div>
                            </div>
                        </div>

                        <!-- Package 3 -->
                        <div class="col">
                            <div class="card custom-card">
                                <img src="image/commercial3.jpg" class="card-img-top" alt="pc3" />
                                <div class="card-body">
                                    <h5 class="card-title">
                                        PACKAGE 03 – Extended Video (2 Minutes)
                                    </h5>
                                    <p class="card-text"></p>
                                    <ul>
                                        <li>
                                            <strong>Duration: </strong> 2 minutes
                                        </li>

                                        <li>
                                            <strong>Ideal For:</strong> Event recaps,
                                            in-depth advertisements, documentary-style clips
                                        </li>
                                    </ul>

                                    <p class="price">Rs. 60,000/-</p>
                                </div>
                                <div class="card-footer">
                                    <a href="https://wa.me/94778283393" class="btn custom-btn">Book Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Fourth Slide -->
            <div class="carousel-item">
                <div class="container">
                    <div class="row row-cols-1 row-cols-md-3 g-4">
                        <!-- Package 4 -->
                        <div class="col">
                            <div class="card custom-card">
                                <img src="image/commercial4.jpg" class="card-img-top" alt="pc4" />
                                <div class="card-body">
                                    <h5 class="card-title">
                                        PACKAGE 04 – Feature-Length Video (5 Minutes)
                                    </h5>
                                    <p class="card-text"></p>
                                    <ul>
                                        <li>
                                            <strong>Duration: </strong> 5 minutes
                                        </li>

                                        <li>
                                            <strong>Ideal For:</strong> Corporate presentations,
                                            detailed product showcases, interviews
                                        </li>
                                    </ul>

                                    <p class="price">Rs. 70,000/-</p>
                                </div>
                                <div class="card-footer">
                                    <a href="https://wa.me/94778283393" class="btn custom-btn">Book Now</a>
                                </div>
                            </div>
                        </div>

                        <!-- Package 5 -->
                        <div class="col">
                            <div class="card custom-card">
                                <img src="image/commercial5.jpg" class="card-img-top" alt="pc5" />
                                <div class="card-body">
                                    <h5 class="card-title">
                                        PACKAGE 05 – Custom Video (5-10 Minutes)
                                    </h5>
                                    <p class="card-text"></p>
                                    <ul>
                                        <li>
                                            <strong>Duration: </strong> 5 to 10 minutes
                                        </li>

                                        <li>
                                            <strong>Ideal For:</strong> Full-length promotional videos,
                                            storytelling campaigns, in-depth documentaries
                                        </li>
                                    </ul>

                                    <p class="price">Rs. 80,000/-</p>
                                </div>
                                <div class="card-footer">
                                    <a href="https://wa.me/94778283393" class="btn custom-btn">Book Now</a>
                                </div>
                            </div>
                        </div>

                      
                    </div>
                </div>
            </div>
        </div>

        <!-- Carousel Controls -->
        <button
            class="carousel-control-prev"
            type="button"
            data-bs-target="#carouselPackages"
            data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button
            class="carousel-control-next"
            type="button"
            data-bs-target="#carouselPackages"
            data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>



    <!-- Footer -->
    <div id="footer"></div>

    <script src="vendor/bootstrap-5.3.3-dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Include Navbar and Footer
        fetch("include/navbar.php")
            .then(response => response.text())
            .then(data => document.getElementById("navbar").innerHTML = data);

        // .then(response => response.text())
        // .then(data => {
        //     console.log("Navbar Loaded:", data);
        //     document.getElementById("navbar").innerHTML = data;
        // })
        // .catch(error => console.error("Error loading navbar:", error));



        fetch("include/footer.php")
            .then(response => response.text())
            .then(data => document.getElementById("footer").innerHTML = data);
    </script>
</body>

</html>