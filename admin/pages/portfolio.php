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
                $image_url = !empty($_POST['image_url']) ? $_POST['image_url'] : '';
                $project_url = !empty($_POST['project_url']) ? $_POST['project_url'] : '';
                $technologies = !empty($_POST['technologies']) ? $_POST['technologies'] : '';
                $category = !empty($_POST['category']) ? $_POST['category'] : '';
                $featured = !empty($_POST['featured']) ? 1 : 0;
                
                if (!empty($title) && !empty($description) && addPortfolioItem($title, $description, $image_url, $project_url, $technologies, $category, $featured)) {
                    $message = 'Proyecto agregado correctamente';
                    $message_type = 'success';
                } else {
                    $message = 'Error al agregar el proyecto';
                    $message_type = 'error';
                }
                break;
                
            case 'edit':
                $id = !empty($_POST['id']) ? (int)$_POST['id'] : 0;
                $title = !empty($_POST['title']) ? $_POST['title'] : '';
                $description = !empty($_POST['description']) ? $_POST['description'] : '';
                $image_url = !empty($_POST['image_url']) ? $_POST['image_url'] : '';
                $project_url = !empty($_POST['project_url']) ? $_POST['project_url'] : '';
                $technologies = !empty($_POST['technologies']) ? $_POST['technologies'] : '';
                $category = !empty($_POST['category']) ? $_POST['category'] : '';
                $featured = !empty($_POST['featured']) ? 1 : 0;
                
                if ($id > 0 && !empty($title) && updatePortfolioItem($id, $title, $description, $image_url, $project_url, $technologies, $category, $featured)) {
                    $message = 'Proyecto actualizado correctamente';
                    $message_type = 'success';
                } else {
                    $message = 'Error al actualizar el proyecto';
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

// Eliminar proyecto
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if (deletePortfolioItem($id)) {
        $message = 'Proyecto eliminado correctamente';
        $message_type = 'success';
    } else {
        $message = 'Error al eliminar el proyecto';
        $message_type = 'error';
    }
}

// Obtener proyecto para editar
$editProject = null;
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $db = new Database();
    $conn = $db->getConnection();
    $stmt = $conn->prepare("SELECT * FROM portfolio WHERE id = ?");
    $stmt->bindValue(1, $editId);
    $result = $stmt->execute();
    $editProject = $result->fetchArray(SQLITE3_ASSOC);
}

$portfolio = getAllPortfolio();
?>

<?php if ($message): ?>
    <div class="<?php echo $message_type === 'success' ? 'success-message' : 'error-message'; ?>" style="margin-bottom: 2rem;">
        <?php echo htmlspecialchars($message); ?>
    </div>
<?php endif; ?>

