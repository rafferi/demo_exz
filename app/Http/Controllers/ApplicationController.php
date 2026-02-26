<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Course;
use App\Http\Requests\ApplicationRequest;
use App\Http\Requests\ReviewRequest;
use Carbon\Carbon;
use Illuminate\Support\Facades\Redirect;

class ApplicationController extends Controller
{
    /**
     * Просмотр своих заявок
     */
    public function index()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $applications = Application::where('user_id', auth()->id())
            ->with('course')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('applications.index', compact('applications'));
    }

    /**
     * Форма создания заявки
     */
    public function create()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $courses = Course::all();
        return view('applications.create', compact('courses'));
    }

    /**
     * Сохранение новой заявки
     */


    public function store(ApplicationRequest $request)
    {
        $data = $request->validated();

        $rawDate = preg_replace('/\s+/u', '', $data['desired_date']);

        try {
            $date = Carbon::parse($rawDate);
        } catch (\Exception $e) {
            return back()->withErrors(['desired_date' => 'Некорректный формат даты. Используйте ДД.ММ.ГГГГ или ГГГГ-ММ-ДД.'])->withInput();
        }

        if ($date->isBefore(Carbon::today())) {
            return back()->withErrors(['desired_date' => 'Дата не может быть раньше сегодняшнего дня'])->withInput();
        }

        $data['desired_date'] = $date->format('Y-m-d');
        $data['user_id'] = auth()->id();
        $data['status'] = 'new';

        Application::create($data);

        return redirect()->route('applications.index')->with('success', 'Заявка успешно отправлена!');
    }

    /**
     * Добавление отзыва к завершённой заявке
     */
    public function addReview(ReviewRequest $request, $id)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $application = Application::where('user_id', auth()->id())->findOrFail($id);

        if ($application->status !== 'completed') {
            return back()->with('error', 'Отзыв можно оставить только после завершения обучения.');
        }

        if ($application->review) {
            return back()->with('error', 'Вы уже оставили отзыв к этой заявке.');
        }

        $application->update([
            'review' => $request->validated()['review']
        ]);

        return back()->with('success', 'Отзыв добавлен!');
    }
}
