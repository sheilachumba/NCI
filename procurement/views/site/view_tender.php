<?php
use yii\helpers\Html;
use yii\grid\GridView;
$this->title = 'Expression Of Interest';
$baseUrl = Yii::$app->request->baseUrl;
?>
<style>
.summary
{
	display:none!important;
}
</style>

        <?php if (Yii::$app->session->hasFlash('error')): ?>
            <div class="alert alert-danger alert-dismissable">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
            <h4><i class="icon fa fa-check"></i>Error!</h4>
            <?= Yii::$app->session->getFlash('error') ?>
            </div>
            <?php endif; ?>

            <?php if (Yii::$app->session->hasFlash('success')): ?>
            <div class="alert alert-success alert-dismissable">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
            <h4><i class="icon fa fa-check"></i>Success!</h4>
            <?= Yii::$app->session->getFlash('success') ?>
            </div>
            <?php endif; ?>
<section id="horizontal-form-layouts">
    <div class="row">
        <div class="container">
			<br><br>
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Tender Details</h4> 
                </div>
                <div class="card-content collpase show">
                    <div class="card-body"> 
						<div class="pull-right">
							<?= Html::a('View TOR',['/site/tor?file='.$File_Link.''],['class' => 'btn btn-danger', 'target'=>'_blank', 'name' => 'tor']) ?>
						</div>
						<span class="clearfix"></span>
                        
						<br>
                        <form class="form form-horizontal">
                            <div class="form-body">
                                <div class="">

                                    <?= GridView::widget([
                                        'dataProvider' => $Provider,
                                        'columns' => [
                                            ['class' => 'yii\grid\SerialColumn'],
                                            'Tender_No',
                                            'Title',
                                            //'Description',
                                            'Start_Date',
                                            'Closing_Date',
                                            //['class' => 'yii\grid\ActionColumn',
                                            //'headerOptions' => ['width' => '13%', 'style'=>'color:black; text-align:center'],
                                            // 'contentOptions' => ['style' => 'text-align:center'],
                                            // 'template' => '{view}',
                                            
                                        //],
                                        ],
                                    ]); 

                                    ?>
                                    
                                </div>                                                
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


             
                <!-- Form wizard with vertical tabs section end -->

    <!-- END: Content-->