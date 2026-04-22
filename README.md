# College Notice Board Management System

A centralized, role-based digital platform built with **Laravel 12** to efficiently manage and disseminate notices within an educational institution. 

This system replaces traditional physical notice boards and scattered digital channels by providing a unified portal where administrators and faculty can publish announcements, and students can securely view categorized updates.

## 🚀 Key Features

*   **Role-Based Access Control:** Distinct roles and dashboards for Administrators, Faculty, and Students.
*   **Notice Approval Workflow:** Faculty-submitted notices remain pending until reviewed and approved by an Administrator, ensuring quality and accuracy.
*   **File Attachments:** Support for attaching relevant documents (PDFs) and images to notices.
*   **Expiry-Based Visibility:** Notices are automatically hidden from students once their predefined expiry date has passed, keeping the notice board uncluttered and relevant.
*   **Categorization:** Notices are grouped into categories (e.g., Academic, Administrative, Events) for easy filtering and navigation.
*   **Secure & Responsive:** Built with Laravel's robust security features and a modern, responsive UI.

## 🛠️ Tech Stack

*   **Backend:** PHP 8.2+, Laravel 12
*   **Frontend:** HTML5, CSS3, JavaScript, Blade Templating (Bootstrap / Tailwind CSS)
*   **Database:** MySQL / MariaDB
*   **Server:** Apache/Nginx

## ⚙️ Prerequisites

Before you begin, ensure you have the following installed on your local machine:
*   [PHP](https://www.php.net/) >= 8.2
*   [Composer](https://getcomposer.org/)
*   [Node.js](https://nodejs.org/) & NPM
*   [MySQL](https://www.mysql.com/) (or XAMPP/WAMP/Laragon)

## 💻 Installation & Local Setup

Follow these steps to get the project up and running locally:

**1. Clone the repository**
```bash
git clone <repository-url>
cd college-noticeboard
```

**2. Install PHP Dependencies**
```bash
composer install
```

**3. Install Frontend Dependencies**
```bash
npm install
npm run build
```

**4. Environment Setup**
Copy the example `.env` file and configure your database settings:
```bash
cp .env.example .env
```
Open the `.env` file and update the database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password
```

**5. Generate Application Key**
```bash
php artisan key:generate
```

**6. Create Storage Link**
Required to serve uploaded notice attachments publicly:
```bash
php artisan storage:link
```

**7. Run Migrations and Seeders**
This will create the necessary database tables and populate them with initial roles, categories, and an admin user.
```bash
php artisan migrate --seed
```

**8. Start the Development Server**
```bash
php artisan serve
```
The application will be accessible at `http://localhost:8000`.

## 👥 Default Credentials (if seeded)

If you used the `--seed` flag, the database is populated with sample data. Use the following default credentials to log in:

*   **Admin:** `admin@example.com` / `password`
*   **Faculty:** `faculty@example.com` / `password`
*   **Student:** `student@example.com` / `password`

*(Note: Please change these credentials or check your specific seeder files for the exact logins)*

## 📂 Project Structure Highlights

*   `app/Models/` - Contains Eloquent models (`User`, `Notice`, `Category`).
*   `app/Http/Controllers/` - Contains logic for Notice management, Dashboards, and Approval workflows.
*   `resources/views/` - Contains the Blade templates for the application UI.
*   `routes/web.php` - Defines web routes and role-based middleware groups.
*   `database/migrations/` - Database schema definitions.

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
