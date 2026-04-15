<?php

namespace App\Http\Controllers;

use App\Models\EventCategory;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Yajra\DataTables\Facades\DataTables;

class EventCategoryController extends Controller
{
    public function index(Request $request)
    {
        if (!auth()->user()->can('view_eventcategory')) {
            abort(403, 'You do not have permission to view eventcategories.');
        }
        
        if (($request->wantsJson() || $request->ajax()) && !$request->header('X-Inertia')) {
            $eventCategories = EventCategory::select('event_categories.*');
            
            // Apply ownership filter
            if (auth()->user()->can('manage_all_eventcategory')) {
                // User can see all eventcategories
            } elseif (auth()->user()->can('manage_own_eventcategory')) {
                $eventCategories->where('created_by', auth()->id());
            }
            
            // Apply status filter
            if ($request->filled('status_filter')) {
                $eventCategories->where('status', $request->status_filter);
            }
            
            // Apply date range filter
            if ($request->filled('date_from')) {
                $eventCategories->whereDate('created_at', '>=', $request->date_from);
            }
            if ($request->filled('date_to')) {
                $eventCategories->whereDate('created_at', '<=', $request->date_to);
            }

            
            return DataTables::of($eventCategories)
                ->addColumn('created_at_formatted', function ($eventCategory) {
                    return $eventCategory->created_at->format('Y-m-d H:i:s');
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



        return Inertia::render('event-categories/index', [
            'statusOptions' => $statusOptions,


            'currencySettings' => [
                'currency_symbol' => \App\Models\SystemSetting::get('currency_symbol', '$'),
                'currency_position' => \App\Models\SystemSetting::get('currency_position', 'before'),
                'decimal_separator' => \App\Models\SystemSetting::get('decimal_separator', '.'),
                'thousand_separator' => \App\Models\SystemSetting::get('thousand_separator', ','),
            ],
        ]);
    }

    public function show(EventCategory $eventCategory)
    {
        if (!auth()->user()->can('view_eventcategory')) {
            abort(403, 'You do not have permission to view this eventCategory.');
        }

        $eventCategory->load([]);
        return response()->json($eventCategory);
    }

    public function store(Request $request)
    {
        if (!auth()->user()->can('create_eventcategory')) {
            abort(403, 'You do not have permission to create eventcategories.');
        }
        
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required',

        ]);

        EventCategory::create(array_merge($request->all(), ['created_by' => auth()->id()]));

        return redirect()->back()->with('success', 'EventCategory created successfully.');
    }

    public function update(Request $request, EventCategory $eventCategory)
    {
        if (!auth()->user()->can('edit_eventcategory')) {
            abort(403, 'You do not have permission to edit eventcategories.');
        }
        
        // Check ownership for manage_own permission
        if (!auth()->user()->can('manage_all_eventcategory') && 
            auth()->user()->can('manage_own_eventcategory') && 
            $eventCategory->created_by !== auth()->id()) {
            abort(403, 'You can only edit eventcategories you created.');
        }
        
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required',

        ]);

        $eventCategory->update($request->all());

        return redirect()->back()->with('success', 'EventCategory updated successfully.');
    }

    public function destroy(EventCategory $eventCategory)
    {
        if (!auth()->user()->can('delete_eventcategory')) {
            abort(403, 'You do not have permission to delete eventcategories.');
        }
        
        // Check ownership for manage_own permission
        if (!auth()->user()->can('manage_all_eventcategory') && 
            auth()->user()->can('manage_own_eventcategory') && 
            $eventCategory->created_by !== auth()->id()) {
            abort(403, 'You can only delete eventcategories you created.');
        }
        
        $eventCategory->delete();

        return redirect()->back()->with('success', 'EventCategory deleted successfully.');
    }

}