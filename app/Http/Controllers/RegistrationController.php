<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RegistrationController extends Controller
{
        public function store(Request $request)
        {
            $request->validate([
                'mall' => 'required|string',
                'store_name' => 'required|string',
                'contact_name' => 'required|string',
                'email' => 'required|email|unique:registrations,email',
            ]);

            $storeKey = strtolower(trim($request->mall . '_' . $request->store_name));

            $exists = Registration::where('store_key', $storeKey)->first();

            if ($exists) {
                return response()->json([
                    'message' => 'This store is already registered.'
                ], 409);
            }

            $latest = Registration::latest()->first();
            $nextNumber = $latest ? $latest->id + 1 : 1;

            $storeCode = 'STR-' . date('Y') . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

            $registration = Registration::create([
                'store_code' => $storeCode,
                'store_key' => $storeKey,
                'mall' => $request->mall,
                'store_name' => $request->store_name,
                'contact_name' => $request->contact_name,
                'email' => $request->email,
                'approval_status' => 'pending',
            ]);

            return response()->json([
                'message' => 'Registration successful',
                'data' => $registration
            ]);
        }

        public function checkStore(Request $request)
        {
            $request->validate([
                'email' => 'required|email'
            ]);

            $email = trim(strtolower($request->email));

            $registration = Registration::whereRaw('LOWER(email) = ?', [$email])->first();

            if (!$registration) {
                return response()->json([
                    'status' => null,
                    'message' => 'No registration found'
                ], 404);
            }

            return response()->json([
                'status' => $registration->approval_status,
                'account_status' => $registration->account_status, 
                'id' => $registration->id,                      
                'store_code' => $registration->store_code,
                'store_name' => $registration->store_name,
                'mall' => $registration->mall,
                'contact_name' => $registration->contact_name,
                'email' => $registration->email,
                'data' => $registration
            ]);
        }

        
        public function setPassword(Request $request)
        {
            Log::info('SET PASSWORD REQUEST', [
                'request' => $request->all(),
                'has_id' => $request->has('id'),
                'has_password' => $request->has('password'),
            ]);

            try {
                $request->validate([
                    'id' => 'required|exists:registrations,id',
                    'password' => 'required|min:6'
                ]);

                $registration = Registration::find($request->id);

                Log::info('REGISTRATION FOUND', [
                    'registration' => $registration,
                ]);

                if (!$registration) {
                    return response()->json([
                        'message' => 'Registration not found'
                    ], 404);
                }

                Log::info('APPROVAL CHECK', [
                    'approval_status' => $registration->approval_status,
                ]);

                if ($registration->approval_status !== 'approved') {
                    return response()->json([
                        'message' => 'Store is not approved',
                        'debug_status' => $registration->approval_status,
                    ], 403);
                }

                DB::beginTransaction();

                $hashedPassword = Hash::make($request->password);

                Log::info('PASSWORD HASHED');

                $registration->update([
                    'password' => $hashedPassword,
                    'account_status' => 'active'
                ]);

                Log::info('REGISTRATION UPDATED');

                $user = User::updateOrCreate(
                    ['email' => $registration->email],
                    [
                        'registration_id' => $registration->id,
                        'name' => $registration->contact_name,
                        'password' => $hashedPassword,
                        'role' => $registration->role ?? 'reseller',
                        'position' => $registration->position ?? null,
                        'is_active' => 1,
                    ]
                );

                Log::info('USER CREATED/UPDATED', [
                    'user' => $user,
                ]);

                DB::commit();

                return response()->json([
                    'message' => 'Password set successfully'
                ]);

            } catch (\Illuminate\Validation\ValidationException $e) {

                Log::error('VALIDATION ERROR', [
                    'errors' => $e->errors()
                ]);

                return response()->json([
                    'message' => 'Validation failed',
                    'errors' => $e->errors()
                ], 422);

            } catch (\Throwable $e) {

                DB::rollBack();

                Log::error('SET PASSWORD FAILED', [
                    'message' => $e->getMessage(),
                    'line' => $e->getLine(),
                    'file' => $e->getFile(),
                    'trace' => $e->getTraceAsString(),
                ]);

                return response()->json([
                    'message' => 'Failed to set password',
                    'error' => $e->getMessage(),
                    'line' => $e->getLine(),
                    'file' => $e->getFile(),
                ], 500);
            }
        }

        public function getPendingRegistrationCount()
        {
            $count = Registration::where('approval_status', 'pending')->count();

            return response()->json([
                'count' => $count
            ]);
        }

        public function getApprovedRegistrations()
        {
            return response()->json([
                'data' => Registration::where('approval_status', 'approved')->orderBy('created_at', 'desc')->get()
            ]);
        }

        public function getRejectedRegistrations()
        {
            return response()->json([
                'data' => Registration::where('approval_status', 'rejected')->orderBy('created_at', 'desc')->get()
            ]);
        }

         public function getPendingRegistrations()
        {
            return response()->json([
                'data' => Registration::where('approval_status', 'pending')
                ->orderBy('created_at', 'desc')->get()
            ]);
        }

        public function approve($id)
        {
            $registration = Registration::findOrFail($id);

            if ($registration->approval_status === 'approved') {
                return response()->json([
                    'message' => 'Already approved'
                ], 400);
            }

            $registration->update([
                'approval_status' => 'approved',
                'approved_at' => now(),
                'approved_by' => Auth::user()->name,
            ]);

            return response()->json([
                'message' => 'Registration approved successfully'
            ]);
        }
        public function reject($id)
        {
            $store = Registration::findOrFail($id);

            $store->update([
                'approval_status' => 'rejected',
                'approved_at' => now(),
                'approved_by' => Auth::user()->name,
                'account_status' => 'inactive',
            ]);

            return response()->json([
                'message' => 'Store rejected successfully'
            ]);
        }
}
