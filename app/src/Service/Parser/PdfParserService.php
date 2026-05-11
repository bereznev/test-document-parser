<?php

namespace App\Service\Parsers;

use App\DTO\ParseResultDTO;
use App\helpers\ReplaceHelper;
use App\Service\ParserServiceInterface;
use Smalot\PdfParser\Parser as PdfParser;

class PdfParserService implements ParserServiceInterface
{
    public function parseText(string $filePath): string
    {
        $parser = new PdfParser();
        $pdf = $parser->parseFile($filePath);
        $text = $pdf->getText();
        return $this->pdfSafeText($text, true);
    }

    public function saveDocument(ParseResultDTO $parseResultDTO, string $fullFakeFileName, string $originalFileName): void
    {
        $pdf = new \FPDF();
        $pdf->AddPage();
        $pdf->SetFont('Arial', '', 12);
        $pdf->SetAutoPageBreak(true, 15);

        $replaceWords = [];
        foreach ($parseResultDTO->replaceWords as $dto) {
            $replaceWords[$dto->fakeValue] = $dto->isForceReplaced ? 'yellow' : 'blue';
        }

        foreach ($parseResultDTO->ignoreList as $ignoreWord) {
            $replaceWords[$ignoreWord] = 'green';
        }

        $segments = $this->buildSegments($parseResultDTO->message, $replaceWords);
        $this->renderSegments($pdf, $segments);

        $pdf->Output('F', $fullFakeFileName);
    }
}
