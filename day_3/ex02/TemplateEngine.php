<?php

class TemplateEngine{
	public function createFile(HotBeverage $text){
		$template = file_get_contents(__DIR__ . '/template.html');
		if ($template === false)
			return false;

		$reflection = new ReflectionClass($text);
		$replace = [];

		foreach ($reflection->getProperties() as $property){
			$name = $property->getName();
			$getter = "get" . ucfirst($name);

			if (method_exists($text, $getter)){
				$replace['{' . $name . '}'] = (string) $text->$getter();
			}
		}
		$html = strtr($template, $replace);
		$fileName = $reflection->getShortName() . '.html';
		file_put_contents(__DIR__ . '/' . $fileName, $html);
	}
}
