<?php

namespace App\Processor;

use App\Helper\Filesystem;

/**
 * Encoding convertor
 */
class EncodingConvertor implements ProcessorInterface
{
    private $encoding;
    private $realEncoding;

    /**
     * Constructor
     * 
     * @param string $configFilename
     * @param string $encoding
     */
    public function __construct($configFilename, $encoding = 'utf-8')
    {
        $this->encoding = $encoding;
        
        if (! is_file(Filesystem::stringToFilename($configFilename))) {
            return;
        }
        $content = file_get_contents(Filesystem::stringToFilename($configFilename));
        
        $config = json_decode($content, true);
        if ($config === null || ! is_array($config)) {
            return;
        }
        
        if (isset($config['real_encoding'])) {
            $this->realEncoding = mb_strtolower(trim($config['real_encoding']));
        }
    }
    
    public function process($content, $path)
    {
        $realEncoding = false;
        
        if ($this->realEncoding !== null) {
            $realEncoding = $this->realEncoding;
        }
        
        $metaEncoding = false;
        if ($realEncoding === false) {
            $matches = array();
            if (preg_match('#<meta.*?(charset *= *[\'"]{0,1}([^\'" ;]+))#i', $content, $matches) === 1) {
                $metaEncoding = mb_strtolower(trim($matches[2]));
            }
            if ($metaEncoding !== false && $metaEncoding !== $this->encoding && mb_check_encoding($content, $metaEncoding)) {
                $realEncoding = $metaEncoding;
            }
        }
        
        if ($realEncoding === false) {
            $mbEncoding = mb_strtolower(mb_detect_encoding($content));
            if ($mbEncoding !== $this->encoding && mb_check_encoding($content, $mbEncoding)) {
                $realEncoding = $mbEncoding;
            }
        }
        
        if ($realEncoding !== false && $realEncoding !== $this->encoding) {
            $content = mb_convert_encoding($content, $this->encoding, $realEncoding);
        }
        
        if ($metaEncoding !== false && $metaEncoding !== $this->encoding) {
            $replace = str_replace($matches[2], $this->encoding, $matches[0]);
            $content = str_replace($matches[0], $replace, $content);
        }
        
        return $content;
    }
}
