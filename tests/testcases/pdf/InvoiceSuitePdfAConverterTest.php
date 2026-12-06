<?php

declare(strict_types=1);

namespace horstoeko\invoicesuite\tests\testcases\pdf;

use horstoeko\invoicesuite\pdfs\convert\InvoiceSuitePdfAConverter;
use horstoeko\invoicesuite\pdfs\enum\InvoiceSuitePdfAConformanceLevel;
use horstoeko\invoicesuite\tests\TestCase;
use horstoeko\invoicesuite\utils\InvoiceSuitePackageVersion;
use Smalot\PdfParser\Parser as PdfParser;

/**
 * Test PDF/A conversion through the InvoiceSuitePdfAConverter API
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
final class InvoiceSuitePdfAConverterTest extends TestCase
{
    /**
     * Test fluent setters, getters and PDF content conversion
     *
     * @return void
     */
    public function testFluentConfigurationAndPdfContent(): void
    {
        $sourcePdfFilename = __DIR__ . '/../../assets/pdf_plain.pdf';
        $sourcePdfContent = file_get_contents($sourcePdfFilename);

        $this->assertIsString($sourcePdfContent);

        $converter = InvoiceSuitePdfAConverter::createFromPdfContent($sourcePdfContent);

        $this->assertInstanceOf(InvoiceSuitePdfAConverter::class, $converter);
        $this->assertSame('', $converter->getTitle());
        $this->assertSame('', $converter->getAuthor());
        $this->assertSame('', $converter->getCreatorTool());
        $this->assertSame(InvoiceSuitePdfAConformanceLevel::BASIC, $converter->getPdfAConformanceLevel());

        $this->assertSame($converter, $converter->setTitle('Fluent Test'));
        $this->assertSame('Fluent Test', $converter->getTitle());
        $this->assertSame($converter, $converter->setAuthor('InvoiceSuite'));
        $this->assertSame('InvoiceSuite', $converter->getAuthor());
        $this->assertSame($converter, $converter->setCreatorTool('InvoiceSuite PHPUnit'));
        $this->assertSame('InvoiceSuite PHPUnit', $converter->getCreatorTool());

        $pdfContent = $converter->generatePdfDocumentAndGetContent();

        $this->assertIsString($pdfContent);
        $this->assertNotSame('', $pdfContent);
        $this->assertStringStartsWith('%PDF-1.7', $pdfContent);
        $this->assertStringContainsString('<pdfaid:part>3</pdfaid:part>', $pdfContent);
        $this->assertStringContainsString('<pdfaid:conformance>B</pdfaid:conformance>', $pdfContent);
        $this->assertStringContainsString('/OutputIntents', $pdfContent);
        $this->assertStringNotContainsString('urn:factur-x:pdfa:', $pdfContent);
        $this->assertStringNotContainsString('/Type /EmbeddedFile', $pdfContent);

        $pdfParser = new PdfParser();
        $sourcePdf = $pdfParser->parseContent($sourcePdfContent);
        $convertedPdf = $pdfParser->parseContent($pdfContent);

        $this->assertCount(count($sourcePdf->getPages()), $convertedPdf->getPages());

        $pdfDetails = $convertedPdf->getDetails();

        $this->assertSame('Fluent Test', $pdfDetails['Title'] ?? null);
        $this->assertSame('InvoiceSuite', $pdfDetails['Author'] ?? null);
        $this->assertSame('InvoiceSuite PHPUnit / InvoiceSuite PHP library v' . InvoiceSuitePackageVersion::getInstalledVersion() . ' by HorstOeko', $pdfDetails['Creator'] ?? null);
        $this->assertSame('InvoiceSuite PHPUnit / InvoiceSuite PHP library v' . InvoiceSuitePackageVersion::getInstalledVersion() . ' by HorstOeko', $pdfDetails['xmp:creatortool'] ?? null);

        foreach (InvoiceSuitePdfAConformanceLevel::cases() as $pdfAConformanceLevel) {
            $this->assertSame($converter, $converter->setPdfAConformanceLevel($pdfAConformanceLevel));
            $this->assertSame($pdfAConformanceLevel, $converter->getPdfAConformanceLevel());

            $convertedPdf = $pdfParser->parseContent($converter->generatePdfDocumentAndGetContent());
            $pdfDetails = $convertedPdf->getDetails();

            $this->assertSame('3', $pdfDetails['pdfaid:part'] ?? null);
            $this->assertSame($pdfAConformanceLevel->value, $pdfDetails['pdfaid:conformance'] ?? null);
        }
    }

    /**
     * Test the file entry point, the fluent setters and file output
     *
     * @return void
     */
    public function testFluentFileOutput(): void
    {
        $sourcePdfFilename = __DIR__ . '/../../assets/pdf_plain.pdf';
        $destinationPdfFilename = tempnam(sys_get_temp_dir(), 'invoicesuite-pdfa-');

        $this->registerFileForTestMethodTeardown($destinationPdfFilename);

        $this->assertIsString($destinationPdfFilename);

        $converter = InvoiceSuitePdfAConverter::createFromPdfFile($sourcePdfFilename);

        $this->assertInstanceOf(InvoiceSuitePdfAConverter::class, $converter);
        $this->assertSame('', $converter->getTitle());
        $this->assertSame('', $converter->getAuthor());
        $this->assertSame('', $converter->getCreatorTool());

        $this->assertSame($converter, $converter->setTitle('File Test'));
        $this->assertSame('File Test', $converter->getTitle());
        $this->assertSame($converter, $converter->setAuthor('InvoiceSuite'));
        $this->assertSame('InvoiceSuite', $converter->getAuthor());
        $this->assertSame($converter, $converter->setCreatorTool('InvoiceSuite PHPUnit'));
        $this->assertSame('InvoiceSuite PHPUnit', $converter->getCreatorTool());

        $this->assertSame($converter, $converter->setPdfAConformanceLevel(InvoiceSuitePdfAConformanceLevel::UNICODE));
        $this->assertSame(InvoiceSuitePdfAConformanceLevel::UNICODE, $converter->getPdfAConformanceLevel());

        $this->assertSame(
            $converter,
            $converter->generatePdfDocumentAndSaveToFile($destinationPdfFilename)
        );

        $this->assertFileExists($destinationPdfFilename);

        $pdfContent = file_get_contents($destinationPdfFilename);

        $this->assertIsString($pdfContent);
        $this->assertNotSame('', $pdfContent);
        $this->assertStringStartsWith('%PDF-1.7', $pdfContent);
        $this->assertStringContainsString('<pdfaid:part>3</pdfaid:part>', $pdfContent);
        $this->assertStringContainsString('<pdfaid:conformance>U</pdfaid:conformance>', $pdfContent);
        $this->assertStringContainsString('/OutputIntents', $pdfContent);
        $this->assertStringNotContainsString('urn:factur-x:pdfa:', $pdfContent);
        $this->assertStringNotContainsString('/Type /EmbeddedFile', $pdfContent);

        $pdfParser = new PdfParser();
        $sourcePdf = $pdfParser->parseFile($sourcePdfFilename);
        $convertedPdf = $pdfParser->parseContent($pdfContent);

        $this->assertCount(count($sourcePdf->getPages()), $convertedPdf->getPages());

        $pdfDetails = $convertedPdf->getDetails();

        $this->assertSame('File Test', $pdfDetails['Title'] ?? null);
        $this->assertSame('InvoiceSuite', $pdfDetails['Author'] ?? null);
        $this->assertSame('InvoiceSuite PHPUnit / InvoiceSuite PHP library v' . InvoiceSuitePackageVersion::getInstalledVersion() . ' by HorstOeko', $pdfDetails['Creator'] ?? null);
        $this->assertSame('InvoiceSuite PHPUnit / InvoiceSuite PHP library v' . InvoiceSuitePackageVersion::getInstalledVersion() . ' by HorstOeko', $pdfDetails['xmp:creatortool'] ?? null);
    }

    /**
     * Test the static file conversion wrapper
     *
     * @return void
     */
    public function testConvertPdfFile(): void
    {
        $sourcePdfFilename = __DIR__ . '/../../assets/pdf_plain.pdf';
        $destinationPdfFilename = tempnam(sys_get_temp_dir(), 'invoicesuite-pdfa-wrapper-');

        $this->registerFileForTestMethodTeardown($destinationPdfFilename);

        $this->assertIsString($destinationPdfFilename);

        InvoiceSuitePdfAConverter::convertPdfFile(
            $sourcePdfFilename,
            $destinationPdfFilename,
            'Wrapper Test',
            'InvoiceSuite',
            'InvoiceSuite PHPUnit'
        );

        $this->assertFileExists($destinationPdfFilename);

        $pdfContent = file_get_contents($destinationPdfFilename);

        $this->assertIsString($pdfContent);
        $this->assertNotSame('', $pdfContent);
        $this->assertStringStartsWith('%PDF-1.7', $pdfContent);
        $this->assertStringContainsString('<pdfaid:part>3</pdfaid:part>', $pdfContent);
        $this->assertStringContainsString('<pdfaid:conformance>B</pdfaid:conformance>', $pdfContent);
        $this->assertStringContainsString('/OutputIntents', $pdfContent);
        $this->assertStringNotContainsString('urn:factur-x:pdfa:', $pdfContent);
        $this->assertStringNotContainsString('/Type /EmbeddedFile', $pdfContent);

        $pdfParser = new PdfParser();
        $sourcePdf = $pdfParser->parseFile($sourcePdfFilename);
        $convertedPdf = $pdfParser->parseContent($pdfContent);

        $this->assertCount(count($sourcePdf->getPages()), $convertedPdf->getPages());

        $pdfDetails = $convertedPdf->getDetails();

        $this->assertSame('Wrapper Test', $pdfDetails['Title'] ?? null);
        $this->assertSame('InvoiceSuite', $pdfDetails['Author'] ?? null);
        $this->assertSame('InvoiceSuite PHPUnit / InvoiceSuite PHP library v' . InvoiceSuitePackageVersion::getInstalledVersion() . ' by HorstOeko', $pdfDetails['Creator'] ?? null);
        $this->assertSame('InvoiceSuite PHPUnit / InvoiceSuite PHP library v' . InvoiceSuitePackageVersion::getInstalledVersion() . ' by HorstOeko', $pdfDetails['xmp:creatortool'] ?? null);

        foreach (InvoiceSuitePdfAConformanceLevel::cases() as $pdfAConformanceLevel) {
            InvoiceSuitePdfAConverter::convertPdfFile(
                $sourcePdfFilename,
                $destinationPdfFilename,
                'Wrapper Test',
                'InvoiceSuite',
                'InvoiceSuite PHPUnit',
                $pdfAConformanceLevel
            );

            $pdfContent = file_get_contents($destinationPdfFilename);

            $this->assertIsString($pdfContent);

            $convertedPdf = $pdfParser->parseContent($pdfContent);
            $pdfDetails = $convertedPdf->getDetails();

            $this->assertSame('3', $pdfDetails['pdfaid:part'] ?? null);
            $this->assertSame($pdfAConformanceLevel->value, $pdfDetails['pdfaid:conformance'] ?? null);
        }
    }
}
