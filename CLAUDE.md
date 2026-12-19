# ПР 45: каталог студентов и GitHub (ПМ01)

Репозиторий: https://github.com/MarFaus/pm01-45-student-catalog

## Запуск и тесты
- PHP: `C:\Users\Public\kassa6379-tools\php\php.exe`, composer: `C:\Users\Public\kassa6379-tools\composer.phar`.
- `php artisan migrate:fresh --seed`, `php artisan serve`; тесты `php artisan test` (8).
- Отчёт docx собирается из `docs/report/report.md` скриптом md2docx (python-docx); титул: Глущенко, Мартыненко, Сулейменов.

## Решения
- SQLite вместо MySQL/XAMPP (методичка разрешает).
- Репозиторий публичный, хотя в методичке приватный: так решил пользователь.
- Разработка в ветке feature/add-student, слита в main через PR.
- Этот же проект разворачивается в ПР 52 (VPS в WSL).

## Подводные камни
- Скелетный CLAUDE.md/AGENTS.md с Boost удалены, Boost не ставили.
- Создание репозитория через GitHub MCP даёт 403, репозитории создавались в браузере.
