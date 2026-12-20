<?php
namespace Blog\Core;

use League\CommonMark\GithubFlavoredMarkdownConverter;

/** Turns the Markdown authors write into HTML that is safe to print unescaped. */
class PostFormatter
{
    private static ?GithubFlavoredMarkdownConverter $converter = null;

    public static function toHtml(string $markdown): string
    {
        self::$converter ??= new GithubFlavoredMarkdownConverter([
            // Raw HTML is shown as text and javascript: links are dropped, so a post cannot run scripts.
            'html_input' => 'escape',
            'allow_unsafe_links' => false,
            'max_nesting_level' => 50,
            // Single line breaks stay visible, as they were when posts were plain text.
            'renderer' => ['soft_break' => "<br>\n"],
        ]);
        return self::$converter->convert($markdown)->getContent();
    }
}
