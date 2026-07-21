<?php

namespace App\Repositories;

use App\Models\Reviews;
use App\Models\Serie;
use App\Models\User;

interface InterfaceReviewController
{
    public function createToAssessForReview(array $data, User $user, Serie $serie): Reviews;
}