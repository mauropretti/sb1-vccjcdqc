<?php
$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $section = !empty($_POST['section']) ? $_POST['section'] : '';
    $title = !empty($_POST['title']) ? $_POST['title'] : '';
    $subtitle = !empty($_POST['subtitle']) ? $_POST['subtitle'] : '';
    $content = !empty($_POST['content']) ? $_POST['content'] : '';
    $image_url = !empty($_POST['image_url']) ? $_POST['image_url'] : '';
    
    if (!empty($section)) {
        if (updateSiteContent($section, $title, $subtitle, $content, $image_url)) {
            $message = 'Contenido actualizado correctamente';
            $message_type = 'success';
        } else {
            $message = 'Error al actualizar el contenido';
            $message_type = 'error';
        }
    } else {
        $message = 'Sección no especificada';
        $message_type = 'error';
    }
}

$hero = getSiteContent('hero');
$about = getSiteContent('about');
$contact = getSiteContent('contact');
?>

<?php if ($message): ?>
    <div class="<?php echo $message_type === 'success' ? 'success-message' : 'error-message'; ?>" style="margin-bottom: 2rem;">
        <?php echo htmlspecialchars($message); ?>
    </div>
<?php endif; ?>

<div class="admin-card">
    <h3>Sección Hero (Inicio)</h3>
    <form method="POST">
        <input type="hidden" name="section" value="hero">
        
        <div class="form-grid">
            <div class="form-group">
                <label for="hero_title">Título Principal</label>
                <input type="text" id="hero_title" name="title" value="<?php echo isset($hero['title']) ? htmlspecialchars($hero['title']) : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="hero_subtitle">Subtítulo</label>
                <input type="text" id="hero_subtitle" name="subtitle" value="<?php echo isset($hero['subtitle']) ? htmlspecialchars($hero['subtitle']) : ''; ?>">
            </div>
        </div>
        
        <div class="form-group">
            <label for="hero_content">Descripción</label>
            <textarea id="hero_content" name="content"><?php echo isset($hero['content']) ? htmlspecialchars($hero['content']) : ''; ?></textarea>
        </div>
        
        <button type="submit" class="btn btn-primary">Actualizar Hero</button>
    </form>
</div>

<div class="admin-card">
    <h3>Sección Sobre Nosotros</h3>
    <form method="POST">
        <input type="hidden" name="section" value="about">
        
        <div class="form-grid">
            <div class="form-group">
                <label for="about_title">Título</label>
                <input type="text" id="about_title" name="title" value="<?php echo isset($about['title']) ? htmlspecialchars($about['title']) : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="about_subtitle">Subtítulo</label>
                <input type="text" id="about_subtitle" name="subtitle" value="<?php echo isset($about['subtitle']) ? htmlspecialchars($about['subtitle']) : ''; ?>">
            </div>
        </div>
        
        <div class="form-group">
            <label for="about_content">Contenido</label>
            <textarea id="about_content" name="content"><?php echo isset($about['content']) ? htmlspecialchars($about['content']) : ''; ?></textarea>
        </div>
        
        <button type="submit" class="btn btn-primary">Actualizar Sobre Nosotros</button>
    </form>
</div>

<div class="admin-card">
    <h3>Sección Contacto</h3>
    <form method="POST">
        <input type="hidden" name="section" value="contact">
        
        <div class="form-grid">
            <div class="form-group">
                <label for="contact_title">Título</label>
                <input type="text" id="contact_title" name="title" value="<?php echo isset($contact['title']) ? htmlspecialchars($contact['title']) : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="contact_subtitle">Subtítulo</label>
                <input type="text" id="contact_subtitle" name="subtitle" value="<?php echo isset($contact['subtitle']) ? htmlspecialchars($contact['subtitle']) : ''; ?>">
            </div>
        </div>
        
        <div class="form-group">
            <label for="contact_content">Contenido</label>
            <textarea id="contact_content" name="content"><?php echo isset($contact['content']) ? htmlspecialchars($contact['content']) : ''; ?></textarea>
        </div>
        
        <button type="submit" class="btn btn-primary">Actualizar Contacto</button>
    </form>
</div>