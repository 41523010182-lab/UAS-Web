<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Data untuk dashboard (dummy data - nanti bisa diganti dengan data real dari database)
        $dashboardData = [
            'totalUsers' => 4500,
            'femaleUsers' => 2000,
            'maleUsers' => 2500,
            'averageTime' => 154.25,
            
            // Data untuk Daily Report Chart
            'dailyReport' => [
                'labels' => ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
                'female' => [2000, 2500, 1500, 2000, 2500, 2000, 500],
                'male' => [1800, 2200, 1700, 2500, 1500, 1000, 400]
            ],
            
            // Data untuk Weekly Report Chart
            'weeklyReport' => [
                'labels' => ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                'female' => [2200, 2000, 2300, 2500],
                'male' => [2000, 2100, 1900, 2400]
            ],
            
            // Data untuk Monthly Report Chart
            'monthlyReport' => [
                'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt'],
                'female' => [2000, 2100, 2500, 2000, 1800, 2200, 1900, 2300, 2000, 2100],
                'male' => [1900, 2000, 2300, 2200, 2000, 1800, 2100, 1900, 2200, 2400]
            ],
            
            // Data untuk Average Sleep Time Line Chart
            'avgSleepTime' => [
                'labels' => ['Jan 01', 'Jan 02', 'Jan 03', 'Jan 04', 'Jan 05', 'Jan 06'],
                'female' => [2, 3, 5, 4, 3, 7, 6, 8, 7, 9, 8, 9],
                'male' => [1, 2, 3, 4, 5, 6, 5, 7, 6, 8, 7, 8]
            ]
        ];
        
        return view('dashboard', compact('user', 'dashboardData'));
    }

    public function jurnal()
    {
        $user = Auth::user();
        
        // Data untuk jurnal tidur (dummy data)
        $jurnalData = [
            'records' => [
                [
                    'date' => '12 Agustus 2023',
                    'user_count' => 1000,
                    'avg_duration' => '7 jam 2 menit',
                    'avg_waktu' => '21:30 - 06:10'
                ],
                [
                    'date' => '12 Agustus 2023',
                    'user_count' => 1000,
                    'avg_duration' => '7 jam 2 menit',
                    'avg_waktu' => '21:30 - 06:10'
                ],
                [
                    'date' => '12 Agustus 2023',
                    'user_count' => 1000,
                    'avg_duration' => '7 jam 2 menit',
                    'avg_waktu' => '21:30 - 06:10'
                ]
            ],
            // Data untuk chart Users
            'chartData' => [
                'labels' => ['0j', '2j', '4j', '6j', '8j'],
                'data' => [50, 1000, 500, 10, 850, 700, 850, 2500]
            ]
        ];
        
        return view('jurnal', compact('user', 'jurnalData'));
    }
}
