<?php
require_once __DIR__ . '/../config/database.php';

function getSiteContent($section) {
    try {
        $db = new Database();
        $conn = $db->getConnection();
        
        if (!$conn) {
            error_log("Error: No se pudo conectar a la base de datos");
            return array();
        }
        
        $stmt = $conn->prepare("SELECT * FROM site_content WHERE section = ? LIMIT 1");
        if (!$stmt) {
            error_log("Error preparando consulta getSiteContent");
            return array();
        }
        
        $stmt->bindValue(1, $section, SQLITE3_TEXT);
        $result = $stmt->execute();
        
        if (!$result) {
            error_log("Error ejecutando consulta getSiteContent");
            return array();
        }
        
        $row = $result->fetchArray(SQLITE3_ASSOC);
        return $row ? $row : array();
        
    } catch (Exception $e) {
        error_log("Error en getSiteContent: " . $e->getMessage());
        return array();
    }
}

function getServices() {
    try {
        $db = new Database();
        $conn = $db->getConnection();
        
        if (!$conn) {
            return array();
        }
        
        $result = $conn->query("SELECT * FROM services WHERE active = 1 ORDER BY order_position ASC, id ASC");
        if (!$result) {
            return array();
        }
        
        $services = array();
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $services[] = $row;
        }
        
        return $services;
        
    } catch (Exception $e) {
        error_log("Error en getServices: " . $e->getMessage());
        return array();
    }
}

function getPortfolio() {
    try {
        $db = new Database();
        $conn = $db->getConnection();
        
        if (!$conn) {
            return array();
        }
        
        $result = $conn->query("SELECT * FROM portfolio WHERE active = 1 ORDER BY featured DESC, order_position ASC, created_at DESC");
        if (!$result) {
            return array();
        }
        
        $portfolio = array();
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $portfolio[] = $row;
        }
        
        return $portfolio;
        
    } catch (Exception $e) {
        error_log("Error en getPortfolio: " . $e->getMessage());
        return array();
    }
}

function getAllPortfolio() {
    return getPortfolio();
}

function getAllServices() {
    return getServices();
}

