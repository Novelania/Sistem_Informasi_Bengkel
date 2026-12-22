<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index(): string
    {
        return view('dashboard/index', [
            'title'      => 'Dashboard Admin',
            'pageTitle'  => 'Dashboard Admin',
            'breadcrumb' => 'BengkelKu / Dashboard',
            'activeMenu' => 'dashboard',
        ]);
    }
}
