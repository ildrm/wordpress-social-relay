<?php
namespace SocialRelay\Providers;

final class Rubika extends BotMessageProvider
{
    protected const ID = 'rubika';
    protected const API = 'Rubika Bot API v3 sendMessage';
    protected const SEND_MESSAGE_URL = 'https://botapi.rubika.ir/v3/%s/sendMessage';

    protected function message_result(array $data): array
    {
        return match ($data['status'] ?? null) {
            'OK' => self::accepted($data['data']['message_id'] ?? null),
            'INVALID_AUTH' => self::failure('authentication'),
            'INVALID_INPUT', 'NOT_FOUND', 'FORBIDDEN' => self::failure('rejected'),
            default => self::unknown(),
        };
    }
}
