<?php

namespace App\View\Components;

use App\Models\Task;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\Component;
use Illuminate\View\View;

/**
 * Компонент для отображения списка задач
 *
 * Компонент кэширует список задач для улучшения производительности
 */
class TaskList extends Component
{
    /**
     * Ключ для кэширования
     */
    private const CACHE_KEY = 'tasks_list';

    /**
     * Время жизни кэша в секундах
     */
    private const CACHE_TTL = 300;

    /**
     * Получает список задач с кэшированием
     *
     * @return Collection
     */
    public function tasks(): Collection
    {
        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            return Task::orderBy('deadline')->get();
        });
    }

    /**
     * Очищает кэш задач
     *
     * @return void
     */
    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Получает представление/содержимое, которое соответствует компоненту.
     *
     * @return View
     */
    public function render(): View
    {
        return view('components.task-list');
    }
}
