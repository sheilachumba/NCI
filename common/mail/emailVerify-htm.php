<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */

$verifyLink = Yii::$app->urlManager->createAbsoluteUrl(['site/verify-email', 'token' => $user->auth_key]);
?>
<div class="verify-email">
    <p>Dear <?= Html::encode($user->FirstName) ?>,</p>

    <p>Thank you for expressing your interest in working with TotalEnergies EP Nigeria CPFA.<br>Kindly  follow the link below to verify your email address:</p>

    <p><?= Html::a(Html::encode($verifyLink), $verifyLink) ?></p>
    <p>This is a system-generated notification. For all procurement-related correspondences, please direct your emails to: prc@totalenergies.ng</p>
    <p>Kind regards
        <br><b>Procurement Department</b>
        <br>TotalEnergies EP Nigeria CPFA</b>
    </p>
</div>