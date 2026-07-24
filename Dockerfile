# Immagine ufficiale PHP 8.2 con server Apache integrato
FROM php:8.2-apache

# Abilita il modulo mod_rewrite di Apache (necessario per le regole .htaccess e clean URLs)
RUN a2enmod rewrite

# Installazione delle estensioni PHP necessarie per la connessione al database MySQL PDO
RUN docker-php-ext-install pdo pdo_mysql

# Impostazione della cartella di lavoro principale all'interno del container
WORKDIR /var/www/html

# Copia dei sorgenti dell'applicazione nella cartella di esecuzione di Apache
COPY . /var/www/html/

# Impostazione dei permessi utente appropriati per il server web Apache
RUN chown -R www-data:www-data /var/www/html

# Porta di ascolto interna del container Apache
EXPOSE 80
