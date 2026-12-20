<?php
/**
 * Tests for gasfeeestimator
 */

use PHPUnit\Framework\TestCase;
use Gasfeeestimator\Gasfeeestimator;

class GasfeeestimatorTest extends TestCase {
    private Gasfeeestimator $instance;

    protected function setUp(): void {
        $this->instance = new Gasfeeestimator(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Gasfeeestimator::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
