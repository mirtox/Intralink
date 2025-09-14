<?php
namespace App\Model;

class Message {
    private int $id;
    private int $userid;
    private int $chatid;
    private string $senddate;
    private string $sendtime;
    private string $content;

    public function getId(): int {
        return $this->id;
    }

    public function setUserId(int $userid): void {
        $this->userid = $userid;
    }

    public function getUserId(): int {
        return $this->userid;
    }

    public function setChatId(int $chatid): void {
        $this->chatid = $chatid;
    }

    public function getChatId(): int {
        return $this->chatid;
    }

    public function setSendDate(string $senddate): void {
        $this->senddate = $senddate;
    }

    public function getSendDate(): string {
        return $this->senddate;
    }

    public function setSendTime(string $sendtime): void {
        $this->sendtime = $sendtime;
    }

    public function getSendTime(): string {
        return $this->sendtime;
    }

    public function setContent(string $content): void {
        $this->content = $content;
    }

    public function getContent(): string {
        return $this->content;
    }
}
?>
