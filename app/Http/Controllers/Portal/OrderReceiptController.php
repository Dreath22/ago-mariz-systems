<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class OrderReceiptController extends Controller
{
    /**
     * Show the printable order receipt or slip. Customers see only their own orders.
     */
    public function show(Request $request, Sale $sale): View
    {
        Gate::authorize('view', $sale);

        $sale->load(['customer', 'items.product', 'items.allocations.batch']);

        return view('portal.receipt', ['sale' => $sale]);
    }
}
