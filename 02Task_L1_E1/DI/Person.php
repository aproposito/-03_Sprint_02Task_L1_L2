<?php
declare(strict_types=1);

class Person
{
    private string $name;
    private HouseKey $houseKeys;
    private Wallet $wallet;
    private SmartPhone $smartPhone;
    private ?TransportCard $transportCard = null;

    public function __construct(string $name, HouseKey $houseKeys, Wallet $wallet, SmartPhone $smartPhone)
    {
        $this->name = $name;
        $this->houseKeys = $houseKeys;
        $this->wallet = $wallet;
        $this->smartPhone = $smartPhone;
    }
    public function setTransportCard(TransportCard $transportCard): void 
    {
    $this->transportCard = $transportCard;
    }

    public function leaveHome(VehicleKey $vehicleKey): string {
    $transport = ($this->transportCard !== null) ? "the transport card" : $vehicleKey->getKeys();
    return $this->name . " must take " . $this->houseKeys->getObjectKey() . ", " . $this->wallet->getObjectWallet(). 
    ", " . $this->smartPhone->getObjectPhone(). " and the " . $transport;
    }
}