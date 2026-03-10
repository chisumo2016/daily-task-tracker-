<?php

declare(strict_types=1);

namespace App\View\Components;

use Closure;
use Illuminate\View\Component;
use Illuminate\Contracts\View\View;

class StatCard extends Component
{
    public function __construct(
        public string $label,
        public string|int $value,
        public string $description = '',
        public string $color = 'indigo',
        public bool $highlight = false,
    ) {
    }

    /**
     * @return array<string, string>
     */
    public function colorClasses(): array
    {
        return match ($this->color) {
            'red' => [
                'icon_bg' => 'bg-red-100 dark:bg-red-900/40',
                'icon_text' => 'text-red-600 dark:text-red-400',
                'value' => $this->highlight ? 'text-red-600 dark:text-red-400' : 'text-gray-900 dark:text-gray-100',
            ],
            'green' => [
                'icon_bg' => 'bg-green-100 dark:bg-green-900/40',
                'icon_text' => 'text-green-600 dark:text-green-400',
                'value' => 'text-gray-900 dark:text-gray-100',
            ],
            'amber' => [
                'icon_bg' => 'bg-amber-100 dark:bg-amber-900/40',
                'icon_text' => 'text-amber-600 dark:text-amber-400',
                'value' => 'text-gray-900 dark:text-gray-100',
            ],
            default => [
                'icon_bg' => 'bg-indigo-100 dark:bg-indigo-900/40',
                'icon_text' => 'text-indigo-600 dark:text-indigo-400',
                'value' => 'text-gray-900 dark:text-gray-100',
            ],
        };
    }

    public function render(): View|Closure|string
    {
        return view('components.stat-card');
    }
}
