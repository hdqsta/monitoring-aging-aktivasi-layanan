<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNoteWeeklyRequest;
use App\Models\NoteWeekly;
use App\Models\Project;
use Illuminate\Support\Facades\Gate;

class NoteWeeklyController extends Controller
{
    /**
     * List note_weeklies for a specific project (JSON).
     */
    public function index(Project $project)
    {
        if (Gate::denies('view', $project)) {
            abort(403, 'Anda tidak memiliki akses ke proyek ini.');
        }

        $notes = $project->noteWeeklies()
            ->with('user:id,name,role')
            ->orderByDesc('created_at')
            ->get()
            ->map(function ($note) {
                return [
                    'id' => $note->id,
                    'kendala' => $note->kendala,
                    'progress' => $note->progress,
                    'user_name' => $note->user->name ?? '-',
                    'user_role' => $note->user->role ?? '-',
                    'created_at' => $note->created_at->format('d M Y, H:i'),
                    'created_at_relative' => $note->created_at->diffForHumans(),
                ];
            });

        return response()->json(['notes' => $notes]);
    }

    /**
     * Store a new note_weekly entry.
     * Workflow Lock enforced via StoreNoteWeeklyRequest:
     * - progress blocked if pa_constraint is null → HTTP 422 (PTL only)
     * - Admin, Officer, and PTL can create entries
     */
    public function store(StoreNoteWeeklyRequest $request, Project $project)
    {
        // Additional policy check
        if (Gate::denies('update', $project)) {
            abort(403, 'Anda tidak memiliki akses ke proyek ini.');
        }

        $noteWeekly = $project->noteWeeklies()->create([
            'user_id' => auth()->id(),
            'kendala' => $request->validated('kendala'),
            'progress' => $request->validated('progress'),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Note weekly berhasil disimpan.',
                'note' => [
                    'id' => $noteWeekly->id,
                    'kendala' => $noteWeekly->kendala,
                    'progress' => $noteWeekly->progress,
                    'user_name' => auth()->user()->name,
                    'user_role' => auth()->user()->role,
                    'created_at' => $noteWeekly->created_at->format('d M Y, H:i'),
                    'created_at_relative' => $noteWeekly->created_at->diffForHumans(),
                ],
            ]);
        }

        return redirect()->back()->with('success', 'Note weekly berhasil disimpan.');
    }
}
