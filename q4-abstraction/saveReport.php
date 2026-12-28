<?php

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $folder = 'output';

    if (!file_exists($folder)) {
        mkdir($folder, 0755, true);
    }

    $path = sprintf('%s/%s.%s', $folder, $basename, $e->getFileExtension());
    $content = $e->export($rows);

    $file = fopen($path, 'w');
    fwrite($file, $content);
    fclose($file);

    return $path;

}