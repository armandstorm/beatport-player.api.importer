<?php

namespace Service\Client;

use Symfony\Contracts\HttpClient\HttpClientInterface;

class TestClient
{
    public function __construct(
        private readonly HttpClientInterface $httpClient,
    )
    {}
}
