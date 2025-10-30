<?php

class Pizza
{
    private array $toppings;
    private float $basePrice = 10;

    /**

     * @param array $toppings
     */
    public function __construct( array $toppings)
    {

        $this->toppings = $toppings;
    }


    public function getPrice():float
    {
        return $this->basePrice + count($this->toppings) * 1.00;
        
    }

    public function printInfo():void
    {
        $print = '';
        foreach ($this->toppings as $index => $topping){
            if (count($this->toppings) == $index+1){
                $sign = ' und';
            }elseif ($index === 0){
                $sign = "";
            }
            else{
                $sign = ',';
            }
            $print .= $sign.' '. $topping;
        }

        $print .="\t\t". $this->getPrice() ." Euro";
        echo $print;
    }

}