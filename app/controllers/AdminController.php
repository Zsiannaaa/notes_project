<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\NoteModel;
use App\Models\NotebookModel;
use App\Models\LabelModel;
use App\Models\ActivityLogModel;
use Flight;

class AdminController
{
    protected UserModel $userModel;
    protected NoteModel $noteModel;
    protected NotebookModel $notebookModel;
    protected LabelModel $labelModel;
    protected ActivityLogModel $activityLogModel;

    public function __construct()
    {
        $this->userModel        = new UserModel();
        $this->noteModel        = new NoteModel();
        $this->notebookModel    = new NotebookModel();
        $this->labelModel       = new LabelModel();
        $this->activityLogModel = new ActivityLogModel();
    }

    public function relationshipDemo(): void
    {
        $users     = $this->userModel->getAll();
        $labels    = $this->labelModel->getAll();
        $logs      = $this->activityLogModel->getAll();

        Flight::render('admin/relationship-demo', [
            'title'  => 'Database Relationship Demo',
            'users'  => $users,
            'labels' => $labels,
            'logs'   => $logs,
        ]);
    }
}
