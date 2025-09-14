<?php
namespace src\Model;

use src\Gateway\UserGateway;
class User {
    private int $id;
    private string $username;
    private string $password;
    private string $email;
    private string $telephone;
    private int $classid;
    private ?string $acceptedAGB;
    private ?string $mfatoken;
    private ?string $profile_pic;

    public function getId(): int {
        return $this->id;
    }

    public function setUsername(string $username): void {
        $this->username = $username;
    }

    public function getUsername(): string {
        return $this->username;
    }

    public function setPassword(string $password): void {
        $hashedPass = password_hash($password, PASSWORD_DEFAULT);
        $this->password = $hashedPass;
    }

    public function getPassword(): string {
        return $this->password;
    }

    public function setEmail(string $email): void {
        $this->email = $email;
    }

    public function getEmail(): string {
        return $this->email;
    }

    public function setTelephone(string $telephone): void {
        $this->telephone = $telephone;
    }

    public function getTelephone(): string {
        return $this->telephone;
    }

    public function setClassId(int $classid): void {
        $this->classid = $classid;
    }

    public function getClassId(): int {
        return $this->classid;
    }

    public function setAcceptedAGB(?string $acceptedAGB): void {
        $this->acceptedAGB = $acceptedAGB;
    }

    public function getAcceptedAGB(): ?string {
        return $this->acceptedAGB;
    }

    public function setMfaToken(?string $mfatoken): void {
        $this->mfatoken = $mfatoken;
    }

    public function getMfaToken(): ?string {
        return $this->mfatoken;
    }

    public function setProfilePic(?string $profile_pic): void {
        $this->profile_pic = $profile_pic;
    }

    public function getProfilePic(): ?string {
        return $this->profile_pic;
    }

    public static function create(array $tmpUser): User{
        $user = new User();
        $user ->id = $tmpUser["id"];
        $user->username = $tmpUser["username"];
        $user->password = $tmpUser["password"];
        $user->email = $tmpUser["email"];
        $user->telephone = $tmpUser["telephone"];
        $user->classid = $tmpUser["classid"];
        $user->acceptedAGB = $tmpUser["acceptedAGB"];
        $user->mfatoken = $tmpUser["mfatoken"];
        $user->profile_pic = $tmpUser["profilePic"];
        return $user;
    }

    public static function findById(int $id): ?User {
        $gateway = new UserGateway();

        $tmpUser = $gateway->findById($id);
        $user = null;

        if( $tmpUser ) {
            $user = self::create($tmpUser);
        }
        return $user;
    }

    public function save() {
        $gateway = new UserGateway();
        if($this->id > 0){
            $gateway->update($this->id, $this->getAttributesAsAsiArray());
        } else {
            $this->id = $gateway->insert($this->getAttributesAsAsiArray());
        }
    }

    private function getAttributesAsAsiArray() : array {
        return [
            "username"=> $this->username,
            "password"=> $this->password,
            "email"=> $this->email,
            "telephone"=> $this->telephone,
            "classid"=> $this->classid,
            "acceptedAGB"=> $this->acceptedAGB,
            "mfatoken"=> $this->mfatoken
        ];
    }

}
?>
