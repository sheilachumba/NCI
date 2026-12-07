

<?php

/* @var $this yii\web\View */
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\ActiveForm;

$this->title = 'Application Documents';
$baseUrl = Yii::$app->params['baseUrl'];
$count = 0;
?>
   
<section id="basic-form-layouts" class="">
    <div class="row match-height">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header" style="background: #fff">              
                    <h1 class="card-title">Business Profile</h1>
                </div>
                <div class="card-content collapse show">
                <div class="card-body">
    <?=$this->render('steps', ['active' => 'docs']) ?>
    <br><br>
    <br>
    <hr/>    
    <p>Please attach the following documents to continue:</p>
    <?php $form = ActiveForm::begin(['action' => ['supplierdata/documents'], 'options' => ['enctype' => 'multipart/form-data']]); ?>
    <table class="table table-sm">
        <tr>
            <th width="5%">#</th>
            <th width="30%">Document Type</th>
            <th width="10%">Required</th>
            <th width="10%">Attachment Area</th>
            <th width="20%">View Document</th>
        </tr>
        <?php 
        $count = 0; // Initialize count
        foreach ($DocumentsList as $DocumentID => $Document) {
            $count++; 
            $hasExistingDocument = false;

            // Check for existing documents in SupplierDocuments
            foreach ($SupplierDocuments as $Doc) {
                if (isset($Doc->Document_Type) && $Doc->Document_Type === $DocumentID && !empty($Doc->File_Name)) {
                    $hasExistingDocument = true;
                    break;
                }
            }
            ?>
            <tr>
                <td><?= $count ?></td>
                <td><?= $Document['name'] ?></td>
                <td style="color: <?= $Document['mandatory'] ? 'red' : 'inherit' ?>;">
                    <?= $Document['mandatory'] ? 'Mandatory' : 'Optional' ?>
                </td>
                <td>
                    <input type="file" accept=".pdf" name="<?= $DocumentID ?>[file]" 
                        <?= ($hasExistingDocument || !$Document['mandatory']) ? '' : 'required' ?> />
                </td>
                <td>
                    <?php 
                    foreach ($SupplierDocuments as $Doc) {
                        if (isset($Doc->Document_Type) && $Doc->Document_Type === $DocumentID) { 
                            echo Html::a(@$Doc->File_Name, ['supplierdata/view-document', 'ref' => $Doc->Document_Type], ['target' => '_blank']) . '<br>';
                        }
                    }
                    ?>
                </td>
                <?= Html::input('hidden', $DocumentID . '[id]', $Document['id'], ['class' => 'form-control']) ?>       
                <?= Html::input('hidden', $DocumentID . '[name]', $Document['name'], ['class' => 'form-control']) ?>       
            </tr>
        <?php } ?>
    </table>
    <?= Html::a('Previous', 'categories', ['class' => 'btn btn-danger']) ?>
    <?= Html::submitButton('Next', ['class' => 'btn btn-primary']) ?>
    <?php ActiveForm::end(); ?>
</div>

                </div>
            </div>
        </div>
    </div>
</section>                              
<!-- Form wizard with vertical tabs section end -->
