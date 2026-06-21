<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BuktiSewaMail extends Mailable
{
    use Queueable, SerializesModels;

    public $details; // Variabel penampung data

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($details)
    {
        $this->details = $details; // Masukkan data dari controller ke sini
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Bukti Transaksi Sewa Mobil - CarShare') // Judul Email
                    ->view('emails.bukti_sewa'); // Nama file tampilan email (kita buat di langkah 2)
    }
}