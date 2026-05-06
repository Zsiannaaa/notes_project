<?php

namespace App\Controllers;

use App\Models\NoteModel;
use App\Models\NotebookModel;
use App\Models\LabelModel;
use App\Models\ActivityLogModel;
use Flight;

class NoteController
{
    protected NoteModel $noteModel;
    protected NotebookModel $notebookModel;
    protected LabelModel $labelModel;
    protected ActivityLogModel $activityLogModel;

    public function __construct()
    {
        $this->noteModel       = new NoteModel();
        $this->notebookModel   = new NotebookModel();
        $this->labelModel      = new LabelModel();
        $this->activityLogModel = new ActivityLogModel();
    }

    public function index(): void
    {
        $userId     = current_user_id();
        $notebookId = $_GET['notebook_id'] ?? null;
        $search     = trim($_GET['search'] ?? '');

        if ($search !== '') {
            $notes = $this->noteModel->search($userId, $search);
        } elseif ($notebookId !== null && $notebookId !== '') {
            $notes = $this->noteModel->getByNotebook($userId, $notebookId === 'uncategorized' ? null : (int) $notebookId);
        } else {
            $notes = $this->noteModel->getAll($userId);
        }

        $notebooks = $this->notebookModel->getAll($userId);

        Flight::render('notes/index', [
            'title'            => 'My Notes',
            'notes'            => $notes,
            'notebooks'        => $notebooks,
            'currentNotebook'  => $notebookId,
            'searchQuery'      => $search,
        ]);
    }

    public function create(): void
    {
        $userId    = current_user_id();
        $notebooks = $this->notebookModel->getAll($userId);
        $labels    = $this->labelModel->getAll();

        Flight::render('notes/create', [
            'title'     => 'Create Note',
            'notebooks' => $notebooks,
            'labels'    => $labels,
        ]);
    }

    public function store(): void
    {
        $userId = current_user_id();

        $csrf       = $_POST['csrf_token'] ?? '';
        $title      = trim($_POST['title'] ?? '');
        $content    = trim($_POST['content'] ?? '');
        $notebookId = $_POST['notebook_id'] ?? '';
        $status     = $_POST['status'] ?? 'active';
        $labelIds   = $_POST['label_ids'] ?? [];

        if (!csrf_verify($csrf)) {
            set_flash_error('Invalid security token.');
            Flight::redirect('/notes/create');
            return;
        }

        if ($title === '') {
            set_flash_error('Title is required.');
            $_SESSION['old'] = $_POST;
            Flight::redirect('/notes/create');
            return;
        }

        $noteId = $this->noteModel->insert([
            'user_id'     => $userId,
            'notebook_id' => $notebookId === '' ? null : (int) $notebookId,
            'title'       => $title,
            'content'     => $content,
            'status'      => $status,
        ]);

        if (!empty($labelIds)) {
            $this->noteModel->attachLabels($noteId, $labelIds);
        }

        $this->activityLogModel->insert([
            'user_id'     => $userId,
            'note_id'     => $noteId,
            'action'      => 'created',
            'description' => 'Note "' . $title . '" was created.',
        ]);

        set_flash_success('Note created successfully.');
        Flight::redirect('/notes');
    }

    public function show(int $id): void
    {
        $userId = current_user_id();
        $note   = $this->noteModel->getId($id, $userId);

        if (!$note) {
            set_flash_error('Note not found.');
            Flight::redirect('/notes');
            return;
        }

        $labels = $this->noteModel->getLabels($id);

        Flight::render('notes/show', [
            'title'  => $note['title'],
            'note'   => $note,
            'labels' => $labels,
        ]);
    }

    public function edit(int $id): void
    {
        $userId = current_user_id();
        $note   = $this->noteModel->getId($id, $userId);

        if (!$note) {
            set_flash_error('Note not found.');
            Flight::redirect('/notes');
            return;
        }

        $notebooks     = $this->notebookModel->getAll($userId);
        $labels        = $this->labelModel->getAll();
        $currentLabels = $this->noteModel->getLabels($id);
        $currentLabelIds = array_column($currentLabels, 'id');

        Flight::render('notes/edit', [
            'title'           => 'Edit Note',
            'note'            => $note,
            'notebooks'       => $notebooks,
            'labels'          => $labels,
            'currentLabelIds' => $currentLabelIds,
        ]);
    }

    public function update(int $id): void
    {
        $userId = current_user_id();
        $note   = $this->noteModel->getId($id, $userId);

        if (!$note) {
            set_flash_error('Note not found.');
            Flight::redirect('/notes');
            return;
        }

        $csrf       = $_POST['csrf_token'] ?? '';
        $title      = trim($_POST['title'] ?? '');
        $content    = trim($_POST['content'] ?? '');
        $notebookId = $_POST['notebook_id'] ?? '';
        $status     = $_POST['status'] ?? 'active';
        $labelIds   = $_POST['label_ids'] ?? [];

        if (!csrf_verify($csrf)) {
            set_flash_error('Invalid security token.');
            Flight::redirect('/notes/' . $id . '/edit');
            return;
        }

        if ($title === '') {
            set_flash_error('Title is required.');
            Flight::redirect('/notes/' . $id . '/edit');
            return;
        }

        $this->noteModel->updateId($id, [
            'notebook_id' => $notebookId,
            'title'       => $title,
            'content'     => $content,
            'status'      => $status,
        ], $userId);

        $this->noteModel->detachAllLabels($id);
        if (!empty($labelIds)) {
            $this->noteModel->attachLabels($id, $labelIds);
        }

        $this->activityLogModel->insert([
            'user_id'     => $userId,
            'note_id'     => $id,
            'action'      => 'updated',
            'description' => 'Note "' . $title . '" was updated.',
        ]);

        set_flash_success('Note updated successfully.');
        Flight::redirect('/notes/' . $id);
    }

    public function delete(int $id): void
    {
        $userId = current_user_id();

        $csrf = $_POST['csrf_token'] ?? '';

        if (!csrf_verify($csrf)) {
            set_flash_error('Invalid security token.');
            Flight::redirect('/notes');
            return;
        }

        $note = $this->noteModel->getId($id, $userId);
        if (!$note) {
            set_flash_error('Note not found.');
            Flight::redirect('/notes');
            return;
        }

        $this->noteModel->deleteId($id, $userId);

        set_flash_success('Note deleted successfully.');
        Flight::redirect('/notes');
    }
}
