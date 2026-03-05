# Каталог книг

Web-приложение на Yii2 + MySQL для управления каталогом книг и авторов.

## Требования

- PHP 8.1+
- MySQL 8+ / MariaDB 10.3+
- Composer

## Установка

### 1. Установить зависимости

```bash
composer install
```

### 2. Создать файл окружения

```bash
cp .env.example .env
```

Заполнить `.env` своими значениями:

```dotenv
# Режим отладки
YII_DEBUG=true
YII_ENV=dev

# Подключение к БД
DB_DSN="mysql:host=localhost;dbname=book_catalog"
DB_USERNAME=root
DB_PASSWORD=your_password

# Ключ валидации cookie (любая случайная строка)
COOKIE_VALIDATION_KEY=your_random_secret_key

# API-ключ SmsPilot (тестовый эмулятор — SMS реально не отправляются)
SMSPILOT_API_KEY=XXXXXXXXXXXXYYYYYYYYYYYYZZZZZZZZXXXXXXXXXXXXYYYYYYYYYYYYZZZZZZZZ
```

### 3. Создать базу данных

```sql
CREATE DATABASE book_catalog CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 4. Применить миграции

```bash
php yii migrate
```

Будут созданы таблицы: `user`, `author`, `book`, `book_author`, `subscription`.

### 6. Запустить приложение

```bash
php yii serve
```

Приложение будет доступно по адресу: http://localhost:8080

## Структура

```
controllers/        Контроллеры
  BookController      CRUD книг
  AuthorController    CRUD авторов
  ReportController    Отчёт ТОП-10 авторов
  SubscriptionController  Подписка на автора
  SiteController      Авторизация, регистрация
models/             Модели
  Book                Книга (название, год, описание, ISBN, обложка)
  Author              Автор (ФИО)
  BookAuthor          Связь книга — автор (many-to-many)
  Subscription        Подписка гостя на автора (телефон)
  User                Пользователь
  BookSearch           Поиск/фильтрация книг
  AuthorSearch         Поиск/фильтрация авторов
  LoginForm, SignupForm  Формы авторизации и регистрации
components/         Компоненты
  SmsPilotService     SMS-уведомления через smspilot.ru
```

## SMS-уведомления

При добавлении новой книги система автоматически отправляет SMS всем подписчикам авторов этой книги через API [SmsPilot](https://smspilot.ru/).

В `.env` указан тестовый ключ-эмулятор — реальные SMS не отправляются. Для боевого режима замените `SMSPILOT_API_KEY` на ключ из [личного кабинета SmsPilot](https://smspilot.ru/my-settings.php).
