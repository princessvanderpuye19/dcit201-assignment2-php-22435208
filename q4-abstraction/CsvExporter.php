<?php

require_once 'ReportExporter.php';

class CsvExporter extends ReportExporter
{
	protected function formatHeader(array $columns): string
	{
		return $this->formatCsvRow($columns);
	}

	public function formatRow(array $row): string
	{
		return $this->formatCsvRow($row);
	}

	public function getFileExtension(): string
	{
		return 'csv';
	}

	private function formatCsvRow(array $fields): string
	{
		return implode(',', array_map(function ($field) {
			return '"' . str_replace('"', '""', (string) $field) . '"';
		}, $fields));
	}
    
}