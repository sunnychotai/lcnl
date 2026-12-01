<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Stripe extends BaseConfig
{
    public string $secretKey;
    public string $publishableKey;
    public string $webhookSecret;
    public string $lifePriceId;

    /** £35 one-off price on the "Chopda Pujan 2026" product. */
    public string $chopdaPriceId;

    /** £20 one-off price on the "Connexions – Singles Mix & Mingle 2026" product: boy tickets; quantity = tickets. */
    public string $connexionsPriceId;

    /** £15 one-off price on the "Connexions – Girl ticket (limited offer)" product: girl tickets. */
    public string $connexionsGirlPriceId;

    public function __construct()
    {
        parent::__construct();

        $this->secretKey = (string) env('stripe.secretKey', '');
        $this->publishableKey = (string) env('stripe.publishableKey', '');
        $this->webhookSecret = (string) env('stripe.webhookSecret', '');
        $this->lifePriceId = (string) env('stripe.lifePriceId', '');
        $this->chopdaPriceId = (string) env('stripe.chopdaPriceId', '');
        $this->connexionsPriceId = (string) env('stripe.connexionsPriceId', '');
        $this->connexionsGirlPriceId = (string) env('stripe.connexionsGirlPriceId', '');
    }
}
