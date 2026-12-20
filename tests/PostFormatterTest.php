<?php
namespace Blog\Tests;

use Blog\Core\PostFormatter;
use PHPUnit\Framework\TestCase;

class PostFormatterTest extends TestCase
{
    public function testFormatsMarkdown(): void
    {
        $html = PostFormatter::toHtml("## Title\n\n**bold** and *italic*\n\n- one\n- two\n\n[site](https://example.com)");

        $this->assertStringContainsString('<h2>Title</h2>', $html);
        $this->assertStringContainsString('<strong>bold</strong>', $html);
        $this->assertStringContainsString('<em>italic</em>', $html);
        $this->assertStringContainsString('<li>one</li>', $html);
        $this->assertStringContainsString('<a href="https://example.com">site</a>', $html);
    }

    public function testKeepsLineBreaksOfPlainTextPosts(): void
    {
        $this->assertSame("<p>first<br>\nsecond</p>\n<p>third</p>\n", PostFormatter::toHtml("first\r\nsecond\r\n\r\nthird"));
    }

    public function testHtmlIsShownAsTextNotRun(): void
    {
        $html = PostFormatter::toHtml("<script>alert(1)</script>\n\nhi <img src=x onerror=alert(1)>");

        $this->assertStringNotContainsString('<script', $html);
        $this->assertStringNotContainsString('<img', $html);
        $this->assertStringContainsString('&lt;script&gt;', $html);
    }

    public function testDropsScriptLinks(): void
    {
        $html = PostFormatter::toHtml('[click](javascript:alert(1)) ![x](javascript:alert(1))');

        $this->assertStringNotContainsString('javascript:', $html);
    }
}
