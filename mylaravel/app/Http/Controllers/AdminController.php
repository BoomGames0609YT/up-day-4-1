<?php
namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;

class AdminController extends Controller {
    public function index() {
        $applications = Application::with('user', 'course')->get();
        return view('admin.index', compact('applications'));
    }

    public function updateStatus(Request $request, $id) {
        $request->validate(['status' => 'required|in:Новая,Идет обучение,Обучение завершено']);

        $application = Application::findOrFail($id);
        $application->update(['status' => $request->status]);

        return back()->with('success', 'Статус обновлен');
    }
}