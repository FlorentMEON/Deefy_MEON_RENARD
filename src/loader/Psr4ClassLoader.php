<?php
declare(strict_types=1);

namespace loader;

class Psr4ClassLoader{
    public function __construct(private String $pre, private String $dir){}

    public function loadClass(String $className): void{
        $filename = $this->dir."/".str_replace("\\","/", substr($className, strlen($this->pre))).".php";
        if (is_file($filename)){
            require_once($filename);
        }
    }
    
    public function register(): void{
        spl_autoload_register( [$this, 'loadClass'] );
    }
}