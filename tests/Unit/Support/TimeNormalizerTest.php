<?php

namespace Tests\Unit\Support;

use App\Support\TimeNormalizer;
use PHPUnit\Framework\TestCase;

class TimeNormalizerTest extends TestCase
{
    public function test_normalizes_24_hour_time(): void
    {
        $this->assertSame('09:20', TimeNormalizer::normalize('09:20'));
        $this->assertSame('09:20', TimeNormalizer::normalize('09:20:00'));
    }

    public function test_normalizes_am_pm_time_variants(): void
    {
        $this->assertSame('09:20', TimeNormalizer::normalize('09:20 am'));
        $this->assertSame('09:20', TimeNormalizer::normalize('09:20 a. m.'));
        $this->assertSame('21:05', TimeNormalizer::normalize('9:05PM'));
    }

    public function test_returns_original_when_value_is_invalid_or_not_string(): void
    {
        $this->assertSame('manana', TimeNormalizer::normalize('manana'));
        $this->assertNull(TimeNormalizer::normalize(null));
    }
}
