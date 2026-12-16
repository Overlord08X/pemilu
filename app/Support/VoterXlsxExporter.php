<?php

namespace App\Support;

use RuntimeException;
use ZipArchive;

/**
 * Generator berkas Excel (.xlsx) ringan tanpa dependensi eksternal.
 * Mewarnai baris pemilih: hijau untuk sudah memilih, merah untuk belum memilih.
 */
class VoterXlsxExporter
{
    private const STYLE_HEADER = 1;

    private const STYLE_VOTED = 2;

    private const STYLE_VOTED_STATUS = 3;

    private const STYLE_UNVOTED = 4;

    private const STYLE_UNVOTED_STATUS = 5;

    /**
     * @param  iterable<int, array{name: string, email: string, token: string, has_voted: bool, status: string, voted_at: string}>  $rows
     */
    public function createFile(iterable $rows): string
    {
        $path = sys_get_temp_dir().'/voters-'.bin2hex(random_bytes(8)).'.xlsx';

        $zip = new ZipArchive();
        if ($zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            @unlink($path);
            throw new RuntimeException('Gagal membuka arsip Excel (.xlsx).');
        }

        [$sheetXml, $lastRow] = $this->buildSheetXml($rows);

        $zip->addFromString('[Content_Types].xml', $this->contentTypesXml());
        $zip->addFromString('_rels/.rels', $this->rootRelsXml());
        $zip->addFromString('xl/_rels/workbook.xml.rels', $this->workbookRelsXml());
        $zip->addFromString('xl/workbook.xml', $this->workbookXml());
        $zip->addFromString('xl/styles.xml', $this->stylesXml());
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);
        $zip->close();

        return $path;
    }

    /**
     * @param  iterable<int, array{name: string, email: string, token: string, has_voted: bool, status: string, voted_at: string}>  $rows
     * @return array{0: string, 1: int}
     */
    private function buildSheetXml(iterable $rows): array
    {
        $xmlRows = [];
        $xmlRows[] = $this->rowXml(1, [
            ['No', self::STYLE_HEADER, false],
            ['Nama', self::STYLE_HEADER, false],
            ['Email', self::STYLE_HEADER, false],
            ['Token', self::STYLE_HEADER, false],
            ['Status', self::STYLE_HEADER, false],
            ['Waktu Memilih', self::STYLE_HEADER, false],
        ]);

        $rowIndex = 1;
        $seq = 0;

        foreach ($rows as $row) {
            $rowIndex++;
            $seq++;

            $baseStyle = $row['has_voted'] ? self::STYLE_VOTED : self::STYLE_UNVOTED;
            $statusStyle = $row['has_voted'] ? self::STYLE_VOTED_STATUS : self::STYLE_UNVOTED_STATUS;

            $xmlRows[] = $this->rowXml($rowIndex, [
                [(string) $seq, $baseStyle, true],
                [$row['name'], $baseStyle, false],
                [$row['email'] !== '' ? $row['email'] : '-', $baseStyle, false],
                [$row['token'], $statusStyle, false],
                [$row['status'], $statusStyle, false],
                [$row['voted_at'] !== '' ? $row['voted_at'] : '-', $baseStyle, false],
            ]);
        }

        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<sheetViews><sheetView workbookViewId="0"><pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>'
            .'<sheetFormatPr defaultRowHeight="22"/>'
            .'<cols>'
            .'<col min="1" max="1" width="7" customWidth="1"/>'
            .'<col min="2" max="2" width="32" customWidth="1"/>'
            .'<col min="3" max="3" width="34" customWidth="1"/>'
            .'<col min="4" max="4" width="14" customWidth="1"/>'
            .'<col min="5" max="5" width="18" customWidth="1"/>'
            .'<col min="6" max="6" width="38" customWidth="1"/>'
            .'</cols>'
            .'<sheetData>'.implode('', $xmlRows).'</sheetData>'
            .'<autoFilter ref="A1:F'.$rowIndex.'"/>'
            .'</worksheet>';

        return [$xml, $rowIndex];
    }

    /**
     * @param  array<int, array{0: string, 1: int, 2: bool}>  $cells
     */
    private function rowXml(int $rowNumber, array $cells): string
    {
        $cols = ['A', 'B', 'C', 'D', 'E', 'F'];
        $out = '<row r="'.$rowNumber.'" ht="22" customHeight="1">';

        foreach ($cells as $idx => [$value, $style, $isNumber]) {
            $ref = $cols[$idx].$rowNumber;
            if ($isNumber) {
                $out .= '<c r="'.$ref.'" s="'.$style.'"><v>'.((int) $value).'</v></c>';
            } else {
                $safe = $this->escapeXml($value);
                $out .= '<c r="'.$ref.'" t="inlineStr" s="'.$style.'"><is><t xml:space="preserve">'.$safe.'</t></is></c>';
            }
        }

        return $out.'</row>';
    }

    private function escapeXml(string $value): string
    {
        $cleaned = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', $value) ?? $value;

        return htmlspecialchars($cleaned, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    private function contentTypesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            .'<Default Extension="xml" ContentType="application/xml"/>'
            .'<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            .'<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            .'<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            .'</Types>';
    }

    private function rootRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            .'</Relationships>';
    }

    private function workbookRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            .'<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            .'</Relationships>';
    }

    private function workbookXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            .'<sheets><sheet name="Daftar Pemilih" sheetId="1" r:id="rId1"/></sheets>'
            .'</workbook>';
    }

    private function stylesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<fonts count="6">'
            .'<font><sz val="11"/><color rgb="FF0F172A"/><name val="Calibri"/></font>'
            .'<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            .'<font><sz val="11"/><color rgb="FF166534"/><name val="Calibri"/></font>'
            .'<font><b/><sz val="11"/><color rgb="FF166534"/><name val="Calibri"/></font>'
            .'<font><sz val="11"/><color rgb="FF991B1B"/><name val="Calibri"/></font>'
            .'<font><b/><sz val="11"/><color rgb="FF991B1B"/><name val="Calibri"/></font>'
            .'</fonts>'
            .'<fills count="5">'
            .'<fill><patternFill patternType="none"/></fill>'
            .'<fill><patternFill patternType="gray125"/></fill>'
            .'<fill><patternFill patternType="solid"><fgColor rgb="FF4338CA"/></patternFill></fill>'
            .'<fill><patternFill patternType="solid"><fgColor rgb="FFDCFCE7"/></patternFill></fill>'
            .'<fill><patternFill patternType="solid"><fgColor rgb="FFFEE2E2"/></patternFill></fill>'
            .'</fills>'
            .'<borders count="2">'
            .'<border><left/><right/><top/><bottom/><diagonal/></border>'
            .'<border><left style="thin"><color rgb="FFCBD5E1"/></left><right style="thin"><color rgb="FFCBD5E1"/></right><top style="thin"><color rgb="FFCBD5E1"/></top><bottom style="thin"><color rgb="FFCBD5E1"/></bottom><diagonal/></border>'
            .'</borders>'
            .'<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            .'<cellXfs count="6">'
            .'<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            .'<xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="center"/></xf>'
            .'<xf numFmtId="0" fontId="2" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="center"/></xf>'
            .'<xf numFmtId="0" fontId="3" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="center"/></xf>'
            .'<xf numFmtId="0" fontId="4" fillId="4" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="center"/></xf>'
            .'<xf numFmtId="0" fontId="5" fillId="4" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="center"/></xf>'
            .'</cellXfs>'
            .'</styleSheet>';
    }
}
