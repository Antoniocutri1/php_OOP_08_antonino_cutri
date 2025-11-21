<?php
require('Calculator.php');

class Reptangle{
    use Calculator;
    public $base;
    public $heigth;

    public function __construct($base, $heigth)
    {
        $this->base = $base;
        $this->heigth = $heigth;
    }

    public function area(){
        return $this->mul($this->base, $this->heigth);
    }

    public function perimeter(){
        $sum = $this->sum($this->base, $this->heigth);
        $perimeter = $this->mul($sum, 2);
        return $perimeter;
    }

    public function diagonal(){
        $base = $this->mul($this->base, $this->base);
        $heigth = $this->mul($this->heigth, $this->heigth);
        $sum = $this->sum($base, $heigth);
        $sqr = $this->sqr($sum);

        return $sqr;
    }
}