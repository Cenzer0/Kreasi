<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use Filament\Widgets\ChartWidget;

class BookingStatusChart extends ChartWidget
{
    protected static ?string $heading = 'Distribusi Status Pemesanan';

    protected static ?int $sort = 2;

    protected static ?string $maxHeight = '300px';

    protected int | string | array $columnSpan = 1;

    protected function getData(): array
    {
        $paid = Booking::where('payment_status', 'paid')->count();
        $pending = Booking::where('payment_status', 'pending')->count();
        $cancelled = Booking::where('payment_status', 'cancelled')->count();

        return [
            'datasets' => [
                [
                    'data' => [$paid, $pending, $cancelled],
                    'backgroundColor' => ['#10b981', '#f59e0b', '#ef4444'],
                    'borderColor' => ['#fff', '#fff', '#fff'],
                    'borderWidth' => 3,
                    'hoverOffset' => 8,
                ],
            ],
            'labels' => ['Lunas', 'Menunggu', 'Dibatalkan'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'bottom',
                ],
            ],
            'cutout' => '70%',
        ];
    }
}
