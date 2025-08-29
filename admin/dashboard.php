<?php
require_once '../config/database.php';
require_once '../config/auth.php';
require_once '../includes/functions.php';

requireLogin();

// Configurar headers para JSON cuando sea necesario
if (isset($_GET['ajax']) || $_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
}

// Manejar solicitudes AJAX GET
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action'])) {
    switch ($_GET['action']) {
        case 'get_portfolio':
            $portfolio = getAllPortfolio();
            echo json_encode($portfolio);
            exit;
            
        case 'get_services':
            $services = getAllServices();
            echo json_encode($services);
            exit;
            
        case 'get_stats':
            $stats = array(
                'services' => countServices(),
                'portfolio' => countPortfolio(),
                'content' => countContent()
            );
            echo json_encode($stats);
            exit;
            
        case 'get_content':
            $section = isset($_GET['section']) ? $_GET['section'] : '';
            $content = getSiteContent($section);
            echo json_encode(array($content));
            exit;
    }
}

// Manejar acciones POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verificar si es una subida de archivo
    if (isset($_FILES['image'])) {
        header('Content-Type: application/json');
        
        $uploadDir = '../uploads/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $file = $_FILES['image'];
        $allowedTypes = array('image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/svg+xml');
        
        if (!in_array($file['type'], $allowedTypes)) {
            echo json_encode(array('success' => false, 'error' => 'Tipo de archivo no permitido'));
            exit;
        }
        
        if ($file['size'] > 5 * 1024 * 1024) { // 5MB
            echo json_encode(array('success' => false, 'error' => 'Archivo muy grande (máximo 5MB)'));
            exit;
        }
        
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '.' . $extension;
        $filepath = $uploadDir . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            echo json_encode(array('success' => true, 'imageUrl' => '/uploads/' . $filename));
        } else {
            echo json_encode(array('success' => false, 'error' => 'Error al subir archivo'));
        }
        exit;
    }
    
    // Manejar datos JSON
    $input = json_decode(file_get_contents('php://input'), true);
    $action = '';
    $data = array();
    
    // Determinar la acción y los datos
    if (!empty($_POST['action'])) {
        // Formulario tradicional
        $action = $_POST['action'];
        $data = $_POST;
    } elseif ($input && isset($input['action'])) {
        // JSON request
        $action = $input['action'];
        $data = $input;
    } elseif (!empty($_POST)) {
        // Inferir acción basada en los datos del formulario
        if (isset($_POST['section']) && isset($_POST['title'])) {
            $action = 'update_content';
            $data = $_POST;
        } elseif (isset($_POST['portfolio_title'])) {
            $action = isset($_POST['portfolio_id']) ? 'update_portfolio' : 'add_portfolio';
            $data = $_POST;
        } elseif (isset($_POST['service_title'])) {
            $action = isset($_POST['service_id']) ? 'update_service' : 'add_service';
            $data = $_POST;
        }
    } else {
        // Log para debugging
        error_log('POST data: ' . print_r($_POST, true));
        error_log('JSON input: ' . print_r($input, true));
        echo json_encode(array('success' => false, 'error' => 'Acción no especificada', 'debug' => array('post' => $_POST, 'input' => $input)));
        exit;
    }
    
    switch ($action) {
        case 'add_portfolio':
            $result = addPortfolioItem(
                $data['title'],
                $data['description'],
                isset($data['image_url']) ? $data['image_url'] : '',
                isset($data['project_url']) ? $data['project_url'] : '',
                isset($data['technologies']) ? $data['technologies'] : '',
                isset($data['category']) ? $data['category'] : '',
                isset($data['featured']) ? 1 : 0
            );
            echo json_encode(array('success' => $result));
            exit;
            
        case 'update_portfolio':
            $result = updatePortfolioItem(
                $data['id'],
                $data['title'],
                $data['description'],
                isset($data['image_url']) ? $data['image_url'] : '',
                isset($data['project_url']) ? $data['project_url'] : '',
                isset($data['technologies']) ? $data['technologies'] : '',
                isset($data['category']) ? $data['category'] : '',
                isset($data['featured']) ? 1 : 0
            );
            echo json_encode(array('success' => $result));
            exit;
            
        case 'delete_portfolio':
            $result = deletePortfolioItem($data['id']);
            echo json_encode(array('success' => $result));
            exit;
            
        case 'add_service':
            $result = addService(
                $data['title'],
                $data['description'],
                isset($data['icon']) ? $data['icon'] : '',
                isset($data['price']) ? $data['price'] : '',
                isset($data['features']) ? $data['features'] : ''
            );
            echo json_encode(array('success' => $result));
            exit;
            
        case 'update_service':
            $result = updateService(
                $data['id'],
                $data['title'],
                $data['description'],
                isset($data['icon']) ? $data['icon'] : '',
                isset($data['price']) ? $data['price'] : '',
                isset($data['features']) ? $data['features'] : ''
            );
            echo json_encode(array('success' => $result));
            exit;
            
        case 'delete_service':
            $result = deleteService($data['id']);
            echo json_encode(array('success' => $result));
            exit;
            
        case 'update_content':
            $result = updateSiteContent(
                $data['section'],
                $data['title'],
                isset($data['subtitle']) ? $data['subtitle'] : '',
                $data['content'],
                isset($data['image_url']) ? $data['image_url'] : ''
            );
            echo json_encode(array('success' => $result));
            exit;
    }
}

