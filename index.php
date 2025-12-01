<?php 
// phpinfo(); 
// echo 'hello ninja'; 
// class User {
// $username = 'Omolabake';
// $email = 'omolabake@mail.com';

// }

class User {
    public $username = 'Omolabake';
    private $email = 'omolabake@mail.com';

    public function addFriend() {
    return "$this->email added a new friend";
    }
    // public function __construct(){
    //     $this->userName = 'Tilda';
    //     $this->email = 'tilda@mail.com';
    // }

    //constructor
    public function __construct($username,$email){
        $this->username = $username;
        $this->email = $email;
    }

    //getter

    public function getEmail(){
        return $this->email;
    }
    // setter
    public function setEmail($email){
if(strpos($email, '@') > -1){
    $this->email = $email;
}
    }
}

class AdminUser extends User {
    public $level;
}

$userOne = new User('Mofe', 'mofe@mail.com');
$userTwo = new User('Tife', 'tife@mail.com');
$userThree = new AdminUser('Omolaade', 'omolaade@mail.com');

echo $userThree->username. '<br>';
echo $userThree->getEmail(). '<br>';

// $userOne = new User();
// $userTwo = new User();
 
// $userTwo->username = 'Bussyjay';
// $userTwo->email = 'bussyjay@mail.com';
// echo $userOne->setEmail('jasmine@mail.com '). '<br>';

echo $userOne->getEmail(). '<br>';
echo $userTwo->getEmail();

// echo $userOne->addFriend();

// echo $userOne->username. '<br>';
// echo $userOne->email. '<br>';
// echo $userOne->addFriend(). '<br>';

// echo $userTwo->username. '<br>';
// echo $userTwo->email. '<br>';
// echo $userTwo->addFriend(). '<br>';
// echo `The class is `.get_class($userTwo);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP OOP Tutorial </title>
</head>
<body>
    
</body>
</html>
