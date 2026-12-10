<?php

class Elem{

	private const ALLOWED = [
		'meta', 'img', 'hr', 'br',
		'html', 'head', 'body', 'title',
		'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
		'p', 'span', 'div'
	];

	private const VOID = ['meta', 'img', 'br', 'hr'];

	private $element;
	private $content = [];

	public function __construct($element, $content = null){
		if (!in_array($element, self::ALLOWED, true)){
			throw new InvalidArgumentException("HTML tag not allowed: $element");
		}
		$this->element = $element;

		if ($content !== null){
			$this->content[] = $content;
		}
	}

	public function pushElement(Elem $child){
		$this->content[] = $child;
	}

	public function getHTML(){

		if (in_array($this->element, self::VOID, true)){
			return '<' . $this->element . '>';
		}

		$html = '<' . $this->element . '>';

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
