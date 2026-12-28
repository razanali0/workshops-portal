# SkillHub - Workshop & Training Registration Portal

A Laravel-based web application developed for the Web Programming course at **Al al-Bayt University**.
- **Phase 1:** Core MVC architecture, routing, Blade templating, reusable components, and static data presentation.
- **Phase 2:** SQLite database foundation, Eloquent ORM (`Workshop` model), database migrations, seeders/factories, and RESTful resource routing (`Route::resource`) for full CRUD support.

---

## Team Members & Roles

| Student | Name & University ID | Phase 1 Responsibilities |
| :--- | :--- | :--- |
| **Student 1 (Lead)** | Razan Hisham Matar Ali (`2200902252`) | GitHub Repo Setup, Routes (`web.php`), `WorkshopController` & Static Data (Phase 1) / SQLite, Migration, `Workshop` Model, Resource Routes & README (Phase 2) |
| **Student 2** | Aryam Khaled Hamed Al-Qunais (`2200902086`) | Master Layout (`layouts/app.blade.php`), Reusable Card Component (`workshop-card.blade.php`), MVC Flow Diagram |
| **Student 3** | Anas Nasser Abdullah Al-Sharaa (`2300902161`) | Home Page (`home.blade.php`) & About Page (`about.blade.php`) |
| **Student 4** | Lana Amjad Mohammad Haimour (`2300902115`) | Workshops Listing & Category Filter Page (`workshops/index.blade.php`) |
| **Student 5** | Jawad Iyas Jaafar Rasheed (`2100902056`) | Workshop Details Page (`workshops/show.blade.php`) & Final Report Compilation |

---

## Technologies Used
* **Framework:** Laravel 13 (PHP 8.5)
* **Database:** SQLite (`database/database.sqlite`)
* **Frontend:** Blade Templates, Vite & Bootstrap 5
* **Local Environment:** Laravel Herd
* **Version Control:** Git & GitHub

---

## Database Configuration (SQLite)

SkillHub uses **SQLite** for lightweight, zero-server local persistence. Ensure your `.env` file has `DB_CONNECTION=sqlite` enabled and the MySQL connection variables commented out so Laravel automatically resolves `database/database.sqlite`:

```env
DB_CONNECTION=sqlite
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=laravel
# DB_USERNAME=root
# DB_PASSWORD=
```

---

## How to Run Locally (Clean Setup on Laravel Herd)

1. **Clone the repository into your Herd root directory and navigate into it:**
   ```powershell
   git clone <repository-url> C:\Users\<YourUser>\Herd\workshops-portal
   cd C:\Users\<YourUser>\Herd\workshops-portal
   ```

2. **Install PHP and Node.js dependencies:**
   ```powershell
   composer install
   npm install
   ```

3. **Build frontend assets:**
   ```powershell
   npm run build
   ```

4. **Create `.env` from `.env.example` and generate the application key:**
   ```powershell
   Copy-Item .env.example .env
   php artisan key:generate
   ```
   *(macOS / Linux / Git Bash: `cp .env.example .env`)*

5. **Create the SQLite database file (if it does not already exist):**
   ```powershell
   if (!(Test-Path database\database.sqlite)) { New-Item -ItemType File -Path database\database.sqlite }
   ```
   *(macOS / Linux / Git Bash: `touch database/database.sqlite`)*

6. **Run clean database migrations and seed initial data:**
   ```powershell
   php artisan migrate:fresh --seed
   ```

7. **Open the application in your browser:**
   * **Laravel Herd:** Visit `http://workshops-portal.test`
   * **Artisan CLI alternative:** Run `php artisan serve` and visit `http://127.0.0.1:8000`

