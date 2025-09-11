<?php

if (!function_exists('fileIcon')) {
    function fileIcon($mime)
    {
        if (str_starts_with($mime, 'application/pdf')) {
            return asset('be/images/icons/pdf.png');
        }
        if (str_starts_with($mime, 'application/msword') || str_contains($mime, 'word')) {
            return asset('be/images/icons/word.png');
        }
        if (str_contains($mime, 'excel') || str_contains($mime, 'spreadsheet')) {
            return asset('be/images/icons/excel.png');
        }
        if (str_contains($mime, 'powerpoint')) {
            return asset('be/images/icons/ppt.png');
        }
        if (str_starts_with($mime, 'application/zip') || str_starts_with($mime, 'application/x-rar')) {
            return asset('be/images/icons/zip.png');
        }
        // Default icon
        return asset('be/images/icons/file.png');
    }
}