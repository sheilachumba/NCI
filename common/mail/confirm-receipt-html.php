<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */

?>
<div class="verify-email">
    <p>Dear <?= Html::encode($Supplier->Name) ?>,</p>

    <p>Your application for registration as a supplier under the following categories has been received:</p>
    <ol>
        <?php foreach($OpenCategories as $OpenCat){ ?>
        <li><?=$OpenCat->Category."&nbsp;&nbsp;&nbsp;".$OpenCat->Category_Name ?></li>
        <?php } ?>
    </ol>
    <p>Below is a summary of the information that you have provided:</p>
    <table width="500px" border="1" cellpadding="5" cellspacing="5" style="border-collapse: collapse">
            <tr>
                <th style="text-align: left;" width="20%">Supplier Name</th>
                <td><?=$Supplier->Name ?></td>
            </tr>
            <tr>
                <th style="text-align: left;">Address</th>
                <td><?=$Supplier->Physical_Address ?><br><?=$Supplier->PostalAddress?></td>
            </tr>
            <tr>
                <th style="text-align: left;">Contacts</th>
                <td>Tel: <?=$Supplier->Telephone ?>, Email: <?=$Supplier->Email?></td>
            </tr>
            <tr>
                <th style="text-align: left;">Registration No.</th>
                <td><?=$Supplier->LicenseNo ?></td>
            </tr>  
            <tr>
                <th style="text-align: left;">PIN No.</th>
                <td><?= isset($Supplier->Control38->BusinessDirectorsCard[0]->KRA_PIN)? $Supplier->Control38->BusinessDirectorsCard[0]->KRA_PIN : '' ?></td>
            </tr>  
            <tr>
                <th style="text-align: left;">Supplier Type</th>
                <td><?=$Supplier->SupplierType ?></td>
            </tr>          
            <tr>
                <th style="text-align: left;">Ownership/Management Team</th>
                <td>
                    <ul>
                        <?php foreach($Personnel as $Person){ ?>
                        <li><?=$Person->DirectorName ?></li>
                        <?php } ?>
                    </ul>                
                </td>
            </tr>       
            <tr>
                <th style="text-align: left;">Documents Attached</th>
                <td>
                    <ul>
                        <?php foreach($DocumentsList as $Key => $Attached){ ?>
                            <li><?=$Attached->Description ?></li>
                        <?php } ?>
                    </ul>
                </td>
            </tr>            
    </table>
    <p>Our team will review the information provided and the documents attached and communicate the outcome to you.</p>
    <p>This is a system generated notification, direct all procurement correspondences to the email: prc@brand.ke</p>
    <p>Kind regards
        <br><b>Procurement Department</b>
        <br>NCI Kenya
         <br>P.O Box 30016 - 00100, G.P.O Nairobi
        <br>6th Floor, Landmark Plaza, Off Argwings Kodhek Road, Upperhill,
        <br>Nairobi, KE.
        <br>+254 795 012 568.
    </p>
</div>
