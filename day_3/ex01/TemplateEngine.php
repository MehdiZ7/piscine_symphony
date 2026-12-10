<?php

class TemplateEngine {
	public function createFile($fileName, Text $text)
	{
		$html  = "<!DOCTYPE html>\n";
		$html .= "<html lang=\"fr\">\n";
	$html .= "<head>\n";
	$html .= "<meta charset=\"UTF-8\">\n";
	$html .= "<title>Text</title>\n";
	$html .= "</head>\n";
	$html .= "<body>\n";

	$html .= $text->readData();

	$html .= "\n</body>\n";
	$html .= "</html>\n";

	file_put_contents(__DIR__ . '/' . $fileName, $html);
	}
}
