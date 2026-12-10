<?php

class TemplateEngine{
	private $elem;

	public function __construct(Elem $elem){
		$this->elem = $elem;
	}

	public function createFile($fileName){
		file_put_contents(__DIR__ . '/' . $fileName, $this->elem->getHTML());
	}
}
