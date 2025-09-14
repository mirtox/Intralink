<?php
namespace App\Gateway;

class ClassGateway extends BasicTableGateway {
    protected string $table = "class";
    protected string $primary = "clkey";
}
?>
