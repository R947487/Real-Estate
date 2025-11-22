<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RealEstate - Find Your Dream Home</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/home.css">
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
                <a href="index.html" class="nav-link active"><i class="fas fa-home"></i> Home</a>
                <a href="add-property.html" class="nav-link"><i class="fas fa-plus"></i> Add Property</a>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">Find Your Dream Home</h1>
                <p class="hero-subtitle">Discover the perfect property from our curated collection</p>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <main class="main">
        <div class="container">
            <!-- Search Filters -->
            <section class="filters-section">
                <div class="filters-card">
                    <h2><i class="fas fa-search"></i> Find Your Perfect Property</h2>
                    <div class="filters">
                        <div class="filter-group">
                            <i class="fas fa-city"></i>
                            <input type="text" id="searchCity" placeholder="Search by city..." class="filter-input">
                        </div>
                        <div class="filter-group">
                            <i class="fas fa-bed"></i>
                            <select id="bedrooms" class="filter-select">
                                <option value="">Any Bedrooms</option>
                                <option value="1">1 BHK</option>
                                <option value="2">2 BHK</option>
                                <option value="3">3 BHK</option>
                                <option value="4">4+ BHK</option>
                            </select>
                        </div>
                        <div class="filter-group">
                            <i class="fas fa-indian-rupee-sign"></i>
                            <input type="number" id="minPrice" placeholder="Min Price" class="filter-input">
                        </div>
                        <div class="filter-group">
                            <i class="fas fa-indian-rupee-sign"></i>
                            <input type="number" id="maxPrice" placeholder="Max Price" class="filter-input">
                        </div>
                        <button id="searchBtn" class="btn-primary">
                            <i class="fas fa-search"></i> Search
                        </button>
                        <button id="resetBtn" class="btn-secondary">
                            <i class="fas fa-refresh"></i> Reset
                        </button>
                    </div>
                </div>
            </section>

            <!-- Properties Grid -->
            <section class="properties-section">
                <div class="section-header">
                    <h2>Featured Properties</h2>
                    <p>Discover our handpicked selection of premium properties</p>
                </div>
                <div id="propertiesGrid" class="properties-grid">
                    <div class="loading">
                        <i class="fas fa-spinner fa-spin"></i>
                        <p>Loading properties...</p>
                    </div>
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
    <script src="js/property-list.js"></script>
</body>
</html>