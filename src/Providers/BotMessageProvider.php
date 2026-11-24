<?php
namespace SocialRelay\Providers;

abstract class BotMessageProvider extends AuthenticatedProvider
{
    protected const SURFACE = 'group_or_channel';
    protected const TEXT_LIMIT = 4096;
    protected const SEND_MESSAGE_URL = '';

    final protected function publish(array $connection, array $snapshot, string $token, string $idempotencyKey): array
    {
        $response = self::post_json(sprintf(static::SEND_MESSAGE_URL, $token), [
            'chat_id' => $connection['surface'],
            'text' => $snapshot['text'],
        ]);
        $result = self::publication_response($response);
        if (($result['code'] ?? '') === 'rate_limit') {
            $data = self::json($response);
            $result['retry_after'] = max($result['retry_after'], self::retry_after($data));
        }
        if (!$result['ok']) {
            return $result;
        }
        return $this->message_result(self::json($response));
    }

    protected function message_result(array $data): array
    {
        $ok = $data['ok'] ?? null;
        if ($ok === false) {
            $code = $data['error_code'] ?? null;
            if (in_array($code, [429, '429'], true)) {
                return ['ok' => false, 'code' => 'rate_limit', 'retry' => true, 'retry_after' => self::retry_after($data)];
            }
            return self::failure(in_array($code, [401, 403, '401', '403'], true) ? 'authentication' : 'rejected');
        }
        return $ok === true ? self::accepted($data['result']['message_id'] ?? null) : self::unknown();
    }

    private static function retry_after(array $data): int
    {
        $delay = $data['parameters']['retry_after'] ?? 0;
        return (is_int($delay) || is_string($delay)) && ctype_digit((string) $delay) ? min(86400, (int) $delay) : 0;
    }
}
