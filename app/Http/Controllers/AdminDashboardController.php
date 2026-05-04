<?php

namespace App\Http\Controllers;

use App\Models\Sales_Upload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminDashboardController extends Controller
{
        public function getLeaderboard()
    {
        $leaderboard = Sales_Upload::with('registration')
            ->where('approval_status', 'approved') 
            ->whereIn('submission_status', ['submitted', 'verified']) 
            ->whereHas('registration', function ($query) {
                $query->where('approval_status', 'approved'); 
            })
            ->selectRaw('registration_id, SUM(sales_amount) as total_sales')
            ->groupBy('registration_id')
            ->orderByDesc('total_sales')
            ->get();

        return response()->json([
            'data' => $leaderboard
        ]);
    }

    public function getTotalSalesApproved()
    {
        $total = Sales_Upload::where('approval_status', 'approved')
            ->whereIn('submission_status', ['submitted', 'verified'])
            ->sum('sales_amount');

        return response()->json([
            'total_sales' => $total
        ]);
    }

    public function getSalesSubmitted()
    {
        $sales = Sales_Upload::with('registration')
            ->whereIn('submission_status', ['submitted', 'verified'])
            ->latest()
            ->get();

        return response()->json($sales);
    }

        public function approve($id)
    {
        $sale = Sales_Upload::findOrFail($id);

        $sale->update([
            'approval_status' => 'approved'
        ]);

        return response()->json(['message' => 'Approved']);
    }

        public function verify(Request $request, $id)
    {
        $sale = Sales_Upload::findOrFail($id);

        $sale->update([
            'sales_amount' => $request->sales_amount,
            'submission_status' => 'verified',
            'approval_status' => 'approved'
        ]);

        return response()->json(['message' => 'Verified']);
    }

        public function reject($id)
    {
        $sale = Sales_Upload::findOrFail($id);

        $sale->update([
            'approval_status' => 'rejected'
        ]);

        return response()->json(['message' => 'Rejected']);
    }
}
