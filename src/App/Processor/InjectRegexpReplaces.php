<?php

namespace App\Processor;

use App\Helper\Filesystem;

/**
 * Inject regexp replaces
 */
class InjectRegexpReplaces implements ProcessorInterface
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
        if (! isset($this->config)) {
            return $content;
        }

        foreach ($this->config as $data) {
            if (isset($data['exclude']) && ($data['exclude'] === $path || (is_array($data['exclude']) && in_array($path, $data['exclude'])))) {
                continue;
            }
            if (isset($data['pattern']) && isset($data['replace'])) {
                $result = preg_replace($data['pattern'], $data['replace'], $content);
                $content = $result === null ? $content : $result;
            }
        }

        return $content;
    }
}
