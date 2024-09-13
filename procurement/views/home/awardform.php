
<?php

/* @var $this yii\web\View */
use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;

$this->title = 'Action on Award';
$baseUrl = Yii::$app->request->baseUrl;
$this->params['breadcrumbs'][] = ['label'=>'Award List','url'=>['/home/successful-applications']];

$this->params['breadcrumbs'][] = $this->title;

?>

<!-- Form wizard with number tabs section start -->
<!-- Custom Listgroups start -->
<section id="custom-listgroup">                    
    <div class="row match-height">
        <div class="col-lg-12 col-md-12">
            <div class="card">
    			<div class="card-header">
    			 <h4><?=$this->title;?></h4>
    			</div>
    			<br>
                <div class="card-content collapse show">
                    <form class="form" action="./act" method="POST"  enctype="multipart/form-data">
                        <div class="card-body">
                            <?php if (Yii::$app->session->hasFlash('success')): ?>
                                <div class="alert alert-success alert-dismissable">
                                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                                    <h4><i class="icon fa fa-check"></i>Saved!</h4>
                                    <?= Yii::$app->session->getFlash('success') ?>
                                </div>
                            <?php endif; ?>

                            <?php if (Yii::$app->session->hasFlash('error')):  // display error message ?>
                              <div class="alert alert-danger alert-dismissable">
                                  <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                                  <h4><i class="icon fa fa-check"></i>Error!</h4>
                                  <?= Yii::$app->session->getFlash('error') ?>
                              </div>
                            <?php endif; ?>
                            <div class="row">                                
                               <div class="col">
                                    <div class="form-group">
                                        <label for="lv-start-date"><b> RFX No </b></label>
                                        <input style="color: black !important;" id="descripton" name="rfxno"  class="form-control input-group-lg header" width="150" value="<?=@$model[0]->RFX_No?>" readonly="readonly"/>
                                        <input type="hidden" name="line" value="<?=@$model[0]->Line_No?>"/>
                                    </div>
                                </div>
                                <div class="col">
                                    <label for="lv-start-date"><b> Supplier ID </b></label>
                                    <input style="color: black !important;" id="cost" name="cost"  class="form-control input-group-lg header" width="150" value="<?=@$model[0]->Supplier_ID?>" readonly="readonly"/>
                                </div>
                                <div class="col">
                                    <label for="lv-start-date"><b> Supplier Name </b></label>
                                    <input style="color: black !important;" id="ecost" name="ecost"  class="form-control input-group-lg header" width="150" value="<?=@$model[0]->Supplier_Name?>" readonly="readonly"/>
                                </div>
                            </div> 
                            <div class="row">                                
                               <div class="col">
                                    <div class="form-group">
                                        <label for="lv-start-date"><b> Title </b></label>
                                        <input style="color: black !important;" id="descripton" name="description"  class="form-control input-group-lg header" width="150" value="<?=@$model[0]->Title?>" readonly="readonly"/>
                                    </div>
                                </div>
                                <div class="col">
                                    <label for="lv-start-date"><b> Description </b></label>
                                    <input style="color: black !important;" id="cost" name="cost"  class="form-control input-group-lg header" width="150" value="<?=@$model[0]->Description?>" readonly="readonly"/>
                                </div>
                                <div class="col">
                                    <label for="lv-start-date"><b> Bid Amount </b></label>
                                    <input style="color: black !important;" id="ecost" name="ecost"  class="form-control input-group-lg header" width="150" value="<?=@$model[0]->Bid_Amount?>" readonly="readonly"/>
                                </div>
                            </div>                            
                            <div class="row">
                                <div class="col-4">
                                    <label for="description"> <b> Action on Award </b> </label><br>
                                    <select required class="form-control input-group-md"
                                        name="activitycode"
                                        id="activitycode"
                                        style="font-size: 13px !important;"
                                        data-validation="required"
                                        data-validation-error-msg="Please select Activity Code">
                                        <option value="" selected disabled> Select Action on Award </option>
                                        <option value="Accept"> Accept Award </option>
                                        <option value="Reject"> Reject Award </option>
                                    </select>
                                </div> 
                                <div class="col-4">
                                    <label for="attachment"><b>Attachment</b></label>
                                    <input type="file" name="UploadedDoc" required />
                                </div>                           
                            </div>
                            <!-- <div class="row"> -->
                                <div class="buttons-group float-right">                                
                                    <button style="clear: left;float: right !important;" type="submit" class="btn btn-success">
                                       Submit
                                    </button>
                                </div>
                            <!-- </div> -->                                                                                                  
                        </div>

                </form> 
                    </div>
                    <hr>
                </div>                                                                                                  
            </div>
                </div>
            </div>
        </div>                        
    </div>
</section>                
                <!-- Form wizard with vertical tabs section end -->

    <!-- END: Content-->