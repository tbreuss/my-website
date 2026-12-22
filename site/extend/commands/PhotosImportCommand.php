<?php

declare(strict_types=1);

use Imagine\Gd\Imagine;
use Imagine\Image\Box;
use Imagine\Image\ImageInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * Imports photo attachments from the mailbox configured under "imap" in
 * site/config/main.php, stores original + thumbnail and updates photos.json.
 *
 * Intended to be run by a cron job:
 *   php vendor/bin/herbie photos:import
 */
#[AsCommand(name: 'photos:import', description: 'Imports photos from the configured mailbox')]
final class PhotosImportCommand extends Command
{
    private string $sitePath;
    private Imagine $imagine;

    public function __construct()
    {
        parent::__construct();
        $this->sitePath = dirname(__DIR__, 3);
        $this->imagine = new Imagine();
    }

    #[\Override]
    protected function configure(): void
    {
        $this->setHelp('Reads image attachments from the mailbox, saves original and thumbnail and updates the photo list.');
    }

    #[\Override]
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        if (!function_exists('imap_open')) {
            $output->writeln('<error>The imap extension is required (pecl install imap).</error>');
            return Command::FAILURE;
        }

        $config = require $this->sitePath . '/config/main.php';
        $imap = $config['imap'] ?? null;
        if (!is_array($imap) || empty($imap['mailbox'])) {
            $output->writeln('<error>No "imap" configuration found in site/config/main.php.</error>');
            return Command::FAILURE;
        }

        $mailbox = @imap_open($imap['mailbox'], $imap['username'] ?? '', $imap['password'] ?? '');
        if ($mailbox === false) {
            $output->writeln('<error>Mailbox: ' . imap_last_error() . '</error>');
            return Command::FAILURE;
        }

        $imported = 0;
        $numMsg = imap_num_msg($mailbox);
        for ($num = 1; $num <= $numMsg; $num++) {
            $structure = imap_fetchstructure($mailbox, $num, 0);
            $header = imap_header($mailbox, $num);
            $subject = imap_utf8($header->subject ?? '');
            [$date, $name] = $this->parseSubject($subject);

            foreach ($this->collectParts($structure) as $part) {
                $subtype = strtoupper($part['part_object']->subtype ?? '');
                if (!in_array($subtype, ['JPG', 'JPEG', 'PNG'], true)) {
                    continue;
                }
                $data = imap_fetchbody($mailbox, $num, $part['part_number']);
                $encoded = match ($part['part_object']->encoding) {
                    3 => imap_base64($data),
                    4 => quoted_printable_decode($data),
                    default => $data,
                };
                $id = $this->importPhoto($encoded, strtolower($subtype), $name, $date);
                $output->writeln(sprintf('Imported photo %d (%s).', $id, $name));
                $imported++;
            }

            imap_delete($mailbox, $num);
        }

        if ($numMsg > 0) {
            imap_expunge($mailbox);
        }
        imap_close($mailbox);

        $output->writeln(sprintf('%d photo(s) imported.', $imported));
        return Command::SUCCESS;
    }

    /**
     * Saves original and thumbnail and adds the entry to photos.json.
     */
    private function importPhoto(string $encoded, string $extension, string $name, string $date): int
    {
        $photosFile = $this->sitePath . '/data/photos.json';
        $photos = json_decode((string)file_get_contents($photosFile), true) ?: [];
        $id = $photos === [] ? 1 : max(array_column($photos, 'id')) + 1;

        $originalFile = sprintf('%s/media/originals/%d.%s', $this->sitePath, $id, $extension);
        if (file_put_contents($originalFile, $encoded) === false) {
            throw new RuntimeException(sprintf('File %s could not be written.', $originalFile));
        }

        $thumbFile = sprintf('%s/media/thumbs/%d.%s', $this->sitePath, $id, $extension);
        $this->imagine->open($originalFile)
            ->thumbnail(new Box(800, 450), ImageInterface::THUMBNAIL_OUTBOUND)
            ->save($thumbFile, ['quality' => 90]);

        $photos[] = [
            'id' => $id,
            'extension' => $extension,
            'name' => $name,
            'date' => date('d.m.Y', strtotime($date)),
        ];
        // newest first, same order as the old gallery query
        usort($photos, fn(array $a, array $b) => strtotime($b['date']) <=> strtotime($a['date']));
        file_put_contents(
            $photosFile,
            json_encode($photos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        );

        return $id;
    }

    /**
     * Subject may hold "dd.mm.yyyy|name"; returns [date (Y-m-d), name].
     *
     * @return array{0: string, 1: string}
     */
    private function parseSubject(string $subject): array
    {
        $date = date('Y-m-d');
        $name = trim($subject);
        if (strpos($name, '|') === false) {
            return [$date, $name];
        }
        [$datePart, $name] = array_map('trim', explode('|', $name, 2));
        if (strpos($datePart, '.') !== false) {
            [$day, $month, $year] = array_map('intval', explode('.', $datePart));
            if (checkdate($month, $day, $year)) {
                $date = sprintf('%04d-%02d-%02d', $year, $month, $day);
            }
        }
        return [$date, $name];
    }

    /**
     * Flattens the mime structure into a list of parts (as the old importer did).
     */
    private function collectParts(object $structure, string $prefix = ''): array
    {
        $parts = [];
        if (!empty($structure->parts)) {
            foreach ($structure->parts as $index => $part) {
                $this->addPart($part, $prefix . ($index + 1), $parts);
            }
        } else {
            $parts[] = ['part_number' => $prefix . '1', 'part_object' => $structure];
        }
        return $parts;
    }

    private function addPart(object $part, string $partNumber, array &$parts): void
    {
        $parts[] = ['part_number' => $partNumber, 'part_object' => $part];
        if (($part->type ?? 0) === 2 && !empty($part->parts)) {
            // attached email message: iterate again to compensate the way imap_fetchbody() handles attachments
            foreach ($part->parts as $index => $subPart) {
                if (!empty($subPart->parts)) {
                    foreach ($subPart->parts as $subIndex => $subSubPart) {
                        $this->addPart($subSubPart, $partNumber . '.' . ($subIndex + 1), $parts);
                    }
                } else {
                    $parts[] = ['part_number' => $partNumber . '.' . ($index + 1), 'part_object' => $part];
                }
            }
        } elseif (!empty($part->parts)) {
            foreach ($part->parts as $index => $subPart) {
                $this->addPart($subPart, $partNumber . '.' . ($index + 1), $parts);
            }
        }
    }
}

return PhotosImportCommand::class;
