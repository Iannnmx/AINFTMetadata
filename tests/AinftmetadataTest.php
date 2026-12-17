<?php
/**
 * Tests for AINFTMetadata
 */

use PHPUnit\Framework\TestCase;
use Ainftmetadata\Ainftmetadata;

class AinftmetadataTest extends TestCase {
    private Ainftmetadata $instance;

    protected function setUp(): void {
        $this->instance = new Ainftmetadata(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Ainftmetadata::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
