<?php
namespace App\Gateway;

class ChatGateway extends BasicTableGateway {
    protected string $table = "chats";
    protected string $primary = "chkey";
}
?>
