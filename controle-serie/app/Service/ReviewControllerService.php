<?php

namespace App\Service;

use App\Models\Reviews;
use App\Models\Serie;
use App\Models\User;
use App\Repositories\InterfaceReviewController;

class ReviewControllerService
{
    public function __construct(private InterfaceReviewController $reviewRepository)
    {
    }

    public function validateToAssess(array $data, User $user, Serie $serie): Reviews
    {
        return $this->reviewRepository->createToAssessForReview($data, $user, $serie);
    }
}