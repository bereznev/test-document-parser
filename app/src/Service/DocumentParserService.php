<?php

namespace App\Service;

use Symfony\Component\Yaml\Exception\ParseException;

class DocumentParserService
{
    public function __construct(private readonly ParserServiceInterface $parserService)
    {
    }

    public function parseDocument(string $fileName): string
    {
        if (!file_exists($fileName)) {
            throw new ParseException('File not found');
        }

        return $this->parserService->parseText($fileName);
    }
}
