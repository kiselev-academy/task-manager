<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Модель задачи
 *
 * @property int $id
 * @property string $title Название задачи
 * @property string|null $description Описание задачи
 * @property \DateTime $deadline Дата и время дедлайна
 * @property bool $completed Статус выполнения
 * @property \DateTime $created_at
 * @property \DateTime $updated_at
 */
class Task extends Model
{
    use HasFactory;

    /**
     * Атрибуты, которые можно массово назначать
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'description',
        'deadline',
        'completed',
    ];

    /**
     * Атрибуты, которые должны быть приведены к определенным типам
     *
     * @var array<string, string>
     */
    protected $casts = [
        'deadline' => 'datetime',
        'completed' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Область видимости для сортировки по дате дедлайна
     *
     * @param Builder $query
     * @return Builder
     */
    public function scopeOrderByDeadline(Builder $query): Builder
    {
        return $query->orderBy('deadline');
    }

    /**
     * Область видимости для получения активных задач
     *
     * @param Builder $query
     * @return Builder
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('completed', false);
    }

    /**
     * Область видимости для получения завершенных задач
     *
     * @param Builder $query
     * @return Builder
     */
    public function scopeCompleted(Builder $query): Builder
    {
        return $query->where('completed', true);
    }

    /**
     * Преобразует модель в массив для API
     *
     * @return array
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'deadline' => $this->deadline->toISOString(),
            'completed' => $this->completed,
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),
        ];
    }
}
