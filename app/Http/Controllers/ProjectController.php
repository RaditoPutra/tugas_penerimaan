<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $projects = Project::where('id_user', $user->id)->get();
        return response()->json(['projects' => $projects]);
    }

    public function show($id)
    {
        $project = Project::find($id);
        if (!$project || $project->id_user !== Auth::user()->id) {
            return response()->json(['message' => 'Proyek tidak ditemukan'], 404);
        }
        return response()->json($project);
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'nama_project' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $project = Project::create([
            'id_user' => $user->id,
            'nama_project' => $request->nama_project,
            'deskripsi' => $request->deskripsi,
        ]);

        return response()->json($project, 201);
    }

    public function update(Request $request, $id)
    {
        $project = Project::find($id);
        if (!$project || $project->id_user !== Auth::user()->id) {
            return response()->json(['message' => 'Proyek tidak ditemukan'], 404);
        }

        $request->validate([
            'nama_project' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $project->update([
            'nama_project' => $request->nama_project,
            'deskripsi' => $request->deskripsi,
        ]);

        return response()->json($project);
    }

    public function destroy($id)
    {
        $project = Project::find($id);
        if (!$project || $project->id_user !== Auth::user()->id) {
            return response()->json(['message' => 'Proyek tidak ditemukan'], 404);
        }

        $project->delete();
        return response()->json(['message' => 'Proyek berhasil dihapus']);
    }
}