<?php

namespace App\Exports;

use App\Models\Reservation;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ReservationsExport implements FromCollection, WithHeadings
{
    protected $reservations;

    public function __construct($reservations)
    {
        $this->reservations = $reservations;
    }

    public function collection()
    {
        return $this->reservations->map(function ($reservation) {
            return [
                'Reservation ID' => $reservation->id,
                'Transaction ID' => $reservation->transaction_id,
                'User Name' => $reservation->user->full_name ?? 'N/A',
                'Location' => $reservation->location->name ?? 'N/A',
                'Check-in Date' => $reservation->check_in,
                'Check-out Date' => $reservation->check_out,
                'Cancelled At' => $reservation->canceled_at ?? 'N/A',
                'Status' => $reservation->status,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Reservation ID',
            'Transaction ID',
            'User Name', // Updated heading
            'Location',
            'Check-in Date',
            'Check-out Date',
            'Cancelled At',
            'Status',
        ];
    }
}

