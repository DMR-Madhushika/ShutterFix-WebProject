<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Project/PHP/PHPProject.php to edit this template
-->
<html>

<head>
    <meta charset="UTF-8">
    <title></title>
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script> -->
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /*style for Photography event page package details*/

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
    <!-- Navbar -->
    <div id="navbar"></div>

    <div class="photography-section">
        <h2>Photography - Event Packages</h2>
        <p>
            Capture the best moments of your special occasions with our event photography services. Whether it's a
            birthday, wedding, corporate event, or any celebration, we ensure high-quality memories that last a
            lifetime.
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
                                <img src="image/x1.jpg" class="card-img-top" alt="pc1" />
                                <div class="card-body">
                                    <h5 class="card-title">
                                        PACKAGE 01 – Short Session (2 Hours)
                                    </h5>
                                    <p class="card-text"></p>
                                    <ul>
                                        <li>
                                            <strong>Duration: </strong> 2 hours
                                        </li>

                                        <li>
                                            <strong>Ideal For:</strong> Small gatherings, intimate celebrations,
                                            or quick professional shoots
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
                                <img src="image/x2.jpg" class="card-img-top" alt="pc2" />
                                <div class="card-body">
                                    <h5 class="card-title">
                                        PACKAGE 02 – Half-Day Coverage (4 Hours)
                                    </h5>
                                    <p class="card-text"></p>
                                    <ul>
                                        <li>
                                            <strong>Duration: </strong> 4 hours
                                        </li>

                                        <li>
                                            <strong>Ideal For:</strong> Medium-sized events, engagements,
                                            baby showers, or corporate meetings
                                        </li>
                                    </ul>

                                    <p class="price">Rs. 60,000/-</p>
                                </div>
                                <div class="card-footer">
                                    <a href="https://wa.me/94778283393" class="btn custom-btn">Book Now</a>
                                </div>
                            </div>
                        </div>

                        <!-- Package 3 -->
                        <div class="col">
                            <div class="card custom-card">
                                <img src="image/x3.jpg" class="card-img-top" alt="pc3" />
                                <div class="card-body">
                                    <h5 class="card-title">
                                        PACKAGE 03 – Extended Coverage (6 Hours)
                                    </h5>
                                    <p class="card-text"></p>
                                    <ul>
                                        <li>
                                            <strong>Duration: </strong> 6 hours
                                        </li>

                                        <li>
                                            <strong>Ideal For:</strong> Weddings, receptions,
                                            concerts, or festivals
                                        </li>
                                    </ul>

                                    <p class="price">Rs. 70,000/-</p>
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
                                <img src="image/x4.jpg" class="card-img-top" alt="pc4" />
                                <div class="card-body">
                                    <h5 class="card-title">
                                        PACKAGE 04 – Full-Day Coverage (8 Hours)
                                    </h5>
                                    <p class="card-text"></p>
                                    <ul>
                                        <li>
                                            <strong>Duration: </strong> 8 hours
                                        </li>

                                        <li>
                                            <strong>Ideal For:</strong> Large weddings, multi-location shoots,
                                            or corporate conferences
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

    <!-- Bootstrap JS (ensure it's Bootstrap 5 version) -->
    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> -->
    <!-- Footer -->
    <div id="footer"></div>

    <script src="vendor/bootstrap-5.3.3-dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Include Navbar and Footer
        fetch("include/navbar.php")
            .then(response => response.text())
            .then(data => {
                console.log("Navbar Loaded:", data);
                document.getElementById("navbar").innerHTML = data;
            })
            .catch(error => console.error("Error loading navbar:", error));

        // .then(response => response.text())
        //     .then(data => document.getElementById("navbar").innerHTML = data);

        fetch("include/footer.php")
            .then(response => response.text())
            .then(data => document.getElementById("footer").innerHTML = data);
    </script>
</body>

</html>