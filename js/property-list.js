// Home page functionality
document.addEventListener('DOMContentLoaded', function() {
    loadProperties();
    setupEventListeners();
});

function setupEventListeners() {
    // Search button
    document.getElementById('searchBtn').addEventListener('click', applyFilters);
    
    // Reset button
    document.getElementById('resetBtn').addEventListener('click', resetFilters);
    
    // Real-time search
    document.getElementById('searchCity').addEventListener('input', function(e) {
        if (e.target.value.length >= 3 || e.target.value.length === 0) {
            applyFilters();
        }
    });
    
    // Other filters
    document.getElementById('bedrooms').addEventListener('change', applyFilters);
    document.getElementById('minPrice').addEventListener('input', applyFilters);
    document.getElementById('maxPrice').addEventListener('input', applyFilters);
}

function loadProperties() {
    const featuredProperties = getFeaturedProperties();
    displayProperties(featuredProperties);
}

function displayProperties(properties) {
    const grid = document.getElementById('propertiesGrid');
    
    if (properties.length === 0) {
        grid.innerHTML = `
            <div class="no-properties">
                <i class="fas fa-home"></i>
                <h3>No Properties Found</h3>
                <p>Try adjusting your search filters or <a href="add-property.html">add a new property</a></p>
            </div>
        `;
        return;
    }
    
    grid.innerHTML = properties.map(property => `
        <div class="property-card" onclick="viewProperty(${property.id})">
            <div class="property-image">
                <img src="${property.images[0]}" alt="${property.title}" onerror="this.src='https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=500'">
                ${property.featured ? '<div class="property-badge">Featured</div>' : ''}
            </div>
            <div class="property-info">
                <div class="property-price">${formatPrice(property.price)}</div>
                <h3 class="property-title">${property.title}</h3>
                <div class="property-location">
                    <i class="fas fa-map-marker-alt"></i>
                    ${property.city}
                </div>
                <div class="property-features">
                    <span><i class="fas fa-bed"></i> ${property.bedrooms} Beds</span>
                    <span><i class="fas fa-bath"></i> ${property.bathrooms} Baths</span>
                    <span><i class="fas fa-ruler-combined"></i> ${property.area} sq ft</span>
                </div>
            </div>
        </div>
    `).join('');
}

function applyFilters() {
    const city = document.getElementById('searchCity').value.toLowerCase();
    const bedrooms = document.getElementById('bedrooms').value;
    const minPrice = document.getElementById('minPrice').value;
    const maxPrice = document.getElementById('maxPrice').value;
    
    let filtered = getProperties();
    
    // City filter
    if (city) {
        filtered = filtered.filter(property => 
            property.city.toLowerCase().includes(city)
        );
    }
    
    // Bedrooms filter
    if (bedrooms) {
        filtered = filtered.filter(property => 
            property.bedrooms >= parseInt(bedrooms)
        );
    }
    
    // Price filters
    if (minPrice) {
        filtered = filtered.filter(property => 
            property.price >= parseInt(minPrice)
        );
    }
    
    if (maxPrice) {
        filtered = filtered.filter(property => 
            property.price <= parseInt(maxPrice)
        );
    }
    
    displayProperties(filtered);
}

function resetFilters() {
    document.getElementById('searchCity').value = '';
    document.getElementById('bedrooms').value = '';
    document.getElementById('minPrice').value = '';
    document.getElementById('maxPrice').value = '';
    loadProperties();
}

function viewProperty(propertyId) {
    window.location.href = `property-details.html?id=${propertyId}`;
}