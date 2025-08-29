<?php
// Configurar manejo de errores para producción
error_reporting(0);
ini_set('display_errors', 0);

// Incluir archivos necesarios
$config_path = __DIR__ . '/config/database.php';
$functions_path = __DIR__ . '/includes/functions.php';

if (file_exists($config_path)) {
    require_once $config_path;
}
if (file_exists($functions_path)) {
    require_once $functions_path;
}

// Obtener contenido del sitio con manejo de errores
$hero = array(
    'title' => 'MTTI03',
    'subtitle' => 'Desarrollo Web Innovador',
    'content' => 'Creamos experiencias digitales únicas que impulsan tu negocio hacia el futuro'
);

$about = array(
    'title' => 'Sobre Nosotros',
    'subtitle' => 'Especialistas en Desarrollo Web',
    'content' => 'Somos un equipo apasionado por la tecnología y el diseño, comprometidos en crear soluciones web que marquen la diferencia'
);

$contact = array(
    'title' => 'Contacto',
    'subtitle' => 'Hablemos de tu proyecto',
    'content' => 'Estamos listos para convertir tus ideas en realidad digital',
    'email' => 'hello@mtti03.com',
    'phone' => '+1 (555) 123-4567',
    'address' => 'Ciudad, País'
);

$services = array();
$portfolio = array();

// Intentar cargar datos de la base de datos
try {
    if (class_exists('Database')) {
        $db = Database::getInstance();
        $conn = $db->getConnection();
        
        if ($conn) {
            // Cargar contenido hero
            $stmt = $conn->prepare("SELECT * FROM site_content WHERE section = 'hero'");
            if ($stmt) {
                $result = $stmt->execute();
                if ($result) {
                    while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
                        if ($row['title'] === 'MTTI03') {
                            $hero['title'] = $row['title'];
                            if (!empty($row['content'])) {
                                $hero['content'] = $row['content'];
                            }
                        } elseif ($row['title'] === 'subtitle' || !empty($row['subtitle'])) {
                            $hero['subtitle'] = !empty($row['subtitle']) ? $row['subtitle'] : $row['content'];
                        }
                    }
                }
            }
            
            // Cargar contenido about
            $stmt = $conn->prepare("SELECT * FROM site_content WHERE section = 'about'");
            if ($stmt) {
                $result = $stmt->execute();
                if ($result) {
                    while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
                        if (!empty($row['title'])) {
                            $about['title'] = $row['title'];
                        }
                        if (!empty($row['subtitle'])) {
                            $about['subtitle'] = $row['subtitle'];
                        }
                        if (!empty($row['content'])) {
                            $about['content'] = $row['content'];
                        }
                    }
                }
            }
            
            // Cargar contenido contact
            $stmt = $conn->prepare("SELECT * FROM site_content WHERE section = 'contact'");
            if ($stmt) {
                $result = $stmt->execute();
                if ($result) {
                    while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
                        if (!empty($row['title'])) {
                            $contact['title'] = $row['title'];
                        }
                        if (!empty($row['subtitle'])) {
                            $contact['subtitle'] = $row['subtitle'];
                        }
                        if (!empty($row['content'])) {
                            $contact['content'] = $row['content'];
                        }
                    }
                }
            }
            
            // Cargar servicios
            $result = $conn->query("SELECT * FROM services WHERE active = 1 ORDER BY order_position ASC, id ASC");
            if ($result) {
                while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
                    $services[] = $row;
                }
            }
            
            // Cargar portfolio
            $result = $conn->query("SELECT * FROM portfolio WHERE active = 1 ORDER BY featured DESC, order_position ASC, created_at DESC");
            if ($result) {
                while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
                    $portfolio[] = $row;
                }
            }
        }
    }
} catch (Exception $e) {
    // Silenciar errores y usar valores por defecto
    error_log("Error cargando contenido: " . $e->getMessage());
}

