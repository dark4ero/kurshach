SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(64) NOT NULL UNIQUE,
    full_name VARCHAR(128) NOT NULL,
    contact VARCHAR(160) DEFAULT '',
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('client', 'staff', 'admin') NOT NULL DEFAULT 'client',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(160) NOT NULL,
    description TEXT NOT NULL,
    price INT NOT NULL,
    duration VARCHAR(80) NOT NULL,
    prep_info TEXT,
    image_path VARCHAR(255),
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS works (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    category VARCHAR(80) NOT NULL,
    shot_date DATE NULL,
    description TEXT,
    tags VARCHAR(255) DEFAULT '',
    service_id INT NULL,
    cover_image VARCHAR(255) DEFAULT '',
    gallery_json TEXT,
    status ENUM('Опубликовано', 'Черновик', 'Архив') NOT NULL DEFAULT 'Опубликовано',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_works_status_cat (status, category),
    INDEX idx_works_date (shot_date),
    CONSTRAINT fk_works_service FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS inquiries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    applicant_name VARCHAR(120) NOT NULL,
    contact VARCHAR(160) NOT NULL,
    work_id INT NULL,
    service_id INT NULL,
    message TEXT,
    status ENUM('Получено', 'Обработано', 'Подтверждено', 'Завершено', 'Отклонено', 'Отменено') NOT NULL DEFAULT 'Получено',
    internal_comment TEXT,
    payment_status VARCHAR(40) NOT NULL DEFAULT 'Не оплачено',
    idempotency_key VARCHAR(64) NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_inq_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    CONSTRAINT fk_inq_work FOREIGN KEY (work_id) REFERENCES works(id) ON DELETE RESTRICT,
    CONSTRAINT fk_inq_service FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS status_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    entity_type ENUM('work', 'inquiry') NOT NULL,
    entity_id INT NOT NULL,
    old_status VARCHAR(40),
    new_status VARCHAR(40) NOT NULL,
    user_id INT NULL,
    changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_hist_entity (entity_type, entity_id),
    CONSTRAINT fk_hist_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    category ENUM('Блог', 'История фотосессии', 'Отчёт о деятельности') NOT NULL DEFAULT 'Блог',
    content TEXT NOT NULL,
    work_id INT NULL,
    image_path VARCHAR(255) DEFAULT '',
    attachment_path VARCHAR(255) DEFAULT '',
    status ENUM('Опубликовано', 'Черновик', 'Архив') NOT NULL DEFAULT 'Опубликовано',
    published_at DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_posts_work FOREIGN KEY (work_id) REFERENCES works(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    author_name VARCHAR(120) NOT NULL,
    service_name VARCHAR(120) DEFAULT '',
    content TEXT NOT NULL,
    rating TINYINT NOT NULL DEFAULT 5,
    is_published TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_rev_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS settings (
    setting_key VARCHAR(64) PRIMARY KEY,
    setting_value TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO users (username, full_name, contact, password_hash, role) VALUES
('admin', 'Дмитрий Крылов (Администратор)', '+7 (999) 123-45-67', '$2y$12$9BFYc4TxLyDJOlCpKYoS8eInunIuLkSHEFaFNKTcL5eyllTaOFGVK', 'admin'),
('staff', 'Анна Смирнова (Сотрудник)', 'staff@photoinfocus.ru', '$2y$12$5.aTPXxfatW..oGqezE17eAJH/7MYH0xV29fQ76XAf0zJDQyU/5NW', 'staff'),
('client', 'Ольга Морозова', '+7 (916) 555-22-33', '$2y$12$E1/gjpPPbZOzvL.QloJhSemT1.v3wusjf2pXTNNkLNZY6xnxmqOA6', 'client');

INSERT INTO services (id, name, description, price, duration, prep_info, image_path) VALUES
(1, 'Свадебная фотосъёмка', 'Полное сопровождение торжества от сборов до финального танца. 300+ обработанных кадров в цветокоррекции и авторской ретуши.', 35000, '8–10 часов', 'Рекомендуем согласовать тайминг за 2 недели и подготовить список обязательных семейных кадров.', 'img/services/s1.png'),
(2, 'Индивидуальная и деловая портретная съёмка', 'Студийная или уличная съёмка с подбором образа, постановкой света и передачей 30 отретушированных фотографий.', 8500, '1,5–2 часа', 'Подготовьте 2–3 комплекта одежды нейтральных тонов и приходите за 15 минут до начала.', 'img/services/p1.png'),
(3, 'Репортажная съёмка мероприятий', 'Динамичная съёмка конференций, концертов, корпоративов и частных событий с оперативной отдачей превью за 24 часа.', 12000, '3–4 часа', 'Передайте программу мероприятия и список ключевых спикеров или гостей.', 'img/services/r1.png'),
(4, 'Семейная фотосессия', 'Тёплая прогулочная или домашняя фотосессия для всей семьи. Помощь с выбором локации и комфортная атмосфера для детей.', 10000, '2 часа', 'Выбирайте удобную одежду в единой цветовой гамме без крупных принтов.', 'img/services/se1.png');

INSERT INTO works (id, title, category, shot_date, description, tags, service_id, cover_image, status) VALUES
(1, 'Свадьба Александра и Марии', 'Свадьбы', '2026-06-14', 'Летняя камерная свадьба в усадьбе Архангельское. Мягкий закатный свет, живые эмоции и классические портреты.', 'свадьба, усадьба, закат, лето', 1, 'img/portfolio/photo1.png', 'Опубликовано'),
(2, 'Деловой портрет для архитектурного бюро', 'Портреты', '2026-07-02', 'Серия студийных деловых портретов для сайта и публикаций в деловой прессе.', 'портрет, бизнес, студия, москва', 2, 'img/portfolio/photo2.png', 'Опубликовано'),
(3, 'Осенняя прогулка в парке Горького', 'Семейная', '2026-09-20', 'Семейная фотосессия на природе в золотой час.', 'семья, осень, парк, прогулка', 4, 'img/portfolio/photo3.png', 'Опубликовано'),
(4, 'Форум цифровых технологий 2026', 'Репортаж', '2026-08-11', 'Репортажная съёмка выступлений спикеров, панельных дискуссий и закулисья конференции.', 'репортаж, конференция, бизнес, сцена', 3, 'img/portfolio/photo4.png', 'Опубликовано'),
(5, 'Утро невесты в стиле минимализм', 'Свадьбы', '2026-05-28', 'Нежная утренняя серия с естественным светом в светлых апартаментах центра Москвы.', 'свадьба, невеста, минимализм, свет', 1, 'img/portfolio/photo5.png', 'Опубликовано'),
(6, 'Творческий портрет музыканта', 'Портреты', '2026-04-18', 'Атмосферная съёмка с контрастным светом для обложки нового альбома.', 'портрет, музыка, творчество, контраст', 2, 'img/portfolio/photo6.png', 'Опубликовано'),
(7, 'Вечерний джазовый концерт', 'Репортаж', '2026-03-25', 'Репортаж с камерного джазового вечера в клубе Игоря Бутмана.', 'репортаж, концерт, джаз, вечер', 3, 'img/portfolio/photo7.png', 'Опубликовано'),
(8, 'Домашняя история семьи Волковых', 'Семейная', NULL, 'Уютная домашняя съёмка в выходной день.', 'семья, дом, уют', 4, 'img/portfolio/photo8.png', 'Опубликовано'),
(9, 'Архивная съёмка зимнего показа 2025', 'Репортаж', '2025-12-10', 'Архивный проект закрытого показа мод.', 'архив, показ, мода', 3, 'img/portfolio/photo9.png', 'Архив');

INSERT INTO posts (id, title, category, content, work_id, image_path, status, published_at) VALUES
(1, 'Как подготовиться к портретной фотосессии', 'Блог', 'Правильный подбор одежды, естественный макияж и спокойный настрой — три главных фактора удачного портрета. В статье разбираем цветовые сочетания и типичные ошибки перед съёмкой.', 2, 'img/blog/blog1.png', 'Опубликовано', '2026-09-10'),
(2, 'История съёмки: свадьба в усадьбе Архангельское', 'История фотосессии', 'Мы начали съёмку в 10 утра с лёгкого тумана над парком, а закончили тёплым закатом у колоннады. За 9 часов удалось сохранить более 380 живых моментов без постановочной скованности.', 1, 'img/blog/blog2.png', 'Опубликовано', '2026-08-22'),
(3, 'Итоги летнего сезона 2026 года', 'Отчёт о деятельности', 'За летний сезон проведено 24 съёмки: 9 свадебных проектов, 8 индивидуальных портретных сессий, 4 семейные прогулки и 3 деловых репортажа. Средний срок передачи готового материала составил 5 календарных дней.', NULL, 'img/blog/blog3.png', 'Опубликовано', '2026-09-01'),
(4, 'Выбор локации в Москве для осенней съёмки', 'Блог', 'Подборка лучших парков и интерьерных фотостудий Москвы с хорошим естественным светом и минимальным потоком прохожих.', 3, 'img/blog/blog4.png', 'Опубликовано', '2026-09-15');

INSERT INTO reviews (author_name, service_name, content, rating) VALUES
('Мария и Александр', 'Свадебная фотосъёмка', 'Огромное спасибо за лёгкость в процессе и потрясающие живые кадры! Получили первые фото уже на следующий день.', 5),
('Елена Соколова', 'Индивидуальная и деловая портретная съёмка', 'Впервые чувствовала себя уверенно перед камерой. Фотографии идеально подошли для сайта компании и резюме.', 5),
('Игорь Петров', 'Репортажная съёмка мероприятий', 'Чёткая работа на конференции, ни один ключевой момент не упущен. Отчётная галерея была готова за сутки.', 5);

INSERT IGNORE INTO settings (setting_key, setting_value) VALUES
('site_title', 'Photo | In Focus'),
('phone', '+7 (999) 123-45-67'),
('email', 'info@photoinfocus.ru'),
('address', 'г. Москва, ул. Покровка, д. 28, студия 4'),
('schedule', 'Ежедневно с 10:00 до 21:00 по предварительной записи'),
('payment_url', '/payment.php');
