<?php

function findKeywordInFiles($dir, $search, $excludeFile) {
    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
    
    foreach ($files as $file) {
        if ($file->isFile() && $file->getExtension() == 'php' && $file->getRealPath() !== $excludeFile) {
            $filePath = $file->getPathname();
            $content = file_get_contents($filePath);

            if (strpos($content, $search) !== false) {
                echo "Found '$search' in: $filePath<br>";
            }
        }
    }
}

// Hardcoded search string
$searchString = 'view_sales_invoice_new';

$directory = getcwd();
$scriptPath = __FILE__;

findKeywordInFiles($directory, $searchString, $scriptPath);

?>
