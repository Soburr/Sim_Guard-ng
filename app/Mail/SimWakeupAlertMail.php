<?php

namespace App\Mail;

use App\Models\MonitoredSim;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SimWakeupAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly MonitoredSim $sim,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "URGENT: Your Dormant SIM ({$this->sim->local_number}) Just Reconnected!",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.sim-wakeup-alert',
        );
    }
}