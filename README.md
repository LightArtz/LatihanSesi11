# Online Story - Laravel Session & Middleware

Project ini adalah latihan implementasi fitur Login, Logout, Register, dan CRUD Artikel menggunakan Laravel 11 dengan Session dan Middleware manual.

## 📋 Fitur Utama
* **Registrasi Author:** Password dienkripsi menggunakan Bcrypt (Hash).
* **Login & Logout:** Menggunakan Laravel Session manual.
* **Middleware Proteksi:** Halaman `Article Form` hanya bisa diakses jika user sudah login.
* **Create Artikel:** Artikel disimpan otomatis dengan ID author yang sedang login.

## 🚀 Cara Install & Setup (Run Local)

Ikuti langkah-langkah ini untuk menjalankan project di komputer Anda:

### 1. Clone Repository & Install Dependencies
Jalankan perintah ini di terminal:

``'
git clone <LINK_REPOSITORY_GITHUB_ANDA>
cd OnlineStory

# Install Library PHP
composer install

# Install Library Frontend (Bootstrap)
npm install
npm run dev
'''

### 2\. Setup Environment (.env)

Duplikat file .env.example dan ubah namanya menjadi .env.

Bash

Plain textANTLR4BashCC#CSSCoffeeScriptCMakeDartDjangoDockerEJSErlangGitGoGraphQLGroovyHTMLJavaJavaScriptJSONJSXKotlinLaTeXLessLuaMakefileMarkdownMATLABMarkupObjective-CPerlPHPPowerShell.propertiesProtocol BuffersPythonRRubySass (Sass)Sass (Scss)SchemeSQLShellSwiftSVGTSXTypeScriptWebAssemblyYAMLXML`   cp .env.example .env   `

Buka file .env dan sesuaikan konfigurasi database:

Ini, TOML

Plain textANTLR4BashCC#CSSCoffeeScriptCMakeDartDjangoDockerEJSErlangGitGoGraphQLGroovyHTMLJavaJavaScriptJSONJSXKotlinLaTeXLessLuaMakefileMarkdownMATLABMarkupObjective-CPerlPHPPowerShell.propertiesProtocol BuffersPythonRRubySass (Sass)Sass (Scss)SchemeSQLShellSwiftSVGTSXTypeScriptWebAssemblyYAMLXML`   DB_CONNECTION=mysql  DB_HOST=127.0.0.1  DB_PORT=3306  DB_DATABASE=online_story  DB_USERNAME=root  DB_PASSWORD=   `

### 3\. Finalisasi Setup

Kembali ke terminal, jalankan perintah ini satu per satu:

Bash

Plain textANTLR4BashCC#CSSCoffeeScriptCMakeDartDjangoDockerEJSErlangGitGoGraphQLGroovyHTMLJavaJavaScriptJSONJSXKotlinLaTeXLessLuaMakefileMarkdownMATLABMarkupObjective-CPerlPHPPowerShell.propertiesProtocol BuffersPythonRRubySass (Sass)Sass (Scss)SchemeSQLShellSwiftSVGTSXTypeScriptWebAssemblyYAMLXML`   # Generate Key Laravel  php artisan key:generate  # Pastikan Anda sudah membuat database 'online_story' di phpMyAdmin  # Lalu jalankan migrasi tabel:  php artisan migrate  # Jalankan Server  php artisan serve   `

Akses website di: http://127.0.0.1:8000

**Created by:** Kelson Vincien
