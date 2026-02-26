<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Http\Requests\StatusRequest;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $query = Application::with('user', 'course');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $applications = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.applications', compact('applications'));
    }

    public function updateStatus(StatusRequest $request, $id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $application = Application::findOrFail($id);
        $application->update($request->validated());

        return back()->with('success', 'Статус заявки обновлён!');
    }
}
