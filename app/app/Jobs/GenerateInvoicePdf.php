<?php

namespace App\Jobs;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class GenerateInvoicePdf implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public array $order;
    public string $filename;

    public function __construct(array $order, string $filename)
    {
        $this->order = $order;
        $this->filename = $filename;
        $this->onQueue('invoices');
    }

    public function handle(): void
    {
        $pdf = Pdf::loadView('invoices.order-invoice', [
            'order' => $this->order,
            'issuedAt' => now(),
        ]);

        $content = $pdf->output();

        Storage::disk('public')->put('invoices/' . $this->filename, $content);
        // record generated file as a simple DB notification
        DB::table('generated_files')->insert([
            'id' => (string) Str::uuid(),
            'filename' => $this->filename,
            'path' => 'invoices/' . $this->filename,
            'order_id' => $this->order['id'] ?? null,
            'notified' => false,
            'created_at' => now(),
        ]);
    }
}
