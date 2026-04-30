<?php

namespace App\Http\Controllers;

use App\Models\Sales_Upload;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use thiagoalessio\TesseractOCR\TesseractOCR;

class UploadSalesController extends Controller
{
        public function index()
        {
            $user = Auth::user();

            return Sales_Upload::where('registration_id', $user->registration?->id)
            ->latest()
            ->get();
        }

    public function uploadPromo(Request $request)
    {
        $request->validate([
            'promo_attachment' => 'required|file',
            'sales_id' => 'required|exists:sales_uploads,id'
        ]);

        $promoPath = $request->file('promo_attachment')->store('promo_upload', 'public');

        $sales = Sales_Upload::find($request->sales_id);

        if (!$sales->pr_number) {
            $sales->pr_number = $this->generatePRNumberValue();
        }

        $sales->promo_attachment = $promoPath;
        $sales->save();

        return response()->json([
            'message' => 'Promo uploaded successfully',
            'data' => $sales
        ]);
    }

        private function generatePRNumberValue()
    {
        $now = Carbon::now();

        $year = $now->format('Y');
        $monthDay = $now->format('md');
        $dateKey = $now->format('Y-m-d');

        $countToday = Sales_Upload::whereDate('created_at', $dateKey)
            ->whereNotNull('pr_number')
            ->count();

        $sequence = str_pad($countToday + 1, 3, '0', STR_PAD_LEFT);

        return 'PR-' . $year . '-' . $monthDay . '-' . $sequence;
    }

        public function store(Request $request)
        {
            try {

                $user = Auth::user();

                if (!$user) {
                    return response()->json([
                        'message' => 'Unauthenticated'
                    ], 401);
                }

                $request->validate([
                    'sales_date' => 'required|date',
                    'sales_amount' => 'required|numeric',
                    'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:3000',
                    'reference_number' => 'nullable|string',
                ]);

                $status = $request->submission_status ?? 'submitted';

                $now = Carbon::now();

                $year = $now->format('Y');
                $monthDay = $now->format('md');
                $dateKey = $now->toDateString();

                $countToday = Sales_Upload::whereDate('created_at', $dateKey)
                    ->whereNotNull('or_number')
                    ->count();

                $sequence = str_pad($countToday + 1, 3, '0', STR_PAD_LEFT);

                $orNumber = 'OR-' . $year . '-' . $monthDay . '-' . $sequence;

                $filePath = null;

                if ($request->hasFile('attachment') && $request->file('attachment')->isValid()) {
                    $filePath = $request->file('attachment')->store('sales_upload', 'public');
                }

                $sales = Sales_Upload::create([
                    'registration_id' => $user->registration_id,
                    'sales_date' => $request->sales_date,
                    'or_number' => $orNumber,
                    'reference_no' => $request->reference_number,
                    'sales_amount' => $request->sales_amount,
                    'attachment' => $filePath,
                    'submission_status' => $status,
                ]);

                return response()->json([
                    'message' => 'Sales created successfully',
                    'data' => $sales,
                    'or_number' => $orNumber,
                ]);

            } catch (\Throwable $e) {

                Log::error('Sales store failed', [
                    'message' => $e->getMessage(),
                    'line' => $e->getLine(),
                    'file' => $e->getFile(),
                ]);

                return response()->json([
                    'message' => 'Server error',
                    'error' => $e->getMessage(),
                ], 500);
            }
        }

        public function update(Request $request, $id)
    {
        $sale = Sales_Upload::findOrFail($id);

        $sale->update([
            'sales_date' => $request->sales_date,
            'sales_amount' => $request->sales_amount,
            'reference_no' => $request->reference_number,
            'submission_status' => $request->submission_status,
        ]);

        Log::info('UPDATE REQUEST', $request->all());


            return response()->json([
            'message' => 'Updated successfully',
        ]);
    }


       public function getSalesSummary()
    {
        $user = Auth::user();

        $submitted = Sales_Upload::where('registration_id', $user->registration_id)
            ->where('submission_status', 'submitted')
            ->sum('sales_amount');

        $approved = Sales_Upload::where('registration_id', $user->registration_id)
            ->where('approval_status', 'approved')   
            ->sum('sales_amount');

        return response()->json([
            'submitted_sales' => $submitted,
            'approved_sales' => $approved
        ]);
    }

        public function getMyStoreRank()
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        
        $all = Sales_Upload::where('approval_status', 'approved') 
            ->selectRaw('registration_id, SUM(sales_amount) as total_sales')
            ->groupBy('registration_id')
            ->orderByDesc('total_sales')
            ->get();

        $rank = null;

        foreach ($all as $index => $row) {
            if ($row->registration_id == $user->registration_id) {
                $rank = $index + 1;
                break;
            }
        }

        return response()->json([
            'rank' => $rank
        ]);
    }
    
    public function scanReceipt(Request $request)
{
    $path = null;

    if ($request->hasFile('file')) {
        $file = $request->file('file');
        $path = $file->store('sales_upload', 'public');
    } else {
        $path = $request->input('path');
    }

    if (!$path) {
        return response()->json([
            'error' => 'No file provided'
        ], 422);
    }

    $fullPath = storage_path('app/public/' . $path);

    if (!file_exists($fullPath)) {
    return response()->json([
        'error' => 'File not found',
        'path' => $fullPath
    ], 404);
}

    try {
        $text = (new TesseractOCR($fullPath))->run();
    } catch (\Exception $e) {
        return response()->json([
            'error' => 'OCR failed',
            'message' => $e->getMessage()
        ], 500);
    }

    preg_match('/OR\s*[:#]?\s*(\d+)/i', $text, $orMatch);
    preg_match('/Amount\s*[:#]?\s*([\d,\.]+)/i', $text, $amountMatch);
    preg_match('/Date\s*[:#]?\s*(.*)/i', $text, $dateMatch);
    preg_match('/Store\s*[:#]?\s*(.*)/i', $text, $storeMatch);

    $orNumber = $orMatch[1] ?? null;
    $amount = $amountMatch[1] ?? null;
    $date = $dateMatch[1] ?? null;
    $store = trim($storeMatch[1] ?? '');

    $existingOR = Sales_Upload::where('or_number', $orNumber)->first();
    $storeExists = Sales_Upload::where('store_name', 'LIKE', "%$store%")->exists();

    $storeStatus = $storeExists ? 'Match' : 'Mismatch';
    $orStatus = $existingOR ? 'Duplicate' : 'Unique';

    $dateStatus = 'Invalid';
    if ($date) {
        try {
            $parsedDate = \Carbon\Carbon::parse($date);
            $dateStatus = $parsedDate->lte(now()) ? 'Valid' : 'Invalid';
        } catch (\Exception $e) {
            $dateStatus = 'Invalid';
        }
    }

    $amountStatus = ($amount && is_numeric(str_replace(',', '', $amount)))
        ? 'Review'
        : 'Invalid';

    return response()->json([
        'raw_text' => $text,

        'extracted' => [
            'store' => $store,
            'or_number' => $orNumber,
            'sales_date' => $date,
            'amount' => $amount,
        ],

        'scan' => [
            'store_status' => $storeStatus,
            'or_status' => $orStatus,
            'date_status' => $dateStatus,
            'amount_status' => $amountStatus,
        ]
    ]);
}


}
