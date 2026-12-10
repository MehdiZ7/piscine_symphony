<?php

class Coffee extends HotBeverage{
	private $description = "One hot coffee";
	private $comment = "Small and punchy";

	public function __construct(){
		$this->nom = "coffee";
		$this->price = 2.5;
		$this->resistance = 5;
	}

	public function getDescription(){
		return $this->description;
	}

	public function getComment(){
		return $this->comment;
	}
}
