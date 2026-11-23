<?php
namespace SocialRelay\Providers;

final class Bale extends BotMessageProvider
{
    protected const ID = 'bale';
    protected const API = 'Bale Bot API sendMessage';
    protected const SEND_MESSAGE_URL = 'https://tapi.bale.ai/bot%s/sendMessage';
}
