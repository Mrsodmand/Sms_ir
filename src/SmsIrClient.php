<?php

namespace SmsIr;

use Illuminate\Support\Facades\Http;
use SmsIr\Exceptions\SmsIrException;

class SmsIrClient
{
    protected array $config;
    protected ?string $token = null;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    protected function authHeader(): array
    {
        if ($this->config['secret_key']) {
            $this->token ??= $this->getToken();
            return ['Authorization' => "Bearer {$this->token}"];
        }

        return ['x-api-key' => $this->config['api_key']];
    }

    protected function getToken(): string
    {
        $res = Http::post(
            $this->config['base_url'].$this->config['endpoints']['token'],
            [
                'UserApiKey' => $this->config['api_key'],
                'SecretKey'  => $this->config['secret_key'],
            ]
        )->json();

        if (!($res['TokenKey'] ?? null)) {
            throw new SmsIrException('Auth failed');
        }

        return $res['TokenKey'];
    }

    public function send(string|array $mobiles, string $message): array
    {
        return $this->request(
            $this->config['endpoints']['send'],
            [
                'MobileNumbers' => (array)$mobiles,
                'MessageText'   => $message,
            ]
        );
    }

    public function sendPattern(string $mobile, string $template, array $params): array
    {
        return $this->request(
            $this->config['endpoints']['verify'],
            [
                'Mobile'     => $mobile,
                'TemplateId' => $template,
                'Parameters' => collect($params)->map(fn($v,$k)=>[
                    'Name'=>$k,'Value'=>$v
                ])->values()
            ]
        );
    }

    protected function request(string $uri, array $payload): array
    {
        $res = Http::retry(
            $this->config['retry'],
            200
        )->timeout(
            $this->config['timeout']
        )->withHeaders(
            $this->authHeader()
        )->post(
            $this->config['base_url'].$uri,
            $payload
        )->json();

        if (($res['IsSuccessful'] ?? true) === false) {
            throw new SmsIrException($res['Message'] ?? 'SMS failed');
        }

        return $res;
    }
}
