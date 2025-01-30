<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Location;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ReservationsExport;
use Illuminate\Http\Request;

class ReportsController extends Controller
{
     /**
     * Display the reservations report.
     */
    public function reservations()
    {
        $locations = Location::all();
        return view('admin.reports.reservations', compact('locations'));
    }

    public function generateReport(Request $request)
    {
        $validated = $request->validate([
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date',
            'status' => 'required|in:completed,cancelled',
            'location' => 'nullable|exists:locations,location_id',
        ]);
        $fromDate = $validated['from_date'];
        $toDate = $validated['to_date'];
        $status = $validated['status'];
        $location = $validated['location'];

        if ($status === 'completed') 
        {
            $query = Reservation::whereNull('canceled_at')
            ->where('status', true) 
            ->whereBetween('check_in', [$fromDate, $toDate])
            ->whereBetween('check_out', [$fromDate, $toDate]);

            if ($location) {
                $query->where('location_id', $location);
            }

            $reservations = $query->get();

            return Excel::download(new ReservationsExport($reservations), 'completed_reservations.csv');

            $message = "Generating report for completed reservations from $fromDate to $toDate";

        } else {
            $query = Reservation::whereNotNull('canceled_at')
            ->where('status', 'cancelled')
            ->whereBetween('canceled_at', [$fromDate, $toDate])
            ->whereBetween('check_in', [$fromDate, $toDate])
            ->whereBetween('check_out', [$fromDate, $toDate]);

            if ($location) {
                $query->where('location_id', $location);
            }

            $reservations = $query->get();
            
            return Excel::download(new ReservationsExport($reservations), 'cancelled_reservations.csv');

            $message = "Generating report for cancelled reservations from $fromDate to $toDate";
        }

        return back()->with('msg', $message);
    }

    public function revenue()
    {
        return view('admin.reports.revenue');
    }
}
