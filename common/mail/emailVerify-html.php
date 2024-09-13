<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */

$verifyLink = Yii::$app->urlManager->createAbsoluteUrl(['site/verify-email', 'token' => $user->auth_key]);
?>
<div class="verify-email">
    <p>Dear <?= Html::encode($user->FirstName) ?>,</p>

    <p>Thank you for expressing your interest to do work with the Kenya Export Promotion & Branding Agency.<br>Kindly  follow the link below to verify your email address:</p>

    <p><?= Html::a(Html::encode($verifyLink), $verifyLink) ?></p>
    <p>Kind regards
        <br><b>Human Resource Department</b>
        <br>Attain Enterprise Solutions Limited
        <!-- <br>1st and 16th Floor Anniversary Towers, University Way, -->
        <!-- <br>Upper Hill,Bishop Road, NSSF BULDING. -->
        <!-- <br>P.O. Box 40247 00100 GPO
        <br>Nairobi, Kenya <br>
        <br>Tel. +254 20 222 8534-8
        <br>Cellphone: +254 722 205 875 or 734 228 534
        <br>Fax: +254 20 222 8539 or 221 8013 -->
    </p>
</div>
