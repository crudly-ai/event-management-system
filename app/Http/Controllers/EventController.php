<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventCategory;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Yajra\DataTables\Facades\DataTables;

class EventController extends Controller
{
    public function index(Request $request)
    {
        if (!auth()->user()->can('view_event')) {
            abort(403, 'You do not have permission to view events.');
        }
        
        if (($request->wantsJson() || $request->ajax()) && !$request->header('X-Inertia')) {
            $events = Event::select('events.*')->with(['category']);
            
            // Apply ownership filter
            if (auth()->user()->can('manage_all_event')) {
                // User can see all events
            } elseif (auth()->user()->can('manage_own_event')) {
                $events->where('created_by', auth()->id());
            }
            
            // Apply category_id filter
            if ($request->filled('category_id_filter')) {
                $events->where('category_id', $request->category_id_filter);
            }
            
            // Apply date date range filter
            if ($request->filled('date_from')) {
                $events->whereDate('date', '>=', $request->date_from);
            }
            if ($request->filled('date_to')) {
                $events->whereDate('date', '<=', $request->date_to);
            }
            
            // Apply time time range filter
            if ($request->filled('time_from')) {
                $events->whereTime('time', '>=', $request->time_from);
            }
            if ($request->filled('time_to')) {
                $events->whereTime('time', '<=', $request->time_to);
            }
            
            // Apply status filter
            if ($request->filled('status_filter')) {
                $events->where('status', $request->status_filter);
            }
            
            // Apply date range filter
            if ($request->filled('date_from')) {
                $events->whereDate('created_at', '>=', $request->date_from);
            }
            if ($request->filled('date_to')) {
                $events->whereDate('created_at', '<=', $request->date_to);
            }

            
            return DataTables::of($events)
                ->addColumn('created_at_formatted', function ($event) {
                    return $event->created_at->format('Y-m-d H:i:s');
                })
                ->addColumn('category_name', function ($event) {
                    return $event->category ? $event->category->name : null;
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



        return Inertia::render('events/index', [
            'statusOptions' => $statusOptions,

            'eventCategories' => EventCategory::all(),

            'currencySettings' => [
                'currency_symbol' => \App\Models\SystemSetting::get('currency_symbol', '$'),
                'currency_position' => \App\Models\SystemSetting::get('currency_position', 'before'),
                'decimal_separator' => \App\Models\SystemSetting::get('decimal_separator', '.'),
                'thousand_separator' => \App\Models\SystemSetting::get('thousand_separator', ','),
            ],
        ]);
    }

    public function show(Event $event)
    {
        if (!auth()->user()->can('view_event')) {
            abort(403, 'You do not have permission to view this event.');
        }

        $event->load(['category']);
        return response()->json($event);
    }

    public function store(Request $request)
    {
        if (!auth()->user()->can('create_event')) {
            abort(403, 'You do not have permission to create events.');
        }
        
        $request->validate([
            'category_id' => 'nullable|integer',
            'title' => 'required|string|max:255',
            'date' => 'nullable|date',
            'time' => 'nullable|string',
            'location' => 'required|string',
            'capacity' => 'required|string|max:255',
            'status' => 'required|in|in:Active,Inactive',
            'description' => 'nullable|string',

        ]);

        Event::create(array_merge($request->all(), ['created_by' => auth()->id()]));

        return redirect()->back()->with('success', 'Event created successfully.');
    }

    public function update(Request $request, Event $event)
    {
        if (!auth()->user()->can('edit_event')) {
            abort(403, 'You do not have permission to edit events.');
        }
        
        // Check ownership for manage_own permission
        if (!auth()->user()->can('manage_all_event') && 
            auth()->user()->can('manage_own_event') && 
            $event->created_by !== auth()->id()) {
            abort(403, 'You can only edit events you created.');
        }
        
        $request->validate([
            'category_id' => 'nullable|integer',
            'title' => 'required|string|max:255',
            'date' => 'nullable|date',
            'time' => 'nullable|string',
            'location' => 'required|string',
            'capacity' => 'required|string|max:255',
            'status' => 'required|in|in:Active,Inactive',
            'description' => 'nullable|string',

        ]);

        $event->update($request->all());

        return redirect()->back()->with('success', 'Event updated successfully.');
    }

    public function destroy(Event $event)
    {
        if (!auth()->user()->can('delete_event')) {
            abort(403, 'You do not have permission to delete events.');
        }
        
        // Check ownership for manage_own permission
        if (!auth()->user()->can('manage_all_event') && 
            auth()->user()->can('manage_own_event') && 
            $event->created_by !== auth()->id()) {
            abort(403, 'You can only delete events you created.');
        }
        
        $event->delete();

        return redirect()->back()->with('success', 'Event deleted successfully.');
    }

}