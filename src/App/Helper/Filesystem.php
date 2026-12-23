<?php

namespace App\Helper;

/**
 * Helper class to work with filesystem
 */
class Filesystem
{
    /**
     * Convert string path to filesystem path
     * 
     * @param string $string
     * @return string
     */
    public static function stringToFilename($string)
    {
        if (mb_strtoupper(mb_substr(PHP_OS, 0, 3)) === 'WIN') {
            $string = mb_convert_encoding($string, 'windows-1251', 'utf-8');
        }

        return $string;
    }

    /**
     * Convert filename path to string path
     * 
     * @param string $filename
     * @return string
     */
    public static function filenameToString($filename)
    {
        if (mb_strtoupper(mb_substr(PHP_OS, 0, 3)) === 'WIN') {
            $filename = mb_convert_encoding($filename, 'utf-8', 'windows-1251');
        }

        return $filename;
    }
    
    /**
     * Replaces forbinden characters in string to '_'
     * 
     * @param string $string
     * @return string
     */
    public static function filterString($string)
    {
        $string = str_replace(
            array('\\', '/', ':', '*', '?', '"', '<', '>', '|', '+', '%', '!', '@', "\0"),
            '_',
            $string
        );
        
        if (mb_substr($string, -1) === '.') {
            $string = mb_substr($string, 0, -1) . '_';
        }
        
        return $string;
    }
}