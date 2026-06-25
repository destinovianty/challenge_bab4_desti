<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $ratingStats = DB::table('reviews')
            ->selectRaw("
                CASE
                    WHEN rating >= 4 THEN 'Positif'
                    WHEN rating = 3 THEN 'Netral'
                    ELSE 'Negatif'
                END as sentiment,
                COUNT(*) as total
            ")
            ->groupBy('sentiment')
            ->get();

        $activeCoupons = DB::table('coupons')
            ->where('expires_at', '>', now())
            ->count();

        $expiredCoupons = DB::table('coupons')
            ->where('expires_at', '<=', now())
            ->count();

        $totalCouponUsage = DB::table('coupons')
            ->sum('used_count');

        return view('dashboard', compact(
            'ratingStats',
            'activeCoupons',
            'expiredCoupons',
            'totalCouponUsage'
        ));
    }
}
