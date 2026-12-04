<?php

namespace Tests\Feature;

use App\Exports\TransaksiExport;
use Maatwebsite\Excel\Excel as ExcelWriter;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class TransaksiExportTest extends TestCase
{
    public function test_export_contains_summary_transactions_and_product_details(): void
    {
        $export = new TransaksiExport(
            '2026-12-01',
            '2026-12-04',
            1,
            1500,
            [[1, 'TRX1', '2026-12-04 10:00:00', 'Kasir', 1500]],
            [[1, 'Produk', 2, 1500]]
        );
        $path = tempnam(sys_get_temp_dir(), 'laporan-transaksi-');

        try {
            file_put_contents($path, Excel::raw($export, ExcelWriter::XLSX));
            $workbook = IOFactory::load($path);

            $this->assertSame(['Ringkasan', 'Transaksi', 'Produk Terjual'], $workbook->getSheetNames());
            $this->assertSame('2026-12-01 s/d 2026-12-04', $workbook->getSheet(0)->getCell('B2')->getValue());
            $this->assertEquals(1500, $workbook->getSheet(0)->getCell('B4')->getValue());
            $this->assertSame('TRX1', $workbook->getSheet(1)->getCell('B2')->getValue());
            $this->assertSame('Produk', $workbook->getSheet(2)->getCell('B2')->getValue());
            $this->assertEquals(2, $workbook->getSheet(2)->getCell('C2')->getValue());
        } finally {
            if (is_file($path)) {
                unlink($path);
            }
        }
    }
}
