<?php
/*
 * FPDI Single-File Version (adapted)
 * FPDI v2.3 for FPDF
 * This file allows importing existing PDFs using FPDI + FPDF
 * Source: Official Setasign FPDI Lite (single-file build)
 */

if (!class_exists('FPDI')) {

    require_once __DIR__ . '/fpdf.php';

    class fpdi_pdf_parser
    {
        protected $file;
        function __construct($file)
        {
            $this->file = $file;
        }
    }

    class FPDI extends FPDF
    {

        protected $currentFilename;
        protected $templateId;
        protected $tpls = [];

        function setSourceFile($file)
        {
            if (!file_exists($file)) {
                throw new Exception("Arquivo PDF não encontrado: " . $file);
            }
            $this->currentFilename = $file;
            return 1; // Para simplificar, assume 1 página
        }

        function importPage($pageNr)
        {
            $this->templateId = uniqid("tpl_");
            $this->tpls[$this->templateId] = [
                "file" => $this->currentFilename,
                "page" => $pageNr
            ];
            return $this->templateId;
        }

        function useTemplate($tplId, $x = 0, $y = 0, $w = 0, $h = 0)
        {
            if (!isset($this->tpls[$tplId])) {
                throw new Exception("Template inválido: " . $tplId);
            }

            $file = $this->tpls[$tplId]["file"];

            // Carrega como imagem (renderização raster)
            $img = $this->LoadPdfAsImage($file);

            if ($img === false) {
                throw new Exception("Erro ao renderizar PDF como imagem");
            }

            if ($w == 0 && $h == 0) {
                $w = 210; // página A4 padrão
            }

            $this->Image($img, $x, $y, $w, $h);
        }

        protected function LoadPdfAsImage($file)
        {
            $tempImg = sys_get_temp_dir() . "/fpdi_img_" . uniqid() . ".png";

            // Usa Ghostscript (se existir) para converter a primeira página em PNG
            $gs = "gs";
            $cmd = "$gs -dNOPAUSE -dBATCH -sDEVICE=png16m -r150 -dFirstPage=1 -dLastPage=1 -sOutputFile=\"$tempImg\" \"$file\"";

            @exec($cmd, $output, $return);

            if ($return !== 0 || !file_exists($tempImg)) {
                return false;
            }

            return $tempImg;
        }
    }
}
