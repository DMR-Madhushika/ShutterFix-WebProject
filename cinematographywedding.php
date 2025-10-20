<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Project/PHP/PHPProject.php to edit this template
-->
<html>

<head>
    <meta charset="UTF-8">
    <title></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script> -->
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
    <!-- Navbar -->
    <div id="navbar"></div>

    <div class="photography-section">
        <h2>Cinematography - Wedding Packages</h2>
        <p>
            Capture your special day with cinematic excellence! Our wedding cinematography packages are
            designed to preserve every beautiful moment with high-quality visuals and professional coverage.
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
                                <img src="image/n1.jpg" class="card-img-top" alt="pc1" />
                                <div class="card-body">
                                    <h5 class="card-title">
                                        PACKAGE 01 – Basic Coverage
                                    </h5>
                                    <p class="card-text"></p>
                                    <ul>
                                        <li>
                                            <strong>Includes:</strong> Full event coverage with one camera
                                        </li>
                                        <li>
                                            <strong>Visuals:</strong> All key moments captured
                                        </li>
                                        <li>
                                            <strong>Ideal For: </strong> Small weddings or intimate ceremonies

                                        </li>
                                    </ul>

                                    <p class="price">Rs. 70,000/-</p>
                                </div>
                                <div class="card-footer">
                                    <a href="https://wa.me/94778283393" class="btn custom-btn">Book Now</a>
                                </div>
                            </div>
                        </div>

                        <!-- Package 2 -->
                        <div class="col">
                            <div class="card custom-card">
                                <img src="image/n6.jpg" class="card-img-top" alt="pc2" />
                                <div class="card-body">
                                    <h5 class="card-title">
                                        PACKAGE 02 – Standard Coverage
                                    </h5>
                                    <p class="card-text"></p>
                                    <ul>
                                        <li>
                                            <strong>Includes:</strong> One visual session & coverage of one function
                                        </li>
                                        <li>
                                            <strong>Equipment:</strong>  Two cameras for multi-angle shots
                                        </li>
                                        <li>
                                            <strong>Ideal For: </strong> Medium-sized weddings with enhanced coverage
                                        </li>
                                    </ul>

                                    <p class="price">Rs. 110,000/-</p>
                                </div>
                                <div class="card-footer">
                                    <a href="https://wa.me/94778283393" class="btn custom-btn">Book Now</a>
                                </div>
                            </div>
                        </div>

                        <!-- Package 3 -->
                        <div class="col">
                            <div class="card custom-card">
                                <img src="image/n3.jpg" class="card-img-top" alt="pc3" />
                                <div class="card-body">
                                    <h5 class="card-title">
                                        PACKAGE 03 –  Extended Coverage 
                                    </h5>
                                    <p class="card-text"></p>
                                    <ul>
                                        <li>
                                            <strong>Includes:</strong> Two visual sessions & full function coverage
                                        </li>
                                        <li>
                                            <strong>Equipment:</strong>  One camera
                                        </li>
                                        <li>
                                            <strong>Ideal For: </strong>  Couples wanting more cinematic moments with additional visuals
                                        </li>
                                    </ul>

                                    <p class="price">Rs. 130,000/-</p>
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
                                <img src="image/n7.jpg" class="card-img-top" alt="pc4" />
                                <div class="card-body">
                                    <h5 class="card-title">
                                        PACKAGE 04 – Premium Coverage
                                    </h5>
                                    <p class="card-text"></p>
                                    <ul>
                                        <li>
                                            <strong>Includes:</strong>  Two visual sessions & two function coverages
                                        </li>
                                        <li>
                                            <strong>Equipment:</strong> Two cameras for dynamic and immersive shots
                                        </li>
                                        <li>
                                            <strong>Ideal For: </strong> Grand weddings with extensive coverage needs

                                        </li>
                                    </ul>

                                    <p class="price">Rs. 200,000/-</p>
                                </div>
                                <div class="card-footer">
                                    <a href="https://wa.me/94778283393" class="btn custom-btn">Book Now</a>
                                </div>
                            </div>
                        </div>

                        <!-- Package 5 -->
                        <div class="col">
                            <div class="card custom-card">
                                <img src="image/n5.jpg" class="card-img-top" alt="pc5" />
                                <div class="card-body">
                                    <h5 class="card-title">
                                        PACKAGE 05 –  Ultimate Wedding Experience
                                    </h5>
                                    <p class="card-text"></p>
                                    <ul>
                                        <li>
                                            <strong>Includes:</strong> Pre-wedding shoot<br>Coverage of two functions & two visual sessions
                                            <br>Two cameras for maximum coverage <br>Drone footage for breathtaking aerial shots
                                        </li>
                                        <!-- <li>
                                            <strong>Visuals:</strong> All key moments captured
                                        </li> -->
                                        <li>
                                            <strong>Ideal For: </strong>  Couples looking for a complete cinematic wedding film
                                        </li>
                                    </ul>

                                    <p class="price">Rs. 320,000/-</p>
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