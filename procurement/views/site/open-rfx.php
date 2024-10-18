<?php
use yii\helpers\Html;
use yii\grid\GridView;
// var_dump($tenderProvider);exit;
?>


<section id="card-bordered-options">
    
    <div class="row">
        <div class="col-12 mt-0">
            <h1 class="text-center"><b>TotalEnergies EP Nigeria CPFA Suppliers Portal</b></h1>
			<hr>
            <p>Below is a listing of the available openings that you may be interested in. You will need to create an acount in order to apply or download documents.</p>
        </div>
    </div>
    <div class="card border-danger">
        <div class="card-header">
            <h4 class="card-title">Open Tenders</h4>
        </div>
        <div class="card-content collapse show">
                
        <div class="card-body">
    <?= GridView::widget([
        'dataProvider' => $tenderProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'], // Auto-incrementing index

            [
                'attribute' => 'No',
                'label' => 'Reference No.',
            ],
            [
                'attribute' => 'Title',
                'label' => 'Title',
            ],
            [
                'attribute' => 'StartDate',
                'label' => 'Starting Date',
                'format' => 'raw', // Optional: display in raw format
            ],
            [
                'attribute' => 'EndDate',
                'label' => 'Closing Date',
                'format' => 'raw', // Optional: display in raw format
            ],
            [
                'attribute' => 'Action',
                'label' => 'Action',
                'format' => 'raw', // Display as raw HTML for buttons
            ],
        ],
    ]); ?>
</div>
        </div>
    </div>
</section>



                                                            
                                                       