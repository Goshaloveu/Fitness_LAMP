Локальный хостинг запущенный с помощью xampp находится не в дефолтной директории "C:/xampp/htdocs", а в "C:/Users/gosha\OneDrive/Документы/Веб-дизайн/Chp_2"

А обращаться к хостингу надо не через 127.0.0.1, а через georgiykudryashov.com

Сделано по инструкции
Настройка Virtual Host (Для продвинутых)

Если хотите использовать свою директорию напрямую:

### Шаг 1: Откройте файл конфигурации Apache
```
C:\xampp\apache\conf\extra\httpd-vhosts.conf
```

### Шаг 2: Добавьте в конец файла:
```apache
<VirtualHost georgiykudryashov.com:80>
    DocumentRoot "C:/Users/gosha/OneDrive/Документы/Веб-дизайн/Chp_2/6/Code"
    ServerName georgiykudryashov.com
    <Directory "C:/Users/gosha/OneDrive/Документы/Веб-дизайн/Chp_2/6/Code">
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

⚠️ **ВАЖНО**: Замените слэши на прямые `/` а не обратные `\`

### Шаг 3: Отредактируйте hosts файл
Откройте файл (от имени администратора):
```
C:\Windows\System32\drivers\etc\hosts
```

Добавьте строку:
```
127.0.0.1    georgiykudryashov.com
```

### Шаг 4: Перезапустите Apache
В XAMPP Control Panel:
1. Остановите Apache (Stop)
2. Запустите снова (Start)

### Шаг 5: Откройте в браузере
```
http://georgiykudryashov.com/
```
