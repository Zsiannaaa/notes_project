-- ============================================================
-- Notes App Database Schema
-- Demonstrates: CASCADE, SET NULL, and RESTRICT foreign keys
-- ============================================================

CREATE DATABASE IF NOT EXISTS notes
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE notes;

-- ============================================================
-- 1. users table
-- ============================================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(191) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 2. notebooks table (categories for notes)
-- Foreign key: ON DELETE CASCADE
-- If a user is deleted, their notebooks are also deleted.
-- ============================================================
CREATE TABLE notebooks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    color VARCHAR(7) DEFAULT '#6c63ff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 3. notes table
-- user_id: ON DELETE CASCADE → deleting a user deletes their notes
-- notebook_id: ON DELETE SET NULL → deleting a notebook keeps notes (they become uncategorized)
-- ============================================================
CREATE TABLE notes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    notebook_id INT DEFAULT NULL,
    title VARCHAR(255) NOT NULL,
    content TEXT,
    status ENUM('active', 'archived') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (notebook_id) REFERENCES notebooks(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 4. protected_labels table
-- Labels that can be attached to notes.
-- Deletion is RESTRICTED if any notes still use this label.
-- ============================================================
CREATE TABLE protected_labels (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    color VARCHAR(7) DEFAULT '#ff6b6b',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 5. note_label_links table (many-to-many: notes ↔ labels)
-- note_id: ON DELETE CASCADE → deleting a note removes its label links
-- label_id: ON DELETE RESTRICT → cannot delete label if linked to notes
-- ============================================================
CREATE TABLE note_label_links (
    id INT AUTO_INCREMENT PRIMARY KEY,
    note_id INT NOT NULL,
    label_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (note_id) REFERENCES notes(id) ON DELETE CASCADE,
    FOREIGN KEY (label_id) REFERENCES protected_labels(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 6. activity_logs table
-- note_id: ON DELETE CASCADE → deleting a note removes its activity logs
-- ============================================================
CREATE TABLE activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    note_id INT NOT NULL,
    action VARCHAR(50) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (note_id) REFERENCES notes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Foreign Key Relationship Summary:
--
-- users.id → notes.user_id       : CASCADE  (delete user → delete notes)
-- users.id → notebooks.user_id   : CASCADE  (delete user → delete notebooks)
-- notebooks.id → notes.notebook_id : SET NULL (delete notebook → notes remain, uncategorized)
-- notes.id → note_label_links.note_id    : CASCADE  (delete note → delete label links)
-- notes.id → activity_logs.note_id       : CASCADE  (delete note → delete activity logs)
-- protected_labels.id → note_label_links.label_id : RESTRICT (cannot delete label if in use)
-- ============================================================

-- ============================================================
-- SEED DATA
-- ============================================================

-- Default accounts (passwords hashed with password_hash('password', PASSWORD_DEFAULT))
-- Admin: admin@notes.com / admin123
-- User:  user@notes.com / user123
INSERT INTO users (name, email, password, role) VALUES
('Admin User', 'admin@notes.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('John Doe', 'user@notes.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');

-- Notebooks
INSERT INTO notebooks (user_id, name, color) VALUES
(1, 'Work', '#6c63ff'),
(1, 'Personal', '#f39c12'),
(2, 'Study', '#2ecc71'),
(2, 'Ideas', '#e74c3c');

-- Notes (some with notebook_id, some NULL = uncategorized)
INSERT INTO notes (user_id, notebook_id, title, content, status) VALUES
(1, 1, 'Weekly meeting notes', 'Discuss Q1 roadmap and team assignments.', 'active'),
(1, 1, 'Project deadlines', 'Alpha release by March 15th. Beta by April 20th.', 'active'),
(1, 2, 'Grocery list', 'Milk, eggs, bread, avocado, chicken breast.', 'active'),
(1, NULL, 'Random thought', 'What if we built a notes app to teach database relationships?', 'active'),
(2, 3, 'Database normalization', '1NF, 2NF, 3NF — understand the differences and when to denormalize.', 'active'),
(2, 3, 'PHP PDO notes', 'Always use prepared statements. FETCH_ASSOC is the default mode we set.', 'active'),
(2, 4, 'Startup idea', 'A platform that connects freelance developers with local businesses.', 'active'),
(2, NULL, 'Movie watchlist', 'Inception, The Matrix, Interstellar, The Dark Knight.', 'archived');

-- Protected labels
INSERT INTO protected_labels (name, color) VALUES
('Urgent', '#e74c3c'),
('Important', '#f39c12'),
('Personal', '#2ecc71'),
('Work', '#6c63ff'),
('Follow-up', '#9b59b6');

-- Link labels to notes (note_label_links)
INSERT INTO note_label_links (note_id, label_id) VALUES
(1, 4),   -- Weekly meeting notes → Work
(1, 5),   -- Weekly meeting notes → Follow-up
(2, 1),   -- Project deadlines → Urgent
(2, 2),   -- Project deadlines → Important
(3, 3),   -- Grocery list → Personal
(5, 2),   -- Database normalization → Important
(7, 2);   -- Startup idea → Important

-- Activity logs
INSERT INTO activity_logs (user_id, note_id, action, description) VALUES
(1, 1, 'created', 'Note "Weekly meeting notes" was created.'),
(1, 2, 'created', 'Note "Project deadlines" was created.'),
(2, 5, 'created', 'Note "Database normalization" was created.'),
(2, 5, 'updated', 'Note "Database normalization" was updated with new examples.'),
(2, 7, 'created', 'Note "Startup idea" was created.');
