<?php
$services_count = countServices();
$portfolio_count = countPortfolio();
$content_sections = countContent();
?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-cogs"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $services_count; ?></h3>
            <p>Servicios Activos</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-folder"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $portfolio_count; ?></h3>
            <p>Proyectos en Portfolio</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-edit"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $content_sections; ?></h3>
            <p>Secciones de Contenido</p>
        </div>
    </div>
</div>

<div class="welcome-card">
    <h2>Bienvenido al Panel de Administración</h2>
    <p>Desde aquí puedes gestionar todo el contenido de tu sitio web MTTI03.com</p>
    
    <div class="quick-actions">
        <a href="?page=content" class="btn btn-outline">
            <i class="fas fa-edit"></i>
            Editar Contenido
        </a>
        <a href="?page=services" class="btn btn-outline">
            <i class="fas fa-cogs"></i>
            Gestionar Servicios
        </a>
        <a href="?page=portfolio" class="btn btn-outline">
            <i class="fas fa-folder"></i>
            Actualizar Portfolio
        </a>
    </div>
    
    <div style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid var(--admin-gray-200);">
        <h4 style="margin-bottom: 1rem; color: var(--admin-gray-700);">Información del Sistema:</h4>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; font-size: 0.9rem;">
            <div>
                <strong>Versión PHP:</strong> <?php echo phpversion(); ?>
            </div>
            <div>
                <strong>Base de Datos:</strong> SQLite
            </div>
            <div>
                <strong>Última actualización:</strong> <?php echo date('d/m/Y H:i:s'); ?>
            </div>
            <div>
                <strong>Estado:</strong> <span style="color: var(--admin-success);">● Activo</span>
            </div>
        </div>
    </div>
</div>