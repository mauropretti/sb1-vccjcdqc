<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function requireLogin() {
    if (!isLoggedIn()) {
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            // AJAX request
            header('Content-Type: application/json');
            http_response_code(401);
            echo json_encode(array('error' => 'No autorizado', 'redirect' => '/admin/login.php'));
            exit;
        } else {
            // Regular request
            header('Location: login.php');
            exit;
        }
    }
}

function login($username, $password) {
    try {
        $db = new Database();
        $conn = $db->getConnection();
        
        if (!$conn) {
            return false;
        }
        
        $stmt = $conn->prepare("SELECT id, password FROM admin_users WHERE username = ?");
        if (!$stmt) {
            return false;
        }
        
        $stmt->bindValue(1, $username, SQLITE3_TEXT);
        $result = $stmt->execute();
        
        if (!$result) {
            return false;
        }
        
        $user = $result->fetchArray(SQLITE3_ASSOC);
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_username'] = $username;
            return true;
        }
        
        return false;
        
    } catch (Exception $e) {
        error_log("Error en login: " . $e->getMessage());
        return false;
    }
}

function logout() {
    session_destroy();
    header('Location: login.php');
    exit;
}
?>