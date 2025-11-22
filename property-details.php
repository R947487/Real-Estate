<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Property Details - RealEstate</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/details.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="logo">
                <i class="fas fa-home"></i>
                <span>RealEstate</span>
            </div>
            <nav class="nav">
                <a href="index.html" class="nav-link"><i class="fas fa-home"></i> Home</a>
                <a href="add-property.html" class="nav-link"><i class="fas fa-plus"></i> Add Property</a>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main">
        <div class="container">
            <div class="property-details">
                <!-- Image Gallery -->
                <div class="property-gallery">
                    <div class="main-image">
                        <img id="mainImage" src="https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=600" alt="Property Image">
                    </div>
                    <div id="thumbnails" class="thumbnails">
                        <!-- Thumbnails will be loaded dynamically -->
                    </div>
                </div>

                <!-- Property Info -->
                <div class="property-info">
                    <div class="property-header">
                        <h1 id="propertyTitle">Loading Property...</h1>
                        <div class="property-price" id="propertyPrice">₹ 0</div>
                    </div>
                    
                    <div class="property-location">
                        <i class="fas fa-map-marker-alt"></i>
                        <span id="propertyCity">City</span>, 
                        <span id="propertyAddress">Address loading...</span>
                    </div>

                    <div class="property-features">
                        <div class="feature">
                            <div class="feature-icon">
                                <i class="fas fa-bed"></i>
                            </div>
                            <div class="feature-info">
                                <span class="feature-value" id="propertyBedrooms">0</span>
                                <span class="feature-label">Bedrooms</span>
                            </div>
                        </div>
                        <div class="feature">
                            <div class="feature-icon">
                                <i class="fas fa-bath"></i>
                            </div>
                            <div class="feature-info">
                                <span class="feature-value" id="propertyBathrooms">0</span>
                                <span class="feature-label">Bathrooms</span>
                            </div>
                        </div>
                        <div class="feature">
                            <div class="feature-icon">
                                <i class="fas fa-ruler-combined"></i>
                            </div>
                            <div class="feature-info">
                                <span class="feature-value" id="propertyArea">0</span>
                                <span class="feature-label">Sq Ft</span>
                            </div>
                        </div>
                    </div>

                    <div class="property-description">
                        <h3><i class="fas fa-file-alt"></i> Description</h3>
                        <p id="propertyDescription">Loading description...</p>
                    </div>

                    <div class="property-address">
                        <h3><i class="fas fa-location-dot"></i> Complete Address</h3>
                        <p id="propertyFullAddress">Loading address...</p>
                    </div>

                    <div class="property-actions">
                        <button class="btn-primary contact-btn">
                            <i class="fas fa-phone"></i> Contact Agent
                        </button>
                        <button class="btn-secondary favorite-btn">
                            <i class="far fa-heart"></i> Add to Favorites
                        </button>
                        <button class="btn-secondary share-btn">
                            <i class="fas fa-share"></i> Share Property
                        </button>
                    </div>

                    <!-- Additional Details -->
                    <div class="additional-details">
                        <h3><i class="fas fa-info-circle"></i> Additional Details</h3>
                        <div class="details-grid">
                            <div class="detail-item">
                                <span class="detail-label">Property ID</span>
                                <span class="detail-value" id="propertyId">#0000</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Listed On</span>
                                <span class="detail-value" id="propertyDate">Loading...</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Property Type</span>
                                <span class="detail-value" id="propertyType">Residential</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Status</span>
                                <span class="detail-value available">Available</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Similar Properties -->
            <section class="similar-properties">
                <div class="section-header">
                    <h2>Similar Properties</h2>
                    <p>You might also be interested in these properties</p>
                </div>
                <div id="similarProperties" class="properties-grid">
                    <!-- Similar properties will be loaded here -->
                </div>
            </section>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3><i class="fas fa-home"></i> RealEstate</h3>
                    <p>Your trusted partner in finding the perfect home.</p>
                </div>
                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <a href="index.html">Home</a>
                    <a href="add-property.html">Add Property</a>
                </div>
                <div class="footer-section">
                    <h4>Contact Info</h4>
                    <p><i class="fas fa-phone"></i> +91 9876543210</p>
                    <p><i class="fas fa-envelope"></i> info@realestate.com</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 RealEstate. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="js/data.js"></script>
    <script src="js/main.js"></script>
    <script src="js/property-details.js"></script>
</body>
</html>