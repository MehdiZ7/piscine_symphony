<?php

class Text{
	private $strings;

	public function __construct($strings){
		$this->strings = $strings;
	}

	public function append($string){
		$this->strings[] = $string;
	}

	public function readData(){
		$html = '';
		foreach($this->strings as $string){
			$html .= '<p>' . $string . '</p>';
		}
		return $html;
	}
}
