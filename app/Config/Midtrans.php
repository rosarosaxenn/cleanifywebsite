<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Midtrans extends BaseConfig
{
    public string $serverKey;
    public string $clientKey;
    public bool $isProduction;
    public bool $isSanitized;
    public bool $is3ds;

    public function __construct()
    {
        parent::__construct();
        $this->serverKey   = env('MIDTRANS_SERVER_KEY', '');
        $this->clientKey   = env('MIDTRANS_CLIENT_KEY', '');
        $this->isProduction = env('MIDTRANS_IS_PRODUCTION', false);
        $this->isSanitized = env('MIDTRANS_IS_SANITIZED', true);
        $this->is3ds       = env('MIDTRANS_IS_3DS', true);
    }
}