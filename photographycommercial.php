<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Photography Commercial</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/css/pcommercial.css" />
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
    <!-- Photography Commercial Packages Section -->
    <div class="photography-section">
        <h2>Photography - Commercial Packages</h2>
        <p>
            Capture stunning visuals for your business with our professional
            photography packages. Choose the perfect option for your needs:
        </p>
    </div>

    <div class="container mt-4">
        <div class="row row-cols-1 row-cols-md-3 g-4">
            <!-- Small Package -->
            <div class="col">
                <div class="card custom-card">
                    <img src="image/pc1.jpg" class="card-img-top" alt="pc1" />
                    <div class="card-body">
                        <h5 class="card-title">Small Package</h5>
                        <p class="card-text">
                            Perfect for startups and small businesses looking for
                            high-quality product photography at an affordable price.
                        </p>
                        <ul>
                            <li><strong>Includes:</strong> 5 items</li>
                            <li>
                                <strong>Highlight:</strong> 1 item will have a detailed
                                photoshoot with 5 professional shots
                            </li>
                            <li>
                                <strong>Ideal For:</strong> Small product listings, menu
                                items, or basic advertising
                            </li>
                        </ul>
                        <p class="price">Rs. 50,000/-</p>
                    </div>
                    <div class="card-footer">
                        <a href="https://wa.me/94778283393" class="btn custom-btn">Book Now</a>
                    </div>
                </div>
            </div>

            <!-- Medium Package -->
            <div class="col">
                <div class="card custom-card">
                    <img src="image/pc2.jpg" class="card-img-top" alt="pc2" />
                    <div class="card-body">
                        <h5 class="card-title">Medium Package</h5>
                        <p class="card-text">
                            A great choice for growing businesses that need more variety and
                            detailed shots.
                        </p>
                        <ul>
                            <li><strong>Includes:</strong> 10 items</li>
                            <li>
                                <strong>Highlight:</strong> 1 item will have an in-depth
                                photoshoot with 5 professional shots
                            </li>
                            <li>
                                <strong>Ideal For:</strong> E-commerce stores, catalogs, or
                                marketing campaigns
                            </li>
                        </ul>
                        <p class="price">Rs. 80,000/-</p>
                    </div>
                    <div class="card-footer">
                        <a href="https://wa.me/94778283393" class="btn custom-btn">Book Now</a>
                    </div>
                </div>
            </div>

            <!-- Large Package -->
            <div class="col">
                <div class="card custom-card">
                    <img src="image/pc3.jpg" class="card-img-top" alt="pc3" />
                    <div class="card-body">
                        <h5 class="card-title">Large Package</h5>
                        <p class="card-text">
                            Designed for businesses that require extensive photography for
                            multiple products and branding.
                        </p>
                        <ul>
                            <li><strong>Includes:</strong> 20 items</li>
                            <li>
                                <strong>Highlight:</strong> 1 item will receive a dedicated
                                photoshoot with 5 high-quality shots
                            </li>
                            <li>
                                <strong>Ideal For:</strong> Large-scale marketing, branding,
                                and premium product showcases
                            </li>
                        </ul>
                        <p class="price">Rs. 150,000/-</p>
                    </div>
                    <div class="card-footer">
                        <a href="https://wa.me/94778283393" class="btn custom-btn">Book Now</a>
                    </div>
                </div>
            </div>
        </div>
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