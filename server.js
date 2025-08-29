const express = require('express');
const session = require('express-session');
const sqlite3 = require('sqlite3').verbose();
const bcrypt = require('bcryptjs');
const bodyParser = require('body-parser');
const path = require('path');
const multer = require('multer');
const fs = require('fs');

const app = express();
const PORT = process.env.PORT || 8000;

// Configurar multer para subida de archivos
const storage = multer.diskStorage({
    destination: function (req, file, cb) {
        const uploadDir = './uploads';
        if (!fs.existsSync(uploadDir)) {
            fs.mkdirSync(uploadDir, { recursive: true });
        }
        cb(null, uploadDir);
    },
    filename: function (req, file, cb) {
        const uniqueSuffix = Date.now() + '-' + Math.round(Math.random() * 1E9);
        cb(null, file.fieldname + '-' + uniqueSuffix + path.extname(file.originalname));
    }
});

const upload = multer({ 
    storage: storage,
    fileFilter: function (req, file, cb) {
        const allowedTypes = /jpeg|jpg|png|gif|svg/;
        const extname = allowedTypes.test(path.extname(file.originalname).toLowerCase());
        const mimetype = allowedTypes.test(file.mimetype);
        
        if (mimetype && extname) {
            return cb(null, true);
        } else {
            cb(new Error('Solo se permiten imágenes (jpeg, jpg, png, gif, svg)'));
        }
    },
    limits: { fileSize: 5 * 1024 * 1024 } // 5MB límite
});

// Database setup
const db = new sqlite3.Database('./database.db');

// Initialize database tables
db.serialize(() => {
    // Users table
    db.run(`CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT UNIQUE NOT NULL,
        password TEXT NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )`);

    // Content table
    db.run(`CREATE TABLE IF NOT EXISTS content (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        section TEXT NOT NULL,
        title TEXT,
        content TEXT,
        image_url TEXT,
        order_index INTEGER DEFAULT 0,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )`);

    // Services table
    db.run(`CREATE TABLE IF NOT EXISTS services (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title TEXT NOT NULL,
        description TEXT,
        icon TEXT,
        price TEXT,
        features TEXT,
        active INTEGER DEFAULT 1,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )`);

    // Portfolio table
    db.run(`CREATE TABLE IF NOT EXISTS portfolio (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title TEXT NOT NULL,
        description TEXT,
        image_url TEXT,
        project_url TEXT,
        technologies TEXT,
        category TEXT,
        featured INTEGER DEFAULT 0,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )`);

    // Create default admin user
    const hashedPassword = bcrypt.hashSync('tu_nueva_contraseña_aqui', 10);
    db.run(`INSERT OR IGNORE INTO users (username, password) VALUES (?, ?)`, ['admin', hashedPassword]);

    // Insert default content
    const defaultContent = [
        ['hero', 'MTTI03', 'Desarrollo Web Innovador', ''],
        ['hero', 'subtitle', 'Creamos experiencias digitales únicas con tecnología de vanguardia', ''],
        ['about', 'Sobre Nosotros', 'Somos un equipo especializado en desarrollo web moderno, enfocados en crear soluciones digitales que impulsen tu negocio hacia el futuro.', ''],
        ['contact', 'email', 'hello@mtti03.com', ''],
        ['contact', 'phone', '+1 (555) 123-4567', ''],
        ['contact', 'address', 'Ciudad, País', '']
    ];

    defaultContent.forEach(([section, title, content, image]) => {
        db.run(`INSERT OR IGNORE INTO content (section, title, content, image_url) VALUES (?, ?, ?, ?)`, 
               [section, title, content, image]);
    });

    // Insert default services
    const defaultServices = [
        ['Desarrollo Web', 'Sitios web modernos y responsivos', 'code', 'Desde $999', 'Diseño responsive,SEO optimizado,Panel administrativo'],
        ['E-commerce', 'Tiendas online completas', 'shopping-cart', 'Desde $1999', 'Carrito de compras,Pagos seguros,Gestión de inventario'],
        ['Aplicaciones Web', 'Apps web personalizadas', 'monitor', 'Desde $2999', 'Desarrollo a medida,Base de datos,API integrations']
    ];

    defaultServices.forEach(([title, description, icon, price, features]) => {
        db.run(`INSERT OR IGNORE INTO services (title, description, icon, price, features) VALUES (?, ?, ?, ?, ?)`, 
               [title, description, icon, price, features]);
    });
});