function updateSiteContent($section, $title, $subtitle = '', $content = '', $image_url = '') {
    try {
        $db = new Database();
        $conn = $db->getConnection();
        
        if (!$conn) {
            return false;
        }
        
        $stmt = $conn->prepare("
            INSERT OR REPLACE INTO site_content (section, title, subtitle, content, image_url, updated_at) 
            VALUES (?, ?, ?, ?, ?, datetime('now'))
        ");
        
        if (!$stmt) {
            return false;
        }
        
        $stmt->bindValue(1, $section, SQLITE3_TEXT);
        $stmt->bindValue(2, $title, SQLITE3_TEXT);
        $stmt->bindValue(3, $subtitle, SQLITE3_TEXT);
        $stmt->bindValue(4, $content, SQLITE3_TEXT);
        $stmt->bindValue(5, $image_url, SQLITE3_TEXT);
        
        return $stmt->execute();
        
    } catch (Exception $e) {
        error_log("Error en updateSiteContent: " . $e->getMessage());
        return false;
    }
}

function addService($title, $description, $icon = '', $price = '', $features = '') {
    try {
        $db = new Database();
        $conn = $db->getConnection();
        
        if (!$conn) {
            return false;
        }
        
        // Obtener siguiente posición
        $maxPosition = $conn->querySingle("SELECT MAX(order_position) FROM services");
        $nextPosition = ($maxPosition ? $maxPosition : 0) + 1;
        
        $stmt = $conn->prepare("
            INSERT INTO services (title, description, icon, price, features, order_position, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, datetime('now'))
        ");
        
        if (!$stmt) {
            return false;
        }
        
        $stmt->bindValue(1, $title, SQLITE3_TEXT);
        $stmt->bindValue(2, $description, SQLITE3_TEXT);
        $stmt->bindValue(3, $icon, SQLITE3_TEXT);
        $stmt->bindValue(4, $price, SQLITE3_TEXT);
        $stmt->bindValue(5, $features, SQLITE3_TEXT);
        $stmt->bindValue(6, $nextPosition, SQLITE3_INTEGER);
        
        return $stmt->execute();
        
    } catch (Exception $e) {
        error_log("Error en addService: " . $e->getMessage());
        return false;
    }
}

function updateService($id, $title, $description, $icon = '', $price = '', $features = '') {
    try {
        $db = new Database();
        $conn = $db->getConnection();
        
        if (!$conn) {
            return false;
        }
        
        $stmt = $conn->prepare("
            UPDATE services 
            SET title = ?, description = ?, icon = ?, price = ?, features = ?, updated_at = datetime('now')
            WHERE id = ?
        ");
        
        if (!$stmt) {
            return false;
        }
        
        $stmt->bindValue(1, $title, SQLITE3_TEXT);
        $stmt->bindValue(2, $description, SQLITE3_TEXT);
        $stmt->bindValue(3, $icon, SQLITE3_TEXT);
        $stmt->bindValue(4, $price, SQLITE3_TEXT);
        $stmt->bindValue(5, $features, SQLITE3_TEXT);
        $stmt->bindValue(6, $id, SQLITE3_INTEGER);
        
        return $stmt->execute();
        
    } catch (Exception $e) {
        error_log("Error en updateService: " . $e->getMessage());
        return false;
    }
}

function deleteService($id) {
    try {
        $db = new Database();
        $conn = $db->getConnection();
        
        if (!$conn) {
            return false;
        }
        
        $stmt = $conn->prepare("UPDATE services SET active = 0 WHERE id = ?");
        if (!$stmt) {
            return false;
        }
        
        $stmt->bindValue(1, $id, SQLITE3_INTEGER);
        return $stmt->execute();
        
    } catch (Exception $e) {
        error_log("Error en deleteService: " . $e->getMessage());
        return false;
    }
}

function addPortfolioItem($title, $description, $image_url = '', $project_url = '', $technologies = '', $category = '', $featured = 0) {
    try {
        $db = new Database();
        $conn = $db->getConnection();
        
        if (!$conn) {
            return false;
        }
        
        // Obtener siguiente posición
        $maxPosition = $conn->querySingle("SELECT MAX(order_position) FROM portfolio");
        $nextPosition = ($maxPosition ? $maxPosition : 0) + 1;
        
        $stmt = $conn->prepare("
            INSERT INTO portfolio (title, description, image_url, project_url, technologies, category, featured, order_position, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, datetime('now'))
        ");
        
        if (!$stmt) {
            return false;
        }
        
        $stmt->bindValue(1, $title, SQLITE3_TEXT);
        $stmt->bindValue(2, $description, SQLITE3_TEXT);
        $stmt->bindValue(3, $image_url, SQLITE3_TEXT);
        $stmt->bindValue(4, $project_url, SQLITE3_TEXT);
        $stmt->bindValue(5, $technologies, SQLITE3_TEXT);
        $stmt->bindValue(6, $category, SQLITE3_TEXT);
        $stmt->bindValue(7, $featured, SQLITE3_INTEGER);
        $stmt->bindValue(8, $nextPosition, SQLITE3_INTEGER);
        
        return $stmt->execute();
        
    } catch (Exception $e) {
        error_log("Error en addPortfolioItem: " . $e->getMessage());
        return false;
    }
}

function updatePortfolioItem($id, $title, $description, $image_url = '', $project_url = '', $technologies = '', $category = '', $featured = 0) {
    try {
        $db = new Database();
        $conn = $db->getConnection();
        
        if (!$conn) {
            return false;
        }
        
        $stmt = $conn->prepare("
            UPDATE portfolio 
            SET title = ?, description = ?, image_url = ?, project_url = ?, technologies = ?, category = ?, featured = ?
            WHERE id = ?
        ");
        
        if (!$stmt) {
            return false;
        }
        
        $stmt->bindValue(1, $title, SQLITE3_TEXT);
        $stmt->bindValue(2, $description, SQLITE3_TEXT);
        $stmt->bindValue(3, $image_url, SQLITE3_TEXT);
        $stmt->bindValue(4, $project_url, SQLITE3_TEXT);
        $stmt->bindValue(5, $technologies, SQLITE3_TEXT);
        $stmt->bindValue(6, $category, SQLITE3_TEXT);
        $stmt->bindValue(7, $featured, SQLITE3_INTEGER);
        $stmt->bindValue(8, $id, SQLITE3_INTEGER);
        
        return $stmt->execute();
        
    } catch (Exception $e) {
        error_log("Error en updatePortfolioItem: " . $e->getMessage());
        return false;
    }
}

function deletePortfolioItem($id) {
    try {
        $db = new Database();
        $conn = $db->getConnection();
        
        if (!$conn) {
            return false;
        }
        
        $stmt = $conn->prepare("UPDATE portfolio SET active = 0 WHERE id = ?");
        if (!$stmt) {
            return false;
        }
        
        $stmt->bindValue(1, $id, SQLITE3_INTEGER);
        return $stmt->execute();
        
    } catch (Exception $e) {
        error_log("Error en deletePortfolioItem: " . $e->getMessage());
        return false;
    }
}

function countServices() {
    try {
        $db = new Database();
        $conn = $db->getConnection();
        
        if (!$conn) {
            return 0;
        }
        
        $count = $conn->querySingle("SELECT COUNT(*) FROM services WHERE active = 1");
        return $count ? $count : 0;
        
    } catch (Exception $e) {
        error_log("Error en countServices: " . $e->getMessage());
        return 0;
    }
}

function countPortfolio() {
    try {
        $db = new Database();
        $conn = $db->getConnection();
        
        if (!$conn) {
            return 0;
        }
        
        $count = $conn->querySingle("SELECT COUNT(*) FROM portfolio WHERE active = 1");
        return $count ? $count : 0;
        
    } catch (Exception $e) {
        error_log("Error en countPortfolio: " . $e->getMessage());
        return 0;
    }
}

function countContent() {
    try {
        $db = new Database();
        $conn = $db->getConnection();
        
        if (!$conn) {
            return 0;
        }
        
        $count = $conn->querySingle("SELECT COUNT(*) FROM site_content");
        return $count ? $count : 0;
        
    } catch (Exception $e) {
        error_log("Error en countContent: " . $e->getMessage());
        return 0;
    }
}
?>