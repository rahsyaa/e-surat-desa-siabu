<?php


namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class StatusBadge extends Component
{
    public $status;
    public $label;
    public $color;
    public $icon;

    public function __construct($status)
    {
        $this->status = $status;
        
        $statuses = [
            'pending' => ['label' => 'Menunggu', 'color' => 'yellow', 'icon' => 'clock'],
            'verified' => ['label' => 'Diverifikasi', 'color' => 'blue', 'icon' => 'check'],
            'approved' => ['label' => 'Disetujui', 'color' => 'purple', 'icon' => 'check-double'],
            'completed' => ['label' => 'Selesai', 'color' => 'green', 'icon' => 'check-circle'],
            'rejected' => ['label' => 'Ditolak', 'color' => 'red', 'icon' => 'times-circle'],
        ];

        $data = $statuses[$status] ?? ['label' => ucfirst($status), 'color' => 'gray', 'icon' => 'circle'];
        
        $this->label = $data['label'];
        $this->color = $data['color'];
        $this->icon = $data['icon'];
    }

    public function render(): View|Closure|string
    {
        return view('components.status-badge');
    }
}
