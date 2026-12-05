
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
        
        // FAQ аккордеон (в стиле страницы услуг)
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
        
        // Обработка формы обратной связи
        const contactForm = document.getElementById('contactForm');
        const formNotification = document.getElementById('formNotification');
        
        if (contactForm) {
            contactForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Простая валидация
                const name = document.getElementById('name').value.trim();
                const phone = document.getElementById('phone').value.trim();
                const service = document.getElementById('service').value;
                const message = document.getElementById('message').value.trim();
                
                if (!name || !phone || !service || !message) {
                    showNotification('Пожалуйста, заполните все обязательные поля', 'error');
                    return;
                }
                
                // В реальном приложении здесь был бы AJAX-запрос к серверу
                // Имитация отправки
                showNotification('Ваша заявка успешно отправлена! Я свяжусь с вами в ближайшее время.', 'success');
                
                // Сброс формы
                setTimeout(() => {
                    contactForm.reset();
                }, 3000);
            });
        }
        
        function showNotification(message, type) {
            formNotification.textContent = message;
            formNotification.className = 'form-notification ' + type;
            
            // Автоматически скрываем уведомление через 5 секунд
            setTimeout(() => {
                formNotification.className = 'form-notification';
            }, 5000);
        }
        
        // Плавный скролл с учетом фиксированной шапки
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                
                if (href === '#' || href.startsWith('#!')) return;
                
                // Если это якорная ссылка
                if (href.startsWith('#')) {
                    e.preventDefault();
                    
                    const targetElement = document.querySelector(href);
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
            
            // Открываем первый FAQ для лучшего UX
            if (faqQuestions.length > 0) {
                faqQuestions[0].click();
            }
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
        
        // Маска для телефона
        const phoneInput = document.getElementById('phone');
        if (phoneInput) {
            phoneInput.addEventListener('input', function(e) {
                let value = this.value.replace(/\D/g, '');
                
                if (value.length > 0) {
                    value = '+7 (' + value.substring(1, 4) + ') ' + value.substring(4, 7) + '-' + value.substring(7, 9) + '-' + value.substring(9, 11);
                }
                
                this.value = value;
            });
        }
