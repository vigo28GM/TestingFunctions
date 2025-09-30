<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require dirname(__DIR__) . '/lib/Functions.php';

final class FunctionsTest extends TestCase {
    public function testAddIntegers(): void {
        $this->assertSame(5, addIntegers(2,3));
    }

    public function testAddTwoNegativeIntegers(): void{
        $this->assertSame(-5, addIntegers(-2,-3));
    }

    public function testAddPositiveAndNegativeInteger(): void{
        $this->assertSame(1, addIntegers(3,-2));
    }
    public function testAddZeroToInterger(): void{
        $this->assertSame(3, addIntegers(3,0));
    }
}
