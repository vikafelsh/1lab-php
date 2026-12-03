<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Services\RecipeService;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class RecipeServiceTest extends TestCase
{
    private RecipeService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new RecipeService;
    }

    public function test_calculates_discounted_price_correctly(): void
    {
        $result = $this->service->calculateDiscountedPrice(1000.00, 15.0);

        $this->assertSame(850.00, $result);
    }

    public function test_throws_exception_for_invalid_discount_percentage(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->service->calculateDiscountedPrice(500.00, 120.0);
    }

    public function test_calculates_zero_discount(): void
    {
        $this->assertSame(
            1000.00,
            $this->service->calculateDiscountedPrice(1000.00, 0.0)
        );
    }

    public function test_calculates_full_discount(): void
    {
        $this->assertSame(
            0.00,
            $this->service->calculateDiscountedPrice(1000.00, 100.0)
        );
    }

    public function test_throws_exception_for_negative_discount(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->service->calculateDiscountedPrice(500.00, -10.0);
    }
}
