<?php
/**
 * Tests for ChainNFTRoyalty
 */

use PHPUnit\Framework\TestCase;
use Chainnftroyalty\Chainnftroyalty;

class ChainnftroyaltyTest extends TestCase {
    private Chainnftroyalty $instance;

    protected function setUp(): void {
        $this->instance = new Chainnftroyalty(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Chainnftroyalty::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
