<?php
class Database {
    private static $instance = null;
    private $db_file;
    private $connection;
    
    public function __construct() {
        $this->db_file = __DIR__ . '/site.db';
        $this->connect();
        $this->createTables();
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }
    
    private function connect() {
        try {
            $this->connection = new SQLite3($this->db_file);
            $this->connection->enableExceptions(true);
            
            // Configurar SQLite para mejor rendimiento
            $this->connection->exec('PRAGMA foreign_keys = ON');
            $this->connection->exec('PRAGMA journal_mode = WAL');
            
        } catch (Exception $e) {
            error_log("Error conectando a la base de datos: " . $e->getMessage());
            $this->connection = null;
        }
    }
    
    private function createTables() {
        if (!$this->connection) {
            return;
        }
        
        try {
            // Tabla de usuarios admin
            $this->connection->exec("
                CREATE TABLE IF NOT EXISTS admin_users (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    username TEXT UNIQUE NOT NULL,
                    password TEXT NOT NULL,
                    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
                )
            ");
            
            // Tabla de contenido del sitio
            $this->connection->exec("
                CREATE TABLE IF NOT EXISTS site_content (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    section TEXT NOT NULL,
                    title TEXT,
                    subtitle TEXT,
                    content TEXT,
                    image_url TEXT,
                    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
                )
            ");
            
            // Tabla de servicios
            $this->connection->exec("
                CREATE TABLE IF NOT EXISTS services (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    title TEXT NOT NULL,
                    description TEXT,
                    icon TEXT DEFAULT '',
                    price TEXT DEFAULT '',
                    features TEXT DEFAULT '',
                    order_position INTEGER DEFAULT 0,
                    active INTEGER DEFAULT 1,
                    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
                )
            ");
            
            // Tabla de portfolio
            $this->connection->exec("
                CREATE TABLE IF NOT EXISTS portfolio (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    title TEXT NOT NULL,
                    description TEXT,
                    image_url TEXT DEFAULT '',
                    project_url TEXT DEFAULT '',
                    technologies TEXT DEFAULT '',
                    category TEXT DEFAULT '',
                    featured INTEGER DEFAULT 0,
                    order_position INTEGER DEFAULT 0,
                    active INTEGER DEFAULT 1,
                    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
                )
            ");
            
            // Verificar si necesitamos agregar columnas faltantes
            $this->addMissingColumns();
            
            // Insertar datos por defecto
            $this->insertDefaultData();
            
        } catch (Exception $e) {
            error_log("Error creando tablas: " . $e->getMessage());
        }
    }
    
    private function addMissingColumns() {
        try {
            // Verificar y agregar columnas faltantes en services
            $serviceColumns = $this->connection->query("PRAGMA table_info(services)");
            $hasPrice = false;
            $hasFeatures = false;
            $hasUpdatedAt = false;
            
            while ($column = $serviceColumns->fetchArray(SQLITE3_ASSOC)) {
                if ($column['name'] === 'price') $hasPrice = true;
                if ($column['name'] === 'features') $hasFeatures = true;
                if ($column['name'] === 'updated_at') $hasUpdatedAt = true;
            }
            
            if (!$hasPrice) {
                $this->connection->exec("ALTER TABLE services ADD COLUMN price TEXT DEFAULT ''");
            }
            if (!$hasFeatures) {
                $this->connection->exec("ALTER TABLE services ADD COLUMN features TEXT DEFAULT ''");
            }
            if (!$hasUpdatedAt) {
                $this->connection->exec("ALTER TABLE services ADD COLUMN updated_at DATETIME DEFAULT CURRENT_TIMESTAMP");
            }
            
            // Verificar y agregar columnas faltantes en portfolio
            $portfolioColumns = $this->connection->query("PRAGMA table_info(portfolio)");
            $hasCategory = false;
            $hasFeatured = false;
            
            while ($column = $portfolioColumns->fetchArray(SQLITE3_ASSOC)) {
                if ($column['name'] === 'category') $hasCategory = true;
                if ($column['name'] === 'featured') $hasFeatured = true;
            }
            
            if (!$hasCategory) {
                $this->connection->exec("ALTER TABLE portfolio ADD COLUMN category TEXT DEFAULT ''");
            }
            if (!$hasFeatured) {
                $this->connection->exec("ALTER TABLE portfolio ADD COLUMN featured INTEGER DEFAULT 0");
            }
            
        } catch (Exception $e) {
            error_log("Error agregando columnas: " . $e->getMessage());
        }
    }
    
    private function insertDefaultData() {
        try {
            // Usuario admin por defecto
            $admin_exists = $this->connection->querySingle("SELECT COUNT(*) FROM admin_users");
            if ($admin_exists == 0) {
                $password_hash = password_hash('admin123', PASSWORD_DEFAULT);
                $stmt = $this->connection->prepare("INSERT INTO admin_users (username, password) VALUES (?, ?)");
                $stmt->bindValue(1, 'admin', SQLITE3_TEXT);
                $stmt->bindValue(2, $password_hash, SQLITE3_TEXT);
                $stmt->execute();
            }
            
            // Contenido por defecto
            $content_exists = $this->connection->querySingle("SELECT COUNT(*) FROM site_content");
            if ($content_exists == 0) {
                $defaultContent = array(
                    array('hero', 'MTTI03', 'Desarrollo Web Innovador', 'Creamos experiencias digitales únicas y funcionales que impulsan tu negocio hacia el futuro'),
                    array('hero', 'subtitle', '', 'Desarrollo Web Innovador'),
                    array('about', 'Sobre Nosotros', 'Especialistas en Desarrollo Web', 'Somos un equipo apasionado por la tecnología y el diseño, comprometidos en crear soluciones web que marquen la diferencia'),
                    array('contact', 'Contacto', 'Hablemos de tu proyecto', 'Estamos listos para convertir tus ideas en realidad digital')
                );
                
                foreach ($defaultContent as $content) {
                    $stmt = $this->connection->prepare("INSERT INTO site_content (section, title, subtitle, content) VALUES (?, ?, ?, ?)");
                    $stmt->bindValue(1, $content[0], SQLITE3_TEXT);
                    $stmt->bindValue(2, $content[1], SQLITE3_TEXT);
                    $stmt->bindValue(3, $content[2], SQLITE3_TEXT);
                    $stmt->bindValue(4, $content[3], SQLITE3_TEXT);
                    $stmt->execute();
                }
            }
            
            // Servicios por defecto
            $services_exists = $this->connection->querySingle("SELECT COUNT(*) FROM services");
            if ($services_exists == 0) {
                $defaultServices = array(
                    array('Desarrollo Web', 'Sitios web modernos y responsivos con tecnologías de vanguardia', '🚀', 'Desde $999', 'Diseño responsive,SEO optimizado,Panel administrativo', 1),
                    array('E-commerce', 'Tiendas online optimizadas para maximizar tus ventas', '🛒', 'Desde $1999', 'Carrito de compras,Pagos seguros,Gestión de inventario', 2),
                    array('Aplicaciones Web', 'Sistemas web personalizados para tu negocio', '⚡', 'Desde $2999', 'Desarrollo a medida,Base de datos,API integrations', 3),
                    array('SEO & Marketing Digital', 'Posicionamiento web y estrategias digitales efectivas', '📈', 'Desde $799', 'Análisis SEO,Optimización,Reportes mensuales', 4)
                );
                
                foreach ($defaultServices as $service) {
                    $stmt = $this->connection->prepare("INSERT INTO services (title, description, icon, price, features, order_position) VALUES (?, ?, ?, ?, ?, ?)");
                    $stmt->bindValue(1, $service[0], SQLITE3_TEXT);
                    $stmt->bindValue(2, $service[1], SQLITE3_TEXT);
                    $stmt->bindValue(3, $service[2], SQLITE3_TEXT);
                    $stmt->bindValue(4, $service[3], SQLITE3_TEXT);
                    $stmt->bindValue(5, $service[4], SQLITE3_TEXT);
                    $stmt->bindValue(6, $service[5], SQLITE3_INTEGER);
                    $stmt->execute();
                }
            }
            
            // Portfolio por defecto
            $portfolio_exists = $this->connection->querySingle("SELECT COUNT(*) FROM portfolio");
            if ($portfolio_exists == 0) {
                $defaultPortfolio = array(
                    array('E-commerce Moderno', 'Tienda online completa con sistema de pagos integrado y gestión avanzada', '', 'https://example.com', 'React, Node.js, Stripe, MongoDB', 'ecommerce', 1, 1),
                    array('App Web Corporativa', 'Sistema de gestión empresarial con dashboard interactivo y reportes', '', 'https://example.com', 'Vue.js, Laravel, MySQL, Chart.js', 'web', 0, 2),
                    array('Landing Page Premium', 'Página de aterrizaje optimizada para conversiones y SEO', '', 'https://example.com', 'HTML5, CSS3, JavaScript, GSAP', 'web', 0, 3)
                );
                
                foreach ($defaultPortfolio as $item) {
                    $stmt = $this->connection->prepare("INSERT INTO portfolio (title, description, image_url, project_url, technologies, category, featured, order_position) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->bindValue(1, $item[0], SQLITE3_TEXT);
                    $stmt->bindValue(2, $item[1], SQLITE3_TEXT);
                    $stmt->bindValue(3, $item[2], SQLITE3_TEXT);
                    $stmt->bindValue(4, $item[3], SQLITE3_TEXT);
                    $stmt->bindValue(5, $item[4], SQLITE3_TEXT);
                    $stmt->bindValue(6, $item[5], SQLITE3_TEXT);
                    $stmt->bindValue(7, $item[6], SQLITE3_INTEGER);
                    $stmt->bindValue(8, $item[7], SQLITE3_INTEGER);
                    $stmt->execute();
                }
            }
            
        } catch (Exception $e) {
            error_log("Error insertando datos por defecto: " . $e->getMessage());
        }
    }
    
    public function getConnection() {
        return $this->connection;
    }
    
    public function close() {
        if ($this->connection) {
            $this->connection->close();
        }
    }
}
?>