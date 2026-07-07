<?php
class FPDF {
    private $pages = [];
    private $currentPage = 0;
    private $fontFamily = 'Helvetica';
    private $fontStyle = '';
    private $fontSize = 12;
    private $lineHeight = 14;
    private $pageHeight = 792;
    private $pageWidth = 612;
    private $y = 760;

    public function __construct() {
        $this->AddPage();
    }

    public function AddPage() {
        $this->pages[] = [];
        $this->currentPage = count($this->pages) - 1;
        $this->y = 760;
    }

    public function SetFont($family, $style = '', $size = 12) {
        $this->fontFamily = $family;
        $this->fontStyle = $style;
        $this->fontSize = $size;
    }

    public function Cell($w, $h, $txt = '', $border = 0, $ln = 0, $align = '', $fill = false, $link = '') {
        $text = (string) $txt;
        if ($ln == 1) {
            $this->pages[$this->currentPage][] = $text;
            $this->y -= $this->lineHeight;
            return;
        }

        $this->pages[$this->currentPage][] = $text;
    }

    public function Ln($h = null) {
        $this->y -= $this->lineHeight;
    }

    public function Output($name = '', $dest = '') {
        $lines = [];
        foreach ($this->pages as $pageLines) {
            foreach ($pageLines as $line) {
                $lines[] = $line;
            }
        }

        $content = '';
        foreach ($lines as $index => $line) {
            $escaped = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $line);
            $y = 760 - ($index * 14);
            $content .= "BT\n/F1 {$this->fontSize} Tf\n50 {$y} Td\n({$escaped}) Tj\nET\n";
        }

        $stream = "stream\n{$content}\nendstream";
        $objects = [];
        $objects[] = "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj";
        $objects[] = "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj";
        $objects[] = "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>\nendobj";
        $objects[] = "4 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj";
        $objects[] = "5 0 obj\n<< /Length " . strlen($content) . " >>\n{$stream}\nendobj";

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $object) {
            $offsets[] = strlen($pdf);
            $pdf .= $object . "\n";
        }

        $xrefPosition = strlen($pdf);
        $pdf .= "xref\n0 " . (count($objects) + 1) . "\n";
        $pdf .= "0000000000 65535 f \n";
        foreach (array_slice($offsets, 1) as $offset) {
            $pdf .= str_pad($offset, 10, '0', STR_PAD_LEFT) . " 00000 n \n";
        }

        $pdf .= "trailer\n<< /Size " . (count($objects) + 1) . " /Root 1 0 R >>\n";
        $pdf .= "startxref\n{$xrefPosition}\n%%EOF";

        if ($dest === 'F') {
            file_put_contents($name, $pdf);
            return $name;
        }

        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="relatorio.pdf"');
        echo $pdf;
        exit;
    }
}
?>