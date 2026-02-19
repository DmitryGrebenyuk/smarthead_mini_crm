# Smarthead Mini CRM

Мини-CRM система для сбора и обработки заявок с сайта через универсальный iframe-виджет.

Проект реализует полный цикл работы с заявками:
- получение данных с внешних сайтов через виджет
- сохранение клиентов и заявок
- загрузку файлов
- административную обработку заявок
- статистику обращений

---

## Общая архитектура

Проект построен на Laravel с соблюдением принципов:

- SOLID
- MVC
- DRY
- KISS
- PSR-12

Логика разделена на уровни:
Controller → Service → Repository → Model

Контроллеры содержат только обработку HTTP-запросов.  
Бизнес-логика вынесена в сервисы.  
Работа с БД — через репозитории.

---

## Основные сущности

### User
Менеджеры системы.

Поля:
- name
- email
- password

Роли реализованы через пакет **spatie/laravel-permission**.

---

### Customer
Клиенты, отправляющие заявки.

Поля:
- name
- phone (формат E.164)
- email

---

### Ticket
Заявка клиента.

Поля:
- customer_id
- subject
- message
- status
- manager_replied_at

Статусы:
- new
- in_progress
- done

---

### File
Файлы заявки.

Реализовано через:
spatie/laravel-medialibrary

Файлы привязываются напрямую к модели Ticket.

---

### Виджет обратной связи
Реализован отдельной Blade-страницей:
/widget

Функционал:
- форма отправки заявки
- AJAX отправка в API
- обработка ошибок
- отображение успешной отправки
- готовность для встраивания через iframe

Пример подключения:
```html
<iframe 
    src="http://your-domain.com/widget"
    width="100%"
    height="600"
    frameborder="0">
</iframe>
```
---

## API
Все ответы API оформлены через API Resources.

----
**Для удобного просмотра всех API эндпоинтов реализована документация через Swagger UI**
Все необходимые файлы находятся в папке `public/swagger`
Пример запуска http://127.0.0.1:8000/swagger/swagger.html
---

**Создание заявки**
POST /api/tickets
Параметры:
customer_name
customer_email
customer_phone
subject
message
files[] (optional)

Валидация реализована через FormRequest.
Ограничение: не более одной заявки в сутки с одного email.

*Пример*
Request (JSON):
{
"customer_name": "Иван Иванов",
"customer_email": "ivan@example.com",
"customer_phone": "+380501234567",
"subject": "Вопрос о продукте",
"message": "Подскажите, как подключить виджет?",
"files": []  // Опционально, можно отправлять файлы
}

Response (201 Created):
{
"id": 12,
"customer_id": 3,
"subject": "Вопрос о продукте",
"message": "Подскажите, как подключить виджет?",
"status": "new",
"manager_replied_at": null,
"created_at": "2026-02-19T16:00:00",
"updated_at": "2026-02-19T16:00:00"
}

Response (400 Bad Request, если заявка уже есть за день):
{
"message": "You can submit only one ticket per day."
}

**Статистика заявок**
GET /api/tickets/statistics
Возвращает:
- количество за сутки
- количество за неделю
- количество за месяц
Расчёт выполнен через Carbon и Eloquent scopes.

*Пример*
Response (200 OK):
{
"today": 5,
"week": 23,
"month": 87
}

**Список заявок (для админки, авторизация обязательна)**
GET /api/tickets

Query Parameters (опционально):
- status — фильтр по статусу: new, in_progress, done
- email — фильтр по email клиента
- phone — фильтр по телефону клиента
- date_from — фильтр по дате создания с
- date_to — фильтр по дате создания до

*Пример*
[
    {
        "id": 12,
        "customer": {
            "id": 3,
            "name": "Иван Иванов",
            "email": "ivan@example.com",
            "phone": "+380501234567"
        },
        "subject": "Вопрос о продукте",
        "message": "Подскажите, как подключить виджет?",
        "status": "new",
        "manager_replied_at": null,
        "created_at": "2026-02-19T16:00:00"
    },
    {
        "id": 11,
        "customer": {
            "id": 4,
            "name": "Мария Петрова",
            "email": "maria@example.com",
            "phone": "+380501112233"
        },
        "subject": "Проблема с оплатой",
        "message": "Оплата не проходит",
        "status": "in_progress",
        "manager_replied_at": "2026-02-19T14:30:00",
        "created_at": "2026-02-18T09:15:00"
    }
]

---

## Административная панель
Доступ только для пользователей с ролью manager
Раздел:
/admin/tickets

Функционал:
- список заявок
- фильтрация:
  - email
  - телефон
  - статус
  - диапазон дат
- просмотр деталей заявки
- просмотр прикреплённых файлов
- изменение статуса заявки
- блок статистики (сутки / неделя / месяц)

Интерфейс реализован на Blade + Bootstrap.

---

## Тестовые данные
Проект содержит:
- migrations
- factories
- seeders
Генерируются:
- менеджеры
- клиенты
- заявки
Запуск:
php artisan migrate:fresh --seed

Тестовые учетные записи
Менеджер (доступ к админке)
Email: manager@example.com
Пароль: password

Обычный пользователь (только виджет)
Email: user@example.com
Пароль: password

Примечание: Роли назначены через spatie/laravel-permission. Менеджер имеет доступ к маршрутам /admin/*, обычный пользователь видит только виджет /widget.

---

## Установка проекта
1. Установка зависимостей
   composer install
2. Настройка окружения
   cp .env.example .env
   php artisan key:generate
3. Миграции и тестовые данные
   php artisan migrate --seed
4. Запуск
   php artisan serve

**Используемые пакеты**
- spatie/laravel-permission
- spatie/laravel-medialibrary

**Особенности реализации**
- строгая валидация через FormRequest
- сервисный слой для бизнес-логики
- репозитории для работы с БД
- ограничения на отправку заявок (anti-spam)
- чистая структура проекта
- минимальная логика в контроллерах

---

## Тестирование

Проект покрыт базовыми Feature-тестами для проверки ключевого функционала:

- доступ менеджера к административной панели;
- запрет доступа обычному пользователю;
- создание заявки через API;
- валидация входящих данных;
- ограничение повторной отправки заявки (не более одной в сутки);
- изменение статуса заявки менеджером;
- загрузка файлов к заявке.

Пересоздать тестовую базу:
php artisan migrate:fresh --env=testing

Запуск тестов:
php artisan test
