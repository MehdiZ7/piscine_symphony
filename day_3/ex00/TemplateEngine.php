<?php

class TemplateEngine {
	public function createFile($fileName, $templateName, $parameters)
	{
		$template = file_get_contents(__DIR__ . '/' . $templateName);
		if ($template === false){
			return false;
		}

		$replace = [];
		foreach ($parameters as $key => $value){
			$replace['{'. $key . '}'] = $value;
		}

		$html = strtr($template, $replace);

		file_put_contents(__DIR__ . '/' . $fileName, $html);
		return true;
	}
}