// Función para escapar HTML de forma segura
function safe_html($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo safe_html($hero['title']); ?> - <?php echo safe_html($hero['subtitle']); ?></title>
    <meta name="description" content="<?php echo safe_html($hero['content']); ?>">
    <meta name="keywords" content="desarrollo web, diseño web, e-commerce, aplicaciones web, SEO">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://mtti03.com">
    <meta property="og:title" content="<?php echo safe_html($hero['title']); ?> - <?php echo safe_html($hero['subtitle']); ?>">
    <meta property="og:description" content="<?php echo safe_html($hero['content']); ?>">
    
    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="#home" class="logo"><?php echo safe_html($hero['title']); ?></a>
            
            <ul class="nav-menu" id="nav-menu">
                <li><a href="#home" class="nav-link">Inicio</a></li>
                <li><a href="#about" class="nav-link">Nosotros</a></li>
                <li><a href="#services" class="nav-link">Servicios</a></li>
                <li><a href="#portfolio" class="nav-link">Portfolio</a></li>
                <li><a href="#contact" class="nav-link">Contacto</a></li>
            </ul>
            
            <div class="hamburger" id="hamburger">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="hero-content">
            <h1><?php echo safe_html($hero['title']); ?></h1>
            <h2><?php echo safe_html($hero['subtitle']); ?></h2>
            <p><?php echo safe_html($hero['content']); ?></p>
            <a href="#contact" class="cta-button">Comenzar Proyecto</a>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="section">
        <h2 class="section-title"><?php echo safe_html($about['title']); ?></h2>
        <h3 class="section-subtitle"><?php echo safe_html($about['subtitle']); ?></h3>
        <div class="about-content">
            <p style="text-align: center; font-size: 1.1rem; color: var(--text-secondary); max-width: 800px; margin: 0 auto;">
                <?php echo safe_html($about['content']); ?>
            </p>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="section" style="background: var(--background-secondary);">
        <h2 class="section-title">Nuestros Servicios</h2>
        <h3 class="section-subtitle">Soluciones digitales completas para tu negocio</h3>
        
        <div class="services-grid">
            <?php if (!empty($services)): ?>
                <?php foreach ($services as $service): ?>
                <div class="service-card">
                    <div class="service-icon"><?php echo !empty($service['icon']) ? safe_html($service['icon']) : '⚡'; ?></div>
                    <h3><?php echo safe_html($service['title']); ?></h3>
                    <p><?php echo safe_html($service['description']); ?></p>
                    <?php if (!empty($service['price'])): ?>
                        <div class="service-price"><?php echo safe_html($service['price']); ?></div>
                    <?php endif; ?>
                    <?php if (!empty($service['features'])): ?>
                        <ul class="service-features">
                            <?php 
                            $features = explode(',', $service['features']);
                            foreach ($features as $feature): 
                                $feature = trim($feature);
                                if (!empty($feature)):
                            ?>
                                <li><?php echo safe_html($feature); ?></li>
                            <?php 
                                endif;
                            endforeach; 
                            ?>
                        </ul>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="service-card">
                    <div class="service-icon">🚀</div>
                    <h3>Desarrollo Web</h3>
                    <p>Sitios web modernos y responsivos con tecnologías de vanguardia</p>
                    <div class="service-price">Desde $999</div>
                </div>
                <div class="service-card">
                    <div class="service-icon">🛒</div>
                    <h3>E-commerce</h3>
                    <p>Tiendas online optimizadas para maximizar tus ventas</p>
                    <div class="service-price">Desde $1999</div>
                </div>
                <div class="service-card">
                    <div class="service-icon">⚡</div>
                    <h3>Aplicaciones Web</h3>
                    <p>Sistemas web personalizados para tu negocio</p>
                    <div class="service-price">Desde $2999</div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Portfolio Section -->
    <section id="portfolio" class="section">
        <h2 class="section-title">Nuestro Portfolio</h2>
        <h3 class="section-subtitle">Proyectos que demuestran nuestra experiencia</h3>
        
        <div class="portfolio-grid">
            <?php if (!empty($portfolio)): ?>
                <?php foreach ($portfolio as $item): ?>
                <div class="portfolio-item">
                    <div class="portfolio-image">
                        <?php if (!empty($item['image_url'])): ?>
                            <img src="<?php echo safe_html($item['image_url']); ?>" alt="<?php echo safe_html($item['title']); ?>">
                        <?php else: ?>
                            <div class="portfolio-placeholder">
                                <span><?php echo safe_html($item['title']); ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="portfolio-content">
                        <h3><?php echo safe_html($item['title']); ?></h3>
                        <p><?php echo safe_html($item['description']); ?></p>
                        <?php if (!empty($item['technologies'])): ?>
                            <div class="portfolio-tech">
                                <strong>Tecnologías:</strong> <?php echo safe_html($item['technologies']); ?>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($item['project_url'])): ?>
                            <a href="<?php echo safe_html($item['project_url']); ?>" target="_blank" class="portfolio-link">
                                Ver Proyecto →
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="portfolio-item">
                    <div class="portfolio-image">
                        <div class="portfolio-placeholder">
                            <span>E-commerce Moderno</span>
                        </div>
                    </div>
                    <div class="portfolio-content">
                        <h3>E-commerce Moderno</h3>
                        <p>Tienda online completa con sistema de pagos integrado</p>
                        <div class="portfolio-tech">
                            <strong>Tecnologías:</strong> React, Node.js, Stripe
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="section contact">
        <div class="contact-content">
            <h2 class="section-title"><?php echo safe_html($contact['title']); ?></h2>
            <h3 class="section-subtitle"><?php echo safe_html($contact['subtitle']); ?></h3>
            <p style="font-size: 1.1rem; margin-bottom: 2rem;">
                <?php echo safe_html($contact['content']); ?>
            </p>
            
            <div class="contact-info">
                <div class="contact-item">
                    <h4>Email</h4>
                    <p><?php echo safe_html(isset($contact['email']) ? $contact['email'] : 'hello@mtti03.com'); ?></p>
                </div>
                <div class="contact-item">
                    <h4>Teléfono</h4>
                    <p><?php echo safe_html(isset($contact['phone']) ? $contact['phone'] : '+1 (555) 123-4567'); ?></p>
                </div>
                <div class="contact-item">
                    <h4>Ubicación</h4>
                    <p><?php echo safe_html(isset($contact['address']) ? $contact['address'] : 'Ciudad, País'); ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; <?php echo date('Y'); ?> <?php echo safe_html($hero['title']); ?>. Todos los derechos reservados.</p>
    </footer>

    <!-- JavaScript -->
    <script src="assets/js/script.js"></script>
</body>
</html>