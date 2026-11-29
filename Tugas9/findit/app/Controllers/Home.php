<?php

namespace App\Controllers;

use App\Models\ReportModel;

class Home extends BaseController
{
    public function index(): string
    {
        return view('welcome_message');
    }

    public function explore(): string
    {
        $reportModel = new ReportModel();

        $reports = $reportModel
            ->orderBy('created_at', 'DESC')
            ->findAll(12);

        return view('explore', [
            'reports' => $reports
        ]);
    }
}
