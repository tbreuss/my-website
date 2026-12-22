<?php

declare(strict_types=1);

/**
 * Removes the final newline inside fenced code blocks.
 * CommonMark keeps it (one extra empty line per block), the previous
 * Parsedown based renderer did not.
 */
return [
    'trim_code_newline',
    function (string $html): string {
        return preg_replace('/\n(<\/code><\/pre>)/', '$1', $html);
    },
];
