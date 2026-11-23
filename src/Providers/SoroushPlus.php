<?php
namespace SocialRelay\Providers;

final class SoroushPlus extends BotMessageProvider
{
    protected const ID = 'soroushplus';
    protected const API = 'Soroush Plus Bot API sendMessage';
    protected const SEND_MESSAGE_URL = 'https://api.splus.ir/bot%s/sendMessage';
}
