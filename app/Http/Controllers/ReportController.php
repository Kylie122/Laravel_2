<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function store(Request $request, Product $product)
    {
        // Prevent users from reporting their own products
        if ($product->user_id === Auth::id()) {
            abort(403, 'You cannot report your own product.');
        }

        $validated = $request->validate([
            'reason' => [
                'required',
                'in:Fake Listing,Scam,Inappropriate Content,Prohibited Item,Other'
            ],
            'details' => ['nullable', 'string', 'max:1000'],
        ]);

        $report = new Report([
            'product_id' => $product->id,
            'reason' => $validated['reason'],
            'details' => $validated['details'] ?? null,
                ]);

                $report->user_id = Auth::id();
                $report->save();

        return back()->with('success', 'Product reported successfully. Thank you!');
    }
}

