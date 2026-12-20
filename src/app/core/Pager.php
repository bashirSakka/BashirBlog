<?php
namespace Blog\Core;

class Pager
{
    public readonly int $page;
    public readonly int $totalPages;
    public readonly int $offset;

    /** An out-of-range page is moved to the nearest real one. */
    public function __construct(int $page, public readonly int $totalItems, public readonly int $perPage = 10)
    {
        $this->totalPages = max(1, (int) ceil($totalItems / $perPage));
        $this->page = max(1, min($page, $this->totalPages));
        $this->offset = ($this->page - 1) * $perPage;
    }

    /** Page numbers to show: first, last and the current page's neighbours; null marks a gap. */
    public function links(): array
    {
        $links = [];
        $previous = 0;
        for ($n = 1; $n <= $this->totalPages; $n++) {
            if ($n !== 1 && $n !== $this->totalPages && abs($n - $this->page) > 1) {
                continue;
            }
            if ($n > $previous + 1) {
                $links[] = null;
            }
            $links[] = $n;
            $previous = $n;
        }
        return $links;
    }
}
