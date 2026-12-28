<?php

declare(strict_types=1);

namespace TAD\God\Tests;

use PHPUnit\Framework\TestCase;

class GodTest extends TestCase
{
    public function testGodCanSpeak(): void
    {
        $speech = godsays(2);

        $this::assertNotEmpty($speech);
        $this::assertStringContainsString(' ', $speech);
        $this::assertStringNotContainsString('_', $speech);
    }

    public function testGodCanSpeakASingleWord(): void
    {
        $corpus = file(__DIR__ . '/../src/happy.txt', FILE_IGNORE_NEW_LINES);

        $this::assertContains(godsays(1), str_replace('_', ' ', $corpus));
    }
}
