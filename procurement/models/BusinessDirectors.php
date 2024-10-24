<?php
namespace procurement\models;

use Yii;
use yii\base\Model;

/**
 * Login form
 */
class BusinessDirectors extends Model 
{
    public $Key;
    public $No;
    public $DirectorName;
    public $Nationality;
    public $Citizenship;
    public $Shares;
    public $ID_Passport;
    public $Relationship;
    public $Tax_Registration_No;
    public $Line_No;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['DirectorName', 'Nationality', 'ID_Passport', 'Tax_Registration_No'], 'required'],
            [['DirectorName', 'Key', 'No', 'Nationality', 'Citizenship', 'Tax_Registration_No', 'ID_Passport'], 'string'],
            [['Shares', 'Relationship', 'Line_No'], 'integer'],
            // ['Tax_Registration_No', 'match', 'pattern' => '/^[A-Z]{1}\d{9}[A-Z]{1}$/'],
        ];
    }

    public function getRelationship(){
        $relArray = ['Not Indicated', 'Proprietor', 'Partner', 'Director', 'Shareholder'];
        return $relArray[(int)$this->Relationship];
    }

    /**
     * Validates the password.
     * This method serves as the inline validation for password.
     *
     * @param string $attribute the attribute currently being validated
     * @param array $params the additional name-value pairs given in the rule
     */
   
}