// Middleware
app.use(bodyParser.urlencoded({ extended: true }));
app.use(bodyParser.json());
app.use(express.static('assets'));
app.use('/uploads', express.static('uploads'));
app.use(session({
    secret: 'mtti03-secret-key',
    resave: false,
    saveUninitialized: false,
    cookie: { secure: false, maxAge: 24 * 60 * 60 * 1000 } // 24 hours
}));

// Authentication middleware
const requireAuth = (req, res, next) => {
    if (req.session.userId) {
        next();
    } else {
        res.redirect('/admin/login');
    }
};

// Routes
app.get('/', (req, res) => {
    res.sendFile(path.join(__dirname, 'index.html'));
});

// API Routes
app.get('/api/content/:section', (req, res) => {
    const section = req.params.section;
    db.all(`SELECT * FROM content WHERE section = ? ORDER BY order_index`, [section], (err, rows) => {
        if (err) {
            res.status(500).json({ error: err.message });
            return;
        }
        res.json(rows);
    });
});

app.get('/api/services', (req, res) => {
    db.all(`SELECT * FROM services WHERE active = 1 ORDER BY id`, (err, rows) => {
        if (err) {
            res.status(500).json({ error: err.message });
            return;
        }
        res.json(rows);
    });
});

app.get('/api/portfolio', (req, res) => {
    db.all(`SELECT * FROM portfolio ORDER BY featured DESC, created_at DESC`, (err, rows) => {
        if (err) {
            res.status(500).json({ error: err.message });
            return;
        }
        res.json(rows);
    });
});

// Admin Routes
app.get('/admin/login', (req, res) => {
    if (req.session.userId) {
        res.redirect('/admin/dashboard');
        return;
    }
    res.sendFile(path.join(__dirname, 'admin', 'login.html'));
});

app.post('/admin/login', (req, res) => {
    const { username, password } = req.body;
    
    db.get(`SELECT * FROM users WHERE username = ?`, [username], (err, user) => {
        if (err || !user) {
            res.json({ success: false, message: 'Usuario no encontrado' });
            return;
        }
        
        if (bcrypt.compareSync(password, user.password)) {
            req.session.userId = user.id;
            req.session.username = user.username;
            res.json({ success: true });
        } else {
            res.json({ success: false, message: 'Contraseña incorrecta' });
        }
    });
});

app.get('/admin/dashboard', requireAuth, (req, res) => {
    res.sendFile(path.join(__dirname, 'admin', 'dashboard.html'));
});

app.get('/admin/logout', (req, res) => {
    req.session.destroy();
    res.redirect('/admin/login');
});

// Admin API Routes
app.get('/admin/api/stats', requireAuth, (req, res) => {
    const stats = {};
    
    db.get(`SELECT COUNT(*) as count FROM services WHERE active = 1`, (err, result) => {
        stats.services = result ? result.count : 0;
        
        db.get(`SELECT COUNT(*) as count FROM portfolio`, (err, result) => {
            stats.portfolio = result ? result.count : 0;
            
            db.get(`SELECT COUNT(*) as count FROM content`, (err, result) => {
                stats.content = result ? result.count : 0;
                res.json(stats);
            });
        });
    });
});

app.post('/admin/api/content', requireAuth, (req, res) => {
    const { section, title, content, image_url } = req.body;
    
    db.run(`INSERT INTO content (section, title, content, image_url, updated_at) VALUES (?, ?, ?, ?, CURRENT_TIMESTAMP)`,
           [section, title, content, image_url], function(err) {
        if (err) {
            res.status(500).json({ error: err.message });
            return;
        }
        res.json({ success: true, id: this.lastID });
    });
});

