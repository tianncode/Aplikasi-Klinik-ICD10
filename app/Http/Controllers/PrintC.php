<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\MedicineOrders;
use App\Models\MedicineOrderItems;
use App\Models\Payment;
use App\Models\Rujukan;

class PrintC extends Controller
{
  public function resepobat($id)
  {
    $order = MedicineOrders::with(['pasien', 'dokter'])->findOrFail($id);
    $items = MedicineOrderItems::with('medicine')
      ->where('order_id', $id)
      ->get();

    $pdf = Pdf::loadView('backend.print.resep-obat', compact('order', 'items'))
      ->setPaper('A5', 'portrait');

    // Biar tampil di tab baru, bukan auto-download
    return $pdf->stream('resep-obat-' . $order->id . '.pdf', ['Attachment' => false]);
  }

  public function printInvoice($id)
  {
    $pembayaran = Payment::with([
      'visit.pasien.person',
      'visit.dokter.person',
      'visit.charges.charge',
      'visit.medicineOrders.items.medicine'
    ])->findOrFail($id);

    // Hitung total obat secara aman
    $totalObat = 0;
    if ($pembayaran->visit && $pembayaran->visit->medicineOrders) {
      foreach ($pembayaran->visit->medicineOrders as $order) {
        foreach ($order->items as $item) {
          $totalObat += $item->subtotal ?? 0;
        }
      }
    }

    // Buat PDF dengan ukuran kertas A5 Portrait
    $pdf = Pdf::loadView('backend.print.invoice', compact('pembayaran', 'totalObat'))
      ->setPaper('A5', 'portrait');

    // Stream file agar langsung tampil di browser
    return $pdf->stream('Invoice_' . str_replace(' ', '_', $pembayaran->visit->pasien->person->name) . '.pdf');
  }

  public function rujukan($id)
  {
    $rujukan = Rujukan::with(['pasien.person', 'dokter.person', 'rumahsakit'])->findOrFail($id);

    $pdf = Pdf::loadView('backend.print.rujukan', compact('rujukan'))
      ->setPaper('A4', 'portrait');

    return $pdf->stream('Surat_Rujukan_' . $rujukan->pasien->person->name . '.pdf');
  }
}
