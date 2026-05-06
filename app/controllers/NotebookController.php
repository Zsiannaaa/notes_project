<?php

namespace App\Controllers;

use App\Models\NotebookModel;
use Flight;

class NotebookController
{
    protected NotebookModel $notebookModel;

    public function __construct()
    {
        $this->notebookModel = new NotebookModel();
    }

    public function index(): void
    {
        $userId    = current_user_id();
        $notebooks = $this->notebookModel->getAll($userId);

        Flight::render('notebooks/index', [
            'title'     => 'Notebooks',
            'notebooks' => $notebooks,
        ]);
    }

    public function create(): void
    {
        Flight::render('notebooks/create', [
            'title' => 'Create Notebook',
        ]);
    }

    public function store(): void
    {
        $userId = current_user_id();

        $csrf  = $_POST['csrf_token'] ?? '';
        $name  = trim($_POST['name'] ?? '');
        $color = $_POST['color'] ?? '#6c63ff';

        if (!csrf_verify($csrf)) {
            set_flash_error('Invalid security token.');
            Flight::redirect('/notebooks/create');
            return;
        }

        if ($name === '') {
            set_flash_error('Notebook name is required.');
            $_SESSION['old'] = $_POST;
            Flight::redirect('/notebooks/create');
            return;
        }

        $this->notebookModel->insert([
            'user_id' => $userId,
            'name'    => $name,
            'color'   => $color,
        ]);

        set_flash_success('Notebook created successfully.');
        Flight::redirect('/notebooks');
    }

    public function edit(int $id): void
    {
        $userId   = current_user_id();
        $notebook = $this->notebookModel->getId($id, $userId);

        if (!$notebook) {
            set_flash_error('Notebook not found.');
            Flight::redirect('/notebooks');
            return;
        }

        Flight::render('notebooks/edit', [
            'title'    => 'Edit Notebook',
            'notebook' => $notebook,
        ]);
    }

    public function update(int $id): void
    {
        $userId   = current_user_id();
        $notebook = $this->notebookModel->getId($id, $userId);

        if (!$notebook) {
            set_flash_error('Notebook not found.');
            Flight::redirect('/notebooks');
            return;
        }

        $csrf  = $_POST['csrf_token'] ?? '';
        $name  = trim($_POST['name'] ?? '');
        $color = $_POST['color'] ?? '#6c63ff';

        if (!csrf_verify($csrf)) {
            set_flash_error('Invalid security token.');
            Flight::redirect('/notebooks/' . $id . '/edit');
            return;
        }

        if ($name === '') {
            set_flash_error('Notebook name is required.');
            Flight::redirect('/notebooks/' . $id . '/edit');
            return;
        }

        $this->notebookModel->updateId($id, [
            'name'  => $name,
            'color' => $color,
        ], $userId);

        set_flash_success('Notebook updated successfully.');
        Flight::redirect('/notebooks');
    }

    /**
     * Delete a notebook.
     * Because notes.notebook_id uses ON DELETE SET NULL,
     * deleting the notebook will set notebook_id to NULL on all its notes.
     * Notes become "Uncategorized".
     */
    public function delete(int $id): void
    {
        $userId = current_user_id();

        $csrf = $_POST['csrf_token'] ?? '';

        if (!csrf_verify($csrf)) {
            set_flash_error('Invalid security token.');
            Flight::redirect('/notebooks');
            return;
        }

        $notebook = $this->notebookModel->getId($id, $userId);
        if (!$notebook) {
            set_flash_error('Notebook not found.');
            Flight::redirect('/notebooks');
            return;
        }

        $this->notebookModel->deleteId($id, $userId);

        set_flash_success('Notebook deleted. All notes under this notebook are now Uncategorized.');
        Flight::redirect('/notebooks');
    }
}
