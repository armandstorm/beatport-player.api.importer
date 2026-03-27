<?php

namespace App\Command;

use Service\TracksImporter;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'tracks:import',
    description: 'Import tracks from Beatport',
)]
class TracksImportCommand extends Command
{

    public function __construct(
        private readonly TracksImporter $importer,
    )
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('categoryId', InputArgument::REQUIRED, 'Beatport category ID')
            ->addArgument('releaseDateFrom', InputArgument::OPTIONAL, 'Start date (YYYY-MM-DD)')
            ->addArgument('releaseDateTo', InputArgument::OPTIONAL, 'End date (YYYY-MM-DD)');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $categoryId = $input->getArgument('categoryId');
        $releaseDateFrom = $input->getArgument('releaseDateFrom');
        $releaseDateTo = $input->getArgument('releaseDateTo');

        $this->importer->import($categoryId, $releaseDateFrom, $releaseDateTo);

        return 0;
    }
}