<!-- Formulario para agregar/editar proyecto -->
<div class="admin-card">
    <h3><?php echo $editProject ? 'Editar Proyecto' : 'Agregar Nuevo Proyecto'; ?></h3>
    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="action" value="<?php echo $editProject ? 'edit' : 'add'; ?>">
        <?php if ($editProject): ?>
            <input type="hidden" name="id" value="<?php echo $editProject['id']; ?>">
        <?php endif; ?>
        
        <div class="form-grid">
            <div class="form-group">
                <label for="title">Título del Proyecto</label>
                <input type="text" id="title" name="title" value="<?php echo $editProject ? htmlspecialchars($editProject['title']) : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="category">Categoría</label>
                <select id="category" name="category">
                    <option value="">Seleccionar categoría</option>
                    <option value="web" <?php echo ($editProject && $editProject['category'] === 'web') ? 'selected' : ''; ?>>Desarrollo Web</option>
                    <option value="mobile" <?php echo ($editProject && $editProject['category'] === 'mobile') ? 'selected' : ''; ?>>Aplicación Móvil</option>
                    <option value="ecommerce" <?php echo ($editProject && $editProject['category'] === 'ecommerce') ? 'selected' : ''; ?>>E-commerce</option>
                    <option value="design" <?php echo ($editProject && $editProject['category'] === 'design') ? 'selected' : ''; ?>>Diseño</option>
                    <option value="other" <?php echo ($editProject && $editProject['category'] === 'other') ? 'selected' : ''; ?>>Otro</option>
                </select>
            </div>
        </div>
        
        <div class="form-group">
            <label for="description">Descripción</label>
            <textarea id="description" name="description" required><?php echo $editProject ? htmlspecialchars($editProject['description']) : ''; ?></textarea>
        </div>
        
        <div class="form-grid">
            <div class="form-group">
                <label for="image_url">URL de Imagen</label>
                <input type="url" id="image_url" name="image_url" value="<?php echo $editProject ? htmlspecialchars($editProject['image_url']) : ''; ?>" placeholder="https://example.com/image.jpg">
            </div>
            <div class="form-group">
                <label for="project_url">URL del Proyecto</label>
                <input type="url" id="project_url" name="project_url" value="<?php echo $editProject ? htmlspecialchars($editProject['project_url']) : ''; ?>">
            </div>
        </div>
        
        <div class="form-group">
            <label for="technologies">Tecnologías Utilizadas</label>
            <input type="text" id="technologies" name="technologies" value="<?php echo $editProject ? htmlspecialchars($editProject['technologies']) : ''; ?>" placeholder="React, Node.js, MongoDB">
        </div>
        
        <div class="form-group">
            <label>
                <input type="checkbox" name="featured" <?php echo ($editProject && $editProject['featured']) ? 'checked' : ''; ?>> 
                Proyecto destacado
            </label>
        </div>
        
        <div class="form-group">
            <button type="submit" class="btn btn-primary">
                <?php echo $editProject ? 'Actualizar Proyecto' : 'Agregar Proyecto'; ?>
            </button>
            <?php if ($editProject): ?>
                <a href="?page=portfolio" class="btn btn-outline" style="margin-left: 1rem;">Cancelar</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Lista de proyectos -->
<div class="admin-card">
    <h3>Proyectos en Portfolio</h3>
    
    <?php if (!empty($portfolio)): ?>
        <div class="portfolio-list">
            <?php foreach ($portfolio as $project): ?>
            <div class="portfolio-item">
                <div class="portfolio-image-admin">
                    <?php if (isset($project['image_url']) && !empty($project['image_url'])): ?>
                        <img src="<?php echo htmlspecialchars($project['image_url']); ?>" 
                             alt="<?php echo htmlspecialchars($project['title']); ?>">
                    <?php else: ?>
                        <div class="portfolio-placeholder">
                            <span><?php echo htmlspecialchars($project['title']); ?></span>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="item-info">
                    <h4><?php echo htmlspecialchars($project['title']); ?></h4>
                    <p><?php echo htmlspecialchars(substr($project['description'], 0, 100)); ?>...</p>
                    
                    <?php if (isset($project['technologies']) && !empty($project['technologies'])): ?>
                        <div class="item-tech">
                            <strong>Tecnologías:</strong> <?php echo htmlspecialchars($project['technologies']); ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (isset($project['category']) && !empty($project['category'])): ?>
                        <div class="item-tech">
                            <strong>Categoría:</strong> <?php echo htmlspecialchars($project['category']); ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (isset($project['featured']) && $project['featured']): ?>
                        <div class="item-price">⭐ Destacado</div>
                    <?php endif; ?>
                </div>
                
                <div class="item-actions">
                    <a href="?page=portfolio&edit=<?php echo $project['id']; ?>" class="btn btn-sm btn-outline">
                        Editar
                    </a>
                    <a href="?page=portfolio&delete=<?php echo $project['id']; ?>" 
                       class="btn btn-sm btn-danger" 
                       onclick="return confirm('¿Estás seguro de eliminar este proyecto?')">
                        Eliminar
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <p>No hay proyectos en el portfolio aún.</p>
        </div>
    <?php endif; ?>
</div>