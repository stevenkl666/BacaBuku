<div align="center">

# 📚 BacaBuku

### Your Digital Reading Space

A web-based reading platform to discover books, explore chapters, and enjoy a better digital reading experience.

<br />

[![Live Demo](https://img.shields.io/badge/Live%20Demo-Visit%20Website-16a34a?style=for-the-badge)](https://stevenlibrary.site.je/)
[![Laravel](https://img.shields.io/badge/Laravel-Framework-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com/)
[![PHP](https://img.shields.io/badge/PHP-Language-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)

</div>

---

## 🌐 Live Demo

Experience BacaBuku directly through the deployed website:

**[https://stevenlibrary.site.je/](https://stevenlibrary.site.je/)**

---

## 📖 About The Project

**BacaBuku** is a web-based digital reading platform developed to provide users with a convenient way to explore and read books online.

The application provides book browsing, chapter-based reading, bookmarking, and reading history features. It also includes an administrative dashboard for managing the platform's content.

This project was developed as a personal project to explore web application development using Laravel and its ecosystem.

## ✨ Features

### 👤 User Features

- **User Authentication** — Register, login, and manage user accounts.
- **Book Catalog** — Browse the available book collection.
- **Book Details** — View book information and available content.
- **Chapter Reading** — Read books through individual chapters.
- **PDF Reading** — Access supported books in PDF format.
- **Bookmarks** — Save books for easier access.
- **Reading History** — Keep track of reading activity.
- **User Profile** — Manage personal account information.

### 🛠️ Admin Features

- **Admin Dashboard** — Access the content management dashboard.
- **Book Management** — Create, view, update, and manage books.
- **Chapter Management** — Organize and manage book chapters.
- **Genre Management** — Manage book categories and genres.
- **Page Management** — Manage reading page content.
- **User Role Management** — Separate administrative access from regular users.

## 🧰 Tech Stack

| Technology   | Purpose                       |
| ------------ | ----------------------------- |
| PHP          | Backend programming language  |
| Laravel      | Backend framework             |
| Blade        | Server-side templating        |
| JavaScript   | Frontend interactions         |
| Tailwind CSS | UI styling                    |
| MySQL        | Database                      |
| Vite         | Frontend build tool           |
| Composer     | PHP dependency management     |
| NPM          | JavaScript package management |

## 📂 Project Structure

```text
baca-buku/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   ├── Models/
│   └── Providers/
├── bootstrap/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
├── storage/
├── tests/
├── artisan
├── composer.json
├── package.json
└── vite.config.js
```

## ⚙️ Installation & Setup

Follow these steps to run BacaBuku locally.

### 1. Clone the repository

```bash
git clone https://github.com/stevenkl666/BacaBuku.git
cd BacaBuku
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Install JavaScript dependencies

```bash
npm install
```

### 4. Configure environment

```bash
cp .env.example .env
```

Configure your database credentials inside the `.env` file.

### 5. Generate application key

```bash
php artisan key:generate
```

### 6. Run database migrations

```bash
php artisan migrate --seed
```

### 7. Build frontend assets

```bash
npm run build
```

### 8. Start the development server

```bash
php artisan serve
```

Open the application at:

```text
http://127.0.0.1:8000
```

## 🔐 Environment Configuration

Make sure your `.env` file is configured with the appropriate application and database settings.

**Important:** Never commit your `.env` file or expose sensitive credentials in the repository.

## 👨‍💻 Author

**Steven**

Software Engineering Student | Backend Developer

- GitHub: [@stevenkl666](https://github.com/stevenkl666)
- Website: [BacaBuku](https://stevenlibrary.site.je/)

---

<div align="center">

**Built with ❤️ using Laravel**

⭐ If you find this project interesting, consider giving it a star!

</div>
