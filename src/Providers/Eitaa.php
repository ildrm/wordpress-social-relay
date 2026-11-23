<?php
namespace SocialRelay\Providers;

final class Eitaa extends BotMessageProvider
{
    protected const ID = 'eitaa';
    protected const API = 'EitaaYar API sendMessage';
    protected const SEND_MESSAGE_URL = 'https://eitaayar.ir/api/%s/sendMessage';
}
