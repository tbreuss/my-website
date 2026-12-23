<?php

declare(strict_types=1);

/**
 * Formats a datetime like the old site: "20. September 2021".
 */
return [
    'german_date',
    function (?string $datetime): string {
        if (empty($datetime)) {
            return '';
        }
        $months = [1 => 'Januar', 'Februar', 'März', 'April', 'Mai', 'Juni', 'Juli',
            'August', 'September', 'Oktober', 'November', 'Dezember'];
        $timestamp = strtotime($datetime);
        return sprintf(
            '%2d. %s %s',
            (int)date('j', $timestamp),
            $months[(int)date('n', $timestamp)],
            date('o', $timestamp)
        );
    },
];
