<?php

namespace App\Http\Controllers;

use App\Models\Procurement;
use App\Models\Department;
use App\Models\Received;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ProcurementRequestController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $filter = $request->get('filter', 'all');

        // Get user's procurements
        $query = Procurement::where('user_id', $user->id)
            ->with(['department', 'completed', 'received'])
            ->orderBy('created_at', 'desc');

        // Apply filter
        if ($filter === 'ongoing') {
            // Show only ongoing (not completed yet)
            $query->whereDoesntHave('completed');
        } elseif ($filter === 'completed') {
            // Show completed (including received ones)
            $query->whereHas('completed');
        }

        $prs = $query->get();

        return view('user.dashboard', [
            'prs' => $prs,
            'filter' => $filter,
        ]);
    }

    public function create(): View
    {
        $user = Auth::user();
        $departments = Department::all();
        
        return view('user.create-pr', [
            'departments' => $departments,
            'userDepartment' => $user->department,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'procurement_type' => 'required|in:stationery,car_expense,driver_expense,operational_expense',
            'department_id' => 'required|exists:departments,id',
            'description' => 'required|string|min:10',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = Auth::user();

        Procurement::create([
            'type' => $request->procurement_type,
            'department_id' => $request->department_id,
            'user_id' => $user->id,
            'description' => $request->description,
        ]);

        return redirect()->route('user.dashboard')
            ->with('success', 'Procurement request created successfully!');
    }

    public function show($id): View
    {
        $user = Auth::user();
        
        $pr = Procurement::with(['department', 'completed', 'received'])
            ->where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        return view('user.pr-details', [
            'pr' => $pr,
        ]);
    }

    public function markReceived($id): RedirectResponse
    {
        $user = Auth::user();
        
        $pr = Procurement::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        // Check if already received
        if ($pr->isReceived()) {
            return redirect()->route('user.pr-details', $id)
                ->with('error', 'This procurement request has already been marked as received.');
        }

        // Check if completed
        if (!$pr->isCompleted()) {
            return redirect()->route('user.pr-details', $id)
                ->with('error', 'This procurement request has not been completed yet.');
        }

        // Create received record
        Received::create([
            'procurement_id' => $pr->id,
            'user_id' => $user->id,
            'timestamp' => now(),
        ]);

        return redirect()->route('user.pr-details', $id)
            ->with('success', 'Procurement request marked as received successfully!');
    }
}
