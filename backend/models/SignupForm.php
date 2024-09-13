<?php
namespace backend\models;

use Yii;
use yii\base\Model;
use backend\models\User;
//use yii\validators\CompareValidator;

/**
 * Signup form
 */
class SignupForm extends Model
{
    //public $username;
   // public $email;
    //public $password;
    //public $confirm_password;

    public $forgotpassword;
    public $password;
    public $confirmpassword;
    public $FirstName;
    public $MiddleName;
    public $LastName;
    public $Gender;
    public $Phone;
    public $Cell;
    public $Extension;
    public $Email;
    public $RecoveryPassword;
    
 

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            ['Email', 'trim'],
            ['Email', 'required'],
            ['Email', 'email'],
            ['Email', 'unique', 'targetClass' => '\backend\models\User', 'message' => 'This username has already been taken.'],
            ['Email', 'string', 'min' => 2, 'max' => 255],
            [['FirstName','MiddleName','LastName'],'string','max'=>45],
            ['Gender','string'],
            ['Cell','string'],
            [['FirstName', 'MiddleName', 'LastName', 'Gender', 'Cell', 'password'], 'required'],
           

            ['password', 'required'],
            ['password', 'string', 'min' => 6],
           

            ['confirmpassword','required'],
            ['confirmpassword','compare','compareAttribute'=>'password','message'=>'Passwords do not match, try again'],

        ];
    }

    /**
     * Signs user up.
     *
     * @return User|null the saved model or null if saving fails
     */
    public function signup()
    {
        // if (!$this->validate()) {
        //     return null;
        // }
        
        $user = new User();
        //$user->username = $this->Email;
        $user->FirstName = $this->FirstName;
        $user->MiddleName = $this->MiddleName;
        $user->LastName = $this->LastName;
        $user->Gender = $this->Gender;
        $user->Cell = $this->Cell;
        

        $user->Email = $this->Email;
        $user->setPassword($this->password);
        $user->generateAuthKey();
        return $user->save() ? $user : null;


        // {

        // }
        
        // // if ($user->save() &&  $this->sendEmail($user)){
        // if ($user->save() && $this->sendEmail($user)){

        //     return $user;
        // }
        // return null;
    }

    /**
     * Sends confirmation email to user
     * @param User $user user model to with email should be send
     * @return bool whether the email was sent
     */
    public function sendEmail()
    {
        $user = User::findOne([
          //  'status' => User::STATUS_ACTIVE,
            'Email' => strtolower($this->Email),
        ]);
        return Yii::$app
            ->mailer
            ->compose(
                ['html' => 'emailVerify-html', 'text' => 'emailVerify-text'],
                ['user' => $user]
            )
            ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->name . ' robot'])
            ->setTo($this->Email)
            ->setSubject('Account registration at ' . Yii::$app->name)
            ->send();
    }
}
