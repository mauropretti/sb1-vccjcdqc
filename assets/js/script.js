// MTTI03.com - JavaScript Principal
document.addEventListener('DOMContentLoaded', function() {
    
    console.log('JavaScript cargado correctamente');
    
    // Inicialización
    init();
    
    function init() {
        setupNavigation();
        setupMobileMenu();
        setupScrollEffects();
        setupAnimations();
    }
    
    // Navegación
    function setupNavigation() {
        const navbar = document.querySelector('.navbar');
        
        // Efecto de scroll en navbar
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
        
        // Smooth scroll para enlaces internos
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    }
    
    // Menú móvil
    function setupMobileMenu() {
        const hamburger = document.getElementById('hamburger');
        const navMenu = document.getElementById('nav-menu');
        const body = document.body;
        
        if (hamburger && navMenu) {
            hamburger.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                // Toggle clases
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
                link.addEventListener('click', function() {
                    hamburger.classList.remove('active');
                    navMenu.classList.remove('active');
                    body.style.overflow = '';
                });
            });
            
            // Cerrar menú al hacer click fuera de él
            document.addEventListener('click', function(e) {
                if (navMenu.classList.contains('active') && 
                    !navMenu.contains(e.target) && 
                    !hamburger.contains(e.target)) {
                    hamburger.classList.remove('active');
                    navMenu.classList.remove('active');
                    body.style.overflow = '';
                }
            });
            
            // Cerrar menú al cambiar el tamaño de ventana
            window.addEventListener('resize', function() {
                if (window.innerWidth > 768) {
                    hamburger.classList.remove('active');
                    navMenu.classList.remove('active');
                    body.style.overflow = '';
                }
            });
        } else {
            console.error('Elementos del menú móvil no encontrados');
        }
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
            '.section-title, .section-subtitle, .service-card, .portfolio-item'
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
        const serviceCards = document.querySelectorAll('.service-card');
        serviceCards.forEach((card, index) => {
            card.style.animationDelay = `${index * 0.1}s`;
        });
        
        const portfolioItems = document.querySelectorAll('.portfolio-item');
        portfolioItems.forEach((item, index) => {
            item.style.animationDelay = `${index * 0.15}s`;
        });
    }
    
    // Efectos adicionales cuando la página está completamente cargada
    window.addEventListener('load', () => {
        document.body.classList.add('loaded');
        console.log('Página completamente cargada');
    });
    
});