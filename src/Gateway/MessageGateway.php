<?php
namespace App\Gateway;

class MessageGateway extends BasicTableGateway {
    protected string $table = "message";
    protected string $primary = "mekey";
}
?>
