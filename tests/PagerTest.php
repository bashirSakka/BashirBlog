<?php
namespace Blog\Tests;

use Blog\Core\Pager;
use PHPUnit\Framework\TestCase;

class PagerTest extends TestCase
{
    public function testWorksOutPagesAndOffset(): void
    {
        $pager = new Pager(3, 25);

        $this->assertSame(3, $pager->totalPages);
        $this->assertSame(20, $pager->offset);
    }

    public function testOutOfRangePagesMoveToTheNearestPage(): void
    {
        $this->assertSame(1, (new Pager(-4, 25))->page);
        $this->assertSame(3, (new Pager(99, 25))->page);
        $this->assertSame(1, (new Pager(5, 0))->page);
    }

    public function testExactMultipleHasNoEmptyLastPage(): void
    {
        $this->assertSame(2, (new Pager(1, 20))->totalPages);
    }

    public function testLongListsAreShortened(): void
    {
        $this->assertSame([1, null, 5, 6, 7, null, 12], (new Pager(6, 120))->links());
        $this->assertSame([1, 2, 3], (new Pager(2, 30))->links());
    }
}
