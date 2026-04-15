<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Event;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Yajra\DataTables\Facades\DataTables;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        if (!auth()->user()->can('view_ticket')) {
            abort(403, 'You do not have permission to view tickets.');
        }
        
        if (($request->wantsJson() || $request->ajax()) && !$request->header('X-Inertia')) {
            $tickets = Ticket::select('tickets.*')->with(['event']);
            
            // Apply ownership filter
            if (auth()->user()->can('manage_all_ticket')) {
                // User can see all tickets
            } elseif (auth()->user()->can('manage_own_ticket')) {
                $tickets->where('created_by', auth()->id());
            }
            
            // Apply event_id filter
            if ($request->filled('event_id_filter')) {
                $tickets->where('event_id', $request->event_id_filter);
            }
            
            // Apply price currency range filter
            if ($request->filled('price_min')) {
                $tickets->where('price', '>=', $request->price_min);
            }
            if ($request->filled('price_max')) {
                $tickets->where('price', '<=', $request->price_max);
            }
            
            // Apply date range filter
            if ($request->filled('date_from')) {
                $tickets->whereDate('created_at', '>=', $request->date_from);
            }
            if ($request->filled('date_to')) {
                $tickets->whereDate('created_at', '<=', $request->date_to);
            }

            
            return DataTables::of($tickets)
                ->addColumn('created_at_formatted', function ($ticket) {
                    return $ticket->created_at->format('Y-m-d H:i:s');
                })
                ->addColumn('event_name', function ($ticket) {
                    return $ticket->event ? $ticket->event->name : null;
                })


                ->escapeColumns([])
                ->make(true);
        }



        return Inertia::render('tickets/index', [

            'events' => Event::all(),

            'currencySettings' => [
                'currency_symbol' => \App\Models\SystemSetting::get('currency_symbol', '$'),
                'currency_position' => \App\Models\SystemSetting::get('currency_position', 'before'),
                'decimal_separator' => \App\Models\SystemSetting::get('decimal_separator', '.'),
                'thousand_separator' => \App\Models\SystemSetting::get('thousand_separator', ','),
            ],
        ]);
    }

    public function show(Ticket $ticket)
    {
        if (!auth()->user()->can('view_ticket')) {
            abort(403, 'You do not have permission to view this ticket.');
        }

        $ticket->load(['event']);
        return response()->json($ticket);
    }

    public function store(Request $request)
    {
        if (!auth()->user()->can('create_ticket')) {
            abort(403, 'You do not have permission to create tickets.');
        }
        
        $request->validate([
            'event_id' => 'nullable|integer',
            'type' => 'required|string',
            'price' => 'required|numeric|min:0',

        ]);

        Ticket::create(array_merge($request->all(), ['created_by' => auth()->id()]));

        return redirect()->back()->with('success', 'Ticket created successfully.');
    }

    public function update(Request $request, Ticket $ticket)
    {
        if (!auth()->user()->can('edit_ticket')) {
            abort(403, 'You do not have permission to edit tickets.');
        }
        
        // Check ownership for manage_own permission
        if (!auth()->user()->can('manage_all_ticket') && 
            auth()->user()->can('manage_own_ticket') && 
            $ticket->created_by !== auth()->id()) {
            abort(403, 'You can only edit tickets you created.');
        }
        
        $request->validate([
            'event_id' => 'nullable|integer',
            'type' => 'required|string',
            'price' => 'required|numeric|min:0',

        ]);

        $ticket->update($request->all());

        return redirect()->back()->with('success', 'Ticket updated successfully.');
    }

    public function destroy(Ticket $ticket)
    {
        if (!auth()->user()->can('delete_ticket')) {
            abort(403, 'You do not have permission to delete tickets.');
        }
        
        // Check ownership for manage_own permission
        if (!auth()->user()->can('manage_all_ticket') && 
            auth()->user()->can('manage_own_ticket') && 
            $ticket->created_by !== auth()->id()) {
            abort(403, 'You can only delete tickets you created.');
        }
        
        $ticket->delete();

        return redirect()->back()->with('success', 'Ticket deleted successfully.');
    }

}