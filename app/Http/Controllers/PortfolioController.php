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
            'projects' => Project::orderByDesc('created_at')
                ->get(['id', 'title', 'description', 'category', 'project_url']),
        ]);
    }
}
