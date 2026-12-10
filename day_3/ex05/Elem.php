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

	private function isValid(){
		switch ($this->element) {
	case 'html':
		$children = array_values($this->content);
		if (count($children) !== 2) return false;
		if (!($children[0] instanceof Elem) || $children[0]->element !== 'head') return false;
		if (!($children[1] instanceof Elem) || $children[1]->element !== 'body') return false;
		break;

	case 'head':
		$titles = 0;
		$metas = 0;
		foreach ($this->content as $child) {
			if (!($child instanceof Elem)) return false;
			if ($child->element === 'title') $titles++;
			if ($child->element === 'meta' && array_key_exists('charset', $child->attributes)) $metas++;
		}
		if ($titles !== 1 || $metas !== 1) return false;
		break;

	case 'p':
		foreach ($this->content as $child) {
			if ($child instanceof Elem) return false;
		}
		break;

	case 'table':
		foreach ($this->content as $child) {
			if (!($child instanceof Elem) || $child->element !== 'tr') return false;
		}
		break;

	case 'tr':
		foreach ($this->content as $child) {
			if (!($child instanceof Elem) || !in_array($child->element, ['th', 'td'], true)) return false;
		}
		break;

	case 'ul':
	case 'ol':
		foreach ($this->content as $child) {
			if (!($child instanceof Elem) || $child->element !== 'li') return false;
		}
		break;
}

foreach ($this->content as $child) {
	if ($child instanceof Elem && !$child->isValid()) return false;
}

return true;
}

	public function validPage(){
		if ($this->element !== 'html'){
			return false;
		}
		return $this->isValid();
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
