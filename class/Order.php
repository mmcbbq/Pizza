<?php

class Order
{

    /**
     * @var Customer
     */
    private Customer $customer;
    /**
     * @var Pizza[]
     */
    private array $orderedPizzas = [];

    /**
     * @param Customer $customer
     */
    public function __construct(Customer $customer)
    {
        $this->customer = $customer;
    }


    public function addPizza(Pizza $pizza):void
    {

        $this->orderedPizzas[] = $pizza;
    }

    public function printReceipt():void
    {
        echo $this->customer->getFirstname().' '.$this->customer->getLastname(). "\n";
        echo $this->customer->getAddress()."\n";

        foreach ($this->orderedPizzas as $index=>$pizza){
            echo 'Nr.'.($index+1). ' ' ;
            $pizza->printInfo();
            echo "\n";

        }
        echo "Summe\t\t\t". $this->getSum(). 'Euro';


    }

    public function getSum():float
    {
        $bill = 0;

        foreach ($this->orderedPizzas as $pizza){
            $bill += $pizza->getPrice();
        }
        return $bill;
    }
}