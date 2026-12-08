<?php
namespace App\Libraries;

use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ExcelGenerator
{
    protected Spreadsheet $spreadsheet;

    public function __construct(string $title = 'Laporan')
    {
        $this->spreadsheet = new Spreadsheet();
        $this->spreadsheet->getProperties()->setTitle($title)->setCreator('KomuniKas');
        $this->spreadsheet->getActiveSheet()->setTitle(mb_substr($title, 0, 30));
    }

    public function sheet()
    {
        return $this->spreadsheet->getActiveSheet();
    }

    /**
     * Format judul di baris $row, merge dari kolom A s/d $lastCol.
     */
    public function title(int $row, int $lastCol): void
    {
        $last = Coordinate::stringFromColumnIndex($lastCol);
        $sheet = $this->spreadsheet->getActiveSheet();
        $sheet->mergeCells("A{$row}:{$last}{$row}");
        $sheet->getStyle("A{$row}")->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    }

    /**
     * Format baris header tabel.
     */
    public function header(int $row, int $lastCol): void
    {
        $last = Coordinate::stringFromColumnIndex($lastCol);
        $range = "A{$row}:{$last}{$row}";
        $sheet = $this->spreadsheet->getActiveSheet();
        $style = $sheet->getStyle($range);
        $style->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
        $style->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('7FB77E');
        $style->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    }

    /**
     * Format baris total (bold + background hijau muda).
     */
    public function total(int $row, int $lastCol): void
    {
        $last = Coordinate::stringFromColumnIndex($lastCol);
        $range = "A{$row}:{$last}{$row}";
        $style = $this->spreadsheet->getActiveSheet()->getStyle($range);
        $style->getFont()->setBold(true);
        $style->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('E1EEE8');
    }

    /**
     * Format kolom sebagai angka ribuan.
     */
    public function currency(array $cols, int $startRow, int $endRow): void
    {
        $sheet = $this->spreadsheet->getActiveSheet();
        foreach ($cols as $col) {
            $sheet->getStyle("{$col}{$startRow}:{$col}{$endRow}")
                  ->getNumberFormat()->setFormatCode('#,##0');
        }
    }

    public function autoSize(): void
    {
        $sheet = $this->spreadsheet->getActiveSheet();
        foreach (range('A', 'K') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
    }

    public function download(string $filename): void
    {
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        (new Xlsx($this->spreadsheet))->save('php://output');
        exit;
    }
}