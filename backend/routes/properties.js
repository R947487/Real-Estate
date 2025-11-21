const express = require('express');
const router = express.Router();
const Property = require('../models/Property');

// GET all properties
router.get('/', async (req, res) => {
    try {
        const properties = await Property.getAll();
        res.json({
            success: true,
            count: properties.length,
            data: properties
        });
    } catch (error) {
        res.status(500).json({
            success: false,
            message: 'Server Error'
        });
    }
});

// GET single property
router.get('/:id', async (req, res) => {
    try {
        const property = await Property.getById(req.params.id);
        if (!property) {
            return res.status(404).json({
                success: false,
                message: 'Property not found'
            });
        }
        res.json({
            success: true,
            data: property
        });
    } catch (error) {
        res.status(500).json({
            success: false,
            message: 'Server Error'
        });
    }
});

// POST new property
router.post('/', async (req, res) => {
    try {
        const property = await Property.create(req.body);
        res.status(201).json({
            success: true,
            message: 'Property created successfully',
            data: property
        });
    } catch (error) {
        res.status(400).json({
            success: false,
            message: 'Invalid data'
        });
    }
});

// UPDATE property
router.put('/:id', async (req, res) => {
    try {
        const property = await Property.update(req.params.id, req.body);
        if (!property) {
            return res.status(404).json({
                success: false,
                message: 'Property not found'
            });
        }
        res.json({
            success: true,
            message: 'Property updated successfully',
            data: property
        });
    } catch (error) {
        res.status(400).json({
            success: false,
            message: 'Invalid data'
        });
    }
});

// DELETE property
router.delete('/:id', async (req, res) => {
    try {
        const property = await Property.delete(req.params.id);
        if (!property) {
            return res.status(404).json({
                success: false,
                message: 'Property not found'
            });
        }
        res.json({
            success: true,
            message: 'Property deleted successfully',
            data: property
        });
    } catch (error) {
        res.status(500).json({
            success: false,
            message: 'Server Error'
        });
    }
});

module.exports = router;