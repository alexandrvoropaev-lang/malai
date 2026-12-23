<?php

namespace App\Processor;

use App\Helper\Filesystem;

/**
 * Inject Sape
 */
class InjectSape implements ProcessorInterface
{
    private $config;
    private $encoding;
    private $resourceDir;
    
    /**
     * Constructor
     * 
     * @param string $configFilename
     * @param string $resourceDir
     * @param string $encoding
     */
    public function __construct($configFilename, $resourceDir, $encoding = 'utf-8')
    {
        $this->resourceDir = $resourceDir;
        $this->encoding = $encoding;
        
        if (! is_file(Filesystem::stringToFilename($configFilename))) {
            return;
        }
        $content = file_get_contents(Filesystem::stringToFilename($configFilename));
        
        $config = json_decode($content, true);
        if ($config === null || ! is_array($config)) {
            return;
        }
        
        $this->config = $config;
    }
    
    public function process($content, $path)
    {
        if (! isset($this->config) || ! isset($this->config['_SAPE_USER']) || ! (isset($this->config['replace']) || isset($this->config['regreplace']))) {
            return $content;
        }
        define('_SAPE_USER', $this->config['_SAPE_USER']);
        
        $requireFilename = $this->resourceDir . DIRECTORY_SEPARATOR . _SAPE_USER . DIRECTORY_SEPARATOR . 'sape.php';
        if (! is_file(Filesystem::stringToFilename($requireFilename))) {
            return $content;
        }
        require_once Filesystem::stringToFilename($requireFilename);
        $sape = new \SAPE_client();
        
        if (isset($this->config['replace'])) {
            foreach ($this->config['replace'] as $data) {
                if (isset($data['exclude']) && ($data['exclude'] === $path || (is_array($data['exclude']) && in_array($path, $data['exclude'])))) {
                    continue;
                }
                if (isset($data['search']) && isset($data['replace']) && mb_stripos($content, $data['search']) !== false) {
                    $replace = $this->injectSapeLinksToContent($data['replace'], $sape);
                    $content = str_ireplace($data['search'], $replace, $content);
                }
            }
        }
        
        if (isset($this->config['regreplace'])) {
            foreach ($this->config['regreplace'] as $data) {
                if (isset($data['exclude']) && ($data['exclude'] === $path || (is_array($data['exclude']) && in_array($path, $data['exclude'])))) {
                    continue;
                }
                if (isset($data['pattern']) && isset($data['replace']) && preg_match($data['pattern'], $content) === 1) {
                    $replace = $this->injectSapeLinksToContent($data['replace'], $sape);
                    $result = preg_replace($data['pattern'], $replace, $content);
                    $content = $result === null ? $content : $result;
                }
            }
        }
        
        return $content;
    }
    
    /**
     * Inject Sape links
     * 
     * @param string $content
     * @param \Sape_client $sape
     * @return string
     */
    private function injectSapeLinksToContent($content, \Sape_client $sape)
    {
        $matches = array();
        preg_match_all('#{\$sape(?:\((\d)\)|\(\)|)}#i', $content, $matches, PREG_SET_ORDER);
        foreach ($matches as $match) {
            if (count($match) === 2) {
                $replace = $sape->return_links((int)$match[1]);
            } else {
                $replace = $sape->return_links();
            }
            
            $start = mb_strpos($content, $match[0]);
            if ($start !== false) {
                $length = mb_strlen($match[0]);
                $replace = mb_convert_encoding($replace, $this->encoding, 'windows-1251');
                $content = mb_substr($content, 0, $start) . $replace . mb_substr($content, $length + 1);
            }
        }
        
        return $content;
    }
}
