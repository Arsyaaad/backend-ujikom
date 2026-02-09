<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade as PDF;
use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class RekapController extends Controller
{
    // Rekap Data Barang dengan Filter Tanggal
    public function cetakRekapBarang(Request $request)
    {
        // Ambil parameter tanggal mulai dan tanggal selesai dari request
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        // Filter barang berdasarkan tanggal jika parameter diberikan
        $barang = Barang::when($startDate, function ($query) use ($startDate) {
            return $query->where('dapat_pada_tanggal', '>=', $startDate);
        })->when($endDate, function ($query) use ($endDate) {
            return $query->where('dapat_pada_tanggal', '<=', $endDate);
        })->get();

        $data = [
            'barang' => $barang,
            'startDate' => $startDate,
            'endDate' => $endDate
        ];

        // Generate PDF untuk Barang
        $pdf = PDF::loadView('rekap.barang', $data);

        return response()->streamDownload(
            fn () => print($pdf->output()),
            'rekap_barang.pdf',
            ['Content-Type' => 'application/pdf']
        );
    }

    // Rekap Data Peminjaman dengan Filter Tanggal
    public function cetakRekapPeminjaman(Request $request)
    {
        // Ambil parameter tanggal mulai dan tanggal selesai dari request
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        // Filter peminjaman berdasarkan tanggal jika parameter diberikan
        $peminjaman = Peminjaman::with('barang')
            ->when($startDate, function ($query) use ($startDate) {
                return $query->where('tanggal_pinjam', '>=', $startDate);
            })
            ->when($endDate, function ($query) use ($endDate) {
                return $query->where('tanggal_pinjam', '<=', $endDate);
            })
            ->get();

        $data = [
            'peminjaman' => $peminjaman,
            'startDate' => $startDate,
            'endDate' => $endDate
        ];

        // Generate PDF untuk Peminjaman
        $pdf = PDF::loadView('rekap.peminjaman', $data);

        return response()->streamDownload(
            fn () => print($pdf->output()),
            'rekap_peminjaman.pdf',
            ['Content-Type' => 'application/pdf']
        );
    }
}
