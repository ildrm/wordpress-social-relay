<?php
namespace SocialRelay\Providers;

final class Telegram extends BotMessageProvider
{
    protected const ID = 'telegram';
    protected const API = 'Bot API sendMessage';
    protected const SEND_MESSAGE_URL = 'https://api.telegram.org/bot%s/sendMessage';

    public function capabilities(): array
    {
        return parent::capabilities() + ['checked_at' => '2026-10-01'];
    }

    protected function message_result(array $data): array
    {
        if (($data['ok'] ?? null) === true && empty($data['result']['message_id'])) {
            return self::unknown();
        }
        return parent::message_result($data);
    }
}
