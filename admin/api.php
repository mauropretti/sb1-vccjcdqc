<?php
// Configurar manejo de errores
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Headers para JSON
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Manejar preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Iniciar sesión
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Verificar autenticación
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(401);
    echo json_encode(array('error' => 'No autorizado'));
    exit;
}

// Incluir archivos necesarios
require_once '../config/database.php';
require_once '../includes/functions.php';

$method = $_SERVER['REQUEST_METHOD'];
$request_uri = $_SERVER['REQUEST_URI'];

// Extraer la ruta después de /admin/api.php
$path = str_replace('/admin/api.php', '', $request_uri);
$path = parse_url($path, PHP_URL_PATH);
if (empty($path)) {
    $path = '/';
}

try {
    switch ($method) {
        case 'GET':
            handleGet($path);
            break;
        case 'POST':
            handlePost($path);
            break;
        case 'PUT':
            handlePut($path);
            break;
        case 'DELETE':
            handleDelete($path);
            break;
        default:
            http_response_code(405);
            echo json_encode(array('error' => 'Método no permitido'));
    }
} catch (Exception $e) {
    error_log("Error en API: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(array('error' => 'Error interno del servidor'));
}

function handleGet($path) {
    try {
        switch ($path) {
            case '/stats':
                $stats = array(
                    'services' => countServices(),
                    'portfolio' => countPortfolio(),
                    'content' => countContent()
                );
                echo json_encode($stats);
                break;
                
            case '/services':
                $services = getAllServices();
                echo json_encode($services ? $services : array());
                break;
                
            case '/portfolio':
                $portfolio = getAllPortfolio();
                echo json_encode($portfolio ? $portfolio : array());
                break;
                
            case '/content/hero':
                $content = getSiteContent('hero');
                echo json_encode($content ? array($content) : array());
                break;
                
            case '/content/about':
                $content = getSiteContent('about');
                echo json_encode($content ? array($content) : array());
                break;
                
            case '/content/contact':
                $content = getSiteContent('contact');
                echo json_encode($content ? array($content) : array());
                break;
                
            default:
                http_response_code(404);
                echo json_encode(array('error' => 'Endpoint no encontrado'));
        }
    } catch (Exception $e) {
        error_log("Error en GET: " . $e->getMessage());
        echo json_encode(array('error' => 'Error obteniendo datos'));
    }
}

function handlePost($path) {
    try {
        // Manejar subida de archivos
        if (isset($_FILES['image'])) {
            handleFileUpload();
            return;
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        if (!$data) {
            echo json_encode(array('success' => false, 'error' => 'Datos inválidos'));
            return;
        }
        
        switch ($path) {
            case '/services':
                $result = addService(
                    $data['title'],
                    $data['description'],
                    isset($data['icon']) ? $data['icon'] : '',
                    isset($data['price']) ? $data['price'] : '',
                    isset($data['features']) ? $data['features'] : ''
                );
                echo json_encode(array('success' => $result));
                break;
                
            case '/portfolio':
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
                break;
                
            case '/content':
                $result = updateSiteContent(
                    $data['section'],
                    $data['title'],
                    isset($data['subtitle']) ? $data['subtitle'] : '',
                    $data['content'],
                    isset($data['image_url']) ? $data['image_url'] : ''
                );
                echo json_encode(array('success' => $result));
                break;
                
            default:
                http_response_code(404);
                echo json_encode(array('error' => 'Endpoint no encontrado'));
        }
    } catch (Exception $e) {
        error_log("Error en POST: " . $e->getMessage());
        echo json_encode(array('success' => false, 'error' => 'Error procesando solicitud'));
    }
}

function handlePut($path) {
    try {
        $data = json_decode(file_get_contents('php://input'), true);
        if (!$data) {
            echo json_encode(array('success' => false, 'error' => 'Datos inválidos'));
            return;
        }
        
        if (preg_match('/^\/services\/(\d+)$/', $path, $matches)) {
            $id = $matches[1];
            $result = updateService(
                $id,
                $data['title'],
                $data['description'],
                isset($data['icon']) ? $data['icon'] : '',
                isset($data['price']) ? $data['price'] : '',
                isset($data['features']) ? $data['features'] : ''
            );
            echo json_encode(array('success' => $result));
        } elseif (preg_match('/^\/portfolio\/(\d+)$/', $path, $matches)) {
            $id = $matches[1];
            $result = updatePortfolioItem(
                $id,
                $data['title'],
                $data['description'],
                isset($data['image_url']) ? $data['image_url'] : '',
                isset($data['project_url']) ? $data['project_url'] : '',
                isset($data['technologies']) ? $data['technologies'] : '',
                isset($data['category']) ? $data['category'] : '',
                isset($data['featured']) ? 1 : 0
            );
            echo json_encode(array('success' => $result));
        } else {
            http_response_code(404);
            echo json_encode(array('error' => 'Endpoint no encontrado'));
        }
    } catch (Exception $e) {
        error_log("Error en PUT: " . $e->getMessage());
        echo json_encode(array('success' => false, 'error' => 'Error actualizando datos'));
    }
}

function handleDelete($path) {
    try {
        if (preg_match('/^\/services\/(\d+)$/', $path, $matches)) {
            $id = $matches[1];
            $result = deleteService($id);
            echo json_encode(array('success' => $result));
        } elseif (preg_match('/^\/portfolio\/(\d+)$/', $path, $matches)) {
            $id = $matches[1];
            $result = deletePortfolioItem($id);
            echo json_encode(array('success' => $result));
        } else {
            http_response_code(404);
            echo json_encode(array('error' => 'Endpoint no encontrado'));
        }
    } catch (Exception $e) {
        error_log("Error en DELETE: " . $e->getMessage());
        echo json_encode(array('success' => false, 'error' => 'Error eliminando datos'));
    }
}

function handleFileUpload() {
    try {
        if (!isset($_FILES['image'])) {
            echo json_encode(array('success' => false, 'error' => 'No se recibió archivo'));
            return;
        }
        
        $uploadDir = '../uploads/';
        if (!file_exists($uploadDir)) {
            if (!mkdir($uploadDir, 0755, true)) {
                echo json_encode(array('success' => false, 'error' => 'No se pudo crear directorio de uploads'));
                return;
            }
        }
        
        $file = $_FILES['image'];
        $allowedTypes = array('image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/svg+xml');
        
        if (!in_array($file['type'], $allowedTypes)) {
            echo json_encode(array('success' => false, 'error' => 'Tipo de archivo no permitido'));
            return;
        }
        
        if ($file['size'] > 5 * 1024 * 1024) { // 5MB
            echo json_encode(array('success' => false, 'error' => 'Archivo muy grande (máximo 5MB)'));
            return;
        }
        
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '.' . $extension;
        $filepath = $uploadDir . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            echo json_encode(array('success' => true, 'imageUrl' => '/uploads/' . $filename));
        } else {
            echo json_encode(array('success' => false, 'error' => 'Error al subir archivo'));
        }
    } catch (Exception $e) {
        error_log("Error en upload: " . $e->getMessage());
        echo json_encode(array('success' => false, 'error' => 'Error procesando archivo'));
    }
}
?>