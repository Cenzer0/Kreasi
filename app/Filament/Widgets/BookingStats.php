<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use App\Models\User;
use Carbon\Carbon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class BookingStats extends BaseWidget
{
    protected static ?int $sort = 0;

    protected function getStats(): array
    {
        // Revenue sparkline: last 6 months
        $revenueChart = collect(range(5, 0))->map(function ($monthsAgo) {
            return (int) Booking::where('payment_status', 'paid')
                ->whereMonth('created_at', Carbon::now()->subMonths($monthsAgo)->month)
                ->whereYear('created_at', Carbon::now()->subMonths($monthsAgo)->year)
                ->sum('grand_total');
        })->toArray();

        // Booking sparkline: last 6 months
        $bookingChart = collect(range(5, 0))->map(function ($monthsAgo) {
            return Booking::whereMonth('created_at', Carbon::now()->subMonths($monthsAgo)->month)
                ->whereYear('created_at', Carbon::now()->subMonths($monthsAgo)->year)
                ->count();
        })->toArray();

        // User sparkline: last 6 months
        $userChart = collect(range(5, 0))->map(function ($monthsAgo) {
            return User::whereMonth('created_at', Carbon::now()->subMonths($monthsAgo)->month)
                ->whereYear('created_at', Carbon::now()->subMonths($monthsAgo)->year)
                ->count();
        })->toArray();

        $thisMonthRevenue = Booking::where('payment_status', 'paid')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('grand_total');
        
        $lastMonthRevenue = Booking::where('payment_status', 'paid')
            ->whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->sum('grand_total');

        $revenueTrend = $lastMonthRevenue > 0
            ? round((($thisMonthRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100, 1)
            : ($thisMonthRevenue > 0 ? 100 : 0);

        return [
            Stat::make('Total Pendapatan', 'Rp ' . number_format(Booking::where('payment_status', 'paid')->sum('grand_total'), 0, ',', '.'))
                ->description(($revenueTrend >= 0 ? '+' : '') . $revenueTrend . '% dari bulan lalu')
                ->descriptionIcon($revenueTrend >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->chart($revenueChart)
                ->color($revenueTrend >= 0 ? 'success' : 'danger'),
                
            Stat::make('Total Pemesanan', Booking::count())
                ->description(Booking::where('payment_status', 'pending')->count() . ' menunggu verifikasi')
                ->descriptionIcon('heroicon-m-clock')
                ->chart($bookingChart)
                ->color('warning'),
                
            Stat::make('Pemesanan Lunas', Booking::where('payment_status', 'paid')->count())
                ->description('Dari ' . Booking::count() . ' total pesanan')
                ->descriptionIcon('heroicon-m-check-badge')
                ->chart($bookingChart)
                ->color('success'),
                
            Stat::make('Total User Terdaftar', User::count())
                ->description(User::whereMonth('created_at', now()->month)->count() . ' user baru bulan ini')
                ->descriptionIcon('heroicon-m-user-plus')
                ->chart($userChart)
                ->color('info'),
        ];
    }
}
