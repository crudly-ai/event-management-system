<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Registration;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Yajra\DataTables\Facades\DataTables;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        if (!auth()->user()->can('view_payment')) {
            abort(403, 'You do not have permission to view payments.');
        }
        
        if (($request->wantsJson() || $request->ajax()) && !$request->header('X-Inertia')) {
            $payments = Payment::select('payments.*')->with(['registration']);
            
            // Apply ownership filter
            if (auth()->user()->can('manage_all_payment')) {
                // User can see all payments
            } elseif (auth()->user()->can('manage_own_payment')) {
                $payments->where('created_by', auth()->id());
            }
            
            // Apply registration_id filter
            if ($request->filled('registration_id_filter')) {
                $payments->where('registration_id', $request->registration_id_filter);
            }
            
            // Apply amount currency range filter
            if ($request->filled('amount_min')) {
                $payments->where('amount', '>=', $request->amount_min);
            }
            if ($request->filled('amount_max')) {
                $payments->where('amount', '<=', $request->amount_max);
            }
            
            // Apply status filter
            if ($request->filled('status_filter')) {
                $payments->where('status', $request->status_filter);
            }
            
            // Apply date range filter
            if ($request->filled('date_from')) {
                $payments->whereDate('created_at', '>=', $request->date_from);
            }
            if ($request->filled('date_to')) {
                $payments->whereDate('created_at', '<=', $request->date_to);
            }

            
            return DataTables::of($payments)
                ->addColumn('created_at_formatted', function ($payment) {
                    return $payment->created_at->format('Y-m-d H:i:s');
                })
                ->addColumn('registration_name', function ($payment) {
                    return $payment->registration ? $payment->registration->name : null;
                })

                ->filterColumn('status', function($query, $keyword) {
                    $query->where('status', 'like', "%{$keyword}%");
                })

                ->escapeColumns([])
                ->make(true);
        }

        $statusOptions = [
            ['value' => 'active', 'label' => 'Active'],
            ['value' => 'inactive', 'label' => 'Inactive'],
        ];



        return Inertia::render('payments/index', [
            'statusOptions' => $statusOptions,

            'registrations' => Registration::all(),

            'currencySettings' => [
                'currency_symbol' => \App\Models\SystemSetting::get('currency_symbol', '$'),
                'currency_position' => \App\Models\SystemSetting::get('currency_position', 'before'),
                'decimal_separator' => \App\Models\SystemSetting::get('decimal_separator', '.'),
                'thousand_separator' => \App\Models\SystemSetting::get('thousand_separator', ','),
            ],
        ]);
    }

    public function show(Payment $payment)
    {
        if (!auth()->user()->can('view_payment')) {
            abort(403, 'You do not have permission to view this payment.');
        }

        $payment->load(['registration']);
        return response()->json($payment);
    }

    public function store(Request $request)
    {
        if (!auth()->user()->can('create_payment')) {
            abort(403, 'You do not have permission to create payments.');
        }
        
        $request->validate([
            'registration_id' => 'nullable|integer',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|string',
            'status' => 'required',

        ]);

        Payment::create(array_merge($request->all(), ['created_by' => auth()->id()]));

        return redirect()->back()->with('success', 'Payment created successfully.');
    }

    public function update(Request $request, Payment $payment)
    {
        if (!auth()->user()->can('edit_payment')) {
            abort(403, 'You do not have permission to edit payments.');
        }
        
        // Check ownership for manage_own permission
        if (!auth()->user()->can('manage_all_payment') && 
            auth()->user()->can('manage_own_payment') && 
            $payment->created_by !== auth()->id()) {
            abort(403, 'You can only edit payments you created.');
        }
        
        $request->validate([
            'registration_id' => 'nullable|integer',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|string',
            'status' => 'required',

        ]);

        $payment->update($request->all());

        return redirect()->back()->with('success', 'Payment updated successfully.');
    }

    public function destroy(Payment $payment)
    {
        if (!auth()->user()->can('delete_payment')) {
            abort(403, 'You do not have permission to delete payments.');
        }
        
        // Check ownership for manage_own permission
        if (!auth()->user()->can('manage_all_payment') && 
            auth()->user()->can('manage_own_payment') && 
            $payment->created_by !== auth()->id()) {
            abort(403, 'You can only delete payments you created.');
        }
        
        $payment->delete();

        return redirect()->back()->with('success', 'Payment deleted successfully.');
    }

}