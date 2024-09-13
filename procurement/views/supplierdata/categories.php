<?php

/* @var $this yii\web\View */
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use kartik\select2\Select2;

$this->title = 'Categories';
$baseUrl = Yii::$app->params['baseUrl'];
//var_dump($Selected).exit();
?>
<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js" type="text/javascript"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/css/select2.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/js/select2.min.js"></script>

<section id="basic-form-layouts" class="container ">
    <div class="row match-height">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header" style="background: #fff">              
                    <h1 class="card-title">Business Profile</h1>
                </div>
                <div class="card-content collapse show">
                    <div class="card-body">
                        <?=$this->render('steps', ['active' => 'categories']) ?>
                        <br><br>
                        <br>
                        <hr/>
                        <?php $form = ActiveForm::begin(); ?>
                        <div class="form-group"> <!-- <style="column-count: 12"> -->
                            <div class="col-6">
                                <label for="category"> Preq Category </label>
                                <select class="form-control input-group-md category"
                                    name="category"
                                    id="category"
                                    style="font-size: 13px !important;"
                                    data-validation="required"
                                    data-validation-error-msg="Please select Preq Category">
                                </select>
                                
                            </div>
                            <?php //Html::checkboxList('categories[]', $Selected, $CategoryOptions, ['class' => 'checkbox', 'required' => true, 'itemOptions' => ['disabled' => true],]); ?>
                        </div>
                            <?=Html::a('Previous', 'personnel', ['class' => 'btn btn-danger']) ?>
                            <?= Html::submitButton('Save', ['class' => 'btn btn-primary']) ?>                        
                            <?php if(count($Selected) > 0){
                                echo Html::a('Next', 'documents', ['class' => 'btn btn-success']);
                            }  ?>
                        <?php ActiveForm::end(); ?>
                    </div>
                    <hr/><!--Show user Categories-->
                    <h4><b> My Saved Preq Categories </b></h4>
                    <!---user Categories display------>
                    <table class="table table-column table-responsive">
                        <thead>
                            <tr style="border: 1px solid;">
                                <th style="border-right: 1px solid;"> Category </th>
                                <th style="border-right: 1px solid;"> Category Name</th>
                                <th style="border-right: 1px solid;"> Status</th>
                                <th style="border-right: 1px solid;"> Date</th>
                                <th style="border-right: 1px solid;"> Prequalification Period</th>
                                <th> Delete Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                if(is_array($Selected) && count($Selected)){
                                    foreach($Selected as $q){
                                        echo '<tr style="border: 1px solid;">
                                            <td style="border-right: 1px solid;">'.$q->Category.'</td>
                                            <td style="border-right: 1px solid;">'.$q->Category_Name.'</td>
                                            <td style="border-right: 1px solid;">'.$q->Status.'</td>
                                            <td style="border-right: 1px solid;">'.$q->Date.'</td>
                                            <td style="border-right: 1px solid;">'.$q->Prequalification_Period.'</td>
                                            <td>'.Html::a('Delete',['deletecategory','serial'=> $q->Key],['class'=>'btn btn-danger']).'</td></tr>';
                                    }

                                }else{
                                    print '<tr>
                                            <td colspan="6">You have not added any Preq Categories yet.</td>
                                        </tr>';
                                }  
                            ?>
                        </tbody>
                    </table>
                    <!--end display of user qualifications ---->
                </div>
            </div>
        </div>
    </div>
</section>
    <script>
        urlforcategory = '/supplierdata/getcategory';
        category = $('#category');
        function getcategory(url,dropdown)
        {
            dropdown.append('<option selected="true" disabled>Select a Preq Category </option>'); 
            $.getJSON(url, function (data,e) {
                $.each(data, function (key, entry) {
                    var activity = $('.activity').val();
                    if(entry.Code == activity ){
                        dropdown.append($('<option id="itemId'+ entry.Code+'" selected="selected"></option>').attr('value', entry.Code).text(entry.Code+' | '+entry.Description));
                        return true;
                    }
                    dropdown.append($('<option id="itemId'+ entry.Code+'"></option>').attr('value', entry.Code).text(entry.Code+' | '+entry.Description));
                })
            });
            dropdown.select2();
        }
        $(document).ready(function(){
            getcategory(urlforcategory, category);
        });
    </script>                              
<!-- Form wizard with vertical tabs section end -->
