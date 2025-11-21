const mysql = require('mysql2/promise');
require('dotenv').config();

const dbConfig = {
    host: process.env.DB_HOST || 'localhost',
    user: process.env.DB_USER || 'root',
    password: process.env.DB_PASSWORD || '',
    database: process.env.DB_NAME || 'realestate_db',
    port: process.env.DB_PORT || 3306,
    waitForConnections: true,
    connectionLimit: 10,
    queueLimit: 0,
    acquireTimeout: 60000,
    timeout: 60000
};

const pool = mysql.createPool(dbConfig);

// Test database connection
const testConnection = async () => {
    try {
        const connection = await pool.getConnection();
        console.log('✅ MySQL Database Connected Successfully');
        console.log('📊 Database:', process.env.DB_NAME || 'realestate_db');
        console.log('🏠 Host:', process.env.DB_HOST || 'localhost');
        connection.release();
        return true;
    } catch (error) {
        console.error('❌ MySQL Connection Failed:', error.message);
        console.log('💡 Please check:');
        console.log('   - MySQL server is running');
        console.log('   - Database credentials in .env file');
        console.log('   - Database exists');
        return false;
    }
};

// Initialize database and create tables
const initDatabase = async () => {
    try {
        // Create database if not exists
        await pool.execute(`CREATE DATABASE IF NOT EXISTS ${process.env.DB_NAME || 'realestate_db'}`);
        await pool.execute(`USE ${process.env.DB_NAME || 'realestate_db'}`);
        
        // Create properties table
        await pool.execute(`
            CREATE TABLE IF NOT EXISTS properties (
                id INT AUTO_INCREMENT PRIMARY KEY,
                title VARCHAR(255) NOT NULL,
                description TEXT NOT NULL,
                price DECIMAL(15,2) NOT NULL,
                address TEXT,
                city VARCHAR(100),
                state VARCHAR(100),
                zip_code VARCHAR(20),
                property_type ENUM('House', 'Apartment', 'Condo', 'Villa', 'Commercial') NOT NULL,
                bedrooms INT DEFAULT 0,
                bathrooms INT DEFAULT 0,
                area DECIMAL(10,2),
                images JSON,
                amenities JSON,
                year_built INT,
                status ENUM('For Sale', 'For Rent', 'Sold', 'Rented') DEFAULT 'For Sale',
                owner_name VARCHAR(255),
                owner_email VARCHAR(255),
                owner_phone VARCHAR(20),
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )
        `);
        
        console.log('✅ Database tables initialized successfully');
    } catch (error) {
        console.error('❌ Database initialization failed:', error.message);
    }
};

module.exports = { pool, testConnection, initDatabase };