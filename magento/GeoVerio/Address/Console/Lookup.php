<?php
declare(strict_types=1);
namespace GeoVerio\Address\Console;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class Lookup extends Command
{
    protected function configure(): void
    {
        $this->setName('geoverio:address')
            ->setDescription('Preview US address matches from GeoVerio')
            ->addArgument('query', InputArgument::REQUIRED, 'Sample street or ZIP');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $query = trim((string) $input->getArgument('query'));
        $key = trim((string) getenv('GEOVERIO_API_KEY'));
        if (!$key || strlen($query) < 3 || strlen($query) > 200) {
            $output->writeln('Set GEOVERIO_API_KEY and supply 3 to 200 characters.');
            return 1;
        }
        $curl = curl_init('https://autocomplete.geoverio.com/v1/autocomplete?' .
            http_build_query(['q' => $query, 'limit' => 5]));
        curl_setopt_array($curl, [
            CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $key],
            CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 8, CURLOPT_FOLLOWLOCATION => false,
        ]);
        $body = curl_exec($curl);
        $status = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
        $rows = json_decode((string) $body, true)['suggestions'] ?? null;
        if ($status !== 200 || !is_array($rows)) {
            $output->writeln('Address service unavailable.');
            return 1;
        }
        if (!$rows) $output->writeln('No matches found.');
        foreach (array_column($rows, 'label') as $label) {
            $output->writeln((string) $label, OutputInterface::OUTPUT_RAW);
        }
        return 0;
    }
}
