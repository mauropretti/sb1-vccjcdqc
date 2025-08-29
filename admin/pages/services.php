<?php
$message = '';
$message_type = '';

// Manejar formularios
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $title = !empty($_POST['title']) ? $_POST['title'] : '';
                $description = !empty($_POST['description']) ? $_POST['description'] : '';
                $icon = !empty($_POST['icon']) ? $_POST['icon'] : '';
                $price = !empty($_POST['price']) ? $_POST['price'] : '';
                $features = !empty($_POST['features']) ? $_POST['features'] : '';
                
                if (!empty($title) && !empty($description) && addService($title, $description, $icon, $price, $features)) {
                    $message = 'Servicio agregado correctamente';
                    $message_type = 'success';
                } else {
                    $message = 'Error al agregar el servicio';
                    $message_type = 'error';
                }
                break;
                
            case 'edit':
                $id = !empty($_POST['id']) ? (int)$_POST['id'] : 0;
                $title = !empty($_POST['title']) ? $_POST['title'] : '';
                $description = !empty($_POST['description']) ? $_POST['description'] : '';
                $icon = !empty($_POST['icon']) ? $_POST['icon'] : '';
                $price = !empty($_POST['price']) ? $_POST['price'] : '';
                $features = !empty($_POST['features']) ? $_POST['features'] : '';
                
                if ($id > 0 && !empty($title) && updateService($id, $title, $description, $icon, $price, $features)) {
                    $message = 'Servicio actualizado correctamente';
                    $message_type = 'success';
                } else {
                    $message = 'Error al actualizar el servicio';
                    $message_type = 'error';
                }
                break;
        }
    } else {
        $message = 'Acción no especificada en el formulario';
        $message_type = 'error';
        error_log('POST data sin action: ' . print_r($_POST, true));
    }
}

// Eliminar servicio
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if (deleteService($id)) {
        $message = 'Servicio eliminado correctamente';
        $message_type = 'success';
    } else {
        $message = 'Error al eliminar el servicio';
        $message_type = 'error';
    }
}

// Obtener servicio para editar
$editService = null;
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $db = new Database();
    $conn = $db->getConnection();
    $stmt = $conn->prepare("SELECT * FROM services WHERE id = ?");
    $stmt->bindValue(1, $editId);
    $result = $stmt->execute();
    $editService = $result->fetchArray(SQLITE3_ASSOC);
}

$services = getAllServices();
?>

<?php if ($message): ?>
    <div class="<?php echo $message_type === 'success' ? 'success-message' : 'error-message'; ?>" style="margin-bottom: 2rem;">
        <?php echo htmlspecialchars($message); ?>
    </div>
<?php endif; ?>

<!-- Formulario para agregar/editar servicio -->
<div class="admin-card">
    <h3><?php echo $editService ? 'Editar Servicio' : 'Agregar Nuevo Servicio'; ?></h3>
    <form method="POST">
        <input type="hidden" name="action" value="<?php echo $editService ? 'edit' : 'add'; ?>">
        <?php if ($editService): ?>
            <input type="hidden" name="id" value="<?php echo $editService['id']; ?>">
        <?php endif; ?>
        
        <div class="form-grid">
            <div class="form-group">
                <label for="title">Título del Servicio</label>
                <input type="text" id="title" name="title" value="<?php echo $editService ? htmlspecialchars($editService['title']) : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="icon">Icono (emoji o símbolo)</label>
                <input type="text" id="icon" name="icon" value="<?php echo $editService ? htmlspecialchars($editService['icon']) : ''; ?>" placeholder="🚀">
            </div>
        </div>
        
        <div class="form-group">
            <label for="description">Descripción</label>
            <textarea id="description" name="description" required><?php echo $editService ? htmlspecialchars($editService['description']) : ''; ?></textarea>
        </div>
        
        <div class="form-grid">
            <div class="form-group">
                <label for="price">Precio</label>
                <input type="text" id="price" name="price" value="<?php echo $editService ? htmlspecialchars($editService['price']) : ''; ?>" placeholder="Desde $999">
            </div>
            <div class="form-group">
                <label for="features">Características (separadas por coma)</label>
                <input type="text" id="features" name="features" value="<?php echo $editService ? htmlspecialchars($editService['features']) : ''; ?>" placeholder="Diseño responsive,SEO optimizado">
            </div>
        </div>
        
        <div class="form-group">
            <button type="submit" class="btn btn-primary">
                <?php echo $editService ? 'Actualizar Servicio' : 'Agregar Servicio'; ?>
            </button>
            <?php if ($editService): ?>
                <a href="?page=services" class="btn btn-outline" style="margin-left: 1rem;">Cancelar</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Lista de servicios -->
<div class="admin-card">
    <h3>Servicios Existentes</h3>
    
    <?php if (!empty($services)): ?>
        <div class="services-list">
            <?php foreach ($services as $service): ?>
            <div class="service-item">
                <div class="item-info">
                    <h4><?php echo isset($service['icon']) ? htmlspecialchars($service['icon']) : '⚡'; ?> <?php echo htmlspecialchars($service['title']); ?></h4>
                    <p><?php echo htmlspecialchars($service['description']); ?></p>
                    
                    <?php if (isset($service['price']) && !empty($service['price'])): ?>
                        <div class="item-price"><?php echo htmlspecialchars($service['price']); ?></div>
                    <?php endif; ?>
                    
                    <?php if (isset($service['features']) && !empty($service['features'])): ?>
                        <div class="item-tech">
                            <strong>Características:</strong> <?php echo htmlspecialchars($service['features']); ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="item-actions">
                    <a href="?page=services&edit=<?php echo $service['id']; ?>" class="btn btn-sm btn-outline">
                        Editar
                    </a>
                    <a href="?page=services&delete=<?php echo $service['id']; ?>" 
                       class="btn btn-sm btn-danger" 
                       onclick="return confirm('¿Estás seguro de eliminar este servicio?')">
                        Eliminar
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <p>No hay servicios registrados aún.</p>
        </div>
    <?php endif; ?>
</div>