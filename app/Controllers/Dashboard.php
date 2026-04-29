<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Dashboard extends BaseController
{
    public function index()
    {
        // Monthly Trends for ALL (Aggregate)
        $allMonthly = [
            ['month' => 'Jan', 'admissions' => 120, 'fees' => 10, 'state' => 'Baseline', 'growth' => '1.0x'],
            ['month' => 'Feb', 'admissions' => 150, 'fees' => 12, 'state' => 'Growth', 'growth' => '1.2x'],
            ['month' => 'Mar', 'admissions' => 180, 'fees' => 15, 'state' => 'Peak', 'growth' => '1.5x'],
            ['month' => 'Apr', 'admissions' => 160, 'fees' => 14, 'state' => 'Plateau', 'growth' => '1.4x'],
            ['month' => 'May', 'admissions' => 200, 'fees' => 18, 'state' => 'High Growth', 'growth' => '1.8x'],
            ['month' => 'Jun', 'admissions' => 220, 'fees' => 20, 'state' => 'Record High', 'growth' => '2.0x'],
            ['month' => 'Jul', 'admissions' => 210, 'fees' => 19, 'state' => 'Slight Dip', 'growth' => '1.9x'],
            ['month' => 'Aug', 'admissions' => 240, 'fees' => 22, 'state' => 'Resurgence', 'growth' => '2.2x'],
            ['month' => 'Sep', 'admissions' => 260, 'fees' => 25, 'state' => 'Peak Intake', 'growth' => '2.5x'],
            ['month' => 'Oct', 'admissions' => 230, 'fees' => 21, 'state' => 'Stable', 'growth' => '2.1x'],
            ['month' => 'Nov', 'admissions' => 215, 'fees' => 20, 'state' => 'Balanced', 'growth' => '2.0x'],
            ['month' => 'Dec', 'admissions' => 250, 'fees' => 24, 'state' => 'Year-End Peak', 'growth' => '2.4x']
        ];

        // Synthesize per-dept monthly trends
        $depts = ['CSE', 'ECE', 'MECH', 'CIVIL'];
        $deptTrends = [];
        foreach($depts as $d) {
            $trend = [];
            foreach($allMonthly as $m) {
                // Generate varied data per dept
                $factor = match($d) {
                    'CSE' => 0.4,
                    'ECE' => 0.25,
                    'MECH' => 0.2,
                    'CIVIL' => 0.15,
                    default => 0.25
                };
                $trend[] = [
                    'month' => $m['month'],
                    'admissions' => round($m['admissions'] * $factor + rand(-5, 5)),
                    'fees' => round($m['fees'] * $factor + rand(-1, 1), 1)
                ];
            }
            $deptTrends[$d] = $trend;
        }

        $data = [
            'title' => 'Horizon Analytics Portal | Academic ERP',
            'summary' => [
                'totalStudents' => 750,
                'totalFees' => '89.5L',
                'avgAttendance' => '79.5%',
                'placementRate' => '90%'
            ],
            'departments' => [
                ['dept' => 'CSE', 'students' => 300, 'attendance' => 85, 'placement' => 90, 'fees' => '35.8L', 'status' => 'Excellent'],
                ['dept' => 'ECE', 'students' => 200, 'attendance' => 78, 'placement' => 85, 'fees' => '22.4L', 'status' => 'Stable'],
                ['dept' => 'MECH', 'students' => 150, 'attendance' => 80, 'placement' => 70, 'fees' => '17.9L', 'status' => 'Moderate'],
                ['dept' => 'CIVIL', 'students' => 100, 'attendance' => 75, 'placement' => 60, 'fees' => '13.4L', 'status' => 'Under Watch']
            ],
            'monthly' => $allMonthly,
            'deptTrends' => $deptTrends
        ];

        return view('dashboard', $data);
    }
}
