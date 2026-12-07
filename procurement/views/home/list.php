
<?php

/* @var $this yii\web\View */
use yii\helpers\Html;
use yii\grid\GridView;
// var_dump($Provider  );exit;

if ($active == 0) {
    $this->title = "Closed RFX ";
} else {
    $this->title = "Open RFX ";
}
$baseUrl = Yii::$app->request->baseUrl;
$this->params['breadcrumbs'][] = $this->title;
?>
<!-- Form wizard with number tabs section start -->
<!-- Custom Listgroups start -->
<section id="custom-listgroup">                    
    <div class="row match-height">
        <div class="col-lg-12 col-md-12" style="overflow-x: hidden">
            <div class="card">
                <div class="card-header">                   
                    <h4 class="card-title text-uppercase"><?=$this->title;?></h4>
                </div>
                <div>
                    <div class="card-body" style="overflow-x: hidden">
                        <?php if (Yii::$app->session->hasFlash('success')){ ?>
                            <div class="alert alert-success alert-dismissable">
                            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                            <h4><i class="icon fa fa-check"></i>Success</h4>
                            <?= Yii::$app->session->getFlash('success') ?>
                            </div>
                        <?php } ?>
                        <?php if (Yii::$app->session->hasFlash('error')){  // display error message ?>
                            <div class="alert alert-danger alert-dismissable">
                            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                            <h4><i class="icon fa fa-check"></i>Error! </h4>
                            <?= Yii::$app->session->getFlash('error') ?>
                            </div>
                        <?php } ?>
                        <table class="table table-striped table-condensed table-bordered" id="takataka"></table>
                        
                        <?=$this->registerJs(
                            "$(function(){
                                $('#takataka').DataTable({                                    
                                    data: $Provider,
                                    columns: [
                                        { title: '#' },
                                        // { title: 'Reference No.' },
                                        { title: 'Title' },
                                        { title: 'Starting Date' },
                                        { title: 'Closing Date' },
                                        // { title: 'Response Status' },
                                        { title: 'Action' }
                                    ],
                                    columnDefs: [
                                        { type: 'date-euro', targets: 3 }
                                    ]
                                });
                            });"); ?>
                    </div>
                </div>
            </div>
        </div>                        
    </div>
</section>                
                <!-- Form wizard with vertical tabs section end -->

    <!-- END: Content-->