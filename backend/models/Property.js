const { pool } = require('../config/database');

class Property {
    // Get all properties
    static async getAll() {
        try {
            const [rows] = await pool.execute('SELECT * FROM properties ORDER BY created_at DESC');
            return rows;
        } catch (error) {
            throw new Error(`Database error: ${error.message}`);
        }
    }

    // Get property by ID
    static async getById(id) {
        try {
            const [rows] = await pool.execute('SELECT * FROM properties WHERE id = ?', [id]);
            return rows[0];
        } catch (error) {
            throw new Error(`Database error: ${error.message}`);
        }
    }

    // Create new property
    static async create(propertyData) {
        try {
            const {
                title, description, price, address, city, state, zip_code,
                property_type, bedrooms, bathrooms, area, status,
                owner_name, owner_email, owner_phone
            } = propertyData;

            const [result] = await pool.execute(
                `INSERT INTO properties (
                    title, description, price, address, city, state, zip_code,
                    property_type, bedrooms, bathrooms, area, status,
                    owner_name, owner_email, owner_phone
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)`,
                [
                    title, description, price, address, city, state, zip_code,
                    property_type, bedrooms, bathrooms, area, status,
                    owner_name, owner_email, owner_phone
                ]
            );

            return this.getById(result.insertId);
        } catch (error) {
            throw new Error(`Database error: ${error.message}`);
        }
    }
}

module.exports = Property;