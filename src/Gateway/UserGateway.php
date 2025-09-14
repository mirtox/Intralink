<?php
namespace src\Gateway;

class UserGateway extends BasicTableGateway {
    protected string $table = "users";
    protected string $primary = "ukey";
}
?>
