<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

/**
 * Контроллер для управления задачами
 */
class TaskController extends Controller
{
    /**
     * Отображает список задач
     *
     * @return View
     */
    public function index(): View
    {
        return view('tasks.index');
    }

    /**
     * Возвращает задачи в формате JSON
     *
     * @return JsonResponse
     */
    public function getTasks(): JsonResponse
    {
        $tasks = Task::orderByDeadline()->get();
        return response()->json($tasks);
    }

    /**
     * Сохраняет новую задачу
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'deadline' => 'required|date',
        ]);

        $task = Task::create($validated);

        return response()->json([
            'success' => true,
            'task' => $task,
            'message' => 'Задача успешно создана'
        ]);
    }

    /**
     * Возвращает задачу для редактирования
     *
     * @param Task $task
     * @return JsonResponse
     */
    public function show(Task $task): JsonResponse
    {
        return response()->json($task);
    }

    /**
     * Обновляет задачу
     *
     * @param Request $request
     * @param Task $task
     * @return JsonResponse
     */
    public function update(Request $request, Task $task): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'deadline' => 'required|date',
        ]);

        $task->update($validated);

        return response()->json([
            'success' => true,
            'task' => $task,
            'message' => 'Задача успешно обновлена'
        ]);
    }

    /**
     * Отмечает задачу как выполненную
     *
     * @param Task $task
     * @return JsonResponse
     */
    public function complete(Task $task): JsonResponse
    {
        $task->update(['completed' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Задача отмечена как выполненная'
        ]);
    }

    /**
     * Возвращает задачу в работу
     *
     * @param Task $task
     * @return JsonResponse
     */
    public function reopen(Task $task): JsonResponse
    {
        $task->update(['completed' => false]);

        return response()->json([
            'success' => true,
            'message' => 'Задача возвращена в работу'
        ]);
    }

    /**
     * Удаляет задачу
     *
     * @param Task $task
     * @return JsonResponse
     */
    public function destroy(Task $task): JsonResponse
    {
        $task->delete();

        return response()->json([
            'success' => true,
            'message' => 'Задача успешно удалена'
        ]);
    }
}
