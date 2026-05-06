<?php

namespace App\Models;

use PDO;

abstract class BaseModel
{
    protected PDO $pdo;
    protected string $table = '';

    public function __construct()
    {
        $this->pdo = getDatabaseConnection();
    }
}
