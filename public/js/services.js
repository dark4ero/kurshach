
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
        
        // Фильтрация услуг по категориям
        const serviceCategories = document.querySelectorAll('.service-category');
        const serviceDetails = document.querySelectorAll('.service-detail');
        
        serviceCategories.forEach(category => {
            category.addEventListener('click', function() {
                // Убираем активный класс у всех категорий
                serviceCategories.forEach(cat => cat.classList.remove('active'));
                // Добавляем активный класс нажатой категории
                this.classList.add('active');
                
                const selectedCategory = this.getAttribute('data-category');
                
                // Показываем/скрываем детали услуг
                serviceDetails.forEach(detail => {
                    const detailId = detail.getAttribute('id');
                    
                    if (selectedCategory === 'all' || detailId === `${selectedCategory}-detail`) {
                        detail.style.display = 'block';
                        setTimeout(() => {
                            detail.style.opacity = '1';
                        }, 10);
                    } else {
                        detail.style.opacity = '0';
                        setTimeout(() => {
                            detail.style.display = 'none';
                        }, 300);
                    }
                });
                
                // Плавный скролл к выбранной категории
                if (selectedCategory !== 'all') {
                    const targetElement = document.getElementById(`${selectedCategory}-detail`);
                    if (targetElement) {
                        const headerHeight = document.querySelector('.header-minimal').offsetHeight;
                        const targetPosition = targetElement.getBoundingClientRect().top + window.pageYOffset - headerHeight;
                        
                        window.scrollTo({
                            top: targetPosition,
                            behavior: 'smooth'
                        });
                    }
                }
            });
        });
        
        // Обработка кликов по категориям из якорных ссылок
        const hash = window.location.hash;
        if (hash) {
            const categoryId = hash.substring(1); // Убираем # из начала
            const categoryButton = document.getElementById(categoryId);
            if (categoryButton) {
                setTimeout(() => {
                    categoryButton.click();
                }, 100);
            }
        }
        
        // FAQ аккордеон
        const faqQuestions = document.querySelectorAll('.faq-question');
        
        faqQuestions.forEach(question => {
            question.addEventListener('click', function() {
                const answer = this.nextElementSibling;
                const toggle = this.querySelector('.faq-toggle');
                
                // Закрываем все открытые ответы
                document.querySelectorAll('.faq-answer').forEach(item => {
                    if (item !== answer && item.classList.contains('active')) {
                        item.classList.remove('active');
                        item.previousElementSibling.querySelector('.faq-toggle').textContent = '+';
                    }
                });
                
                // Переключаем текущий ответ
                answer.classList.toggle('active');
                toggle.textContent = answer.classList.contains('active') ? '−' : '+';
            });
        });
        
        // Обработка выбора пакета услуг
        const packageButtons = document.querySelectorAll('.package-button');
        
        packageButtons.forEach(button => {
            button.addEventListener('click', function() {
                const packageType = this.getAttribute('data-package');
                let packageName = '';
                let packagePrice = '';
                
                // Определяем название и цену пакета
                switch(packageType) {
                    case 'basic':
                        packageName = 'Базовый';
                        packagePrice = '25 000 ₽';
                        break;
                    case 'standard':
                        packageName = 'Стандартный';
                        packagePrice = '45 000 ₽';
                        break;
                    case 'premium':
                        packageName = 'Премиум';
                        packagePrice = '70 000 ₽';
                        break;
                }
                
                // Показываем уведомление
                const originalText = this.innerHTML;
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Обработка...';
                
                setTimeout(() => {
                    this.innerHTML = originalText;
                    alert(`Вы выбрали пакет "${packageName}" стоимостью ${packagePrice}\n\nСейчас вы будете перенаправлены на страницу контактов для оформления заявки.`);
                    
                    // Перенаправляем на страницу контактов
                    window.location.href = 'contact.html';
                }, 800);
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
