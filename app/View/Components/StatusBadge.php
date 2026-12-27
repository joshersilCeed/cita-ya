<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class StatusBadge extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        public string $value,
        public ?string $label = null,
    ) {}

    /**
     * Return translated label for the badge value.
     */
    public function resolvedLabel(): string
    {
        if ($this->label !== null) {
            return $this->label;
        }

        $key = 'messages.estados.'.$this->value;
        $translated = __($key);

        return is_string($translated) && $translated !== $key
            ? $translated
            : $this->value;
    }

    /**
     * Return neutral Tailwind CSS classes for the badge.
     */
    public function toneClasses(): string
    {
        return match ($this->value) {
            'activo', 'activa', 'apertura' => 'border-neutral-800 bg-neutral-900 text-white',
            'pendiente_activacion' => 'border-neutral-400 bg-neutral-100 text-neutral-800',
            'finalizada' => 'border-neutral-300 bg-neutral-100 text-neutral-500',
            'sin_acceso', 'cancelada', 'cierre' => 'border-neutral-300 bg-white text-neutral-600',
            default => 'border-neutral-300 bg-neutral-50 text-neutral-700',
        };
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.status-badge');
    }
}
