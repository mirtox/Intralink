<?php
namespace App\Model;

class Chat {
    private int $id;
    private string $chatname;

    public function getId(): int {
        return $this->id;
    }

    public function setChatName(string $chatname): void {
        $this->chatname = $chatname;
    }

    public function getChatName(): string {
        return $this->chatname;
    }
}
?>
