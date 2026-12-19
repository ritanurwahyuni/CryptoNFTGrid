<?php
/**
 * Tests for CryptoNFTGrid
 */

use PHPUnit\Framework\TestCase;
use Cryptonftgrid\Cryptonftgrid;

class CryptonftgridTest extends TestCase {
    private Cryptonftgrid $instance;

    protected function setUp(): void {
        $this->instance = new Cryptonftgrid(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Cryptonftgrid::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
