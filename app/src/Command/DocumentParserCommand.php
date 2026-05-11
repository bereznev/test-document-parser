<?php

declare(strict_types=1);

namespace App\Command;

use App\Service\DocumentParserService;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Yaml\Exception\ParseException;

#[AsCommand(name: 'app:document_parser', description: 'Parse document from YAML')]
class DocumentParserCommand extends Command
{
    public function __construct(
        private readonly DocumentParserService $documentParserService
    ) {
        parent::__construct();
    }

    public function __invoke(InputInterface $input, OutputInterface $output, LoggerInterface $logger)
    {
        $fileName = $input->getArgument('filename');
        if (!file_exists($fileName)) {
            throw new \RuntimeException('File not found');
        }

        try {
            $text = $this->documentParserService->parseDocument($fileName);
        } catch (ParseException $e) {
            $logger->warning($e->getMessage());
        } catch (\Exception $e) {
            $logger->error($e->getMessage());
            throw $e;
        }

        $output->writeln($text);

        return Command::SUCCESS;
    }

    protected function configure(): void
    {
        $this->addArgument('filename', InputArgument::REQUIRED, 'Document filename');
    }
}
