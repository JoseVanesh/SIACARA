<?php

namespace App\Services;

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Writer\Result\ResultInterface;

class QrCodeService
{
    public function __construct(
        private readonly int $size = 300,
        private readonly int $margin = 12,
    ) {}

    public function dataUri(string $data): string
    {
        return $this->build($data)->getDataUri();
    }

    public function png(string $data): string
    {
        return $this->build($data)->getString();
    }

    private function build(string $data): ResultInterface
    {
        return (new Builder(
            writer: new PngWriter,
            data: $data,
            size: $this->size,
            margin: $this->margin,
        ))->build();
    }
}
