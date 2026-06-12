<?php
/**
 * Tests for ChainArea
 */

use PHPUnit\Framework\TestCase;
use Chainarea\Chainarea;

class ChainareaTest extends TestCase {
    private Chainarea $instance;

    protected function setUp(): void {
        $this->instance = new Chainarea(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Chainarea::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
