Лабораторная работа 5

Файлы работы находятся в папке public/lr5.

1. В phpMyAdmin откройте вкладку SQL и выполните файл database/lr5.sql.
   Он создаст базу students_db, таблицы users и products и добавит двух
   демонстрационных студентов.
2. Проверьте имя модуля MySQL в lr5/db.php. В методичке указано MySQL-8.0.
3. Откройте:
   http://myfirstsite.local/lr5/index.php — список студентов;
   http://myfirstsite.local/lr5/add.php — добавление студента;
   http://myfirstsite.local/lr5/catalog.php — каталог и добавление товара.

Работа с Git по методичке:
Откройте папку проекта в VS Code и выполните в терминале:
git status
git add .
git commit -m "Добавлена лабораторная работа 5"

Для отправки на GitHub создайте репозиторий, затем выполните:
git branch -M main
git remote add origin https://github.com/ВАШ_ЛОГИН/ИМЯ_РЕПОЗИТОРИЯ.git
git push -u origin main

Если репозиторий уже привязан, повторно добавлять origin не нужно.
