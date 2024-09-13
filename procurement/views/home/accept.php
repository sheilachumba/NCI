
<?php

/* @var $this yii\web\View */
use yii\helpers\Html;
use yii\grid\GridView;

$this->title = "Successful Applications";
$baseUrl = Yii::$app->request->baseUrl;
$this->params['breadcrumbs'][] = $this->title;
?>
  
<!-- Form wizard with number tabs section start -->
<!-- Custom Listgroups start -->
    <?php if (Yii::$app->session->hasFlash('success')): ?>
        <div class="alert alert-success alert-dismissable">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
            <h4><i class="icon fa fa-check"></i>Success!</h4>
            <?= Yii::$app->session->getFlash('success') ?>
        </div>
    <?php endif; ?>

    <?php if (Yii::$app->session->hasFlash('error')): ?>
        <div class="alert alert-warning alert-dismissable">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
            <h4><i class="icon fa fa-check"></i>Error!</h4>
            <?= Yii::$app->session->getFlash('error') ?>
        </div>
    <?php endif; ?>
<section id="custom-listgroup">                    
    <div class="row match-height">
        <div class="col-lg-12 col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title text-uppercase">SUCCESSFUL APPLICATIONS</h4>
                </div>
                <div class="card-content collapse show">                    
                    <div class="card-body card-dashboard">
                        <div class="table-responsive">
                            <table class="table table-striped table-de" id="applist"></table>
                            <?=$this->registerJs(
                                "$(function(){
                                    $('#applist').DataTable({                                    
                                        data: $RfxList,
                                        columns: [
                                            { title: '#' },
                                            { title: 'Reference No.' },
                                            { title: 'Supplier ID' },
                                            { title: 'Supplier Name' },
                                            { title: 'Description' },
                                            { title: 'Bid Amount' },
                                            { title: 'Action', width: '30%'}
                                        ]
                                    });
                                });"); 
                            ?>
                        </div>
                        
                    </div>
                </div>               
            </div>
        </div>
    </div>
</section>                
<!-- Form wizard with vertical tabs section end -->

<!-- END: Content-->