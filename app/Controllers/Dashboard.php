<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Dashboard',
            'stats' => [
                ['label' => 'Mata Kuliah', 'value' => 8,    'icon' => 'fa-book',           'color' => 'info'],
                ['label' => 'IPK',         'value' => 3.75, 'icon' => 'fa-chart-line',     'color' => 'success'],
                ['label' => 'SKS Lulus',   'value' => 96,   'icon' => 'fa-graduation-cap', 'color' => 'warning'],
                ['label' => 'Tugas Aktif', 'value' => 5,    'icon' => 'fa-tasks',          'color' => 'danger'],
            ],
        ];

        return view('dashboard', $data);
    }
}
