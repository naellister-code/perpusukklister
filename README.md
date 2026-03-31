# 📚 BookVerse - Your Digital Reading Universe

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-11.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/TailwindCSS-3.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white" alt="Tailwind">
  <img src="https://img.shields.io/badge/SQLite-Database-003B57?style=for-the-badge&logo=sqlite&logoColor=white" alt="SQLite">
</p>

## 🌟 About BookVerse

**BookVerse** is a modern digital library management system built with Gen Z vibes in mind. It's not just a library - it's your personal reading universe where books meet technology in the most aesthetic way possible. 

Built with Laravel and styled with a Netflix-inspired dark theme, BookVerse makes managing and discovering books feel like browsing your favorite streaming platform. No cap! 🔥

### ✨ Key Features

**For Users:**
- 📖 Browse books with Netflix-style horizontal scrolling
- 🔍 Smart search and filter by genre
- 💚 Personal collection management
- 📝 Write and share book reviews
- 📅 Borrow and return books seamlessly
- 🎫 Print borrowing receipts

**For Librarians (Petugas):**
- 📚 Manage book inventory
- ✅ Confirm borrowing and returns
- 📊 Generate reports (books, borrowing data)
- 👥 View user data
- 🏷️ Manage categories (optional)

**For Admins:**
- 👑 Full system control
- 👥 Manage users and librarians
- 📚 Complete book management
- 🏷️ Category management
- 📊 Comprehensive reporting (books, borrowing, users)
- ✅ Approve/reject transactions

## 🎨 Design Philosophy

BookVerse embraces a modern, Gen Z-friendly aesthetic:
- **Dark Theme**: Netflix-inspired UI with smooth animations
- **Color Palette**: Emerald green (#059669) + Cyan (#0891b2) gradient
- **Typography**: Clean, bold Inter font
- **Language**: Mix of English & Indonesian for that authentic Gen Z vibe
- **UX**: Intuitive, mobile-responsive, and lowkey fire 🔥

## 🚀 Tech Stack

- **Backend**: Laravel 11.x
- **Frontend**: Blade Templates + TailwindCSS
- **Database**: SQLite
- **Icons**: Lucide Icons
- **PDF Generation**: DomPDF

## 📦 Installation

### Prerequisites
- PHP 8.2+
- Composer
- Node.js & NPM

### Setup Steps

1. **Clone the repository**
```bash
git clone <repository-url>
cd bookverse
```

2. **Install dependencies**
```bash
composer install
npm install
```

3. **Environment setup**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Database setup**
```bash
php artisan migrate
php artisan db:seed
```

5. **Create admin and librarian accounts**
```bash
php create_admin.php
php create_petugas.php
```

6. **Start the development server**
```bash
php artisan serve
```

Visit `http://localhost:8000` and start exploring! 🎉

## 👤 Default Accounts

Check `AKUN_LOGIN.md` for default login credentials:
- **Admin**: admin@gmail.com / password
- **Librarian**: petugas@gmail.com / password
- **User**: user@gmail.com / password

## 📖 Documentation

- **Features**: See `FITUR_APLIKASI.md` for complete feature list
- **Branding**: Check `BRANDING.md` for brand guidelines
- **Accounts**: View `AKUN_LOGIN.md` for login information

## 🎯 Project Structure

```
bookverse/
├── app/
│   ├── Http/Controllers/    # All controllers
│   ├── Models/              # Eloquent models
│   └── Observers/           # Model observers
├── database/
│   ├── migrations/          # Database migrations
│   └── seeders/             # Database seeders
├── resources/
│   └── views/               # Blade templates
│       ├── landing.blade.php    # Netflix-style homepage
│       ├── about.blade.php      # About page
│       ├── auth/                # Login & register
│       ├── dashboard/           # Role-based dashboards
│       ├── book/                # Book management
│       └── ...
└── routes/
    └── web.php              # Application routes
```

## 🌈 Color Reference

```css
/* Primary Colors */
--emerald: #059669;
--cyan: #0891b2;
--teal: #14b8a6;

/* Dark Theme */
--bg-dark: #0a0a0a;
--surface-dark: #1a1a1a;

/* Gradients */
background: linear-gradient(135deg, #059669, #0891b2);
```

## 🤝 Contributing

We welcome contributions! Whether it's:
- 🐛 Bug fixes
- ✨ New features
- 📝 Documentation improvements
- 🎨 UI/UX enhancements

Feel free to open an issue or submit a pull request.

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 💬 Contact

Got questions? Hit us up:
- 📧 Email: infoperpustakaan.dig@gmail.com
- 💬 WhatsApp: +62 895-3438-71070

---

<p align="center">
  Made with 💚 for book lovers everywhere
  <br>
  <strong>BookVerse</strong> - Where every book is a new adventure ✨
</p>
