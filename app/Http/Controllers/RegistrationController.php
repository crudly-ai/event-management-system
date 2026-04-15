<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Event;
use App\Models\Attendee;
use App\Models\Ticket;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Yajra\DataTables\Facades\DataTables;

class RegistrationController extends Controller
{
    public function index(Request $request)
    {
        if (!auth()->user()->can('view_registration')) {
            abort(403, 'You do not have permission to view registrations.');
        }
        
        if (($request->wantsJson() || $request->ajax()) && !$request->header('X-Inertia')) {
            $registrations = Registration::select('registrations.*')->with(['event', 'attendee', 'ticket']);
            
            // Apply ownership filter
            if (auth()->user()->can('manage_all_registration')) {
                // User can see all registrations
            } elseif (auth()->user()->can('manage_own_registration')) {
                $registrations->where('created_by', auth()->id());
            }
            
            // Apply event_id filter
            if ($request->filled('event_id_filter')) {
                $registrations->where('event_id', $request->event_id_filter);
            }
            
            // Apply attendee_id filter
            if ($request->filled('attendee_id_filter')) {
                $registrations->where('attendee_id', $request->attendee_id_filter);
            }
            
            // Apply ticket_id filter
            if ($request->filled('ticket_id_filter')) {
                $registrations->where('ticket_id', $request->ticket_id_filter);
            }
            
            // Apply status filter
            if ($request->filled('status_filter')) {
                $registrations->where('status', $request->status_filter);
            }
            
            // Apply date range filter
            if ($request->filled('date_from')) {
                $registrations->whereDate('created_at', '>=', $request->date_from);
            }
            if ($request->filled('date_to')) {
                $registrations->whereDate('created_at', '<=', $request->date_to);
            }

            
            return DataTables::of($registrations)
                ->addColumn('created_at_formatted', function ($registration) {
                    return $registration->created_at->format('Y-m-d H:i:s');
                })
                ->addColumn('event_name', function ($registration) {
                    return $registration->event ? $registration->event->name : null;
                })
                ->addColumn('attendee_name', function ($registration) {
                    return $registration->attendee ? $registration->attendee->name : null;
                })
                ->addColumn('ticket_name', function ($registration) {
                    return $registration->ticket ? $registration->ticket->name : null;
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



        return Inertia::render('registrations/index', [
            'statusOptions' => $statusOptions,

            'events' => Event::all(),
            'attendees' => Attendee::all(),
            'tickets' => Ticket::all(),

            'currencySettings' => [
                'currency_symbol' => \App\Models\SystemSetting::get('currency_symbol', '$'),
                'currency_position' => \App\Models\SystemSetting::get('currency_position', 'before'),
                'decimal_separator' => \App\Models\SystemSetting::get('decimal_separator', '.'),
                'thousand_separator' => \App\Models\SystemSetting::get('thousand_separator', ','),
            ],
        ]);
    }

    public function show(Registration $registration)
    {
        if (!auth()->user()->can('view_registration')) {
            abort(403, 'You do not have permission to view this registration.');
        }

        $registration->load(['event', 'attendee', 'ticket']);
        return response()->json($registration);
    }

    public function store(Request $request)
    {
        if (!auth()->user()->can('create_registration')) {
            abort(403, 'You do not have permission to create registrations.');
        }
        
        $request->validate([
            'event_id' => 'nullable|integer',
            'attendee_id' => 'nullable|integer',
            'ticket_id' => 'nullable|integer',
            'status' => 'required',

        ]);

        Registration::create(array_merge($request->all(), ['created_by' => auth()->id()]));

        return redirect()->back()->with('success', 'Registration created successfully.');
    }

    public function update(Request $request, Registration $registration)
    {
        if (!auth()->user()->can('edit_registration')) {
            abort(403, 'You do not have permission to edit registrations.');
        }
        
        // Check ownership for manage_own permission
        if (!auth()->user()->can('manage_all_registration') && 
            auth()->user()->can('manage_own_registration') && 
            $registration->created_by !== auth()->id()) {
            abort(403, 'You can only edit registrations you created.');
        }
        
        $request->validate([
            'event_id' => 'nullable|integer',
            'attendee_id' => 'nullable|integer',
            'ticket_id' => 'nullable|integer',
            'status' => 'required',

        ]);

        $registration->update($request->all());

        return redirect()->back()->with('success', 'Registration updated successfully.');
    }

    public function destroy(Registration $registration)
    {
        if (!auth()->user()->can('delete_registration')) {
            abort(403, 'You do not have permission to delete registrations.');
        }
        
        // Check ownership for manage_own permission
        if (!auth()->user()->can('manage_all_registration') && 
            auth()->user()->can('manage_own_registration') && 
            $registration->created_by !== auth()->id()) {
            abort(403, 'You can only delete registrations you created.');
        }
        
        $registration->delete();

        return redirect()->back()->with('success', 'Registration deleted successfully.');
    }

}