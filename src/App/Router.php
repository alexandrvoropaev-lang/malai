<?php

namespace App;

use App\Helper\Filesystem;

/**
 * Router
 */
class Router
{
    const CONFIG_DIR = 'config';
    const GLOBAL_CONFIG = 'config.json';
    const INDEX_FILE = '_system42.php';
    const PAGES_DIR = 'pages';
    const REDIRECT_CONFIG = 'redirect.txt';
    const REGREPLACE_CONFIG = 'regreplace.json';
    const REPLACE_CONFIG = 'replace.json';
    const RESOURCE_DIR = 'public';
    const ROUTE_CONFIG = 'route.txt';
    const TEMPLATE_404 = 'templates/404.phtml';
    const VARIABLE_CONFIG = 'variable.json';
    
    /**
     * Run
     */
    public function run()
    {
        $path = $this->getPath();
		
        if ($path === '/sitemap.xml') {
            $this->sendSitemap();
            return;
        }
        
        $resourceFilename = $this->getResourceFilename($path);
        if ($resourceFilename !== false) {
            $this->sendFile($resourceFilename);
            return;
        }
        
        $pageFilename = $this->getPageFilename($path);
        if ($pageFilename !== false) {
            $this->sendPage($pageFilename, $path);
            return;
        }
		
        $redirectUrl = $this->getRedirectUrl($path);
        if ($redirectUrl !== false) {
            header('Location: ' . $redirectUrl);
            return;
        }
        
        $this->sendNotFound();
    }
    
    /**
     * Get resource filename
     * 
     * @param string $path
     * @return string|false
     */
    private function getResourceFilename($path)
    {
        $questionMarkPosition = mb_strpos($path, '?');
        if ($questionMarkPosition !== false) {
            $query = mb_substr($path, $questionMarkPosition);
            $query = Filesystem::filterString(rawurldecode($query));
            
            $path = mb_substr($path, 0, $questionMarkPosition);
        } else {
            $query = '';
        }
        
        if (mb_stripos($path, '/') === 0) {
            $path = mb_substr($path, 1);
        }
        
        if (mb_substr($path, -1) === '/') {
            $path = mb_substr($path, 0, -1);
        }
        
        if ($path === false || $path === '') {
            $path = 'index';
        }
        
        $pieces = explode('/', $path);
        $filePath = static::RESOURCE_DIR;
        
        for ($i = 0; $i < count($pieces) - 1; $i++) {
            $dir = Filesystem::filterString(rawurldecode($pieces[$i]));
            $filePath .= DIRECTORY_SEPARATOR . $dir;
        }
        
        $fileName = Filesystem::filterString(rawurldecode(end($pieces))) . $query;
        $filePath .= DIRECTORY_SEPARATOR . $fileName;
        
        if ($filePath === static::RESOURCE_DIR . DIRECTORY_SEPARATOR . static::INDEX_FILE) {
            return false;
        }
        
        if (! is_file(Filesystem::stringToFilename($filePath))) {
            return false;
        }
        
        return $filePath;
    }
    
    /**
     * Get page filename
     * 
     * @param string $path
     * @return string|false
     */
    private function getPageFilename($path)
    {
		$path = $this->filterQuery($path);
        $filename = false;
        
        $configFilename = static::CONFIG_DIR . DIRECTORY_SEPARATOR . static::ROUTE_CONFIG;
        if (! is_file(Filesystem::stringToFilename($configFilename))) {
            return false;
        }
        
        $handle = fopen(Filesystem::stringToFilename($configFilename), 'rt');
        while (($line = fgets($handle)) !== false) {
            if ($line === '') {
                continue;
            }
            
            $delimiterPosition = mb_strpos($line, ' ');
            if ($delimiterPosition === false) {
                continue;
            }
            
            $route = mb_substr($line, 0, $delimiterPosition);
            if ($path === $route) {
                $filename = trim(mb_substr($line, $delimiterPosition + 1));
                break;
            }
        }
        fclose($handle);
        
        if ($filename !== false) {
            $filename = static::PAGES_DIR . DIRECTORY_SEPARATOR . $filename;
            
            if (! is_file(Filesystem::stringToFilename($filename))) {
                $filename = false;
            }
        }
        
        return $filename;
    }
	
/**
 * Отрезает все GET-параметры от пути
 *
 * @param string $path 
 * @return string
 */
private function filterQuery($path)
{
    $pos = mb_strpos($path, '?');
    if ($pos !== false) {
        return mb_substr($path, 0, $pos);
    }
    return $path;
}
    
    /**
     * Get redirect url
     * 
     * @param string $path
     * @return string|false
     */
    private function getRedirectUrl($path)
    {
        $redirect = false;
        
        $configFilename = static::CONFIG_DIR . DIRECTORY_SEPARATOR . static::REDIRECT_CONFIG;
        if (! is_file(Filesystem::stringToFilename($configFilename))) {
            return false;
        }
        
        $handle = fopen(Filesystem::stringToFilename($configFilename), 'rt');
        while (($line = fgets($handle)) !== false) {
            if ($line === '') {
                continue;
            }
            
            $delimiterPosition = mb_strpos($line, ' ');
            if ($delimiterPosition === false) {
                continue;
            }
            
            $route = mb_substr($line, 0, $delimiterPosition);
            if ($path === $route) {
                $redirect = trim(mb_substr($line, $delimiterPosition + 1));
                break;
            }
        }
        fclose($handle);
        
        return $redirect;
    }

