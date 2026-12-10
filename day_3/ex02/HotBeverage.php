<?php

class HotBeverage{
	protected $nom;
	protected $price;
	protected $resistance;

	public function getNom(){
		return  $this->nom;
	}

	public function getPrice(){
		return $this->price;
	}

	public function getResistance(){
		return $this->resistance;
	}
}
