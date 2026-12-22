<?php

namespace App\Controllers;

use App\Models\DashboardModel;

class DashboardBengkel extends BaseController
{
    public function index()
    {
        $model = new DashboardModel();

        $data = [
            'title'           => 'Dashboard Bengkel',
            'stats'           => $model->getSummaryStats(),
            'revenueChart'    => $model->getRevenueChart(),
            'statusBreakdown' => $model->getStatusBreakdown(),
            'activeMechanics' => $model->getActiveMechanics(),
            'recentQueues'    => $model->getRecentQueues(),
        ];

        return view('dashboard/index', $data);
    }
}
