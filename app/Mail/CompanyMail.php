<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CompanyMail extends Mailable
{
    use Queueable, SerializesModels;

    public $detail;
    public function __construct($detail)
    {
        $this->detail = $detail;
    }

    public function build(){
        return $this->subject('Verifikasi Akun')->view('mail/verify-company');
    }

    public function attachments(): array
    {
        return [];
    }
}
