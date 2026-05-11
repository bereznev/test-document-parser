<?php

namespace App\Service\Parser;

use App\DTOs\ParseResultDTO;
use App\helpers\ReplaceHelper;
use App\Service\ParserServiceInterface;
use Smalot\PdfParser\Parser as PdfParser;

class FakeParserService implements ParserServiceInterface
{
    public function parseText(string $filePath): string
    {
        return 'random string ...';
    }

    public function saveDocument(\App\DTO\ParseResultDTO $parseResultDTO, string $fullFakeFileName, string $originalFileName): void
    {
        // ok
    }
}
