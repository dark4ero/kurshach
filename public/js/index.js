        // Управление темами
        const themeToggle = document.getElementById('themeToggle');
        const body = document.body;
        
        // Проверяем сохраненную тему
        const savedTheme = localStorage.getItem('theme');
        
        // Устанавливаем тему (по умолчанию светлая)
        if (savedTheme === 'dark') {
            body.classList.add('dark-theme');
        } else if (!savedTheme && window.matchMedia('(prefers-color-scheme: dark)').matches) {
            // Если тема не сохранена, используем системную
            body.classList.add('dark-theme');
            localStorage.setItem('theme', 'dark');
        } else {
            localStorage.setItem('theme', 'light');
        }
        
        // Обработчик переключения темы
        themeToggle.addEventListener('click', function() {
            const isDark = body.classList.toggle('dark-theme');
            this.setAttribute('aria-label', isDark ? 'Включить светлую тему' : 'Включить темную тему');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
        });
        
        // Мобильное меню
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const navMenu = document.getElementById('navMenu');
        
        if (mobileMenuBtn && navMenu) {
            mobileMenuBtn.addEventListener('click', function() {
                const isExpanded = navMenu.classList.toggle('active');
                this.setAttribute('aria-expanded', isExpanded);
                this.innerHTML = isExpanded 
                    ? '<i class="fas fa-times" aria-hidden="true"></i>' 
                    : '<i class="fas fa-bars" aria-hidden="true"></i>';
            });
            
            // Закрытие меню при клике на ссылку
            document.querySelectorAll('.nav-link').forEach(link => {
                link.addEventListener('click', () => {
                    navMenu.classList.remove('active');
                    mobileMenuBtn.setAttribute('aria-expanded', 'false');
                    mobileMenuBtn.innerHTML = '<i class="fas fa-bars" aria-hidden="true"></i>';
                });
            });
            
            // Закрытие меню при клике вне его
            document.addEventListener('click', (event) => {
                if (!navMenu.contains(event.target) && !mobileMenuBtn.contains(event.target)) {
                    navMenu.classList.remove('active');
                    mobileMenuBtn.setAttribute('aria-expanded', 'false');
                    mobileMenuBtn.innerHTML = '<i class="fas fa-bars" aria-hidden="true"></i>';
                }
            });
        }
        
        // Фильтрация портфолио по категориям
        const categoryBtns = document.querySelectorAll('.category-btn');
        const portfolioItems = document.querySelectorAll('.portfolio-item');
        
        categoryBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                // Убираем активный класс у всех кнопок
                categoryBtns.forEach(b => b.classList.remove('active'));
                // Добавляем активный класс нажатой кнопке
                this.classList.add('active');
                
                const category = this.getAttribute('data-category');
                
                // Показываем/скрываем элементы портфолио
                portfolioItems.forEach(item => {
                    const itemCategory = item.getAttribute('data-category');
                    
                    if (category === 'all' || category === itemCategory) {
                        item.style.display = 'block';
                        setTimeout(() => {
                            item.style.opacity = '1';
                            item.style.transform = 'translateY(0)';
                        }, 10);
                    } else {
                        item.style.opacity = '0';
                        item.style.transform = 'translateY(20px)';
                        setTimeout(() => {
                            item.style.display = 'none';
                        }, 300);
                    }
                });
            });
        });
        
        // Модальное окно для просмотра фотографий
        const modal = document.getElementById('imageModal');
        const modalImage = document.getElementById('modalImage');
        const modalClose = document.getElementById('modalClose');
        
        portfolioItems.forEach(item => {
            item.addEventListener('click', function() {
                const imgSrc = this.querySelector('.portfolio-img').getAttribute('src');
                const imgAlt = this.querySelector('.portfolio-img').getAttribute('alt');
                
                modalImage.setAttribute('src', imgSrc);
                modalImage.setAttribute('alt', imgAlt);
                modal.classList.add('active');
                document.body.style.overflow = 'hidden';
            });
        });
        
        // Закрытие модального окна
        modalClose.addEventListener('click', function() {
            modal.classList.remove('active');
            document.body.style.overflow = 'auto';
        });
        
        // Закрытие модального окна при клике вне изображения
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                modal.classList.remove('active');
                document.body.style.overflow = 'auto';
            }
        });
        
        // Закрытие модального окна клавишей ESC
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && modal.classList.contains('active')) {
                modal.classList.remove('active');
                document.body.style.overflow = 'auto';
            }
        });
        
        // Плавный скролл с учетом фиксированной шапки
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                
                if (href === '#') return;
                
                e.preventDefault();
                
                const targetElement = document.querySelector(href);
                if (targetElement) {
                    const headerHeight = document.querySelector('.header-minimal').offsetHeight;
                    const targetPosition = targetElement.getBoundingClientRect().top + window.pageYOffset - headerHeight;
                    
                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                    
                    // Обновляем URL без перезагрузки страницы
                    if (history.pushState) {
                        history.pushState(null, null, href);
                    }
                }
            });
        });
        
        // Анимация появления элементов при скролле
        const fadeElements = document.querySelectorAll('.fade-in');
        
        const fadeInOnScroll = () => {
            fadeElements.forEach(element => {
                const elementTop = element.getBoundingClientRect().top;
                const elementVisible = 150;
                
                if (elementTop < window.innerHeight - elementVisible) {
                    element.classList.add('visible');
                }
            });
        };
        
        // Проверяем при загрузке
        window.addEventListener('DOMContentLoaded', () => {
            // Устанавливаем aria-label для переключателя темы
            const isDark = body.classList.contains('dark-theme');
            themeToggle.setAttribute('aria-label', isDark ? 'Включить светлую тему' : 'Включить темную тему');
            
            // Инициализируем анимацию
            fadeInOnScroll();
            
            // Предотвращаем вспышку нестилизованного контента
            document.body.style.opacity = '1';
        });
        
        // Проверяем при скролле
        window.addEventListener('scroll', fadeInOnScroll);
        
        // Предотвращение FOUC (Flash of Unstyled Content)
        document.body.style.opacity = '0';
        document.body.style.transition = 'opacity 0.3s ease';
        
        // Обработка ошибок загрузки фонового изображения
        const mainBackground = document.querySelector('.main-background');
        if (mainBackground) {
            mainBackground.addEventListener('error', function() {
                console.log('Ошибка загрузки фонового изображения');
                this.style.opacity = '0';
            });
        }
        
        // Обработка ошибок загрузки изображений портфолио
        document.querySelectorAll('.portfolio-img').forEach(img => {
            img.addEventListener('error', function() {
                console.log('Ошибка загрузки изображения портфолио');
                this.style.display = 'none';
                const parent = this.parentElement;
                if (parent) {
                    parent.innerHTML = '<div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;background-color:var(--bg-secondary);color:var(--text-light);font-family:\'Inter\',sans-serif;">Изображение временно недоступно</div>';
                }
            });
        });

        // Улучшенная обработка кнопки "Записаться на съемку"
        const contactButton = document.querySelector('.contact-button');
        if (contactButton) {
            contactButton.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                
                if (href === 'contact.html') {
                    // Разрешаем переход на страницу контактов
                    return true;
                }
            });
        }