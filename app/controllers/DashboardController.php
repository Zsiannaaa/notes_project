<?php

namespace App\Controllers;

use App\Models\NoteModel;
use App\Models\NotebookModel;
use App\Models\ActivityLogModel;
use Flight;

class DashboardController
{
    protected NoteModel $noteModel;
    protected NotebookModel $notebookModel;
    protected ActivityLogModel $activityLogModel;

    public function __construct()
    {
        $this->noteModel       = new NoteModel();
        $this->notebookModel   = new NotebookModel();
        $this->activityLogModel = new ActivityLogModel();
    }

    public function index(): void
    {
        $userId = current_user_id();

        $totalNotes     = $this->noteModel->getTotalByUser($userId);
        $totalNotebooks = $this->notebookModel->getTotalByUser($userId);
        $recentNotes    = $this->noteModel->getRecentByUser($userId, 5);
        $recentActivity = $this->activityLogModel->getByUser($userId);

        Flight::render('dashboard/index', [
            'title'          => 'Dashboard',
            'totalNotes'     => $totalNotes,
            'totalNotebooks' => $totalNotebooks,
            'recentNotes'    => $recentNotes,
            'recentActivity' => $recentActivity,
        ]);
    }
}
