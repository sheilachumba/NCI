<?php

/* @var $this yii\web\View */
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\ActiveForm;

$this->title = 'Submit Application';
$baseUrl = Yii::$app->params['baseUrl'];
$count = 1;
// print '<pre>';
// print_r($Supplier); exit;

?>
   
<section id="basic-form-layouts" class=" ">
    <div class="card">
        <div class="card-header" style="background: #fff">              
            <h1 class="card-title">Business Profile</h1>
        </div>
        <div class="card-content collapse show">
            <div class="card-body">
                <?=$this->render('steps', ['active' => 'submit']) ?>
                <br><br>
                <br>
                <hr/>
                <p>Please see below the information that you have supplied. Verify that it is correct then check the confirmation box and submit your application for review</p>
                <div id="accordionWrap2" role="tablist" aria-multiselectable="true">
                    <div class="card collapse-icon accordion-icon-rotate left">
                        <div id="heading21" class="card-header">
                            <a style="text-transform: none;" data-toggle="collapse" href="#accordion21" aria-expanded="false" aria-controls="accordion21" class="card-title lead collapsed">Business Particulars</a>
                        </div>
                        <div id="accordion21" role="tabpanel" data-parent="#accordionWrap2" aria-labelledby="heading21" class="collapse" style="">
                            <div class="card-content">
                                <div class="card-body">
                                    <table class="table table-bordered table-striped">
                                        <tr>
                                            <th style="text-align: left;" width="20%">Supplier Name</th>
                                            <td><?=@$Supplier->Name ?></td>
                                        </tr>
                                        <tr>
                                            <th style="text-align: left;">Address</th>
                                            <td><?=@$Supplier->Physical_Address ?><br><?=@$Supplier->PostalAddress?></td>
                                        </tr>
                                        <tr>
                                            <th style="text-align: left;">Contacts</th>
                                            <td><b>Tel:</b> <?=@$Supplier->Telephone ?>, <b>Email: </b><?=@$Supplier->Email?></td>
                                        </tr>
                                        <tr>
                                            <th style="text-align: left;">Registration No.</th>
                                            <td><?=@$Supplier->LicenseNo ?></td>
                                        </tr> 
                                        <tr>
                                            <th style="text-align: left;">Supplier Type</th>
                                            <td><?=@$Supplier->SupplierType ?></td>
                                        </tr>
                                        <tr>
                                            <th style="text-align: left;">Nature of Business</th>
                                            <td><?=@$Supplier->NatureOfBusiness ?></td>
                                        </tr>
                                        <tr>
                                            <th style="text-align: left;">Form of Business Unit</th>
                                            <td><?=str_replace('_', ' ', @$Supplier->Form_Of_Business) ?></td>
                                        </tr>
                                        <tr>
                                            <th style="text-align: left;">Maximum Business Value</th>
                                            <td><?= @$Supplier->MaxBusinessValue ?></td>
                                        </tr>
                                        <tr>
                                            <th style="text-align: left;">Bank</th>
                                            <td><?= @$Supplier->Banker ?></td>
                                        </tr>
                                        <tr>
                                            <th style="text-align: left;">Bank Account</th>
                                            <td><?= @$Supplier->Bank_Account ?></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div id="heading22" class="card-header">
                            <a style="text-transform: none;" data-toggle="collapse" href="#accordion22" aria-expanded="false" aria-controls="accordion22" class="card-title lead collapsed">Directors/Partners Information</a>
                        </div>
                        <div id="accordion22" role="tabpanel" data-parent="#accordionWrap2" aria-labelledby="heading22" class="collapse" aria-expanded="false">
                            <div class="card-content">
                                <div class="card-body">
                                    <table class="table table-bordered table-striped">
                                        <tr>
                                            <th>Name</th>
                                            <th>Nationality</th>
                                            <th>ID/Passport Number</th>
                                            <th>TIN</th>
                                            <th>Role</th>
                                            <th>No. of Shares</th>
                                        </tr>
                                        <?php $relArray = ['Not Indicated', 'Proprietor', 'Partner', 'Director', 'Shareholder']; foreach($Personnel as $Person){ ?>
                                            <tr>
                                                <td><?=@$Person->DirectorName?></td>
                                                <td><?=@$Person->Nationality?></td>
                                                <td><?=@$Person->ID_Passport?></td>
                                                <td><?=@$Person->Tax_Registration_No?></td>
                                                <td><?=@$relArray[@$Person->Relationship]?></td>
                                                <td><?=@$Person->Shares?>%</td>
                                            </tr>
                                        <?php } ?>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div id="heading23" class="card-header">
                            <a style="text-transform: none;" data-toggle="collapse" href="#accordion23" aria-expanded="false" aria-controls="accordion23" class="card-title lead collapsed">Documents Attached</a>
                        </div>
                        <div id="accordion23" role="tabpanel" data-parent="#accordionWrap2" aria-labelledby="heading23" class="collapse" aria-expanded="false">
                            <div class="card-content">
                                <div class="card-body">
                                                                                        
                                <table class="table table-sm table-bordered table-stripped">
                                    <tr>
                                        <th width="5%">#</th>
                                        <th width="30%">Document Type</th>
                                        <th width="10%">Required</th>
                                        <th width="10%">Document</th>
                                    </tr>
                                        <?php foreach($DocumentsList as $Attached => $DocumentID){ 
                                            ?>
                                                <tr>
                                                    <td><?= $count++ ?></td>
                                                    <td>
                                                        <?php 
                                                        if (isset($DocumentID->Description)) {
                                                            echo htmlspecialchars($DocumentID->Description, ENT_QUOTES, 'UTF-8');
                                                        }
                                                        ?>
                                                    </td>  
                                                    <td style="color: <?= $DocumentID->Mandatory ? 'red' : 'inherit' ?>;">
                                                        <?= $DocumentID->Mandatory ? 'Mandatory' : 'Optional' ?>
                                                    </td>                                                          
                                                    <td>
                                                        <?= Html::a(@$DocumentID->File_Name , ['supplierdata/view-document', 'ref' => $DocumentID], ['target' => '_blank']) ?>
                                                    </td>
                                                </tr>
                                        <?php } ?>
                                </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php ActiveForm::begin(); ?>
                    <div class="form-group">
                    <?= Html::checkbox('iconcur', false, ['label' => 'I confirm that the information provided herein and the documents attached herewith are correct and accurate to the best of my knowledge.', 'required' => true]); ?>
                    </div>                        
                    <?=Html::a('Previous', 'documents', ['class' => 'btn btn-danger']) ?>
                    <?= Html::submitButton('Submit Application', ['class' => 'btn btn-primary']) ?>
                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</section>                              
<!-- Form wizard with vertical tabs section end -->
