# Notes App

A modern web-based Notes Application built with **Flight PHP** and **MySQL**, demonstrating proper database relationship rules: **CASCADE**, **SET NULL**, and **RESTRICT**.

## Features

- 🔐 User authentication (register, login, logout)
- 👥 Role-based access control (admin & user)
- 📝 Notes CRUD with search and filtering
- 📚 Notebooks/Categories to organize notes
- 🏷️ Protected Labels (ON DELETE RESTRICT demo)
- 📊 Dashboard with summary stats
- 🎨 Neumorphic UI design — responsive for desktop & mobile
- 🛡️ CSRF protection, IDOR prevention, PDO prepared statements
- 📜 Activity logging
- 🔬 Admin page demonstrating database relationships

## Database Relationships Demonstrated

| Relationship | Rule | Effect |
|---|---|---|
| `users` → `notes` | **CASCADE** | Delete a user → all their notes are deleted |
| `users` → `notebooks` | **CASCADE** | Delete a user → all their notebooks are deleted |
| `notebooks` → `notes` | **SET NULL** | Delete a notebook → notes remain, become Uncategorized |
| `notes` → `note_label_links` | **CASCADE** | Delete a note → its label links are deleted |
| `notes` → `activity_logs` | **CASCADE** | Delete a note → its activity logs are deleted |
| `protected_labels` → `note_label_links` | **RESTRICT** | Cannot delete a label still attached to notes |

### What Each Rule Means

- **CASCADE** — Child records are automatically deleted when the parent record is deleted.
- **SET NULL** — Child records remain, but the foreign key column becomes NULL.
- **RESTRICT** — Deletion is blocked by the database if child records still reference the parent.

## Setup Instructions

### 1. Place the project folder

Make sure the project is located at:
```
C:/xampp/htdocs/notes.com
```

### 2. Start XAMPP

Ensure **Apache** and **MySQL** are running in XAMPP Control Panel.

### 3. Import the database

1. Go to [http://localhost/phpmyadmin/](http://localhost/phpmyadmin/)
2. Click **Import** tab
3. Choose the file `database/notes_app.sql`
4. Click **Go**

The SQL file will automatically:
- Create the `notes` database
- Create all tables with foreign keys
- Insert seed data for testing

### 4. Configure virtual host (optional but recommended)

Add this to your Apache `httpd-vhosts.conf`:
```apache
<VirtualHost *:80>
    DocumentRoot "C:/xampp/htdocs/notes.com/public"
    ServerName notes.com
    ServerAlias www.notes.com
</VirtualHost>
```

### 5. Update Windows hosts file

Open `C:\Windows\System32\drivers\etc\hosts` as Administrator and add:
```
127.0.0.1 notes.com
127.0.0.1 www.notes.com
```

### 6. Install Composer dependencies

Open a terminal in the project folder and run:
```bash
composer install
```

### 7. Open the application

Navigate to [http://notes.com](http://notes.com) in your browser.

## Default Test Accounts

| Role | Email | Password |
|---|---|---|
| **Admin** | admin@notes.com | admin123 |
| **User** | user@notes.com | user123 |

> ⚠️ **Important:** Change these passwords immediately in a production environment!

## Project Structure

```
notes.com/
├── app/
│   ├── controllers/
│   │   ├── AdminController.php
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── LabelController.php
│   │   ├── NoteController.php
│   │   └── NotebookController.php
│   ├── helpers/
│   │   └── helpers.php
│   ├── middleware/
│   │   └── AuthMiddleware.php
│   └── models/
│       ├── ActivityLogModel.php
│       ├── BaseModel.php
│       ├── LabelModel.php
│       ├── NoteModel.php
│       ├── NotebookModel.php
│       └── UserModel.php
├── config/
│   ├── constants.php
│   └── database.php
├── database/
│   └── notes_app.sql
├── public/
│   ├── assets/
│   │   ├── css/
│   │   │   └── style.css
│   │   └── js/
│   │       └── app.js
│   ├── .htaccess
│   └── index.php
├── views/
│   ├── admin/
│   │   └── relationship-demo.php
│   ├── auth/
│   │   ├── login.php
│   │   └── register.php
│   ├── dashboard/
│   │   └── index.php
│   ├── labels/
│   │   ├── create.php
│   │   └── index.php
│   ├── layouts/
│   │   ├── footer.php
│   │   ├── header.php
│   │   ├── sidebar.php
│   │   └── topbar.php
│   ├── notebooks/
│   │   ├── create.php
│   │   ├── edit.php
│   │   └── index.php
│   └── notes/
│       ├── create.php
│       ├── edit.php
│       ├── index.php
│       └── show.php
├── .htaccess
├── composer.json
└── README.md
```

## Testing the Database Relationships

1. **CASCADE (users → notes/notebooks):** Log in as admin, go to `/admin/relationship-demo`, or manually delete user ID 2 in phpMyAdmin — all their notes and notebooks will be automatically removed.

2. **SET NULL (notebooks → notes):** Create a notebook, add notes to it, then delete the notebook. The notes remain but appear as "Uncategorized".

3. **RESTRICT (labels → note_label_links):** Go to Labels and try deleting "Urgent" or "Important". The database blocks the deletion because those labels are still attached to notes.

## Tech Stack

- **PHP 8+**
- **Flight PHP** — Micro-framework for routing
- **MySQL / MariaDB** — Database with InnoDB engine
- **PDO** — Prepared statements for all queries
- **HTML5, CSS3, JavaScript** — Modern neumorphic UI
