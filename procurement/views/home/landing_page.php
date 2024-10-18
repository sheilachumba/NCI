<?php

/* @var $this yii\web\View */
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model frontend\models\Supplierdata */

$this->title = "TotalEnergies Procurement";

$baseUrl = Yii::$app->request->baseUrl;



?>
<!-- BEGIN: Content-->

<!-- Form wizard with number tabs section start -->
<!-- Custom Listgroups start -->
<section id="custom-listgroup">                        
    <div class="row match-height">
        <div class="col-lg-12 col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title text-uppercase">Welcome</h4>
                </div>
                <div class="card-content collapse show">
                    <div class="card-body">
                        <div id="card-header">
                          <h1></h1>
                        </div>
                        <div class="col-12">
                            <div class="row">
                                <div class="col-6">
                                    <p><b>Our Vision</b><br>Transform Kenya into a Top Global Brand</p>
                                    <p><b>Our Mission</b><br>Brand Kenya, Export Kenyan, Build Kenya</p>
                                    <p><b>Our Tagline</b><br>Inspiring Global Trade</p>
                                </div>
                                <div class="col-6">
                                    <!-- <img src="<?=$baseUrl;?>/images/crop-pic.jpg" style="width: 400px; height:266px;"> -->
                                </div>
                            </div>
                        </div>
                        
                                               
                    </div>
                </div>
            </div>
        </div>                        
    </div>
</section>                
<!-- Form wizard with vertical tabs section end -->

<!-- END: Content-->