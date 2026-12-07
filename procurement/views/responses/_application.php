<?php
/* @var $this yii\web\View */
use yii\helpers\Html;
use yii\grid\GridView;

$this->title = 'Tender Response';
$baseUrl = Yii::$app->request->baseUrl;
$this->params['breadcrumbs'][] = ['label'=>'My Applications','url'=>['/home/applications']];
$this->params['breadcrumbs'][] = $this->title;

?>
<section id="custom-listgroup">                    
    <div class="row match-height">
        <div class="col-lg-12 col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title text-uppercase">
                        Tender Response - #<?=$Response->Response_Id ?>
                        <a href="/supplierdata/profile" class="btn btn-danger pull-right">Exit</a>
                        <button style="margin-right:4px" type="button" class="btn btn-primary pull-right" data-toggle="modal" data-target="#myModal">
                        Upload Acceptance Letter
                    </button>
                    </h4>
                </div>
                <div class="card-content collapse show">
                    <div class="card-body">
                        <?php if (Yii::$app->session->hasFlash('success')){ ?>
                              <div class="alert alert-success alert-dismissable">
                                  <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                                  Success! <?= Yii::$app->session->getFlash('success') ?>
                              </div>
                        <?php } ?>

                        <?php if (Yii::$app->session->hasFlash('error')){ ?>
                          <div class="alert alert-danger alert-dismissable">
                              <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                              Error! 
                              <?= Yii::$app->session->getFlash('error') ?>
                          </div>
                        <?php } ?>
                        <h5>Tender Details</h5>
                        <table class="table table-bordered table-condensed">
                            <tr>
                                <th width="20%">Reference No.</th>
                                <td><?=$Tender->Document_No ?></td>
                            </tr>
                            <tr>
                                <td width="20%">Title</td>
                                <td><?=$Tender->Title ?></td>
                            </tr>
                            <tr>
                                <td width="20%">Closing Date</td>
                                <td>
                                    <?= isset($Tender->Closing_Date_Time) ? date('Y-m-d', strtotime($Tender->Closing_Date_Time)) : '' ?>
                                </td>
                            </tr>
                        </table>
                        <h5>Response</h5>
                        <table class="table">
                            <tr>
                                <th>#</th>
                                <th>Requirement</th>
                                <th>Response</th>
                                <th>Document No.</th>
                                <th>Supplier Comments</th>
                                <th>Action</th>
                            </tr>
                            <?php
                                if (isset($Response->Control10->Response_Lines)) {
                                    $count = 1;
                                    foreach ($Response->Control10->Response_Lines as $Line) {
                                        // Skip lines with Evaluation_Guide
                                        // if ($Line->Evaluation_Guide)continue;
                                        ?>                                
                                        <tr>
                                            <td><?= $count++ ?></td>
                                            <td><?= @$Line->Description ?></td>
                                            <td><?= @$Line->Response ?></td>
                                            <td><?= @$Line->Document_No ? @$Line->Document_No : '_' ?></td>
                                            <td><?= @$Line->Supplier_Comments ? @$Line->Supplier_Comments : '_' ?></td>
                                            <td width="15%">
                                                <?php if ($Line->Requires_Attachment) { ?>
                                                <a target="_blank" href="/responses/view-file?ref=<?= @$Line->Response_Header_No ?>&tenderno=<?= @$Line->Tender_No ?>&entryno=<?= @$Line->Entry_No?>">View File</a>
                                                <?php } ?>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                } else {
                                    echo "Response_Lines not found.";
                                }
                                ?>
                        </table>
                        <?php 
                            if (isset($Response->Control14->Financial_Response_Lines)) {
                            ?>
                                <h5>Financials (Prices Inclusive of Taxes)</h5>  
                                <table class="table table-striped table-condensed table-bordered">
                                    <tr>
                                        <th>#</th>
                                        <th>Description</th>
                                        <th>Unit of Measure</th>
                                        <th>Quantity</th>
                                        <th>Unit Price</th>
                                        <th>Total Amount</th>
                                    </tr>
                                    <?php
                                        $count = 1; 
                                        $Amount = 0;

                                        // Accessing Financial_Response_Lines correctly
                                        foreach ($Response->Control14->Financial_Response_Lines as $Line) { 
                                            $Amount += @$Line->Amount;
                                    ?>                                  
                                        <tr>
                                            <td><?= $count++ ?></td>
                                            <td><?= @$Line->Description ?></td>
                                            <td><?= @$Line->Unit_of_Measure ?></td>
                                            <td><?= @$Line->Quantity ?></td>
                                            <td><?= number_format(@$Line->Unit_Price, 2) ?></td>
                                            <th style="font-weight: 600;"><?= number_format(@$Line->Amount, 2) ?></th>             
                                        </tr>
                                    <?php } ?>
                                    <tr>
                                        <th style="font-weight: 600; text-align: center;" colspan="5">Total</th>
                                        <th style="font-weight: 600;"><?= number_format(@$Amount, 2) ?></th>
                                    </tr>
                                </table>
                            <?php 
                            } else {
                                echo "No financial response lines found.";
                            }
                            ?>
                            <h5>Bid Document</h5>
                            <p>Click on the link below to view/download bid document.</p>
                            <a href="view-download-bid-document?ref=<?= $Response->Response_Id ?>" >View/Download Bid Document</a>
                    </div>
                </div>
            </div>
        </div>                        
    </div>
</section>                
                <!-- Form wizard with vertical tabs section end -->

    <!-- END: Content-->
          <!-- The Modal -->
<div class="modal" id="myModal">
  <div class="modal-dialog">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header" style="background-color:#BC2127; color: white">
        <h4 class="modal-title">Tender Award Acceptance</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <!-- Modal body -->
      <form id="supplier-acceptance-uploads"  action="upload-acceptance-letter" method="POST" enctype="multipart/form-data">
      <div class="modal-body">
        <p>Please provides tender award response below:-</p>
        <div>
            <input type="radio" id="acceptTender" name="tenderStatus" value="accept" required />
            <label for="acceptTender">Accept Tender Award</label>
        </div>
        <div>
              <input type="radio" id="rejectTender" name="tenderStatus" value="reject" />
              <label for="rejectTender">Reject Tender Award</label>
            </div>
        <input form="supplier-acceptance-uploads"  class="form-control" type="file" name="UploadedAcceptanceLetter" required/>
        <input type="hidden" name="Response_Id" value="<?= $Response->Response_Id ?>" />
        <br>
        <a href="view-uploaded-acceptance-letter?ref=<?= $Response->Response_Id ?>" >View Uploaded File</a>
      </div>
      <!-- Modal footer -->
      <div class="modal-footer">
      <div class="form-group">
            <?= html::submitButton('Save',['class'=>'btn btn-success'])?>
            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
        </div>
      </div>
      </form>
    </div>
  </div>
</div>