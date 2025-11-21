module.exports = router;  const express = require('express'); 
const cors = require('cors'); 
require('dotenv').config(); 
const { testConnection } = require('./db/connection'); 
const propertyRoutes = require('./routes/properties'); 
 
const app = express(); 
 
app.use(cors()); 
app.use(express.json()); 
 
testConnection(); 
 
app.use('/api/properties', propertyRoutes); 
 
app.get('/', (req, res) =
    res.json({ message: 'Real Estate Backend with MySQL' }); 
}); 
 
app.listen(PORT, () =
    console.log('? Server running on port ' + PORT); 
}); 
