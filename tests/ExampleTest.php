<?php

declare(strict_type=1);

use PHPUnit\Framework\TestCase;

final class ExampleTest extends TestCase
{
    public function testTwoValuesAreTheSame(): void
    {
        $this->assertSame(1,2);
    }
}