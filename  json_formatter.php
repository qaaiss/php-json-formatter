<?php
/**
 * JSON Formatter Helper
 * - Validates JSON string
 * - Pretty prints or minifies it
 */

function formatJsonString(string $input, bool $minify = false): array
{
    $input = trim($input);

    if ($input === '') {
        return [
            'success'  => false,
            'output'   => '',
            'error'    => 'Empty input.',
            'rawInput' => $input,
        ];
    }

    // Decode JSON
    $decoded = json_decode($input, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        return [
            'success'  => false,
            'output'   => '',
            'error'    => json_last_error_msg(),
            'rawInput' => $input,
        ];
    }

    // Encode again (pretty or minified)
    $flags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;

    if (!$minify) {
        $flags |= JSON_PRETTY_PRINT;
    }

    $formatted = json_encode($decoded, $flags);

    return [
        'success'  => true,
        'output'   => $formatted ?? '',
        'error'    => '',
        'rawInput' => $input,
    ];
}