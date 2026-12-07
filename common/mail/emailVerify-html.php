<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */

$verifyLink = Yii::$app->urlManager->createAbsoluteUrl(['site/verify-email', 'token' => $user->auth_key]);
?>
<div class="verify-email">
    <p>Dear <?= Html::encode($user->FirstName) ?>,</p>

    <p>Thank you for expressing your interest to do work with the NCI Kenya.<br>Kindly  follow the link below to verify your email address:</p>

    <p><?= Html::a(Html::encode($verifyLink), $verifyLink) ?></p>
    <p>Kind regards
        <br><b>Procurement Department</b>
        <br>NCI Kenya
        <!-- <br>1st and 16th Floor Anniversary Towers, University Way, -->
        <!-- <br>Upper Hill,Bishop Road, NSSF BULDING. -->
         <br>P.O Box 30016 - 00100, G.P.O Nairobi
        <br>6th Floor, Landmark Plaza, Off Argwings Kodhek Road, Upperhill, <br>
        <br>Nairobi, KE.
        <br>+254 795 012 568.
    </p>
    




</div>
