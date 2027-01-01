# 🏡 Home Renovation

**A Russian-language interior design and renovation studio website with a full Filament admin panel.** Visitors browse the studio, its projects and price packages, then leave a consultation request or a message; the team gets each request in the admin panel and on Telegram.

![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)
![Filament](https://img.shields.io/badge/Filament-3-FDAE4B?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?logo=php&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green)

## 📑 Table of Contents

- [✨ Features](#-features)
- [📸 Screenshots](#-screenshots)
- [🧭 How It Works](#-how-it-works)
- [🚀 Getting Started](#-getting-started)
- [⚙️ Configuration](#%EF%B8%8F-configuration)
- [🗂 Structure](#-structure)
- [🛠 Tech Stack](#-tech-stack)
- [🤝 Contributing](#-contributing)
- [📄 License](#-license)
- [📬 Connect with Me](#-connect-with-me)

## ✨ Features

- 🖼️ **Landing page** — hero, "About me", "About the studio", how we work (8 steps), advantages, price packages, guarantees and contacts, built on a Tilda-style layout.
- 🏗️ **Projects portfolio** — a projects list and a details page for every project with its photo gallery.
- 💰 **Price packages** — four tariffs with a price per m² (in roubles, the site is in Russian) and a popup with each package's contents.
- 📩 **Free consultation popup** — name, email and phone, with a phone mask and SweetAlert2 messages.
- 📝 **Contact form** — name, phone, email and message, validated in the browser and on the server.
- 🤖 **Telegram notifications** — every new consultation or message is sent to the chat IDs listed in the admin panel (user input is escaped; a Telegram outage never breaks the form).
- 🚦 **Rate limiting** — each form accepts 5 requests per minute per visitor.
- 🛡️ **Filament 3 admin panel** — edit every section of the site, upload project photos, read and mark consultations and messages, manage contacts and social links.
- 👥 **Roles and permissions** — Spatie Laravel Permission with a `superadmin` and a read-only `user` role; every create, edit and delete page checks its permission, and superadmins manage users and roles.
- 🔐 **Sessions and profile** — see active sessions, sign out a device, change your name, email and password.
- 📱 **Responsive** — the site and the admin panel both work on phones.

## 📸 Screenshots

### 🖥️ Website

| Hero | About me |
| :---: | :---: |
| ![Hero](./screenshots/desktop-home-hero.webp) | ![About me](./screenshots/desktop-home-1.webp) |
| **About the studio and projects** | **How we work and advantages** |
| ![About the studio](./screenshots/desktop-home-2.webp) | ![How we work](./screenshots/desktop-home-3.webp) |
| **Tariffs, guarantees and contacts** | **Footer** |
| ![Tariffs](./screenshots/desktop-home-4.webp) | ![Footer](./screenshots/desktop-home-5.webp) |
| **All projects** | **All projects (bottom)** |
| ![Projects](./screenshots/desktop-projects-1.webp) | ![Projects bottom](./screenshots/desktop-projects-2.webp) |
| **Project details** | **Project details (bottom)** |
| ![Project details](./screenshots/desktop-project-details-1.webp) | ![Project details bottom](./screenshots/desktop-project-details-2.webp) |

### 📩 Forms

| Consultation popup | Consultation: wrong phone |
| :---: | :---: |
| ![Consultation popup](./screenshots/desktop-consultation-popup.webp) | ![Consultation error](./screenshots/desktop-consultation-error.webp) |
| **Contact form: empty name** | **Contact form: sent** |
| ![Message error](./screenshots/desktop-message-error.webp) | ![Message sent](./screenshots/desktop-message-success.webp) |

### 🛠️ Admin panel

| Sign in | Wrong password |
| :---: | :---: |
| ![Admin login](./screenshots/admin-login.webp) | ![Admin login error](./screenshots/admin-login-error.webp) |
| **Dashboard** | **Profile** |
| ![Dashboard](./screenshots/admin-dashboard.webp) | ![Profile](./screenshots/admin-profile.webp) |
| **Projects** | **Edit a project** |
| ![Projects](./screenshots/admin-projects.webp) | ![Edit project](./screenshots/admin-project-edit.webp) |
| **New project** | **Tariffs** |
| ![New project](./screenshots/admin-project-create.webp) | ![Tariffs](./screenshots/admin-tariffs.webp) |
| **Consultations** | **Messages** |
| ![Consultations](./screenshots/admin-consultations.webp) | ![Messages](./screenshots/admin-messages.webp) |
| **About me** | **About the studio** |
| ![About me](./screenshots/admin-about.webp) | ![About the studio](./screenshots/admin-about-studio.webp) |
| **How we work** | **Advantages** |
| ![How we work](./screenshots/admin-how-we-work.webp) | ![Advantages](./screenshots/admin-advantages.webp) |
| **Contacts and social links** | **Telegram notifications** |
| ![Contacts](./screenshots/admin-contacts.webp) | ![Telegram chats](./screenshots/admin-telegram-bot-users.webp) |
| **Users** | **Roles** |
| ![Users](./screenshots/admin-users.webp) | ![Roles](./screenshots/admin-roles.webp) |
| **Edit a role** | **Sessions** |
| ![Edit role](./screenshots/admin-role-edit.webp) | ![Sessions](./screenshots/admin-sessions.webp) |
| **Read-only user: no create, edit or delete** | **Read-only user opening a create page** |
| ![Read-only projects](./screenshots/admin-readonly-projects.webp) | ![403 Forbidden](./screenshots/admin-readonly-forbidden.webp) |

### 📱 Mobile

| Hero | Menu | About me |
| :---: | :---: | :---: |
| <img src="./screenshots/mobile-home-hero.webp" alt="Mobile hero" width="240"> | <img src="./screenshots/mobile-menu.webp" alt="Mobile menu" width="240"> | <img src="./screenshots/mobile-home-1.webp" alt="Mobile about" width="240"> |
| **Projects** | **How we work** | **Tariffs** |
| <img src="./screenshots/mobile-home-2.webp" alt="Mobile projects" width="240"> | <img src="./screenshots/mobile-home-3.webp" alt="Mobile how we work" width="240"> | <img src="./screenshots/mobile-home-4.webp" alt="Mobile tariffs" width="240"> |
| **Contacts and footer** | **All projects** | **All projects (more)** |
| <img src="./screenshots/mobile-home-5.webp" alt="Mobile footer" width="240"> | <img src="./screenshots/mobile-projects-1.webp" alt="Mobile all projects" width="240"> | <img src="./screenshots/mobile-projects-2.webp" alt="Mobile all projects 2" width="240"> |
| **All projects (bottom)** | **Project details** | **Project details (bottom)** |
| <img src="./screenshots/mobile-projects-3.webp" alt="Mobile all projects 3" width="240"> | <img src="./screenshots/mobile-project-details-1.webp" alt="Mobile project details" width="240"> | <img src="./screenshots/mobile-project-details-2.webp" alt="Mobile project details 2" width="240"> |
| **Admin sign in** | **Admin menu** | **Admin projects** |
| <img src="./screenshots/mobile-admin-login.webp" alt="Mobile admin login" width="240"> | <img src="./screenshots/mobile-admin-dashboard.webp" alt="Mobile admin menu" width="240"> | <img src="./screenshots/mobile-admin-projects.webp" alt="Mobile admin projects" width="240"> |

## 🧭 How It Works

1. 🏠 A visitor opens the site, reads about the designer and the studio and looks through the projects.
2. 💰 They compare the price packages and open the one they like.
3. 📩 They send a **free consultation** request or a **message** from the contact form.
4. 🗃️ The request is saved with the status *unread* and appears in **Consultations** or **Messages** in the admin panel.
5. 🤖 If a Telegram bot token is set, every chat ID in **Notifications** gets the request at once.
6. ✅ The team marks it as read and gets back to the client.

## 🚀 Getting Started

### Requirements

- PHP **8.3+** with the usual Laravel extensions
- Composer
- Node.js **20+** and npm
- MySQL / MariaDB or SQLite

### 1️⃣ Clone the repository

```bash
git clone https://github.com/Iqbolshoh/laravel-home-renovation.git
cd laravel-home-renovation
```

### 2️⃣ Install and configure

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Set your database in `.env` (or use SQLite with `DB_CONNECTION=sqlite`) and, if you like, the demo passwords `SEED_ADMIN_PASSWORD` and `SEED_USER_PASSWORD`. Then create the tables with demo content, link the storage folder (project photos live in `storage/app/public`) and build the assets:

```bash
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
```

### 3️⃣ Run it

```bash
php artisan serve
```

Open <http://localhost:8000> for the site and <http://localhost:8000/admin> for the admin panel.

### 🔑 Demo accounts

| Role | Email |
| --- | --- |
| Superadmin | `admin@iqbolshoh.uz` |
| Read-only user | `user@iqbolshoh.uz` |

The passwords come from `SEED_ADMIN_PASSWORD` and `SEED_USER_PASSWORD` in `.env`. If they are empty, `php artisan db:seed` generates random ones and prints them once. Only users with a role can open the admin panel.

### 🧪 Tests

```bash
php artisan test
```

## ⚙️ Configuration

| Variable | Purpose |
| --- | --- |
| `APP_NAME` | Site name shown in titles, the footer and the admin panel |
| `APP_URL` | Used for image URLs and for the admin links in Telegram messages |
| `TELEGRAM_BOT_TOKEN` | Bot token from [@BotFather](https://t.me/BotFather); leave it empty to turn notifications off |
| `SEED_ADMIN_PASSWORD`, `SEED_USER_PASSWORD` | Passwords of the seeded demo accounts; empty means random ones printed by the seeder |

Add the Telegram chat IDs that should receive new requests in **Admin → Messages → Notifications**.

## 🗂 Structure

```
laravel-home-renovation/
├── app/
│   ├── Filament/
│   │   ├── Pages/             # Dashboard and Profile
│   │   └── Resources/         # Projects, tariffs, consultations, messages, contacts, users, roles…
│   ├── Filament/Concerns/     # AuthorizesWithPermissions: create/edit/delete checks
│   ├── Http/Controllers/      # Home, projects, consultation and message forms
│   ├── Models/                # Project, ProjectImage, Tariff, Consultation, Message, Contact…
│   └── Services/              # TelegramNotifier
├── database/
│   ├── migrations/
│   └── seeders/               # Demo content, roles, permissions and users
├── public/
│   ├── css/, js/              # Tilda layout styles and scripts, SweetAlert2
├── resources/views/           # home, projects and project-details Blade pages
├── routes/web.php             # Public routes (the admin panel registers its own)
├── screenshots/               # Images used in this README
├── storage/app/public/        # Demo photos and icons
└── tests/Feature/             # Pages, forms, Telegram and admin access tests
```

## 🛠 Tech Stack

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Filament](https://img.shields.io/badge/Filament-FDAE4B?style=for-the-badge&logo=laravel&logoColor=white)
![Livewire](https://img.shields.io/badge/Livewire-4E56A6?style=for-the-badge&logo=livewire&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Telegram](https://img.shields.io/badge/Telegram_Bot_API-26A5E4?style=for-the-badge&logo=telegram&logoColor=white)

- **Backend:** Laravel 12, PHP 8.3+, Filament 3, Spatie Laravel Permission
- **Frontend:** Blade, Tilda-based layout CSS/JS, Tailwind CSS, jQuery, SweetAlert2
- **Notifications:** Telegram Bot API over Laravel's HTTP client

## 🤝 Contributing

Contributions are welcome! A few ideas:

- 🌍 English and Uzbek versions of the site;
- 🔍 a before/after slider on the project page;
- 📊 request statistics on the admin dashboard;
- 🗓️ booking a measurement visit from the site.

1. Fork the repository.
2. Create a branch: `git checkout -b feature/my-idea`.
3. Commit your changes: `git commit -m "Add my idea"`.
4. Push the branch and open a pull request.

## 📄 License

This project is open source under the [MIT License](./LICENSE).

## 📬 Connect with Me

💬 I love meeting new people and talking about tech, business and creative ideas. You can reach me on any of these platforms:

<div align="center">

[![Website](https://img.shields.io/badge/Website-4285F4?style=for-the-badge&logo=googlechrome&logoColor=white)](https://iqbolshoh.uz)
[![Gmail](https://img.shields.io/badge/Gmail-EA4335?style=for-the-badge&logo=gmail&logoColor=white)](mailto:iilhomjonov777@gmail.com)
[![GitHub](https://img.shields.io/badge/GitHub-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/iqbolshoh)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-0A66C2?style=for-the-badge&logo=linkedin&logoColor=white)](https://linkedin.com/in/iqbolshoh)
[![Telegram](https://img.shields.io/badge/Telegram-26A5E4?style=for-the-badge&logo=telegram&logoColor=white)](https://t.me/+998997799333)
[![WhatsApp](https://img.shields.io/badge/WhatsApp-25D366?style=for-the-badge&logo=whatsapp&logoColor=white)](https://wa.me/998997799333)
[![Instagram](https://img.shields.io/badge/Instagram-E4405F?style=for-the-badge&logo=instagram&logoColor=white)](https://instagram.com/iqbolshoh.dev)
[![X](https://img.shields.io/badge/X-000000?style=for-the-badge&logo=x&logoColor=white)](https://x.com/iqbolshoh_dev)
[![YouTube](https://img.shields.io/badge/YouTube-FF0000?style=for-the-badge&logo=youtube&logoColor=white)](https://www.youtube.com/@iqbolshoh_dev)

</div>
