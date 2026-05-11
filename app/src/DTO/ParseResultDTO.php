<?php

namespace App\DTO;

readonly class ParseResultDTO
{
    public function __construct(
        public string $message,
        public array $ignoreList,
        public array $replaceWords,
    ) {
    }
}
