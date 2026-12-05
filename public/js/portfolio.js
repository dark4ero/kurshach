
        // Управление темами
        const themeToggle = document.getElementById('themeToggle');
        const body = document.body;
        
        // Проверяем сохраненную тему
        const savedTheme = localStorage.getItem('theme');
        
        // Устанавливаем тему
        if (savedTheme === 'dark') {
            body.classList.add('dark-theme');
        } else if (!savedTheme && window.matchMedia('(prefers-color-scheme: dark)').matches) {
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
        
        // Фильтрация портфолио
        const portfolioFilters = document.querySelectorAll('.portfolio-filter');
        const portfolioItems = document.querySelectorAll('.portfolio-item');
        
        portfolioFilters.forEach(filter => {
            filter.addEventListener('click', function() {
                // Убираем активный класс у всех фильтров
                portfolioFilters.forEach(f => f.classList.remove('active'));
                // Добавляем активный класс нажатому фильтру
                this.classList.add('active');
                
                const selectedFilter = this.getAttribute('data-filter');
                
                // Показываем/скрываем работы
                portfolioItems.forEach(item => {
                    const itemCategory = item.getAttribute('data-category');
                    
                    if (selectedFilter === 'all' || selectedFilter === itemCategory) {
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
        
        // Модальное окно для просмотра фото
        const modal = document.getElementById('imageModal');
        const modalImage = document.getElementById('modalImage');
        const modalTitle = document.getElementById('modalTitle');
        const modalDescription = document.getElementById('modalDescription');
        const modalClose = document.getElementById('modalClose');
        
        // Открытие модального окна при клике на работу
        portfolioItems.forEach(item => {
            item.addEventListener('click', function() {
                const img = this.querySelector('img');
                const title = this.querySelector('.portfolio-item-title').textContent;
                const description = this.querySelector('.portfolio-item-description').textContent;
                
                modalImage.src = img.src;
                modalImage.alt = img.alt;
                modalTitle.textContent = title;
                modalDescription.textContent = description;
                
                modal.style.display = 'flex';
                document.body.style.overflow = 'hidden';
            });
        });
        
        // Закрытие модального окна
        modalClose.addEventListener('click', function() {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        });
        
        // Закрытие модального окна при клике вне его
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                modal.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        });
        
        // Закрытие модального окна клавишей Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && modal.style.display === 'flex') {
                modal.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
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
        
        // Проверяем при загрузке и при скролле
        window.addEventListener('DOMContentLoaded', () => {
            document.body.style.opacity = '1';
            fadeInOnScroll();
        });
        
        window.addEventListener('scroll', fadeInOnScroll);
        
        // Предотвращение FOUC (Flash of Unstyled Content)
        document.body.style.opacity = '0';
        document.body.style.transition = 'opacity 0.3s ease';
        
        // Обработка ошибок загрузки изображений
        document.querySelectorAll('img').forEach(img => {
            img.addEventListener('error', function() {
                console.log('Ошибка загрузки изображения');
                // Заменяем на заглушку
                this.src = 'data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="800" height="600" viewBox="0 0 800 600"><rect width="800" height="600" fill="%23f0f0f0"/><text x="400" y="300" font-family="Arial" font-size="24" fill="%23999" text-anchor="middle">Изображение не загружено</text></svg>';
            });
        });

     