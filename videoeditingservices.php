<!DOCTYPE html>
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
        <h2>Video Editing Services</h2>
        <p>
            Give your videos a professional touch with our high-quality editing services. Whether you need basic
            enhancements or full-scale production editing, we ensure top-tier results tailored to your needs. </p>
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
                                <img src="image/w1.jpg" class="card-img-top" alt="pc1" />
                                <div class="card-body">
                                    <h5 class="card-title">
                                        Short Video (Less than 5 Minutes)
                                    </h5>
                                    <p class="card-text"></p>
                                    <ul>
                                        <li> Basic trimming, transitions, and stabilization </li>
                                        <li> Background music and simple effects </li>
                                        <li> Light color correction </li>
                                        <li>
                                            <strong>Ideal For:</strong> Social media content, short interviews, quick promotional videos
                                        </li>
                                    </ul>

                                    <p class="price">Rs. 7000/-</p>
                                </div>
                                <div class="card-footer">
                                    <a href="https://wa.me/94778283393" class="btn custom-btn">Book Now</a>
                                </div>
                            </div>
                        </div>

                        <!-- Package 2 -->
                        <div class="col">
                            <div class="card custom-card">
                                <img src="image/w5.jpg" class="card-img-top" alt="pc2" />
                                <div class="card-body">
                                    <h5 class="card-title">
                                    Standard Video (Up to 30 Minutes) 
                                    </h5>
                                    <p class="card-text"></p>
                                    <ul>
                                        <li> Multi-camera editing and synchronization</li>
                                        <li>  Advanced transitions and dynamic effects </li>
                                        <li> Background music, sound balancing, and voiceovers </li>
                                        <li>
                                            <strong>Ideal For:</strong> Event highlights, corporate presentations, travel vlogs 
                                        </li>
                                    </ul>

                                    <p class="price"> Rs. 1,500/- </p>
                                </div>
                                <div class="card-footer">
                                    <a href="https://wa.me/94778283393" class="btn custom-btn">Book Now</a>
                                </div>
                            </div>
                        </div>

                        <!-- Package 3 -->
                        <div class="col">
                            <div class="card custom-card">
                                <img src="image/w6.jpg" class="card-img-top" alt="pc3" />
                                <div class="card-body">
                                    <h5 class="card-title">
                                    Extended Video (Up to 1 Hour) 
                                    </h5>
                                    <p class="card-text"></p>
                                    <ul>
                                        <li>Comprehensive storytelling with structured editing  </li>
                                        <li> Advanced color grading and professional sound design </li>
                                        <li>Motion graphics, subtitles, and branding elements </li>
                                        <li>
                                            <strong>Ideal For:</strong> Wedding films, documentary-style projects, promotional campaigns 
                                        </li>
                                    </ul>

                                    <p class="price">Rs. 20,000/-</p>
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
                                <img src="image/w7.jpg" class="card-img-top" alt="pc3" />
                                <div class="card-body">
                                    <h5 class="card-title">
                                    Full-Length Video (Up to 2 Hours)
                                    </h5>
                                    <p class="card-text"></p>
                                    <ul>
                                        <li> Complete cinematic editing for long-form content</li>
                                        <li>  Scene-by-scene enhancements with seamless transitions  </li>
                                        <li> High-quality rendering and final output in multiple formats </li>
                                        <li>
                                            <strong>Ideal For:</strong>  Full wedding coverage, feature-length documentaries, corporate events 
                                        </li>
                                    </ul>

                                    <p class="price">Rs. 25,000/-</p>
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