<?php

namespace Tests\Unit;

use App\Services\UnitConverter;
use PHPUnit\Framework\TestCase;

class UnitConverterTest extends TestCase
{
    private UnitConverter $converter;

    protected function setUp(): void
    {
        parent::setUp();
        $this->converter = new UnitConverter();
    }

    public function test_kilogram_can_be_converted_to_grams(): void
    {
        $result = $this->converter->toBase(0.5, 'kg');
        $this->assertSame('weight', $result['dimension']);
        $this->assertEquals(500, $result['quantity']);
    }

    public function test_liter_can_be_converted_to_milliliters(): void
    {
        $result = $this->converter->toBase(1, 'liter');
        $this->assertSame('volume', $result['dimension']);
        $this->assertEquals(1000, $result['quantity']);
    }

    public function test_dozen_can_be_converted_to_pieces(): void
    {
        $result = $this->converter->toBase(2, 'lusin');
        $this->assertSame('count', $result['dimension']);
        $this->assertEquals(24, $result['quantity']);
    }

    public function test_tablespoon_can_be_converted_to_milliliters(): void
    {
        $result = $this->converter->toBase(2, 'sdm');
        $this->assertEquals(30, $result['quantity']);
    }

    public function test_grams_and_milliliters_are_not_compatible(): void
    {
        $this->assertFalse(
            $this->converter->isCompatible('gram', 'ml')
        );
    }

    public function test_kg_and_gram_are_compatible(): void
    {
        $this->assertTrue(
            $this->converter->isCompatible('kg', 'gram')
        );
    }

    public function test_pieces_and_butir_are_compatible(): void
    {
        $this->assertTrue(
            $this->converter->isCompatible('pcs', 'butir')
        );
    }

    public function test_custom_units_only_match_the_same_unit(): void
    {
        $this->assertTrue(
            $this->converter->isCompatible('ikat', 'ikat')
        );
        $this->assertFalse(
            $this->converter->isCompatible('ikat', 'bungkus')
        );
    }

    public function test_base_quantity_can_be_converted_back_to_original_unit(): void
    {
        $result = $this->converter->fromBase(500, 'kg');
        $this->assertEquals(0.5, $result);
    }
}