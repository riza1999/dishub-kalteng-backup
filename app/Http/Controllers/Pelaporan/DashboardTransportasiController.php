<?php

namespace App\Http\Controllers\Pelaporan;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class DashboardTransportasiController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Dashboard/Index');
    }
}
