
# Menggunakan PHP dan Apache sebagai web server
FROM php:8.2-apache

# Mengaktifkan ekstensi untuk koneksi database MySQL
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Menentukan folder kerja aplikasi
WORKDIR /var/www/html

# Menyalin file aplikasi ke dalam web server
COPY app/ /var/www/html/

# Membuka port web server
EXPOSE 80
