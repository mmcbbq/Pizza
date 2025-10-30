<?php

class Customer
{
    private string $lastname;
    private string $firstname;
    private string $address;

    /**
     * @param string $address
     * @param string $firstname
     * @param string $lastname
     */
    public function __construct( array $kunde)
    {
        $this->address = $kunde['adresse'];
        $this->firstname = $kunde['vorname'];
        $this->lastname = $kunde['nachname'];
    }

    public function getAddress(): string
    {
        return $this->address;
    }

    public function setAddress(string $address): void
    {
        $this->address = $address;
    }

    public function getFirstname(): string
    {
        return $this->firstname;
    }

    public function setFirstname(string $firstname): void
    {
        $this->firstname = $firstname;
    }

    public function getLastname(): string
    {
        return $this->lastname;
    }

    public function setLastname(string $lastname): void
    {
        $this->lastname = $lastname;
    }














    public function makeOrder(array $toppingList):Order
    {
        $order = new Order($this);
        foreach ($toppingList['data']['pizza'] as $toppings){
            $pizza = new Pizza($toppings);
            $order->addPizza($pizza);
        }

        return $order;
    }

}