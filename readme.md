# Лабораторная работа №5: Запуск сайта в контейнере

## Цель работы

Выполнив данную работу, мы сможем подготовить образ контейнера для запуска веб-сайта на базе Apache HTTP Server + PHP (mod_php) + MariaDB.

## Задание

Создать `Dockerfile` для сборки образа контейнера, который будет содержать веб-сайт на базе `Apache HTTP Server + PHP (mod_php) + MariaDB`. База данных MariaDB должна храниться в монтируемом томе. Сервер должен быть доступен по порту 8000.

Установить сайт `WordPress`. Проверить работоспособность сайта.

### Выполнение  

Создала репозиторий и клонировала себе на компьютер.

```
D:\CV(2026)>git clone https://github.com/1daria0/containers05.git
```

Cоздала файл Dockerfile. Открыла через блокнот и вставила код.

```
D:\CV(2026)\containers05>type nul > Dockerfile.txt
```

```
FROM debian:latest
RUN apt-get update && \
    apt-get install -y apache2 php libapache2-mod-php php-mysql mariadb-server && \
    apt-get clean
```

#### Сборка временного образа

Выполнила сборку:

```
D:\CV(2026)\containers05>docker build -t temp-apache-php-mariadb -f Dockerfile.txt .
[+] Building 8.0s (6/6) FINISHED
```

Запустила контейнер, который не остановится.(сделала так, потому что не получалось по другому. контейнер просто не хотел запускаться, приложение не хотело ни удалять ни запускать контейнер. переделывала из-за этого данную работа раза 3)

```
D:\CV(2026)\containers05>docker run -d --name temp_container temp-apache-php-mariadb tail -f /dev/null
c9da688fae41d0b4a2cf305830a92f074c0907ca5e5d7df60e7a67dda1565754
```

#### Создание локальных папок для конфигураций

Создала структуру папок `files` с подпапками:

```
D:\CV(2026)\containers05>mkdir files

D:\CV(2026)\containers05>mkdir files\apache2

D:\CV(2026)\containers05>mkdir files\php

D:\CV(2026)\containers05>mkdir files\mariadb
```

#### Копирование конфигурационных файлов из контейнера

Скопировала файлы конфигурации, используя версию PHP 8.4:

```
D:\CV(2026)\containers05>docker cp temp_container:/etc/apache2/sites-available/000-default.conf files\apache2\
Successfully copied 3.07kB to D:\CV(2026)\containers05\files\apache2\

D:\CV(2026)\containers05>docker cp temp_container:/etc/apache2/apache2.conf files\apache2\
Successfully copied 9.22kB to D:\CV(2026)\containers05\files\apache2\

D:\CV(2026)\containers05>docker cp temp_container:/etc/php/8.4/apache2/php.ini files\php\
Successfully copied 71.2kB to D:\CV(2026)\containers05\files\php\

D:\CV(2026)\containers05>docker cp temp_container:/etc/mysql/mariadb.conf.d/50-server.cnf files\mariadb\
Successfully copied 5.63kB to D:\CV(2026)\containers05\files\mariadb\
```

#### Остановка и удаление временного контейнера

Остановила и удалила контейнер.

```
D:\CV(2026)\containers05>docker stop temp_container
temp_container

D:\CV(2026)\containers05>docker rm temp_container
temp_container
```

#### Настройка конфигурационных файлов

Отредактировала каждый файл.

```
D:\CV(2026)\containers05>notepad files\apache2\000-default.conf
```

* Раскомментировала и изменила #ServerName `www.example.com` на `ServerName localhost`.

* Заменила `ServerAdmin webmaster@localhost` на свой email: `ServerAdmin daragicu2@gmail.com`.

* После строки `DocumentRoot /var/www/html` добавила `DirectoryIndex index.php index.html`.

```
D:\CV(2026)\containers05>notepad files\apache2\apache2.conf
```

* В самом конце добавила строку `ServerName localhost`.

```
D:\CV(2026)\containers05>notepad files\php\php.ini
```

* Нашла `;error_log = php_errors.log` и заменила на `error_log = /var/log/php_errors.log`.

* Нашла и добаввила в конце:

```
memory_limit = 128M
upload_max_filesize = 128M
post_max_size = 128M
max_execution_time = 120
```

```
D:\CV(2026)\containers05>notepad files\mariadb\50-server.cnf
```

* Раскомментировала строку `#log_error = /var/log/mysql/error.log`.

#### Создание папки и файла supervisor

Создала папку `supervisor` и файл конфигурации:

```
D:\CV(2026)\containers05>mkdir files\supervisor

D:\CV(2026)\containers05>notepad files\supervisor\supervisord.conf
```

Вставила содержимое: 

