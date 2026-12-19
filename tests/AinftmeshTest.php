<?php
/**
 * Tests for AINFTMesh
 */

use PHPUnit\Framework\TestCase;
use Ainftmesh\Ainftmesh;

class AinftmeshTest extends TestCase {
    private Ainftmesh $instance;

    protected function setUp(): void {
        $this->instance = new Ainftmesh(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Ainftmesh::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
