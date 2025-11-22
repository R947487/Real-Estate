<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Property - RealEstate</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/form.css">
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
                <a href="add-property.html" class="nav-link active"><i class="fas fa-plus"></i> Add Property</a>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main">
        <div class="container">
            <div class="form-container">
                <div class="form-header">
                    <h1><i class="fas fa-plus-circle"></i> Add New Property</h1>
                    <p>List your property and reach thousands of potential buyers</p>
                </div>

                <form id="addPropertyForm" class="property-form">
                    <!-- Basic Information -->
                    <div class="form-section">
                        <div class="section-header">
                            <i class="fas fa-info-circle"></i>
                            <h2>Basic Information</h2>
                        </div>
                        
                        <div class="form-group">
                            <label for="propertyTitle">
                                <i class="fas fa-heading"></i>
                                Property Title *
                            </label>
                            <input type="text" id="propertyTitle" name="title" required 
                                   placeholder="e.g., Beautiful 3 BHK Apartment with Sea View">
                            <div class="form-hint">Give your property an attractive title</div>
                        </div>

                        <div class="form-group">
                            <label for="propertyDescription">
                                <i class="fas fa-file-alt"></i>
                                Description
                            </label>
                            <textarea id="propertyDescription" name="description" rows="5" 
                                      placeholder="Describe your property in detail..."></textarea>
                            <div class="form-hint">Mention features, amenities, and unique selling points</div>
                        </div>
                    </div>

                    <!-- Property Details -->
                    <div class="form-section">
                        <div class="section-header">
                            <i class="fas fa-home"></i>
                            <h2>Property Details</h2>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="propertyPrice">
                                    <i class="fas fa-indian-rupee-sign"></i>
                                    Price (₹) *
                                </label>
                                <input type="number" id="propertyPrice" name="price" required 
                                       placeholder="e.g., 5000000" min="100000">
                                <div class="form-hint">Enter the total price in Indian Rupees</div>
                            </div>

                            <div class="form-group">
                                <label for="propertyBedrooms">
                                    <i class="fas fa-bed"></i>
                                    Bedrooms *
                                </label>
                                <select id="propertyBedrooms" name="bedrooms" required>
                                    <option value="">Select Bedrooms</option>
                                    <option value="1">1 BHK</option>
                                    <option value="2">2 BHK</option>
                                    <option value="3">3 BHK</option>
                                    <option value="4">4 BHK</option>
                                    <option value="5">5+ BHK</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="propertyBathrooms">
                                    <i class="fas fa-bath"></i>
                                    Bathrooms *
                                </label>
                                <select id="propertyBathrooms" name="bathrooms" required>
                                    <option value="">Select Bathrooms</option>
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                    <option value="5">5+</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="propertyArea">
                                    <i class="fas fa-ruler-combined"></i>
                                    Area (sq ft) *
                                </label>
                                <input type="number" id="propertyArea" name="area" required 
                                       placeholder="e.g., 1200" min="100">
                                <div class="form-hint">Total carpet area in square feet</div>
                            </div>
                        </div>
                    </div>

                    <!-- Location Details -->
                    <div class="form-section">
                        <div class="section-header">
                            <i class="fas fa-map-marker-alt"></i>
                            <h2>Location Details</h2>
                        </div>

                        <div class="form-group">
                            <label for="propertyCity">
                                <i class="fas fa-city"></i>
                                City *
                            </label>
                            <input type="text" id="propertyCity" name="city" required 
                                   placeholder="e.g., Mumbai, Delhi, Bangalore">
                            <div class="form-hint">Enter the city where property is located</div>
                        </div>

                        <div class="form-group">
                            <label for="propertyAddress">
                                <i class="fas fa-location-dot"></i>
                                Complete Address *
                            </label>
                            <textarea id="propertyAddress" name="address" rows="3" required 
                                      placeholder="Enter complete address with landmark..."></textarea>
                            <div class="form-hint">Include street, area, landmark for better visibility</div>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="form-actions">
                        <button type="submit" class="btn-primary btn-large">
                            <i class="fas fa-plus-circle"></i> Add Property
                        </button>
                        <button type="reset" class="btn-secondary">
                            <i class="fas fa-undo"></i> Reset Form
                        </button>
                        <a href="index.html" class="btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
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

    <script src="js/main.js"></script>
    <script src="js/property-form.js"></script>
</body>
</html>