<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite\pdfs\convert;

use horstoeko\invoicesuite\exceptions\InvoiceSuiteFileNotFoundException;
use horstoeko\invoicesuite\exceptions\InvoiceSuiteFileNotReadableException;
use horstoeko\invoicesuite\pdfs\enum\InvoiceSuitePdfAConformanceLevel;
use horstoeko\invoicesuite\pdfs\zffx\InvoiceSuiteZffxPdfWriter;
use horstoeko\invoicesuite\utils\InvoiceSuiteFileUtils;
use horstoeko\invoicesuite\utils\InvoiceSuitePackageVersion;
use horstoeko\invoicesuite\utils\InvoiceSuitePathUtils;
use horstoeko\invoicesuite\utils\InvoiceSuiteStringUtils;
use horstoeko\invoicesuite\utils\InvoiceSuiteXmlUtils;
use Random\RandomException;
use RuntimeException;
use setasign\Fpdi\PdfParser\PdfParserException;
use setasign\Fpdi\PdfParser\StreamReader as PdfStreamReader;
use setasign\Fpdi\PdfReader\PdfReaderException;

/**
 * Class for converting a PDF document to a PDF/A-3 candidate without invoice attachments
 *
 * The result must be validated independently for PDF/A conformance.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class InvoiceSuitePdfAConverter
{
    /**
     * Raw source PDF content
     *
     * @var string
     */
    private string $pdfContent;

    /**
     * Document title
     *
     * @var string
     */
    private string $title = '';

    /**
     * Document author
     *
     * @var string
     */
    private string $author = '';

    /**
     * Creator tool
     *
     * @var string
     */
    private string $creatorTool = '';

    /**
     * PDF/A conformance level
     *
     * @var InvoiceSuitePdfAConformanceLevel
     */
    private InvoiceSuitePdfAConformanceLevel $pdfAConformanceLevel = InvoiceSuitePdfAConformanceLevel::BASIC;

    /**
     * Whether imported PDF pages use transparency groups
     *
     * @var bool
     */
    private bool $importPagesAsTransparencyGroup = true;

    /**
     * Constructor
     *
     * @param  string $pdfContent
     * @return void
     */
    final protected function __construct(
        string $pdfContent
    ) {
        $this->pdfContent = $pdfContent;
    }

    /**
     * Create converter from a PDF file
     *
     * @param  string $sourcePdfFilename
     * @return static
     *
     * @throws InvoiceSuiteFileNotFoundException
     * @throws InvoiceSuiteFileNotReadableException
     */
    public static function createFromPdfFile(
        string $sourcePdfFilename
    ): static {
        return new static(InvoiceSuiteFileUtils::getContentFromFile($sourcePdfFilename));
    }

    /**
     * Create converter from PDF content
     *
     * @param  string $pdfContent
     * @return static
     */
    public static function createFromPdfContent(
        string $pdfContent
    ): static {
        return new static($pdfContent);
    }

    /**
     * Convert a PDF file to a PDF/A-3 candidate without invoice attachments
     *
     * @param  string                           $sourcePdfFilename
     * @param  string                           $destinationPdfFilename
     * @param  string                           $title
     * @param  string                           $author
     * @param  string                           $creatorTool
     * @param  InvoiceSuitePdfAConformanceLevel $pdfAConformanceLevel
     * @param  bool                             $importPagesAsTransparencyGroup
     * @return void
     *
     * @throws InvoiceSuiteFileNotFoundException
     * @throws InvoiceSuiteFileNotReadableException
     * @throws PdfParserException
     * @throws PdfReaderException
     * @throws RandomException
     * @throws RuntimeException
     */
    public static function convertPdfFile(
        string $sourcePdfFilename,
        string $destinationPdfFilename,
        string $title,
        string $author,
        string $creatorTool = '',
        InvoiceSuitePdfAConformanceLevel $pdfAConformanceLevel = InvoiceSuitePdfAConformanceLevel::BASIC,
        bool $importPagesAsTransparencyGroup = true
    ): void {
        static::createFromPdfFile($sourcePdfFilename)
            ->setTitle($title)
            ->setAuthor($author)
            ->setCreatorTool($creatorTool)
            ->setPdfAConformanceLevel($pdfAConformanceLevel)
            ->setImportPagesAsTransparencyGroup($importPagesAsTransparencyGroup)
            ->generatePdfDocumentAndSaveToFile($destinationPdfFilename);
    }

    /**
     * Get the document title
     *
     * @return string
     */
    public function getTitle(): string
    {
        return $this->title;
    }

    /**
     * Set the document title
     *
     * @param  string $title
     * @return static
     */
    public function setTitle(
        string $title
    ): static {
        $this->title = $title;

        return $this;
    }

    /**
     * Get the document author
     *
     * @return string
     */
    public function getAuthor(): string
    {
        return $this->author;
    }

    /**
     * Set the document author
     *
     * @param  string $author
     * @return static
     */
    public function setAuthor(
        string $author
    ): static {
        $this->author = $author;

        return $this;
    }

    /**
     * Get the configured creator tool
     *
     * @return string
     */
    public function getCreatorTool(): string
    {
        return $this->creatorTool;
    }

    /**
     * Set the creator tool
     *
     * The InvoiceSuite library information is appended when generating the PDF.
     *
     * @param  string $creatorTool
     * @return static
     */
    public function setCreatorTool(
        string $creatorTool
    ): static {
        $this->creatorTool = $creatorTool;

        return $this;
    }

    /**
     * Returns the PDF/A conformance level
     *
     * @return InvoiceSuitePdfAConformanceLevel
     */
    public function getPdfAConformanceLevel(): InvoiceSuitePdfAConformanceLevel
    {
        return $this->pdfAConformanceLevel;
    }

    /**
     * Set the PDF/A conformance level
     *
     * @param  InvoiceSuitePdfAConformanceLevel $newPdfAConformanceLevel
     * @return static
     */
    public function setPdfAConformanceLevel(
        InvoiceSuitePdfAConformanceLevel $newPdfAConformanceLevel
    ): static {
        $this->pdfAConformanceLevel = $newPdfAConformanceLevel;

        return $this;
    }

    /**
     * Get whether imported PDF pages use transparency groups
     *
     * @return bool
     */
    public function getImportPagesAsTransparencyGroup(): bool
    {
        return $this->importPagesAsTransparencyGroup;
    }

    /**
     * Set whether imported PDF pages use transparency groups
     *
     * @param  bool   $importPagesAsTransparencyGroup
     * @return static
     */
    public function setImportPagesAsTransparencyGroup(
        bool $importPagesAsTransparencyGroup
    ): static {
        $this->importPagesAsTransparencyGroup = $importPagesAsTransparencyGroup;

        return $this;
    }

    /**
     * Generate PDF/A-3 candidate and return its content
     *
     * @return string
     *
     * @throws PdfParserException
     * @throws PdfReaderException
     * @throws RandomException
     * @throws RuntimeException
     */
    public function generatePdfDocumentAndGetContent(): string
    {
        return $this->generatePdfDocument()->Output('S');
    }

    /**
     * Generate PDF/A-3 candidate and save it to a file
     *
     * @param  string $destinationPdfFilename
     * @return static
     *
     * @throws PdfParserException
     * @throws PdfReaderException
     * @throws RandomException
     * @throws RuntimeException
     */
    public function generatePdfDocumentAndSaveToFile(
        string $destinationPdfFilename
    ): static {
        $this->generatePdfDocument()->Output('F', $destinationPdfFilename);

        return $this;
    }

    /**
     * Generate the PDF document using the existing InvoiceSuite PDF writer
     *
     * @return InvoiceSuiteZffxPdfWriter
     *
     * @throws PdfParserException
     * @throws PdfReaderException
     * @throws RandomException
     * @throws RuntimeException
     */
    protected function generatePdfDocument(): InvoiceSuiteZffxPdfWriter
    {
        $pdfWriter = new InvoiceSuiteZffxPdfWriter();

        // Copy pages from the source PDF

        $pageCount = $pdfWriter->setSourceFile(PdfStreamReader::createByString($this->pdfContent));

        for ($pageNumber = 1; $pageNumber <= $pageCount; ++$pageNumber) {
            $pageContent = $pdfWriter->importPage($pageNumber, '/MediaBox', $this->getImportPagesAsTransparencyGroup(), true);
            $pdfWriter->AddPage();
            $pdfWriter->useTemplate($pageContent, 0, 0, null, null, true);
        }

        // Use PDF 1.7 for PDF/A-3

        $pdfWriter->setPdfVersion('1.7', true);

        // Prepare the PDF information dictionary and XMP metadata

        $createdDate = gmdate('Y-m-d\TH:i:s+00:00');

        $creatorToolName = InvoiceSuiteStringUtils::sprintf('InvoiceSuite PHP library v%s by HorstOeko', InvoiceSuitePackageVersion::getInstalledVersion());

        if (!InvoiceSuiteStringUtils::stringIsNullOrEmpty($this->getCreatorTool())) {
            $creatorToolName = InvoiceSuiteStringUtils::sprintf('%s / %s', $this->getCreatorTool(), $creatorToolName);
        }

        $pdfMetadata = [
            'author' => $this->getAuthor(),
            'keywords' => '',
            'title' => $this->getTitle(),
            'subject' => '',
            'createdDate' => $createdDate,
            'modifiedDate' => $createdDate,
        ];

        $pdfWriter->setPdfMetadataInfos($pdfMetadata);

        $xmp = InvoiceSuiteXmlUtils::loadSimpleXmlFileOrFail(
            filename: InvoiceSuitePathUtils::combinePathWithFile(InvoiceSuitePathUtils::combineAllPaths(__DIR__, '..', 'zffx', 'assets'), 'facturx_extension_schema.xmp'),
            exceptionMessage: 'Failed to load PDF metadata template'
        );

        $descriptionNodes = $xmp->xpath('rdf:Description');

        if (false === $descriptionNodes || count($descriptionNodes) < 6) {
            throw new RuntimeException('Invalid PDF metadata template');
        }

        // PDF/A identification (omit Factur-X properties and extension schema)

        $descPdfAid = $descriptionNodes[2];
        $descPdfAid->children('pdfaid', true)->{'conformance'} = $this->getPdfAConformanceLevel()->value;

        $pdfWriter->addMetadataDescriptionNode($descPdfAid->asXML());

        // Dublin Core metadata

        $descDc = $descriptionNodes[3];
        $descNodes = $descDc->children('dc', true);
        $descNodes->title->children('rdf', true)->Alt->li = $pdfMetadata['title'];
        $descNodes->creator->children('rdf', true)->Seq->li = $pdfMetadata['author'];
        $descNodes->description->children('rdf', true)->Alt->li = '';

        $pdfWriter->addMetadataDescriptionNode($descDc->asXML());

        // Adobe PDF metadata

        $descAdobe = $descriptionNodes[4];
        $descAdobe->children('pdf', true)->{'Producer'} = 'FPDF';

        $pdfWriter->addMetadataDescriptionNode($descAdobe->asXML());

        // XMP creation metadata

        $descXmp = $descriptionNodes[5];
        $xmpNodes = $descXmp->children('xmp', true);
        $xmpNodes->{'CreatorTool'} = $creatorToolName;
        $xmpNodes->{'CreateDate'} = $pdfMetadata['createdDate'];
        $xmpNodes->{'ModifyDate'} = $pdfMetadata['modifiedDate'];

        $pdfWriter->addMetadataDescriptionNode($descXmp->asXML());

        // Keep the PDF information dictionary consistent with XMP

        $pdfWriter->SetAuthor($pdfMetadata['author'], true);
        $pdfWriter->SetTitle($pdfMetadata['title'], true);
        $pdfWriter->SetSubject('', true);
        $pdfWriter->SetKeywords('', true);
        $pdfWriter->SetCreator($creatorToolName, true);

        return $pdfWriter;
    }
}
