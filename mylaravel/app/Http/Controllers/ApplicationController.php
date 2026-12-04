<?php
namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Course;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller {
    public function dashboard() {
        $applications = Auth::user()->applications()->with('course', 'review')->get();
        return view('dashboard', compact('applications'));
    }

    public function showCreate() {
        $courses = Course::all();
        return view('applications.create', compact('courses'));
    }

    public function create(Request $request) {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'start_date' => 'required|date',
            'payment_method' => 'required',
        ]);

        Application::create([
            'user_id' => Auth::id(),
            'course_id' => $request->course_id,
            'start_date' => $request->start_date,
            'payment_method' => $request->payment_method,
        ]);

        return redirect()->route('dashboard')->with('success', 'Заявка создана');
    }

    public function addReview(Request $request, $id) {
        $request->validate(['text' => 'required']);

        Review::create([
            'user_id' => Auth::id(),
            'application_id' => $id,
            'text' => $request->text,
        ]);

        return back()->with('success', 'Отзыв добавлен');
    }
}