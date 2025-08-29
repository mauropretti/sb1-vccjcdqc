// MTTI03.com - JavaScript Principal
document.addEventListener('DOMContentLoaded', function() {
    
    // Configuración de la aplicación
    const config = {
        apiUrl: '/api',
        animationDuration: 300,
        scrollOffset: 80
    };
    
    // Inicialización
    init();
    
    function init() {
        setupNavigation();
        setupScrollEffects();
        setupAnimations();
        setupContactForm();
        loadContent();
        setupMobileMenu();
    }
    
    // Navegación
    function setupNavigation() {
        const navbar = document.getElementById('navbar');
        const navLinks = document.querySelectorAll('.nav-link');
        
        // Efecto de scroll en navbar
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
        
        // Smooth scroll para enlaces internos
        navLinks.forEach(link => {
            link.addEventListener('click', (e) => {
                const href = link.getAttribute('href');
                if (href.startsWith('#')) {
                    e.preventDefault();
                    const target = document.querySelector(href);
                    if (target) {
                        const offsetTop = target.offsetTop - config.scrollOffset;
                        window.scrollTo({
                            top: offsetTop,
                            behavior: 'smooth'
                        });
                    }
                }
            });
        });
    }
    
    // Efectos de scroll
    function setupScrollEffects() {
        // Intersection Observer para animaciones
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-in');
                }
            });
        }, observerOptions);
        
        // Observar elementos para animar
        const elementsToAnimate = document.querySelectorAll(
            '.section-title, .section-subtitle, .about-card, .service-card, .portfolio-item'
        );
        
        elementsToAnimate.forEach(el => {
            observer.observe(el);
        });
        
        // Parallax suave para hero
        const hero = document.querySelector('.hero');
        if (hero) {
            window.addEventListener('scroll', () => {
                const scrolled = window.pageYOffset;
                const rate = scrolled * -0.3;
                hero.style.transform = `translateY(${rate}px)`;
            });
        }
    }
    
    // Animaciones escalonadas
    function setupAnimations() {
        // Animar cards con delay
        const aboutCards = document.querySelectorAll('.about-card');
        aboutCards.forEach((card, index) => {
            card.style.animationDelay = `${index * 0.1}s`;
        });
        
        const serviceCards = document.querySelectorAll('.service-card');
        serviceCards.forEach((card, index) => {
            card.style.animationDelay = `${index * 0.15}s`;
        });
        
        const portfolioItems = document.querySelectorAll('.portfolio-item');
        portfolioItems.forEach((item, index) => {
            item.style.animationDelay = `${index * 0.2}s`;
        });
    }
    
    // Menú móvil
    function setupMobileMenu() {
        const hamburger = document.getElementById('hamburger');
        const navMenu = document.getElementById('nav-menu');
        const body = document.body;
        
        console.log('Hamburger:', hamburger);
        console.log('Nav menu:', navMenu);
        
        if (hamburger && navMenu) {
            hamburger.addEventListener('click', () => {
                console.log('Hamburger clicked');
                hamburger.classList.toggle('active');
                navMenu.classList.toggle('active');
                
                // Prevenir scroll del body cuando el menú está abierto
                if (navMenu.classList.contains('active')) {
                    body.style.overflow = 'hidden';
                } else {
                    body.style.overflow = '';
                }
            });
            
            // Cerrar menú al hacer click en un enlace
            const navLinks = navMenu.querySelectorAll('.nav-link');
            navLinks.forEach(link => {
                link.addEventListener('click', () => {
                    hamburger.classList.remove('active');
                    navMenu.classList.remove('active');
                    body.style.overflow = '';
                });
            });
            
            // Cerrar menú al cambiar el tamaño de ventana
            window.addEventListener('resize', () => {
                if (window.innerWidth > 768) {
                    hamburger.classList.remove('active');
                    navMenu.classList.remove('active');
                    body.style.overflow = '';
                }
            });
        } else {
            console.error('Hamburger o nav-menu no encontrados');
        }
    }
    
    // Formulario de contacto
    function setupContactForm() {
        const contactForm = document.getElementById('contact-form');
        
        if (contactForm) {
            contactForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                
                const formData = new FormData(contactForm);
                const data = Object.fromEntries(formData);
                
                try {
                    // Simular envío (aquí conectarías con tu backend)
                    await simulateFormSubmission(data);
                    
                    showNotification('Mensaje enviado correctamente', 'success');
                    contactForm.reset();
                    
                } catch (error) {
                    showNotification('Error al enviar el mensaje', 'error');
                }
            });
        }
    }
    
    // Cargar contenido dinámico
    async function loadContent() {
        try {
            // Cargar servicios
            const services = await fetchData('/services');
            renderServices(services);
            
            // Cargar portfolio
            const portfolio = await fetchData('/portfolio');
            renderPortfolio(portfolio);
            
            // Cargar contenido de secciones
            await loadSectionContent();
            
        } catch (error) {
            console.error('Error cargando contenido:', error);
        }
    }
    
    // Cargar contenido de secciones
    async function loadSectionContent() {
        try {
            // Cargar contenido hero
            const heroContent = await fetchData('/content/hero');
            if (heroContent && heroContent.length > 0) {
                updateHeroContent(heroContent);
            }
            
            // Cargar contenido about
            const aboutContent = await fetchData('/content/about');
            if (aboutContent && aboutContent.length > 0) {
                updateAboutContent(aboutContent);
            }
            
            // Cargar información de contacto
            const contactContent = await fetchData('/content/contact');
            if (contactContent && contactContent.length > 0) {
                updateContactContent(contactContent);
            }
            
        } catch (error) {
            console.error('Error cargando contenido de secciones:', error);
        }
    }
    
    // Actualizar contenido hero
    function updateHeroContent(content) {
        const titleElement = document.getElementById('hero-title');
        const subtitleElement = document.getElementById('hero-subtitle');
        
        content.forEach(item => {
            if (item.title === 'MTTI03' && titleElement) {
                titleElement.textContent = item.title;
            }
            if (item.title === 'subtitle' && subtitleElement) {
                subtitleElement.textContent = item.content;
            }
        });
    }
    
    // Actualizar contenido about
    function updateAboutContent(content) {
        const aboutElement = document.getElementById('about-content');
        const aboutItem = content.find(item => item.title === 'Sobre Nosotros');
        
        if (aboutItem && aboutElement) {
            aboutElement.textContent = aboutItem.content;
        }
    }
    
    // Actualizar información de contacto
    function updateContactContent(content) {
        content.forEach(item => {
            const element = document.getElementById(`contact-${item.title}`);
            if (element) {
                element.textContent = item.content;
            }
        });
    }
    
    // Renderizar servicios
    function renderServices(services) {
        const servicesGrid = document.getElementById('services-grid');
        if (!servicesGrid || !services) return;
        
        servicesGrid.innerHTML = services.map(service => `
            <div class="service-card">
                <div class="service-icon">${service.icon || '⚡'}</div>
                <h3>${service.title}</h3>
                <p>${service.description}</p>
                ${service.price ? `<div class="service-price">${service.price}</div>` : ''}
                ${service.features ? `
                    <ul class="service-features">
                        ${service.features.split(',').map(feature => 
                            `<li>${feature.trim()}</li>`
                        ).join('')}
                    </ul>
                ` : ''}
            </div>
        `).join('');
        
        // Re-aplicar animaciones
        const newServiceCards = servicesGrid.querySelectorAll('.service-card');
        newServiceCards.forEach((card, index) => {
            card.style.animationDelay = `${index * 0.15}s`;
        });
    }
    
    // Renderizar portfolio
    function renderPortfolio(portfolio) {
        const portfolioGrid = document.getElementById('portfolio-grid');
        if (!portfolioGrid || !portfolio) return;
        
        portfolioGrid.innerHTML = portfolio.map(item => `
            <div class="portfolio-item">
                <div class="portfolio-image" ${item.image_url ? `style="background-image: url('${item.image_url}'); background-size: cover; background-position: center;"` : ''}>
                    ${!item.image_url ? item.title : ''}
                </div>
                <div class="portfolio-content">
                    <h3>${item.title}</h3>
                    <p>${item.description}</p>
                    ${item.technologies ? `
                        <div class="portfolio-tech">
                            <strong>Tecnologías:</strong> ${item.technologies}
                        </div>
                    ` : ''}
                    ${item.project_url ? `
                        <a href="${item.project_url}" target="_blank" class="portfolio-link">
                            Ver Proyecto →
                        </a>
                    ` : ''}
                </div>
            </div>
        `).join('');
        
        // Re-aplicar animaciones
        const newPortfolioItems = portfolioGrid.querySelectorAll('.portfolio-item');
        newPortfolioItems.forEach((item, index) => {
            item.style.animationDelay = `${index * 0.2}s`;
        });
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
    
    async function simulateFormSubmission(data) {
        // Simular delay de red
        await new Promise(resolve => setTimeout(resolve, 1000));
        
        // Aquí conectarías con tu backend real
        console.log('Datos del formulario:', data);
        
        // Simular éxito (puedes cambiar esto para probar errores)
        return { success: true };
    }
    
    function showNotification(message, type = 'info') {
        // Crear elemento de notificación
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.textContent = message;
        
        // Estilos inline para la notificación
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
        
        // Animar entrada
        setTimeout(() => {
            notification.style.transform = 'translateX(0)';
        }, 100);
        
        // Remover después de 3 segundos
        setTimeout(() => {
            notification.style.transform = 'translateX(100%)';
            setTimeout(() => {
                document.body.removeChild(notification);
            }, 300);
        }, 3000);
    }
    
    // Funciones de utilidad global
    window.MTTI03 = {
        scrollToTop: () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        },
        
        scrollToSection: (sectionId) => {
            const section = document.getElementById(sectionId);
            if (section) {
                const offsetTop = section.offsetTop - config.scrollOffset;
                window.scrollTo({
                    top: offsetTop,
                    behavior: 'smooth'
                });
            }
        },
        
        showNotification: showNotification
    };
    
    // Efectos adicionales cuando la página está completamente cargada
    window.addEventListener('load', () => {
        document.body.classList.add('loaded');
        
        // Animar elementos del hero con delay
        const heroElements = document.querySelectorAll('.hero-title, .hero-subtitle, .hero-buttons');
        heroElements.forEach((el, index) => {
            setTimeout(() => {
                el.style.opacity = '1';
                el.style.transform = 'translateY(0)';
            }, index * 200);
        });
    });
    
    // Manejar cambios de tamaño de ventana
    let resizeTimeout;
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(() => {
            // Recalcular animaciones si es necesario
            setupAnimations();
        }, 250);
    });
    
});