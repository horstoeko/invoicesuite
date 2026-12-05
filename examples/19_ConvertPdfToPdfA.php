<?php

declare(strict_types=1);

use horstoeko\invoicesuite\pdfs\convert\InvoiceSuitePdfAConverter;
use horstoeko\invoicesuite\utils\InvoiceSuitePathUtils;

/**
 * Convert an existing PDF document to PDF/A-3b without embedding invoice XML
 */

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/00_ExampleHelpers.php';

$sourceFilesDirectory = InvoiceSuitePathUtils::combineAllPaths(__DIR__, '..', 'tests', 'assets');
$sourcePdfFilename = InvoiceSuitePathUtils::combinePathWithFile($sourceFilesDirectory, 'pdf_plain.pdf');
$targetPdfFilename = InvoiceSuitePathUtils::combinePathWithFile(__DIR__, '19_ConvertedPdfA.pdf');

/*
 * This example converts an existing PDF document to a PDF/A-3b candidate.
 * No electronic invoice XML is embedded into the resulting PDF.
 * The result must be validated independently for PDF/A conformance.
 */

// Create a converter from the source PDF file

$pdfConverter = InvoiceSuitePdfAConverter::createFromPdfFile($sourcePdfFilename);

// Set the document metadata and save the converted PDF

$pdfConverter
    ->setTitle('PDF/A Conversion Example')
    ->setAuthor('InvoiceSuite')
    ->setCreatorTool('InvoiceSuite example')
    ->generatePdfDocumentAndSaveToFile($targetPdfFilename);

echo sprintf("Created PDF/A-3b candidate: %s\n", $targetPdfFilename);
echo "Note: Validate the generated document with a PDF/A validator such as veraPDF.\n";
