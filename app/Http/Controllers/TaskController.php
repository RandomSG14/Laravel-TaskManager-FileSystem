<?php
namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index(Project $project = null)
    {
        $user = Auth::user();
        $Techteam = Auth::user()->id;



        if ($project) {
            // Show tasks for a specific project (closed projects still accessible directly)
            $tasks = Task::whereRaw('FIND_IN_SET(?, member_id)', [$Techteam])
                        ->where('project_id', $project->id)
                        ->with('project')
                        ->get()
                        ->groupBy('status');
        } else {
            // Show all tasks — exclude tasks from completed or closed projects
            $tasks = Task::whereRaw('FIND_IN_SET(?, member_id)', [$Techteam])
                        
                        ->whereHas('project', function ($query) {
                            $query->whereNotIn('status', ['completed', 'closed']);
                        })
                        ->with('project')
                        ->get()
                        ->groupBy('status');
        }

        // Only show projects whose tasks are actually loaded (exclude completed & closed)
        $projects = Project::whereNotIn('status', ['completed', 'closed'])->get();
        $users = User::all();

        return view('tasks.index', compact('tasks', 'projects', 'users', 'project'));
    }

    public function create()
    {
        $projects = Project::all();
        $users = User::all();

        return view('tasks.create', compact('projects', 'users'));
    }

    public function store(Request $request, Project $project = null)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'user_id' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'priority' => 'required|in:low,medium,high',
            'status' => 'required|in:to_do,in_progress,on_hold,in_review,completed',
            'estimated_hours' => 'nullable|numeric|min:0.5',
        ]);

        $assignedTeam = auth()->id() . ',' . $request->user_id;

        Task::create([
                    'project_id' => $request->project_id,
                    'user_id' => $request->user_id,           // Column 1: Assigned to
                    'member_id' => $assignedTeam,       // Column 2: Same value
                    'title' => $request->title,
                    'description' => $request->description,
                    'due_date' => $request->due_date,
                    'priority' => $request->priority,
                    'status' => $request->status,
                    'estimated_hours' => $request->estimated_hours,
    ]);
        



        // Redirect based on context
        if ($project) {
            return redirect()->route('projects.tasks.index', $project)->with('success', 'Task created successfully.');
        } else {
            return redirect()->route('tasks.index')->with('success', 'Task created successfully.');
        }
    }

    public function show(Task $task)
    {
        $task->load('user', 'project', 'checklistItems');
        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        $projects = Project::all();
        $users = User::all();

        return view('tasks.edit', compact('task', 'projects', 'users'));
    }

    public function update(Request $request, Task $task)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'priority' => 'required|in:low,medium,high',
            'status' => 'required|in:to_do,in_progress,on_hold,in_review,completed',
            'estimated_hours' => 'nullable|numeric|min:0.5',
        ]);

        $task->update($request->all());

        return redirect()->route('tasks.show', $task->id)->with('success', 'Task updated successfully.');
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully.');
    }

    public function updateStatus(Request $request, Task $task)
    {
        $task->status = $request->input('status');
        $task->save();

        return response()->json(['message' => 'Task status updated successfully.']);
    }
}
