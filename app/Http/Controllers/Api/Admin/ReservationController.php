<?php

namespace App\Http\Controllers\Api\Admin;

use App\Helper\ApiHelper;
use App\Helper\Helpers;
use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Traits\ApiResponse;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ReservationController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        try {
            $search = $request->get('search');
            $filterBy = $request->filled('filter_by') ? $request->get('filter_by') : null;

            $query = Reservation::with('user', 'coupon')->filterByUserLocation(auth()->user(), 'location_id');

            $query->when($request->filled('airport_id'), function ($query) use ($request) {
                return $query->whereHas('location', function ($q) use ($request) {
                    $q->where('airport_id', $request->airport_id);
                });
            })
            ->when($request->filled('location_id'), function ($query) use ($request) {
                return $query->where('location_id', $request->location_id);
            })

            //filter by month and check_in & check_out
            ->when($request->filled('month') && !$filterBy, function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where(function ($q) use ($request) {
                        $q->whereMonth('check_out', $request->month)
                            ->whereYear('check_out', Carbon::now()->year);
                    })
                        ->where(function ($q) use ($request) {
                            $q->whereMonth('check_in', $request->month)
                                ->whereYear('check_in', Carbon::now()->year);
                        });
                })
                    ->orderBy('check_out');
            })
            ->when($request->filled('month') && $filterBy == 'check_out', function ($query) use ($request) {
                $query->whereMonth('check_out', $request->month)
                    ->whereYear('check_out', Carbon::now()->year)
                    ->orderBy('check_out');
            })
            ->when($request->filled('month') && $filterBy == 'check_in', function ($query) use ($request) {
                $query->whereMonth('check_in', $request->month)
                    ->whereYear('check_in', Carbon::now()->year)
                    ->orderBy('check_in');
            })

            //filter by date and check_in & check_out
            ->when($request->filled('date') && !$filterBy, function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $date = date("Y-m-d", strtotime($request->date));
                    $q->where(function ($q) use ($request, $date) {
                        $q->whereDate('check_out', $date);
                    })
                        ->where(function ($q) use ($request, $date) {
                            $q->whereDate('check_in', $date);
                        });
                })
                ->orderBy('check_out');
            })
            ->when($request->filled('date') && $filterBy == 'check_out', function ($query) use ($request) {
                $date = date("Y-m-d", strtotime($request->date));
                $query->whereDate('check_out', $date)
                    ->orderBy('check_out');
            })
            ->when($request->filled('date') && $filterBy == 'check_in', function ($query) use ($request) {
                $date = date("Y-m-d", strtotime($request->date));
                $query->whereDate('check_in', $date)
                    ->orderBy('check_in');
            })

            //filter by status
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->currentStatus($request->status);
            })
            ->where('transaction_id', '!=', '');

            if (!empty($search) && $search != 'null') {
                $query->where(function ($q) use ($search) {
                    $q->where('id', 'like', '%' . $search . '%')
                        ->orWhere('reservation_number', 'like', '%' . $search . '%')
                        ->orWhere('transaction_id', 'like', '%' . $search . '%')
                        ->orWhereHas('user', function ($q) use ($search) {
                            $q->where('first_name', 'like', '%' . $search . '%')
                                ->orWhere('last_name', 'like', '%' . $search . '%');
//                                ->orWhere('email', 'like', '%' . $search . '%')
//                                ->orWhere('phone', 'like', '%' . $search . '%');
                        });
                });
            }

            //$reservations = $query->latest()->paginate(200);

        // Retrieve reservations with latest sorting and apply pagination
        $reservations = $query->latest()->get();

        // Apply api_location filter on the collection
        if ($request->filled('api_location') && $request->get('api_location') != 'all') {
            $apiLocation = $request->get('api_location');
            $filteredReservations = $reservations->filter(function($reservation) use ($apiLocation) {
                $location = $reservation->location;
                return $location && $location->api_location == $apiLocation;
            });
        } else {
            $filteredReservations = $reservations;
        }

        // Paginate the filtered results
        $perPage = 200;
        $page = $request->input('page', 1);
        $paginatedResults = $filteredReservations->slice(($page - 1) * $perPage, $perPage)->values();

        // Create a LengthAwarePaginator instance to return pagination metadata
        $reservations = new \Illuminate\Pagination\LengthAwarePaginator(
            $paginatedResults,
            $filteredReservations->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

            // Calculate total_amount from the current page items
            $totalAmount = round($reservations->sum('total_price'), 2);

            // Prepare the response data
            $data = [
                'total_amount' => $totalAmount,
                'items' => $reservations,
            ];

            return $this->successResponse($data);
        } catch (\Exception $e) {
            Log::error('Error in fetching reservation listing. Exception: ' . $e->getMessage());

            return $this->badRequest(trans('views.generic.server_error'));
        }
    }

    public function show($id)
    {
        try {
            $reservation = Reservation::with('user', 'coupon')->find($id);

            if (!$reservation) {
                return $this->badRequest(trans('views.generic.not_found'));
            }

            $data = $reservation;

            if ($reservation->location && $reservation->location->api_location == '1') {
                $apiReservationData = json_decode(ApiHelper::getReservationByID($reservation->reservation_number), true);
                $data['api'] = $apiReservationData;
            }

            $data->setAttribute('currency', Helpers::getCurrency($reservation->location?->currency_code));

            return $this->successResponse($data);
        } catch (\Exception $e) {
            Log::error('Error fetching reservation. Exception: ' . $e->getMessage());

            report($e);

            return $this->badRequest(trans('views.generic.server_error'));
        }
    }
}