// Manejar subida de archivos
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    header('Content-Type: application/json');
    
    $uploadDir = '../uploads/';
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $file = $_FILES['image'];
    $allowedTypes = array('image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/svg+xml');
    
    if (!in_array($file['type'], $allowedTypes)) {
        echo json_encode(array('success' => false, 'error' => 'Tipo de archivo no permitido'));
        exit;
    }
    
    if ($file['size'] > 5 * 1024 * 1024) { // 5MB
        echo json_encode(array('success' => false, 'error' => 'Archivo muy grande (máximo 5MB)'));
        exit;
    }
    
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '.' . $extension;
    $filepath = $uploadDir . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        echo json_encode(array('success' => true, 'imageUrl' => '/uploads/' . $filename));
    } else {
        echo json_encode(array('success' => false, 'error' => 'Error al subir archivo'));
    }
    exit;
}

$page = isset($_GET['page']) ? $_GET['page'] : 'overview';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración | MTTI03</title>
    <link rel="stylesheet" href="../css/admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="admin-page">
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>MTTI03</h2>
                <p>Admin Panel</p>
            </div>
            <nav class="sidebar-nav">
                <a href="?page=overview" class="nav-item <?php echo $page === 'overview' ? 'active' : ''; ?>">
                    <i class="fas fa-chart-line"></i>
                    <span>Resumen</span>
                </a>
                <a href="?page=content" class="nav-item <?php echo $page === 'content' ? 'active' : ''; ?>">
                    <i class="fas fa-edit"></i>
                    <span>Contenido</span>
                </a>
                <a href="?page=services" class="nav-item <?php echo $page === 'services' ? 'active' : ''; ?>">
                    <i class="fas fa-cogs"></i>
                    <span>Servicios</span>
                </a>
                <a href="?page=portfolio" class="nav-item <?php echo $page === 'portfolio' ? 'active' : ''; ?>">
                    <i class="fas fa-folder"></i>
                    <span>Portfolio</span>
                </a>
                <a href="../index.php" class="nav-item" target="_blank">
                    <i class="fas fa-external-link-alt"></i>
                    <span>Ver Sitio</span>
                </a>
                <a href="logout.php" class="nav-item logout">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Cerrar Sesión</span>
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="content-header">
                <h1>
                    <?php 
                    switch($page) {
                        case 'content': echo 'Gestión de Contenido'; break;
                        case 'services': echo 'Gestión de Servicios'; break;
                        case 'portfolio': echo 'Gestión de Portfolio'; break;
                        default: echo 'Resumen';
                    }
                    ?>
                </h1>
            </header>

            <div class="content-body">
                <?php
                switch ($page) {
                    case 'content':
                        include 'pages/content.php';
                        break;
                    case 'services':
                        include 'pages/services.php';
                        break;
                    case 'portfolio':
                        include 'pages/portfolio.php';
                        break;
                    default:
                        include 'pages/overview.php';
                }
                ?>
            </div>
        </main>
    </div>

    <script>
        // Configuración para el admin
        window.adminConfig = {
            apiUrl: 'dashboard.php',
            uploadUrl: 'dashboard.php'
        };
    </script>
    <script src="../js/admin.js"></script>
</body>
</html>