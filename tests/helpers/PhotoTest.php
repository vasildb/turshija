<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use Vasil\Turshija\Helpers\Photo;

final class PhotoTest extends TestCase
{
    public function testAltFromDescriptiveName(): void
    {
        $this->assertSame('Lamppost at sunset', Photo::alt('2026-11-03-lamppost-at-sunset.jpg'));
        $this->assertSame('Lamppost at sunset', Photo::alt('lamppost_at_sunset.jpeg'));
        $this->assertSame('One pole eight skies', Photo::alt('one-pole-eight-skies.jpg'));
        $this->assertSame('Šar mountain', Photo::alt('šar-mountain.jpg'));
    }

    public function testCameraNamesGiveNoAlt(): void
    {
        foreach (['IMG_5488.jpeg', 'img-0001.jpg', 'DSC01234.JPG', 'PXL_20260101_123456789.jpg', '20260101_123456.jpg', '2026-11-03-IMG_5488.jpeg', '2026-11-03.jpg'] as $name) {
            $this->assertSame('', Photo::alt($name), $name);
        }
    }

    public function testSortNewestFirst(): void
    {
        $sorted = Photo::sort(['IMG_2.jpeg', '2026-01-05-b.jpg', 'IMG_10.jpeg', '2026-11-03-a.jpg', '2025-12-31-c.jpg']);

        $this->assertSame(['2026-11-03-a.jpg', '2026-01-05-b.jpg', '2025-12-31-c.jpg', 'IMG_10.jpeg', 'IMG_2.jpeg'], $sorted);
    }
}
