<?php

namespace App\Http\Controllers;

use App\Models\Attendee;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Yajra\DataTables\Facades\DataTables;

class AttendeeController extends Controller
{
    public function index(Request $request)
    {
        if (!auth()->user()->can('view_attendee')) {
            abort(403, 'You do not have permission to view attendees.');
        }
        
        if (($request->wantsJson() || $request->ajax()) && !$request->header('X-Inertia')) {
            $attendees = Attendee::select('attendees.*');
            
            // Apply ownership filter
            if (auth()->user()->can('manage_all_attendee')) {
                // User can see all attendees
            } elseif (auth()->user()->can('manage_own_attendee')) {
                $attendees->where('created_by', auth()->id());
            }
            
            // Apply date range filter
            if ($request->filled('date_from')) {
                $attendees->whereDate('created_at', '>=', $request->date_from);
            }
            if ($request->filled('date_to')) {
                $attendees->whereDate('created_at', '<=', $request->date_to);
            }

            
            return DataTables::of($attendees)
                ->addColumn('created_at_formatted', function ($attendee) {
                    return $attendee->created_at->format('Y-m-d H:i:s');
                })


                ->escapeColumns([])
                ->make(true);
        }



        return Inertia::render('attendees/index', [


            'currencySettings' => [
                'currency_symbol' => \App\Models\SystemSetting::get('currency_symbol', '$'),
                'currency_position' => \App\Models\SystemSetting::get('currency_position', 'before'),
                'decimal_separator' => \App\Models\SystemSetting::get('decimal_separator', '.'),
                'thousand_separator' => \App\Models\SystemSetting::get('thousand_separator', ','),
            ],
        ]);
    }

    public function show(Attendee $attendee)
    {
        if (!auth()->user()->can('view_attendee')) {
            abort(403, 'You do not have permission to view this attendee.');
        }

        $attendee->load([]);
        return response()->json($attendee);
    }

    public function store(Request $request)
    {
        if (!auth()->user()->can('create_attendee')) {
            abort(403, 'You do not have permission to create attendees.');
        }
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string',

        ]);

        Attendee::create(array_merge($request->all(), ['created_by' => auth()->id()]));

        return redirect()->back()->with('success', 'Attendee created successfully.');
    }

    public function update(Request $request, Attendee $attendee)
    {
        if (!auth()->user()->can('edit_attendee')) {
            abort(403, 'You do not have permission to edit attendees.');
        }
        
        // Check ownership for manage_own permission
        if (!auth()->user()->can('manage_all_attendee') && 
            auth()->user()->can('manage_own_attendee') && 
            $attendee->created_by !== auth()->id()) {
            abort(403, 'You can only edit attendees you created.');
        }
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string',

        ]);

        $attendee->update($request->all());

        return redirect()->back()->with('success', 'Attendee updated successfully.');
    }

    public function destroy(Attendee $attendee)
    {
        if (!auth()->user()->can('delete_attendee')) {
            abort(403, 'You do not have permission to delete attendees.');
        }
        
        // Check ownership for manage_own permission
        if (!auth()->user()->can('manage_all_attendee') && 
            auth()->user()->can('manage_own_attendee') && 
            $attendee->created_by !== auth()->id()) {
            abort(403, 'You can only delete attendees you created.');
        }
        
        $attendee->delete();

        return redirect()->back()->with('success', 'Attendee deleted successfully.');
    }

}