app.put('/admin/api/content/:id', requireAuth, (req, res) => {
    const { title, content, image_url } = req.body;
    const id = req.params.id;
    
    db.run(`UPDATE content SET title = ?, content = ?, image_url = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?`,
           [title, content, image_url, id], (err) => {
        if (err) {
            res.status(500).json({ error: err.message });
            return;
        }
        res.json({ success: true });
    });
});

app.delete('/admin/api/content/:id', requireAuth, (req, res) => {
    const id = req.params.id;
    
    db.run(`DELETE FROM content WHERE id = ?`, [id], (err) => {
        if (err) {
            res.status(500).json({ error: err.message });
            return;
        }
        res.json({ success: true });
    });
});

// Ruta para subir imágenes
app.post('/admin/api/upload', requireAuth, upload.single('image'), (req, res) => {
    if (!req.file) {
        return res.status(400).json({ error: 'No se subió ningún archivo' });
    }
    
    const imageUrl = `/uploads/${req.file.filename}`;
    res.json({ success: true, imageUrl: imageUrl });
});

// Similar CRUD operations for services and portfolio...
app.post('/admin/api/services', requireAuth, (req, res) => {
    const { title, description, icon, price, features } = req.body;
    
    db.run(`INSERT INTO services (title, description, icon, price, features) VALUES (?, ?, ?, ?, ?)`,
           [title, description, icon, price, features], function(err) {
        if (err) {
            res.status(500).json({ error: err.message });
            return;
        }
        res.json({ success: true, id: this.lastID });
    });
});

app.put('/admin/api/services/:id', requireAuth, (req, res) => {
    const { title, description, icon, price, features } = req.body;
    const id = req.params.id;
    
    db.run(`UPDATE services SET title = ?, description = ?, icon = ?, price = ?, features = ? WHERE id = ?`,
           [title, description, icon, price, features, id], (err) => {
        if (err) {
            res.status(500).json({ error: err.message });
            return;
        }
        res.json({ success: true });
    });
});

app.delete('/admin/api/services/:id', requireAuth, (req, res) => {
    const id = req.params.id;
    
    db.run(`UPDATE services SET active = 0 WHERE id = ?`, [id], (err) => {
        if (err) {
            res.status(500).json({ error: err.message });
            return;
        }
        res.json({ success: true });
    });
});

app.post('/admin/api/portfolio', requireAuth, (req, res) => {
    const { title, description, image_url, project_url, technologies, category, featured } = req.body;
    
    db.run(`INSERT INTO portfolio (title, description, image_url, project_url, technologies, category, featured) VALUES (?, ?, ?, ?, ?, ?, ?)`,
           [title, description, image_url, project_url, technologies, category, featured || 0], function(err) {
        if (err) {
            res.status(500).json({ error: err.message });
            return;
        }
        res.json({ success: true, id: this.lastID });
    });
});

app.put('/admin/api/portfolio/:id', requireAuth, (req, res) => {
    const { title, description, image_url, project_url, technologies, category, featured } = req.body;
    const id = req.params.id;
    
    db.run(`UPDATE portfolio SET title = ?, description = ?, image_url = ?, project_url = ?, technologies = ?, category = ?, featured = ? WHERE id = ?`,
           [title, description, image_url, project_url, technologies, category, featured || 0, id], (err) => {
        if (err) {
            res.status(500).json({ error: err.message });
            return;
        }
        res.json({ success: true });
    });
});

app.delete('/admin/api/portfolio/:id', requireAuth, (req, res) => {
    const id = req.params.id;
    
    db.run(`UPDATE portfolio SET active = 0 WHERE id = ?`, [id], (err) => {
        if (err) {
            res.status(500).json({ error: err.message });
            return;
        }
        res.json({ success: true });
    });
});

app.listen(PORT, () => {
    console.log(`Servidor corriendo en http://localhost:${PORT}`);
});