<?php

function checkTranslationFile($file) {
    if (!file_exists($file)) return null;
    
    $contents = include $file;
    
    if (!is_array($contents)) {
        return "File returns non-array: $file";
    }
    
    foreach ($contents as $key => $value) {
        // Check if any value is just an integer when it should be an array
        if (is_int($value) && $key !== 'priority' && $key !== 'order') {
            return "Integer value for key '$key' in: $file";
        }
    }
    
    return null;
}

$langDirs = [
    'lang/vendor/core',
    'lang/vendor/packages',
    'lang/vendor/plugins',
    'platform/core/*/resources/lang',
    'platform/packages/*/resources/lang',
    'platform/plugins/*/resources/lang',
];

$problems = [];

foreach ($langDirs as $pattern) {
    $dirs = glob($pattern, GLOB_ONLYDIR);
    foreach ($dirs as $dir) {
        $files = glob("$dir/en/*.php");
        foreach ($files as $file) {
            $result = checkTranslationFile($file);
            if ($result) {
                $problems[] = $result;
                echo $result . "\n";
            }
        }
    }
}

if (empty($problems)) {
    echo "No problematic translation files found.\n";
    echo "The issue might be in how translations are being merged.\n";
}
