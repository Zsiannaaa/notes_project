<?php

namespace App\Controllers;

use App\Models\LabelModel;
use Flight;
use PDOException;

class LabelController
{
    protected LabelModel $labelModel;

    public function __construct()
    {
        $this->labelModel = new LabelModel();
    }

    public function index(): void
    {
        $labels = $this->labelModel->getAll();

        Flight::render('labels/index', [
            'title'  => 'Labels',
            'labels' => $labels,
        ]);
    }

    public function create(): void
    {
        Flight::render('labels/create', [
            'title' => 'Create Label',
        ]);
    }

    public function store(): void
    {
        $csrf  = $_POST['csrf_token'] ?? '';
        $name  = trim($_POST['name'] ?? '');
        $color = $_POST['color'] ?? '#ff6b6b';

        if (!csrf_verify($csrf)) {
            set_flash_error('Invalid security token.');
            Flight::redirect('/labels/create');
            return;
        }

        if ($name === '') {
            set_flash_error('Label name is required.');
            $_SESSION['old'] = $_POST;
            Flight::redirect('/labels/create');
            return;
        }

        $this->labelModel->insert([
            'name'  => $name,
            'color' => $color,
        ]);

        set_flash_success('Label created successfully.');
        Flight::redirect('/labels');
    }

    /**
     * Delete a label.
     * Because note_label_links.label_id uses ON DELETE RESTRICT,
     * the database will block the deletion if any notes still use this label.
     */
    public function delete(int $id): void
    {
        $csrf = $_POST['csrf_token'] ?? '';

        if (!csrf_verify($csrf)) {
            set_flash_error('Invalid security token.');
            Flight::redirect('/labels');
            return;
        }

        $label = $this->labelModel->getId($id);
        if (!$label) {
            set_flash_error('Label not found.');
            Flight::redirect('/labels');
            return;
        }

        try {
            $this->labelModel->deleteId($id);
            set_flash_success('Label deleted successfully.');
        } catch (PDOException $e) {
            // MySQL error 1451: Cannot delete because of RESTRICT foreign key
            if ($e->getCode() == 23000 || str_contains($e->getMessage(), '1451')) {
                set_flash_error('Cannot delete this label because it is still attached to notes. Remove the label from all notes first. (ON DELETE RESTRICT is in effect)');
            } else {
                set_flash_error('An error occurred while deleting the label.');
            }
        }

        Flight::redirect('/labels');
    }
}
