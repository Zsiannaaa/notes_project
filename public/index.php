<?php

/**
 * Notes App — Flight PHP Entry Point
 *
 * Demonstrates database relationships:
 *   CASCADE  — users → notes, users → notebooks, notes → note_label_links, notes → activity_logs
 *   SET NULL — notebooks → notes (notes become uncategorized when notebook is deleted)
 *   RESTRICT — protected_labels → note_label_links (cannot delete a label still in use)
 */

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/helpers/helpers.php';

use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\NoteController;
use App\Controllers\NotebookController;
use App\Controllers\LabelController;
use App\Controllers\AdminController;
use App\Middleware\AuthMiddleware;

// Set view path
Flight::set('flight.views.path', __DIR__ . '/../views');

// ---- Guest Routes (no auth required) ----

Flight::route('GET /login', function () {
    AuthMiddleware::requireGuest();
    (new AuthController())->loginForm();
});

Flight::route('POST /login', function () {
    AuthMiddleware::requireGuest();
    (new AuthController())->login();
});

Flight::route('GET /register', function () {
    AuthMiddleware::requireGuest();
    (new AuthController())->registerForm();
});

Flight::route('POST /register', function () {
    AuthMiddleware::requireGuest();
    (new AuthController())->register();
});

Flight::route('GET /logout', function () {
    (new AuthController())->logout();
});

// ---- Authenticated Routes ----

Flight::route('GET /dashboard', function () {
    AuthMiddleware::requireAuth();
    (new DashboardController())->index();
});

// ---- Notes ----

Flight::route('GET /notes', function () {
    AuthMiddleware::requireAuth();
    (new NoteController())->index();
});

Flight::route('GET /notes/create', function () {
    AuthMiddleware::requireAuth();
    (new NoteController())->create();
});

Flight::route('POST /notes/store', function () {
    AuthMiddleware::requireAuth();
    (new NoteController())->store();
});

Flight::route('GET /notes/@id', function (int $id) {
    AuthMiddleware::requireAuth();
    (new NoteController())->show($id);
});

Flight::route('GET /notes/@id/edit', function (int $id) {
    AuthMiddleware::requireAuth();
    (new NoteController())->edit($id);
});

Flight::route('POST /notes/@id/update', function (int $id) {
    AuthMiddleware::requireAuth();
    (new NoteController())->update($id);
});

Flight::route('POST /notes/@id/delete', function (int $id) {
    AuthMiddleware::requireAuth();
    (new NoteController())->delete($id);
});

// ---- Notebooks ----

Flight::route('GET /notebooks', function () {
    AuthMiddleware::requireAuth();
    (new NotebookController())->index();
});

Flight::route('GET /notebooks/create', function () {
    AuthMiddleware::requireAuth();
    (new NotebookController())->create();
});

Flight::route('POST /notebooks/store', function () {
    AuthMiddleware::requireAuth();
    (new NotebookController())->store();
});

Flight::route('GET /notebooks/@id/edit', function (int $id) {
    AuthMiddleware::requireAuth();
    (new NotebookController())->edit($id);
});

Flight::route('POST /notebooks/@id/update', function (int $id) {
    AuthMiddleware::requireAuth();
    (new NotebookController())->update($id);
});

Flight::route('POST /notebooks/@id/delete', function (int $id) {
    AuthMiddleware::requireAuth();
    (new NotebookController())->delete($id);
});

// ---- Labels ----

Flight::route('GET /labels', function () {
    AuthMiddleware::requireAuth();
    (new LabelController())->index();
});

Flight::route('GET /labels/create', function () {
    AuthMiddleware::requireAuth();
    (new LabelController())->create();
});

Flight::route('POST /labels/store', function () {
    AuthMiddleware::requireAuth();
    (new LabelController())->store();
});

Flight::route('POST /labels/@id/delete', function (int $id) {
    AuthMiddleware::requireAuth();
    (new LabelController())->delete($id);
});

// ---- Admin ----

Flight::route('GET /admin/relationship-demo', function () {
    AuthMiddleware::requireAdmin();
    (new AdminController())->relationshipDemo();
});

// ---- Default Route ----

Flight::route('/', function () {
    if (is_logged_in()) {
        Flight::redirect('/dashboard');
    } else {
        Flight::redirect('/login');
    }
});

// ---- 404 ----

Flight::map('notFound', function () {
    Flight::response()->status(404);
    echo '<!DOCTYPE html><html><head><title>404 - Not Found</title>';
    echo '<style>body{font-family:sans-serif;display:flex;align-items:center;justify-content:center;height:100vh;margin:0;background:#e8edf2;color:#2d3748;}';
    echo 'h1{font-size:4rem;margin:0;}p{font-size:1.2rem;color:#718096;}a{color:#6c63ff;}</style>';
    echo '</head><body><div style="text-align:center"><h1>404</h1><p>Page not found</p><a href="/">Go Home</a></div></body></html>';
});

Flight::start();
