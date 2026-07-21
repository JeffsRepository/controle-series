<?php

namespace App\Repositories;

use App\Models\Reviews;
use App\Models\Serie;
use App\Models\User;
use Override;

class EloquentReviewController implements InterfaceReviewController
{
    #[Override]
    public function createToAssessForReview(array $data, User $user, Serie $serie): Reviews
    {
        $review = Reviews::with([])
        ->updateOrCreate(
            [
                'users_id' => $user->id,
                'series_id' => $serie->id
            ],

            [
                'rating' => $data['rating'],
                'comment' => $data['comment']
            ]
        );

        $review->load([
            'users' => function($query) {
                $query->select('id', 'name');
            },

            'series' => function($query){
                $query->select('id', 'nome');
            }
        ]);

        return $review;
    }
}