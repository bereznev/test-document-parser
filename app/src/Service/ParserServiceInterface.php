<?php

namespace App\Service;

use App\DTO\ParseResultDTO;

interface ParserServiceInterface
{
    public function parseText(string $filePath): string;

    public function saveDocument(ParseResultDTO $parseResultDTO, string $fullFakeFileName, string $originalFileName): void;
}
