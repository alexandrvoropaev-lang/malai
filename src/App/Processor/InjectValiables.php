<?php

namespace App\Processor;

use App\Helper\Filesystem;

/**
 * Inject valiables
 */
class InjectValiables implements ProcessorInterface
{
    private $config;
    
    /**
     * Constructor
     * 
     * @param string $configFilename
     */
    public function __construct($configFilename)
    {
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
        if (! isset($this->config) || ! isset($this->config[$path])) {
            return $content;
        }
        
        foreach ($this->config[$path] as $key => $value) {
            $content = str_ireplace('{$' . $key . '}', $value, $content);
        }
        
        return $content;
    }
}
