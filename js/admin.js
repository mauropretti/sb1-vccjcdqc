// MTTI03 Admin Panel JavaScript
document.addEventListener('DOMContentLoaded', function() {
    
    // Configuración
    const config = {
        apiUrl: '/admin/api',
        currentSection: 'overview'
    };
    
    // Estado de la aplicación
    const state = {
        user: null,
        data: {
            services: [],
            portfolio: [],
            content: {}
        }
    };
    
    // Inicialización
    init();
    
    function init() {
        setupNavigation();
        setupTabs();
        setupForms();
        loadInitialData();
        setupEventListeners();
    }
    
    // Configurar navegación
    function setupNavigation() {
        const navItems = document.querySelectorAll('.nav-item[data-section]');
        const sections = document.querySelectorAll('.section');
        const pageTitle = document.getElementById('page-title');
        const saveBtn = document.getElementById('save-btn');
        
        navItems.forEach(item => {
            item.addEventListener('click', (e) => {
                e.preventDefault();
                
                const sectionId = item.dataset.section;
                
                // Actualizar navegación activa
                navItems.forEach(nav => nav.classList.remove('active'));
                item.classList.add('active');
                
                // Mostrar sección correspondiente
                sections.forEach(section => {
                    section.classList.remove('active');
                });
                
                const targetSection = document.getElementById(`${sectionId}-section`);
                if (targetSection) {
                    targetSection.classList.add('active');
                }
                
                // Actualizar título
                const titles = {
                    'overview': 'Resumen',
                    'content': 'Gestión de Contenido',
                    'services': 'Gestión de Servicios',
                    'portfolio': 'Gestión de Portfolio'
                };
                
                if (pageTitle) {
                    pageTitle.textContent = titles[sectionId] || 'Panel de Administración';
                }
                
                // Mostrar/ocultar botón guardar
                if (saveBtn) {
                    if (sectionId === 'content') {
                        saveBtn.style.display = 'flex';
                    } else {
                        saveBtn.style.display = 'none';
                    }
                }
                
                config.currentSection = sectionId;
                
                // Cargar datos específicos de la sección
                loadSectionData(sectionId);
            });
        });
        
        // Manejar acciones rápidas
        const quickActionBtns = document.querySelectorAll('.btn[data-section]');
        quickActionBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const sectionId = btn.dataset.section;
                const navItem = document.querySelector(`.nav-item[data-section="${sectionId}"]`);
                if (navItem) {
                    navItem.click();
                }
            });
        });
    }
    
    // Configurar tabs
    function setupTabs() {
        const tabBtns = document.querySelectorAll('.tab-btn');
        const tabPanes = document.querySelectorAll('.tab-pane');
        
        tabBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const tabId = btn.dataset.tab;
                
                // Actualizar botones activos
                tabBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                
                // Mostrar panel correspondiente
                tabPanes.forEach(pane => {
                    pane.classList.remove('active');
                });
                
                const targetPane = document.getElementById(`${tabId}-tab`);
                if (targetPane) {
                    targetPane.classList.add('active');
                }
            });
        });
    }
    
    // Configurar formularios
    function setupForms() {
        // Botón de guardar principal
        const saveBtn = document.getElementById('save-btn');
        if (saveBtn) {
            saveBtn.addEventListener('click', saveContentChanges);
        }
        
        // Botones de agregar
        const addServiceBtn = document.getElementById('add-service-btn');
        const addPortfolioBtn = document.getElementById('add-portfolio-btn');
        
        if (addServiceBtn) {
            addServiceBtn.addEventListener('click', showAddServiceModal);
        }
        
        if (addPortfolioBtn) {
            addPortfolioBtn.addEventListener('click', showAddPortfolioModal);
        }
    }
    
    // Cargar datos iniciales
    async function loadInitialData() {
        try {
            showLoading(true);
            
            // Cargar estadísticas
            const stats = await fetchData('/stats');
            updateStats(stats);
            
            // Cargar contenido
            await loadContentData();
            
            showLoading(false);
            
        } catch (error) {
            console.error('Error cargando datos iniciales:', error);
            showNotification('Error cargando datos', 'error');
            showLoading(false);
        }
    }
    
    // Cargar datos de sección específica
    async function loadSectionData(sectionId) {
        try {
            switch (sectionId) {
                case 'services':
                    await loadServicesData();
                    break;
                case 'portfolio':
                    await loadPortfolioData();
                    break;
                case 'content':
                    await loadContentData();
                    break;
            }
        } catch (error) {
            console.error(`Error cargando datos de ${sectionId}:`, error);
            showNotification('Error cargando datos', 'error');
        }
    }
    
    // Cargar datos de contenido
    async function loadContentData() {
        try {
            // Cargar contenido hero
            const heroContent = await fetchData('/content/hero');
            if (heroContent) {
                populateContentForm('hero', heroContent);
            }
            
            // Cargar contenido about
            const aboutContent = await fetchData('/content/about');
            if (aboutContent) {
                populateContentForm('about', aboutContent);
            }
            
            // Cargar contenido contact
            const contactContent = await fetchData('/content/contact');
            if (contactContent) {
                populateContentForm('contact', contactContent);
            }
            
        } catch (error) {
            console.error('Error cargando contenido:', error);
        }
    }
    
    // Poblar formulario de contenido
    function populateContentForm(section, content) {
        if (!Array.isArray(content)) return;
        
        content.forEach(item => {
            let inputId = '';
            
            if (section === 'hero') {
                if (item.title === 'MTTI03') {
                    inputId = 'hero-title-input';
                } else if (item.title === 'subtitle') {
                    inputId = 'hero-subtitle-input';
                }
            } else if (section === 'about') {
                if (item.title === 'Sobre Nosotros') {
                    inputId = 'about-content-input';
                }
            } else if (section === 'contact') {
                inputId = `contact-${item.title}-input`;
            }
            
            const input = document.getElementById(inputId);
            if (input) {
                input.value = item.content || item.title || '';
            }
        });
    }
    
    // Cargar datos de servicios
    async function loadServicesData() {
        try {
            const services = await fetchData('/services');
            state.data.services = services || [];
            renderServicesList(services);
        } catch (error) {
            console.error('Error cargando servicios:', error);
        }
    }
    
    // Cargar datos de portfolio
    async function loadPortfolioData() {
        try {
            const portfolio = await fetchData('/portfolio');
            state.data.portfolio = portfolio || [];
            renderPortfolioList(portfolio);
        } catch (error) {
            console.error('Error cargando portfolio:', error);
        }
    }
    
    // Renderizar lista de servicios
    function renderServicesList(services) {
        const servicesList = document.getElementById('services-list');
        if (!servicesList) return;
        
        if (!services || services.length === 0) {
            servicesList.innerHTML = `
                <div class="empty-state">
                    <p>No hay servicios registrados aún.</p>
                    <button class="btn btn-primary" onclick="showAddServiceModal()">
                        Agregar Primer Servicio
                    </button>
                </div>
            `;
            return;
        }
        
        servicesList.innerHTML = services.map(service => `
            <div class="service-item">
                <div class="item-info">
                    <h3>${service.icon || '⚡'} ${service.title}</h3>
                    <p>${service.description}</p>
                    ${service.price ? `<span class="item-price">${service.price}</span>` : ''}
                </div>
                <div class="item-actions">
                    <button class="btn btn-sm btn-outline" onclick="editService(${service.id})">
                        Editar
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="deleteService(${service.id})">
                        Eliminar
                    </button>
                </div>
            </div>
        `).join('');
    }
    
    // Renderizar lista de portfolio
    function renderPortfolioList(portfolio) {
        const portfolioList = document.getElementById('portfolio-list');
        if (!portfolioList) return;
        
        if (!portfolio || portfolio.length === 0) {
            portfolioList.innerHTML = `
                <div class="empty-state">
                    <p>No hay proyectos en el portfolio aún.</p>
                    <button class="btn btn-primary" onclick="showAddPortfolioModal()">
                        Agregar Primer Proyecto
                    </button>
                </div>
            `;
            return;
        }
        
        portfolioList.innerHTML = portfolio.map(item => `
            <div class="portfolio-item">
                <div class="portfolio-image-admin">
                    ${item.image_url ? 
                        `<img src="${item.image_url}" alt="${item.title}" style="width: 100%; height: 150px; object-fit: cover; border-radius: 8px;">` : 
                        `<div style="width: 100%; height: 150px; background: var(--admin-gray-200); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: var(--admin-gray-500);">Sin imagen</div>`
                    }
                </div>
                <div class="item-info">
                    <h3>${item.title}</h3>
                    <p>${item.description}</p>
                    ${item.technologies ? `<span class="item-tech">Tecnologías: ${item.technologies}</span>` : ''}
                </div>
                <div class="item-actions">
                    <button class="btn btn-sm btn-outline" onclick="editPortfolioItem(${item.id})">
                        Editar
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="deletePortfolioItem(${item.id})">
                        Eliminar
                    </button>
                </div>
            </div>
        `).join('');
    }
    
    // Actualizar estadísticas
    function updateStats(stats) {
        if (!stats) return;
        
        const servicesCount = document.getElementById('services-count');
        const portfolioCount = document.getElementById('portfolio-count');
        const contentCount = document.getElementById('content-count');
        
        if (servicesCount) servicesCount.textContent = stats.services || 0;
        if (portfolioCount) portfolioCount.textContent = stats.portfolio || 0;
        if (contentCount) contentCount.textContent = stats.content || 0;
    }
    
    // Guardar cambios de contenido
    async function saveContentChanges() {
        try {
            showLoading(true);
            
            const contentData = {
                hero: {
                    title: document.getElementById('hero-title-input')?.value || '',
                    subtitle: document.getElementById('hero-subtitle-input')?.value || ''
                },
                about: {
                    content: document.getElementById('about-content-input')?.value || ''
                },
                contact: {
                    email: document.getElementById('contact-email-input')?.value || '',
                    phone: document.getElementById('contact-phone-input')?.value || '',
                    address: document.getElementById('contact-address-input')?.value || ''
                }
            };
            
            // Simular guardado (aquí conectarías con tu API real)
            await simulateSave(contentData);
            
            showNotification('Contenido guardado correctamente', 'success');
            showLoading(false);
            
        } catch (error) {
            console.error('Error guardando contenido:', error);
            showNotification('Error al guardar contenido', 'error');
            showLoading(false);
        }
    }
    
    // Configurar event listeners adicionales
    function setupEventListeners() {
        // Manejar logout
        const logoutLinks = document.querySelectorAll('.nav-item.logout');
        logoutLinks.forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                if (confirm('¿Estás seguro de que quieres cerrar sesión?')) {
                    window.location.href = '/admin/logout';
                }
            });
        });
        
        // Auto-save en formularios de contenido
        const contentInputs = document.querySelectorAll('#content-section input, #content-section textarea');
        contentInputs.forEach(input => {
            input.addEventListener('input', debounce(() => {
                // Mostrar indicador de cambios no guardados
                const saveBtn = document.getElementById('save-btn');
                if (saveBtn) {
                    saveBtn.textContent = 'Guardar Cambios *';
                    saveBtn.classList.add('unsaved');
                }
            }, 500));
        });
        
        // Preview de imágenes
        setupImagePreviews();
    }
    
    // Funciones de modal (simuladas)
    function showAddServiceModal() {
        const title = prompt('Título del servicio:');
        if (!title) return;
        
        const description = prompt('Descripción del servicio:');
        if (!description) return;
        
        const icon = prompt('Icono (emoji):') || '⚡';
        const price = prompt('Precio (opcional):') || '';
        
        addService({ title, description, icon, price });
    }
    
    function showAddPortfolioModal() {
        document.getElementById('add-portfolio-modal').style.display = 'flex';
        // Limpiar formulario
        document.getElementById('add-portfolio-form').reset();
        document.getElementById('add-image-preview').style.display = 'none';
    }
    
    // Agregar servicio
    async function addService(serviceData) {
        try {
            showLoading(true);
            
            // Simular agregado
            await simulateSave(serviceData);
            
            showNotification('Servicio agregado correctamente', 'success');
            await loadServicesData();
            
            showLoading(false);
            
        } catch (error) {
            console.error('Error agregando servicio:', error);
            showNotification('Error al agregar servicio', 'error');
            showLoading(false);
        }
    }
    
    // Agregar item de portfolio
    async function addPortfolioItem(itemData) {
        try {
            showLoading(true);
            
            // Simular agregado
            await simulateSave(itemData);
            
            showNotification('Proyecto agregado correctamente', 'success');
            await loadPortfolioData();
            
            showLoading(false);
            
        } catch (error) {
            console.error('Error agregando proyecto:', error);
            showNotification('Error al agregar proyecto', 'error');
            showLoading(false);
        }
    }
    
    // Utilidades
    async function fetchData(endpoint) {
        try {
            const response = await fetch(`${config.apiUrl}${endpoint}`);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return await response.json();
        } catch (error) {
            console.error(`Error fetching ${endpoint}:`, error);
            return null;
        }
    }
    
    async function simulateSave(data) {
        // Simular delay de red
        await new Promise(resolve => setTimeout(resolve, 1000));
        console.log('Datos guardados:', data);
        return { success: true };
    }
    
    function showLoading(show) {
        // Implementar indicador de carga
        const loadingIndicator = document.getElementById('loading-indicator');
        if (loadingIndicator) {
            loadingIndicator.style.display = show ? 'block' : 'none';
        }
    }
    
    function showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.textContent = message;
        
        Object.assign(notification.style, {
            position: 'fixed',
            top: '20px',
            right: '20px',
            padding: '1rem 1.5rem',
            borderRadius: '0.5rem',
            color: 'white',
            fontWeight: '600',
            zIndex: '9999',
            transform: 'translateX(100%)',
            transition: 'transform 0.3s ease',
            backgroundColor: type === 'success' ? '#10b981' : type === 'error' ? '#ef4444' : '#3b82f6'
        });
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.style.transform = 'translateX(0)';
        }, 100);
        
        setTimeout(() => {
            notification.style.transform = 'translateX(100%)';
            setTimeout(() => {
                if (document.body.contains(notification)) {
                    document.body.removeChild(notification);
                }
            }, 300);
        }, 3000);
    }
    
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
    
    // Funciones globales para botones
    window.editService = function(id) {
        const service = state.data.services.find(s => s.id === id);
        if (service) {
            document.getElementById('edit-service-id').value = service.id;
            document.getElementById('edit-service-title').value = service.title;
            document.getElementById('edit-service-description').value = service.description;
            document.getElementById('edit-service-icon').value = service.icon || '';
            document.getElementById('edit-service-price').value = service.price || '';
            document.getElementById('edit-service-features').value = service.features || '';
            document.getElementById('edit-service-modal').style.display = 'flex';
        }
    };
    
    window.deleteService = function(id) {
        if (confirm('¿Estás seguro de eliminar este servicio?')) {
            deleteServiceById(id);
        }
    };
    
    window.editPortfolioItem = function(id) {
        const item = state.data.portfolio.find(p => p.id === id);
        if (item) {
            document.getElementById('edit-portfolio-id').value = item.id;
            document.getElementById('edit-portfolio-title').value = item.title;
            document.getElementById('edit-portfolio-description').value = item.description;
            document.getElementById('edit-portfolio-image').value = item.image_url || '';
            document.getElementById('edit-portfolio-url').value = item.project_url || '';
            document.getElementById('edit-portfolio-technologies').value = item.technologies || '';
            document.getElementById('edit-portfolio-category').value = item.category || '';
            document.getElementById('edit-portfolio-featured').checked = item.featured == 1;
            
            // Mostrar preview de imagen actual
            const previewDiv = document.getElementById('edit-image-preview');
            const previewImg = document.getElementById('edit-preview-img');
            if (item.image_url) {
                previewImg.src = item.image_url;
                previewDiv.style.display = 'block';
            } else {
                previewDiv.style.display = 'none';
            }
            
            document.getElementById('edit-portfolio-modal').style.display = 'flex';
        }
    };
    
    window.deletePortfolioItem = function(id) {
        if (confirm('¿Estás seguro de eliminar este proyecto?')) {
            deletePortfolioItemById(id);
        }
    };
    
    // Funciones para eliminar
    async function deleteServiceById(id) {
        try {
            const response = await fetch(`${config.apiUrl}/services/${id}`, {
                method: 'DELETE'
            });
            
            if (response.ok) {
                showNotification('Servicio eliminado correctamente', 'success');
                await loadServicesData();
            } else {
                throw new Error('Error al eliminar servicio');
            }
        } catch (error) {
            showNotification('Error al eliminar servicio', 'error');
        }
    }
    
    async function deletePortfolioItemById(id) {
        try {
            const response = await fetch(`${config.apiUrl}/portfolio/${id}`, {
                method: 'DELETE'
            });
            
            if (response.ok) {
                showNotification('Proyecto eliminado correctamente', 'success');
                await loadPortfolioData();
            } else {
                throw new Error('Error al eliminar proyecto');
            }
        } catch (error) {
            showNotification('Error al eliminar proyecto', 'error');
        }
    }
    
    // Funciones para modales
    window.closeEditServiceModal = function() {
        document.getElementById('edit-service-modal').style.display = 'none';
    };
    
    window.closeEditPortfolioModal = function() {
        document.getElementById('edit-portfolio-modal').style.display = 'none';
    };
    
    window.closeAddPortfolioModal = function() {
        document.getElementById('add-portfolio-modal').style.display = 'none';
    };
    
    // Configurar previews de imágenes
    function setupImagePreviews() {
        // Preview para agregar portfolio
        const addImageInput = document.getElementById('add-portfolio-image');
        if (addImageInput) {
            addImageInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    // Validar tipo de archivo
                    if (!file.type.startsWith('image/')) {
                        showNotification('Por favor selecciona un archivo de imagen válido', 'error');
                        return;
                    }
                    
                    // Validar tamaño (5MB máximo)
                    if (file.size > 5 * 1024 * 1024) {
                        showNotification('La imagen debe ser menor a 5MB', 'error');
                        return;
                    }
                    
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        document.getElementById('add-preview-img').src = e.target.result;
                        document.getElementById('add-image-preview').style.display = 'block';
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
        
        // Preview para editar portfolio
        const editImageInput = document.getElementById('edit-portfolio-image-file');
        if (editImageInput) {
            editImageInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    // Validar tipo de archivo
                    if (!file.type.startsWith('image/')) {
                        showNotification('Por favor selecciona un archivo de imagen válido', 'error');
                        return;
                    }
                    
                    // Validar tamaño (5MB máximo)
                    if (file.size > 5 * 1024 * 1024) {
                        showNotification('La imagen debe ser menor a 5MB', 'error');
                        return;
                    }
                    
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        document.getElementById('edit-preview-img').src = e.target.result;
                        document.getElementById('edit-image-preview').style.display = 'block';
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
    }
    
    // Función para remover preview de imagen
    window.removeImagePreview = function(type) {
        if (type === 'add') {
            document.getElementById('add-portfolio-image').value = '';
            document.getElementById('add-image-preview').style.display = 'none';
        } else if (type === 'edit') {
            document.getElementById('edit-portfolio-image-file').value = '';
            document.getElementById('edit-image-preview').style.display = 'none';
        }
    };
    
    // Manejar formularios de edición
    document.getElementById('edit-service-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const id = document.getElementById('edit-service-id').value;
        const data = {
            title: document.getElementById('edit-service-title').value,
            description: document.getElementById('edit-service-description').value,
            icon: document.getElementById('edit-service-icon').value,
            price: document.getElementById('edit-service-price').value,
            features: document.getElementById('edit-service-features').value
        };
        
        try {
            const response = await fetch(`${config.apiUrl}/services/${id}`, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });
            
            if (response.ok) {
                showNotification('Servicio actualizado correctamente', 'success');
                closeEditServiceModal();
                await loadServicesData();
            } else {
                throw new Error('Error al actualizar servicio');
            }
        } catch (error) {
            showNotification('Error al actualizar servicio', 'error');
        }
    });
    
    // Manejar formulario de agregar portfolio
    document.getElementById('add-portfolio-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        
        let imageUrl = '';
        const imageFile = document.getElementById('add-portfolio-image').files[0];
        
        // Subir imagen si se seleccionó una
        if (imageFile) {
            const formData = new FormData();
            formData.append('image', imageFile);
            
            try {
                const uploadResponse = await fetch('/admin/api/upload', {
                    method: 'POST',
                    body: formData
                });
                
                const uploadResult = await uploadResponse.json();
                if (uploadResult.success) {
                    imageUrl = uploadResult.imageUrl;
                }
            } catch (error) {
                showNotification('Error al subir imagen', 'error');
                return;
            }
        }
        
        const data = {
            title: document.getElementById('add-portfolio-title').value,
            description: document.getElementById('add-portfolio-description').value,
            image_url: imageUrl,
            project_url: document.getElementById('add-portfolio-url').value,
            technologies: document.getElementById('add-portfolio-technologies').value,
            category: document.getElementById('add-portfolio-category').value,
            featured: document.getElementById('add-portfolio-featured').checked ? 1 : 0
        };
        
        try {
            const response = await fetch(`${config.apiUrl}/portfolio`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });
            
            if (response.ok) {
                showNotification('Proyecto agregado correctamente', 'success');
                closeAddPortfolioModal();
                await loadPortfolioData();
            } else {
                throw new Error('Error al agregar proyecto');
            }
        } catch (error) {
            showNotification('Error al agregar proyecto', 'error');
        }
    });
    
    document.getElementById('edit-portfolio-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const id = document.getElementById('edit-portfolio-id').value;
        
        let imageUrl = document.getElementById('edit-portfolio-image').value;
        const imageFile = document.getElementById('edit-portfolio-image-file').files[0];
        
        // Subir nueva imagen si se seleccionó una
        if (imageFile) {
            const formData = new FormData();
            formData.append('image', imageFile);
            
            try {
                const uploadResponse = await fetch('/admin/api/upload', {
                    method: 'POST',
                    body: formData
                });
                
                const uploadResult = await uploadResponse.json();
                if (uploadResult.success) {
                    imageUrl = uploadResult.imageUrl;
                }
            } catch (error) {
                showNotification('Error al subir imagen', 'error');
                return;
            }
        }
        
        const data = {
            title: document.getElementById('edit-portfolio-title').value,
            description: document.getElementById('edit-portfolio-description').value,
            image_url: imageUrl,
            project_url: document.getElementById('edit-portfolio-url').value,
            technologies: document.getElementById('edit-portfolio-technologies').value,
            category: document.getElementById('edit-portfolio-category').value,
            featured: document.getElementById('edit-portfolio-featured').checked ? 1 : 0
        };
        
        try {
            const response = await fetch(`${config.apiUrl}/portfolio/${id}`, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });
            
            if (response.ok) {
                showNotification('Proyecto actualizado correctamente', 'success');
                closeEditPortfolioModal();
                await loadPortfolioData();
            } else {
                throw new Error('Error al actualizar proyecto');
            }
        } catch (error) {
            showNotification('Error al actualizar proyecto', 'error');
        }
    });
    
    window.showAddServiceModal = showAddServiceModal;
    window.showAddPortfolioModal = showAddPortfolioModal;
    
});