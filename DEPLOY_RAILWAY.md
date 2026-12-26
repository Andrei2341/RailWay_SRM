# Публикация Mobilograf на Railway

## 1. Подготовить GitHub

Загрузите обновлённую папку проекта в GitHub. В Railway выберите **New Project → Deploy from GitHub repo**, подключите репозиторий и создайте сервис сайта из него. Корень проекта — папка, в которой лежат `index.html` и `composer.json`.

## 2. Добавить PostgreSQL

В этом же Railway-проекте выберите **New → Database → PostgreSQL**. В Variables сервиса сайта добавьте переменную:

- `DATABASE_URL` = `${{Postgres.DATABASE_URL}}`

Если сервис базы назван не `Postgres`, замените имя в ссылке на фактическое имя сервиса. После добавления переменной Railway перезапустит сайт.

## 3. Создать таблицы в облачной базе

Чтобы выполнить SQL через pgAdmin, временно включите Public Access у PostgreSQL: откройте сервис базы → Settings → Networking → Add Public Access. В Variables базы появится DATABASE_PUBLIC_URL; host и port для pgAdmin Railway также покажет в настройках. Логин, пароль и имя базы возьмите из Variables (PGUSER, PGPASSWORD, PGDATABASE). После миграций отключите Public Access. Не публикуйте эти значения и не добавляйте в Git.

В pgAdmin откройте Query Tool для облачной базы и выполните по очереди:

1. `api/migrations/000_users.sql`
2. `api/migrations/001_crm_storage.sql`

Локальная база из pgAdmin не переносится автоматически: это отдельная новая база в Railway.

## 4. Проверить сайт

Откройте публичный домен Railway, зарегистрируйте тестовый аккаунт и отправьте тестовую заявку. В CRM войдите аккаунтом с одним из адресов, разрешённых в `api/crm.php`: `kirillkirilenko837@gmail.com` или `kastaenjoyer@gmail.com`. Затем откройте сайт с телефона или другого компьютера по тому же публичному домену.

Railway запускает PHP-сервис из `composer.json`; отдельный локальный PHP-сервер на компьютере для этого не нужен.
