<?php

namespace App\Mail;

use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class DailySalesReport extends Mailable
{
    use Queueable, SerializesModels;

    public Carbon $date;
    public float $totalSales;
    public int $totalOrders;
    public Collection $productsSold;

    public function __construct(
        Carbon $date,
        float $totalSales,
        int $totalOrders,
        Collection $productsSold
    ) {
        $this->date = $date;
        $this->totalSales = $totalSales;
        $this->totalOrders = $totalOrders;
        $this->productsSold = $productsSold;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Daily Sales Report - ' . $this->date->format('M d, Y'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.daily-sales-report',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
