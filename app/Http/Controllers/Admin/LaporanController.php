<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tamu;
use Illuminate\Http\Request;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class LaporanController extends Controller
{
    // 1. Menampilkan halaman laporan Giga Jumbo & Filter
    public function index(Request $request)
    {
        $query = Tamu::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('instansi', 'like', "%{$search}%")
                  ->orWhere('keperluan', 'like', "%{$search}%");
            });
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_kunjungan', $request->tanggal);
        }

        $laporanData = $query->latest()->get();

        $laporanHariIni  = Tamu::whereDate('tanggal_kunjungan', Carbon::today())->count();
        $laporanBulanIni = Tamu::whereMonth('tanggal_kunjungan', Carbon::now()->month)
                                ->whereYear('tanggal_kunjungan', Carbon::now()->year)
                                ->count();
        $totalKeseluruhan = Tamu::count();

        return view('admin.laporan', compact(
            'laporanData',
            'laporanHariIni',
            'laporanBulanIni',
            'totalKeseluruhan'
        ));
    }

    // 2. Menampilkan halaman khusus cetak / PDF
    public function print(Request $request)
    {
        $query = Tamu::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('instansi', 'like', "%{$search}%")
                  ->orWhere('keperluan', 'like', "%{$search}%");
            });
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_kunjungan', $request->tanggal);
        }

        $tamus = $query->latest()->get();

        return view('admin.laporan-print', compact('tamus'));
    }

    // 3. Export Excel Multi-Sheet (Terpisah per Bulan dalam 1 File Arsip)
    public function exportExcel(Request $request)
    {
        $tahun = $request->input('tahun', date('Y'));

        $dataTamu = Tamu::whereYear('tanggal_kunjungan', $tahun)
                        ->orderBy('tanggal_kunjungan', 'ASC')
                        ->get();

        $spreadsheet = new Spreadsheet();
        
        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus', 
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        for ($m = 1; $m <= 12; $m++) {
            $filtered = $dataTamu->filter(function ($item) use ($m, $tahun) {
                $tgl = $item->tanggal_kunjungan ?? $item->created_at;
                return date('n', strtotime($tgl)) == $m && date('Y', strtotime($tgl)) == $tahun;
            });

            $sheetTitle = $namaBulan[$m];

            if ($m == 1) {
                $mySheet = $spreadsheet->getActiveSheet();
            } else {
                $mySheet = $spreadsheet->createSheet();
            }
            
            $mySheet->setTitle($sheetTitle);

            $mySheet->setCellValue('A1', 'LAPORAN KUNJUNGAN TAMU - BULAN ' . strtoupper($sheetTitle) . ' ' . $tahun);
            $mySheet->mergeCells('A1:I1');
            $mySheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
            $mySheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $headers = ['No', 'Tanggal', 'Nama Tamu', 'Instansi / Asal', 'Bidang Tujuan', 'Keperluan', 'Status', 'Feedback Layanan', 'Feedback Sistem'];
            $colIndex = 'A';
            $rowIndex = 3;

            foreach ($headers as $header) {
                $mySheet->setCellValue($colIndex . $rowIndex, $header);
                $colIndex++;
            }

            $mySheet->getStyle('A3:I3')->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '2563EB']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
            ]);

            $row = 4;
            $no = 1;

            if ($filtered->count() > 0) {
                foreach ($filtered as $tamu) {
                    $mySheet->setCellValue('A' . $row, $no++);
                    $mySheet->setCellValue('B' . $row, date('d-m-Y', strtotime($tamu->tanggal_kunjungan ?? $tamu->created_at)));
                    $mySheet->setCellValue('C' . $row, $tamu->nama_lengkap ?? '-');
                    $mySheet->setCellValue('D' . $row, $tamu->instansi ?? '-');
                    $mySheet->setCellValue('E' . $row, $tamu->bidang ?? '-');
                    $mySheet->setCellValue('F' . $row, $tamu->keperluan ?? '-');
                    $mySheet->setCellValue('G' . $row, ucfirst($tamu->status ?? 'Selesai'));
                    
                    // Gabungan Feedback Layanan
                    $txtLayanan = "Keramahan: {$tamu->keramahan_pegawai}, Kecepatan: {$tamu->kecepatan_pelayanan}, Info: {$tamu->kejelasan_informasi}, Puas: {$tamu->kepuasan_keseluruhan}. Saran: " . ($tamu->saran ?? '-');
                    $mySheet->setCellValue('H' . $row, $txtLayanan);

                    // Gabungan Feedback Sistem
                    $txtSistem = "Kemudahan: {$tamu->kemudahan_penggunaan}, Tampilan: {$tamu->tampilan_sistem}, Kecepatan Sys: {$tamu->kecepatan_sistem}, Stabilitas: {$tamu->stabilitas_sistem}";
                    $mySheet->setCellValue('I' . $row, $txtSistem);

                    $mySheet->getStyle("A{$row}:I{$row}")->applyFromArray([
                        'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
                    ]);
                    $row++;
                }
            } else {
                $mySheet->setCellValue('A4', 'Tidak ada data kunjungan pada bulan ini.');
                $mySheet->mergeCells('A4:I4');
                $mySheet->getStyle('A4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            }

            foreach (range('A', 'I') as $columnID) {
                $mySheet->getColumnDimension($columnID)->setAutoSize(true);
            }
        }

        $spreadsheet->setActiveSheetIndex(0);
        $filename = 'Laporan_Arsip_Tamu_' . $tahun . '.xlsx';

        if (ob_get_contents()) {
            ob_end_clean();
        }

        return response()->streamDownload(function() use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'max-age=0',
        ]);
    }
}