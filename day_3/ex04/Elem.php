<?php

require_once __DIR__ . '/MyException.php';

class Elem{

	private const ALLOWED = [
		'meta', 'img', 'hr', 'br',
		'html', 'head', 'body', 'title',
		'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
		'p', 'span', 'div', 'table', 'tr',
		'th', 'td', 'ul', 'li', 'ol'
	];

	private const VOID = ['meta', 'img', 'br', 'hr'];

	private $element;
	private $content = [];
	private $attributes = [];

	public function __construct($element, $content = null, $attributes = []){
		if (!in_array($element, self::ALLOWED, true)){
			throw new MyException("HTML tag not allowed: $element");
		}
		$this->element = $element;
		$this->attributes = $attributes;

		if ($content !== null){
			$this->content[] = $content;
		}
	}

	private function renderAttributes(){
		$html = '';
		foreach ($this->attributes as $name => $value){
			$html .= ' ' . $name .'="' . htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8') . '"';
		}
		return $html;
	}

	public function pushElement(Elem $child){
		$this->content[] = $child;
	}

	public function getHTML(){

		$html = '<' . $this->element . $this->renderAttributes() . '>';

		if (in_array($this->element, self::VOID, true)){
			return $html;
		}

		foreach ($this->content as $content){
			if ($content instanceof Elem){
				$html .= $content->getHTML();
			} else {
				$html .= $content;
			}
		}
		$html .= '</' . $this->element . '>';
		return $html;
	}
}
