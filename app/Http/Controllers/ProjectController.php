<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with('client')
            ->withCount('documents')
            ->latest()
            ->get();

        return view('projects.index', compact('projects'));
    }

    public function create(Request $request)
    {
        $clients = Client::orderBy('name')->get();
        $selectedClientId = $request->query('client_id');

        return view('projects.create', compact('clients', 'selectedClientId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'code'      => 'required|string|max:100|unique:projects,code',
            'title'     => 'required|string|max:255',
            'status'    => 'required|in:OPEN,AWARDED,IN_PROGRESS,COMPLETED,CANCELLED',
        ]);

        $project = Project::create($validated);

        return redirect()->route('projects.show', $project)
            ->with('success', 'Tender Project created. Ready for Quotations, Challans & Bills.');
    }

    public function show(Project $project)
    {
        $project->load([
            'client',
            'documents' => fn ($q) => $q->with('creator')->latest(),
            'reservedUnits.product',
        ]);

        return view('projects.show', compact('project'));
    }
}