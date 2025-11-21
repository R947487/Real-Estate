// Beautiful mock properties data
const mockProperties = [
    {
        id: 1,
        title: "Luxury 3 BHK Apartment",
        description: "Stunning 3 bedroom apartment with panoramic city views. Features modern kitchen, spacious living area, and premium amenities.",
        price: 12500000,
        bedrooms: 3,
        bathrooms: 3,
        area: 1800,
        city: "Mumbai",
        address: "Sea View Apartments, Bandra West, Mumbai",
        images: ["https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?w=500"],
        featured: true
    },
    {
        id: 2,
        title: "Modern 2 BHK Villa",
        description: "Beautiful villa with private garden and swimming pool. Perfect for family living with modern amenities.",
        price: 8500000,
        bedrooms: 2,
        bathrooms: 2,
        area: 1500,
        city: "Bangalore",
        address: "Green Valley Villas, Whitefield, Bangalore",
        images: ["https://images.unsplash.com/photo-1518780664697-55e3ad937233?w=500"],
        featured: true
    },
    {
        id: 3,
        title: "Spacious 4 BHK Duplex",
        description: "Elegant duplex with terrace garden and premium finishes. Ideal for large families.",
        price: 18500000,
        bedrooms: 4,
        bathrooms: 4,
        area: 2800,
        city: "Delhi",
        address: "Luxury Heights, South Delhi",
        images: ["https://images.unsplash.com/photo-1613490493576-7fde63acd811?w=500"],
        featured: true
    },
    {
        id: 4,
        title: "Cozy 1 BHK Studio",
        description: "Compact and modern studio apartment, fully furnished with smart home features.",
        price: 3500000,
        bedrooms: 1,
        bathrooms: 1,
        area: 600,
        city: "Pune",
        address: "Tech Park Residences, Hinjewadi, Pune",
        images: ["https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=500"],
        featured: false
    },
    {
        id: 5,
        title: "Premium 3 BHK Penthouse",
        description: "Luxurious penthouse with private terrace and stunning cityscape views.",
        price: 22000000,
        bedrooms: 3,
        bathrooms: 3,
        area: 2200,
        city: "Mumbai",
        address: "Sky Towers, Lower Parel, Mumbai",
        images: ["https://images.unsplash.com/photo-1484154218962-a197022b5858?w=500"],
        featured: true
    },
    {
        id: 6,
        title: "Family 5 BHK Bungalow",
        description: "Spacious bungalow with large garden, perfect for family gatherings and entertainment.",
        price: 32000000,
        bedrooms: 5,
        bathrooms: 5,
        area: 3500,
        city: "Chennai",
        address: "Green Meadows, Adyar, Chennai",
        images: ["https://images.unsplash.com/photo-1613977257363-707ba9348227?w=500"],
        featured: false
    }
];

// Local storage functions
function getProperties() {
    const stored = localStorage.getItem('realEstateProperties');
    if (stored) {
        return JSON.parse(stored);
    }
    localStorage.setItem('realEstateProperties', JSON.stringify(mockProperties));
    return mockProperties;
}

function saveProperties(properties) {
    localStorage.setItem('realEstateProperties', JSON.stringify(properties));
}

function addProperty(property) {
    const properties = getProperties();
    property.id = Date.now();
    property.images = property.images || ["https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=500"];
    property.featured = false;
    properties.push(property);
    saveProperties(properties);
    return property;
}

function getPropertyById(id) {
    const properties = getProperties();
    return properties.find(property => property.id === parseInt(id));
}

function getFeaturedProperties() {
    const properties = getProperties();
    return properties.filter(property => property.featured);
}

// Export functions for use in other files (if needed)
if (typeof module !== 'undefined' && module.exports) {
    module.exports = {
        getProperties,
        saveProperties,
        addProperty,
        getPropertyById,
        getFeaturedProperties
    };
}