    /**
     * Send sitemap.xml
     */
    private function sendSitemap()
    {
        header('Content-type: text/xml');
        echo '<?xml version="1.0" encoding="UTF-8"?>';
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        
        $configFilename = static::CONFIG_DIR . DIRECTORY_SEPARATOR . static::ROUTE_CONFIG;
        if (! is_file(Filesystem::stringToFilename($configFilename))) {
            echo '</urlset>';
            return;
        }
        
        $handle = fopen(Filesystem::stringToFilename($configFilename), 'rt');
        while (($line = fgets($handle)) !== false) {
            if ($line === '') {
                continue;
            }
            
            $delimiterPosition = mb_strpos($line, ' ');
            if ($delimiterPosition === false) {
                continue;
            }
            
            $route = mb_substr($line, 0, $delimiterPosition);
            
            echo '<url>';
            echo '<loc>' . htmlspecialchars('http://' . $_SERVER['SERVER_NAME'] . $route, ENT_QUOTES | ENT_XML1) . '</loc>';
            echo '</url>';
        }
        fclose($handle);
        
        echo '</urlset>';
    }
    
    /**
     * Send file
     * 
     * @param string $filename
     */
    private function sendFile($filename)
    {
        $mimeType = $this->getFileMimeType($filename);
        if ($mimeType !== false) {
            header('Content-Type: ' . $mimeType);
        }
        
        readfile(Filesystem::stringToFilename($filename));
    }
    
    /**
     * Get file mime type
     * 
     * @param string $filename
     * @return false|string
     */
    private function getFileMimeType($filename)
    {
        $mimeType = $this->getRequestMimeType();
        if ($mimeType !== false && ! in_array($mimeType, array('text/html', '*/*'), true)) {
            return $mimeType;
        }
        
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file(Filesystem::stringToFilename($filename));
        if ($mimeType === false) {
            return false;
        }
        
        if (stripos($mimeType, 'text/') !== 0) {
            return $mimeType;
        }
        
        $path = $this->getPath();
        $questionMarkPosition = mb_strpos($path, '?');
        if ($questionMarkPosition !== false) {
            $path = mb_substr($path, 0, $questionMarkPosition);
        }
                
        if (mb_stripos($path, '/') === 0) {
            $path = mb_substr($path, 1);
        }
        
        if (mb_substr($path, -1) === '/') {
            $path = mb_substr($path, 0, -1);
        }
        
        $lastSlashPosition = mb_strrpos($path, '/');
        if ($lastSlashPosition !== false) {
            $path = mb_substr($path, $lastSlashPosition + 1);
        }
        
        if ($path === false) {
            return $mimeType;
        }
        
        $name = rawurldecode($path);
        
        if (mb_stripos($name, 'js') !== false) {
            return 'application/javascript';
        }
        
        if (mb_stripos($name, 'css') !== false) {
            return 'text/css';
        }
        
        return $mimeType;
    }
    
    /**
     * Get request mime type (in lower case)
     * 
     * @return false|string
     */
    private function getRequestMimeType()
    {
        if (! isset($_SERVER['HTTP_ACCEPT'])) {
            return false;
        }
        
        if ($_SERVER['HTTP_ACCEPT'] === '') {
            return false;
        }
        
        $values = explode(',', $_SERVER['HTTP_ACCEPT']);
        
        $mimeType = reset($values);
        $mimeType = trim($mimeType);
        if ($mimeType === '') {
            return false;
        }
        
        return mb_strtolower($mimeType);
    }
    
    /**
     * Get path
     * 
     * @return string
     */
    private function getPath()
    {
        return $_SERVER['REQUEST_URI'];
    }

    /**
     * Send page
     * 
     * @param string $filename
     * @param string $path
     */
    private function sendPage($filename, $path)
    {
        $content = file_get_contents(Filesystem::stringToFilename($filename));
        
        $encodingConvertor = new Processor\EncodingConvertor(static::CONFIG_DIR . DIRECTORY_SEPARATOR . static::GLOBAL_CONFIG);
        $content = $encodingConvertor->process($content, $path);
        unset($encodingConvertor);
        
        $injectVariables = new Processor\InjectValiables(static::CONFIG_DIR . DIRECTORY_SEPARATOR . static::VARIABLE_CONFIG);
        $content = $injectVariables->process($content, $path);
        unset($injectVariables);
        
        $injectReplaces = new Processor\InjectReplaces(static::CONFIG_DIR . DIRECTORY_SEPARATOR . static::REPLACE_CONFIG);
        $content = $injectReplaces->process($content, $path);
        unset($injectReplaces);
        
        $injectRegexpReplaces = new Processor\InjectRegexpReplaces(static::CONFIG_DIR . DIRECTORY_SEPARATOR . static::REGREPLACE_CONFIG);
        $content = $injectRegexpReplaces->process($content, $path);
        unset($injectRegexpReplaces);
        
     
        
        echo $content;
    }
        
    /**
     * Send not found
     */
    private function sendNotFound()
    {
        header('HTTP/1.0 404 Not Found');
        readfile(Filesystem::stringToFilename(static::TEMPLATE_404));
    }
}
