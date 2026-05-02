<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $managedProjects = $user->managedProjects;

        $memberProjects = $user->memberProjects;

        return view('projects.index', compact('managedProjects', 'memberProjects'));
    }

    public function create()
    {
        $users = User::where('id', '!=', Auth::id())->get();
        return view('projects.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'team_members' => 'nullable|array',
        ]);

        $project = Auth::user()->managedProjects()->create($request->only(
            'name',
            'description',
            'price',
            'start_date',
            'end_date'
        ));

        if ($request->has('team_members')) {
            $project->members()->attach($request->team_members);
        }

        return redirect()->route('projects.index')->with('success', 'Project created successfully!');
    }

    public function edit(Project $project)
    {
        $user = Auth::user();

        $isManager = $project->user_id === $user->id;
        $isMember = $project->members->contains($user->id);

        if (!$isManager && !$isMember) {
            abort(403, 'Unauthorized action.');
        }

        $users = User::where('id', '!=', Auth::id())->get();

        return view('projects.edit', compact('project', 'isManager', 'users'));
    }

    public function update(Request $request, Project $project)
    {
        $user = Auth::user();
        $isManager = $project->user_id === $user->id;
        $isMember = $project->members->contains($user->id);

        if (!$isManager && !$isMember) {
            abort(403, 'Unauthorized action.');
        }

        if ($isManager) {
            $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'required|string',
                'price' => 'required|numeric',
                'done_jobs' => 'nullable|string',
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
                'team_members' => 'nullable|array',
            ]);

            $project->update($request->except('team_members'));

            if ($request->has('team_members')) {
                $project->members()->sync($request->team_members);
            } else {
                $project->members()->detach();
            }
        }
        elseif ($isMember) {
            $request->validate([
                'done_jobs' => 'required|string',
            ]);

            $project->update([
                'done_jobs' => $request->done_jobs
            ]);
        }

        return redirect()->route('projects.index')->with('success', 'Project updated successfully!');
    }
}