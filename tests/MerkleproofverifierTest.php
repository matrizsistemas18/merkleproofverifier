<?php
/**
 * Tests for merkleproofverifier
 */

use PHPUnit\Framework\TestCase;
use Merkleproofverifier\Merkleproofverifier;

class MerkleproofverifierTest extends TestCase {
    private Merkleproofverifier $instance;

    protected function setUp(): void {
        $this->instance = new Merkleproofverifier(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Merkleproofverifier::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
