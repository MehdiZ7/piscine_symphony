<?php

class Tea extends HotBeverage{
	private $description = "Big cup of green tea";
	private $comment = "carrefull, it's hot";

	public function __construct(){
		$this->nom = "Tea";
		$this->price = 3.5;
		$this->resistance = 2.5;
	}

	public function getDescription(){
		return $this->description;
	}

	public function getComment(){
		return $this->comment;
	}
}
