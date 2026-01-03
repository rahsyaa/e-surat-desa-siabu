<?php


namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Alert extends Component
{
    public $type;
    public $message;
    public $icon;

    public function __construct($type = 'info', $message = '')
    {
        $this->type = $type;
        $this->message = $message;
        
        $icons = [
            'success' => 'fa-check-circle',
            'error' => 'fa-exclamation-circle',
            'warning' => 'fa-exclamation-triangle',
            'info' => 'fa-info-circle',
        ];
        
        $this->icon = $icons[$type] ?? 'fa-info-circle';
    }

    public function render(): View|Closure|string
    {
        return view('components.alert');
    }
}