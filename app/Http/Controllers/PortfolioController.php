<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Inertia\Inertia;
use Inertia\Response;

class PortfolioController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Portfolio', [
            'projects' => Project::latest('id')
    ->get(['id', 'title', 'description', 'category', 'project_url', 'image']),
        ]);
    }
}