```
[supervisord]
nodaemon=true
logfile=/dev/null
user=root

[program:apache2]
command=/usr/sbin/apache2ctl -D FOREGROUND
autostart=true
autorestart=true
startretries=3
stderr_logfile=/proc/self/fd/2
user=root

[program:mariadb]
command=/usr/sbin/mariadbd --user=mysql
autostart=true
autorestart=true
startretries=3
stderr_logfile=/proc/self/fd/2
user=mysql
```

#### Создание финального Dockerfile

Открыла файл `Dockerfile` и вставила следующий код.

```
D:\CV(2026)\containers05>notepad Dockerfile
```

```
FROM debian:latest

RUN apt-get update && \
    apt-get install -y apache2 php8.4 libapache2-mod-php8.2 php8.4-mysql mariadb-server supervisor && \
    apt-get clean

VOLUME /var/lib/mysql
VOLUME /var/log

ADD https://wordpress.org/latest.tar.gz /var/www/html/
RUN tar -xzf /var/www/html/latest.tar.gz -C /var/www/html/ && \
    rm /var/www/html/latest.tar.gz

COPY files/apache2/000-default.conf /etc/apache2/sites-available/000-default.conf
COPY files/apache2/apache2.conf /etc/apache2/apache2.conf
COPY files/php/php.ini /etc/php/8.4/apache2/php.ini
COPY files/mariadb/50-server.cnf /etc/mysql/mariadb.conf.d/50-server.cnf
COPY files/supervisor/supervisord.conf /etc/supervisor/conf.d/supervisord.conf

RUN mkdir /var/run/mysqld && chown mysql:mysql /var/run/mysqld

EXPOSE 80

CMD ["/usr/bin/supervisord", "-n", "-c", "/etc/supervisor/conf.d/supervisord.conf"]
```

#### Сборка финального образа и запуск контейнера

Собрала образ:

```
D:\CV(2026)\containers05>docker build -t apache2-php-mariadb .
[+] Building 148.8s (16/16) FINISHED
```

Затем запустила контейнер с портом 8000:

```
D:\CV(2026)\containers05>docker run -d --name wordpress_site -p 8000:80 apache2-php-mariadb
9c93b297025d45329a90f4514736bd7e46b11d514619ff44e7a7936c06189629
```

#### Создание базы данных

Подключилась к MariaDB внутри контейнера:

```
D:\CV(2026)\containers05>docker exec -it wordpress_site mysql
```

Выполнил SQL-команды:

```sql
MariaDB [(none)]> CREATE DATABASE wordpress;
Query OK, 1 row affected (0.006 sec)

MariaDB [(none)]> CREATE USER 'wordpress'@'localhost' IDENTIFIED BY 'wordpress';
Query OK, 0 rows affected (0.025 sec)

MariaDB [(none)]> GRANT ALL PRIVILEGES ON wordpress.* TO 'wordpress'@'localhost';
Query OK, 0 rows affected (0.004 sec)

MariaDB [(none)]> FLUSH PRIVILEGES;
Query OK, 0 rows affected (0.001 sec)

MariaDB [(none)]> EXIT;
Bye
```

#### Установка WordPress

Открыла браузер и перешла по адресу `http://localhost:8000/wordpress/`. Следовала инструкциям установщика. При запросе параметров базы данных ввела:

Имя базы данных: wordpress

Имя пользователя: wordpress

Пароль: wordpress

Адрес сервера базы данных: localhost

Префикс таблиц: wp_

После завершения установки скопировала файл `wp-config.php` из контейнера в локальную папку files:

```
D:\CV(2026)\containers05>docker exec wordpress_site cat /var/www/html/wordpress/wp-config.php > files\wp-config.php

```
Отредактировала `Dockerfile`, добавив строку после копирования других конфигураций:

```
COPY files/wp-config.php /var/www/html/wordpress/wp-config.php
```

Затем пересобрала образ и перезапустила контейнер.

#### Итог

После всех этапов перезагрузила сайт `wordpress`. Он успешно загрузился и все функции работают.

## Вопросы

1. Какие файлы конфигурации были изменены?

`000-default.conf`, `apache2.conf`, `php.ini`, `50-server.cnf`.

2. За что отвечает инструкция `DirectoryIndex` в файле конфигурации `apache2`?

Определяет, какой файл будет отдаваться при обращении к каталогу.

3. Зачем нужен файл `wp-config.php`?

Содержит параметры подключения к БД и другие настройки, необходимые WordPress.

4. За что отвечает параметр `post_max_size` в файле конфигурации php?

Ограничивает максимальный размер данных, отправляемых методом POST.

5. Укажите, на ваш взгляд, какие недостатки есть в созданном образе контейнера?

* Несколько процессов в одном контейнере.

* Учётные данные вшиты в образ.

* Большой размер образа.
