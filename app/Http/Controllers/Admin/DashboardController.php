<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Order;
use App\Models\Tiket;
use App\Models\Kategori;
use App\Models\PaymentType;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index()
    {
        $totalEvents = Event::count();
        $totalCategories = Kategori::count();
        $totalOrders = Order::count();
        $totalPaymentTypes = PaymentType::count();

        return view('admin.dashboard', compact(
            'totalEvents',
            'totalCategories',
            'totalOrders',
            'totalPaymentTypes' 
        ));
    }
}
