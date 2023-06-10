<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CancelParking extends Mailable
{
    use Queueable, SerializesModels;
    public $data;
    public $location;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($data, $location)
    {
        $this->data=$data;
        $this->location=$location;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject("Reservation Cancelled Successfully")->markdown('emails.reservation.parking.cancel');
    }
}
