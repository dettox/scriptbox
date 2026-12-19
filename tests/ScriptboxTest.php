<?php
/**
 * Tests for scriptbox
 */

use PHPUnit\Framework\TestCase;
use Scriptbox\Scriptbox;

class ScriptboxTest extends TestCase {
    private Scriptbox $instance;

    protected function setUp(): void {
        $this->instance = new Scriptbox(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Scriptbox::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
