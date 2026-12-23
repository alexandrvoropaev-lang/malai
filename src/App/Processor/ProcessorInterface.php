<?php

namespace App\Processor;

/**
 * ProcessorInterface
 */
interface ProcessorInterface
{
    /**
     * Process content
     * 
     * @param string $content
     * @param string $path
     * @return string
     */
    public function process($content, $path);
}
