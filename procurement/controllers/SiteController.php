<?php
namespace procurement\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use procurement\models\LoginForm;
use procurement\models\SignupForm;
use procurement\models\User;
use procurement\models\PasswordResetRequestForm;
use procurement\models\ResetPasswordForm;
use yii\data\ArrayDataProvider;
use procurement\models\SupplyUser;
use procurement\models\ChangePass;
use procurement\models\validateAccount;

/**
 * Site controller
 */
class SiteController extends Controller
{
    public $layout = 'login';
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return 
        [
            'access' => [
                'class' => AccessControl::className(),
                'rules' => [
                    [
                        'actions' => ['verify-email', 'login', 'error', 'index','captcha','login','register','view','apply','about','reset-password', 'requestpasswordreset','validatetoken','tor','viewref'],
                        'allow' => true,
                    ],                    
                    [
                        'actions' => [],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'logout' => ['get'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction'
            ],
        ];
    }
    public function actionTest()
    {
        return Yii::$app
            ->mailer
            ->compose()
            ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->name . ' robot'])
            ->setTo('paulmburu034@gmail.com')
            ->setHtmlBody('Hello Pauls')
            ->setSubject('Account registration at ' . Yii::$app->name)
            ->send();
    }

    public function actionError()
    {
       $this->layout = 'main';
        if($error=Yii::app()->errorHandler->error)
            $this->render('error', $error);
    }
  
    public function actionLogin(){
        if (!Yii::$app->user->isGuest) {
            return $this->redirect(['home/dashboard']);
        }     
        $model = new LoginForm();        
        if ($model->load(Yii::$app->request->post())){
            if ($model->login()) {
                // return $this->redirect(['home/index']);
                return $this->redirect(['supplierdata/profile']);
            } else {
                Yii::$app->session->setFlash('error', "Incorrect username or password");
            }
            // if($model->login() and !empty(Yii::$app->user->identity->ApplicantId)){
            //     return $this->redirect(['home/index']); 
            // }else if ($model->login() and empty(Yii::$app->user->identity->ApplicantId)) {
            //     return $this->redirect(['supplierdata/profile']);
            // }
        }
        $model->password = '';
        return $this->render('login', ['model' => $model,]);
    }

    /**
     * Login d.
     *
     * @return string
     */
    public function actionIndex() {
        if (!Yii::$app->user->isGuest) {
            return $this->redirect(['home/dashboard']);
        }             
    
        $RfxList = $this->GetRfx(1);
        $DataArray = [];
        $Count = 1;
    
        foreach($RfxList as $Rfx){           
            $DataArray[] = [
                'id' => $Count++,           
                'No' => $Rfx['No'],
                'Title' => $Rfx['Title'],
                'StartDate' => date('d/m/Y h:i a', strtotime($Rfx['StartDate'])),
                'EndDate' => date('d/m/Y h:i a', strtotime($Rfx['EndDate'])),
                'Action' => '<a style="text-transform: none;" href="viewref?ref=' . $Rfx['No'] . '" class="btn btn-primary btn-sm">View</a>'
            ];
        }
    
        $tenderProvider = new ArrayDataProvider([
            'allModels' => $DataArray,
            'pagination' => [
                'pageSize' => 10, 
            ],
        ]);
    
        return $this->render('home', [
            'tenderProvider' => $tenderProvider,
        ]);
    }
    
    public function GetRfx($active){             
        $today = date('Y-m-d');
        $procurementmethodservice = Yii::$app->params['ServiceName']['procurementmethod'];        
        $service = Yii::$app->params['ServiceName']['ApprovedTenderList'];
        $filter = [
            'Closing_Date_Time'  => !date('Y-m-d'),
        ];
        $tenders = Yii::$app->navhelper->getData($service, $filter);
        $TENDER=[];         
        $tempFilter = [];
        
        foreach($tenders as $v){
            $procurementmethod_record = Yii::$app->navhelper->getData($procurementmethodservice,['Code'=>$v->Procument_Method]);
            if(@$v->Closing_Date_Time < $today || @$v->Advert_Start_Date > $today ) continue;
            if(in_array(@$v->Procument_Method, $tempFilter) && !$procurementmethod_record[0]->Use_Prequalified) continue;
            if(!$procurementmethod_record[0]->Use_Prequalified){
                $TENDER[]= [                    
                    'Key' => $v->Key,
                    'No' => $v->No,
                    'Title' => isset($v->Title)?$v->Title:'',
                    '',
                    // 'Status' => $v->Status,                    
                    'StartDate'=>isset($v->Advert_Start_Date)?$v->Advert_Start_Date:'',                
                    'EndDate'=>isset($v->Closing_Date_Time)?$v->Closing_Date_Time:'',
                ];
            }
        }
        return $TENDER;
    }
    
    public function actionViewref($ref)
    {
        if (!Yii::$app->user->isGuest) {
            return $this->redirect(['home/dashboard']);
        } 
        $service = Yii::$app->params['ServiceName']['QuotationsOnPortalCard'];
        $filter = array('No' => $ref);
        $navData=Yii::$app->navhelper->getData($service,$filter);
        $service = Yii::$app->params['ServiceName']['TenderEvaluationList'];
        $RequirementsFilter = array('No' => $ref);

        $list=Yii::$app->navhelper->getData($service, $RequirementsFilter);
        $service = Yii::$app->params['ServiceName']['FinancialResponseLines'];
       
        $DataArray=[];
        $Requirements=[];
        $financedata=[];
        $ClosingDate = '';
        //print_r($navData); exit;
        foreach($navData as $v) {
            //print_r($v); exit;    
            $ClosingDate = @$v->Closing_Date_Time;
            $DataArray[]= [                
                'Key' => $v->Key, 
                'No'=> @$v->No, 
                'Doc'=> @$v->Document_No,
                'Procurement_Method' => @$v->Procument_Method,
                'Title'=>isset($v->Title)?$v->Title:'',
                'Requisition_No'=>isset($v->Requisition_No)?$v->Requisition_No:0,
                'Procurement_Plan_No'=>isset($v->Procurement_Plan_No)?$v->Procurement_Plan_No:0,
                'Advert_Start_Date'=>isset($v->Advert_Start_Date)?$v->Advert_Start_Date:0,
                'Closing_Date'=>isset($v->Closing_Date_Time)?$v->Closing_Date_Time:'',
                'Creation_Date'=>isset($v->Creation_Date)?$v->Creation_Date:'',
                'TOR_File_Name'=>@$v->TOR_File_Name, 
            ];
        }    
        $Technical = array();
        $Mandatory = array();        
        foreach($list as $v){            
            if(@$v->Evaluation_Stage == 'MANDATORY'){
                $Mandatory[] = [                    
                    'Key' => $v->Key, 
                    'Document_Type' => @$v->Document_Type,
                    'Response_Answer_Type'=>isset($v->Response_Answer_Type)?$v->Response_Answer_Type:'',
                    'RFP_No'=>isset($v->RFP_No)?$v->RFP_No:'',
                    'Question'=>isset($v->Question)?$v->Question:'',
                    'Document_Type_Description'=>isset($v->Document_Type_Description)?$v->Document_Type_Description:'',
                    'Mandatory' => @$v->Evaluation_Stage,
                ];
            }  
            if(@$v->Evaluation_Stage == 'TECHNICAL'){
                $Technical[] = [                    
                    'Key' => $v->Key,
                    'Document_Type' => @$v->Document_Type,
                    'Response_Answer_Type'=>isset($v->Response_Answer_Type)?$v->Response_Answer_Type:'',
                    'RFP_No'=>isset($v->RFP_No)?$v->RFP_No:'',
                    'Question'=>isset($v->Question)?$v->Question:'',
                    'Document_Type_Description'=>isset($v->Document_Type_Description)?$v->Document_Type_Description:'',
                    'Mandatory' => @$v->Evaluation_Stage,
                ];
            }            
        }
        $financedata = @$navData[0]->Procurement_Request_Lines->Procurement_Request_Lines;        
        $headerProvider = new ArrayDataProvider([
            'allModels' => $DataArray,
            'pagination' => ['pageSize' => 10],
            'sort' => [
                'attributes' => ['No', 'Title'],
            ],
        ]);
              
        return $this->render('view_rfx',[
            'DataArray'=>$DataArray[0], 'headerProvider'=> $headerProvider, 'Technical'=> $Technical,
            'financedata'=>$financedata, 'Mandatory' => $Mandatory, 'ClosingDate' => $ClosingDate,
        ]);
    }
	
    public function actionView($id,$myService){
        $filter = ['No'=>$id];
        $NavData = null;
        switch ($myService) 
        {
            case 'DP':
                $service = Yii::$app->params['ServiceName']['DirectRFQ'];               
                $NavData = Yii::$app->navhelper->getData($service,$filter);               
                
                break;
            case 'RFQ':
                $service = Yii::$app->params['ServiceName']['Quotation'];
                $NavData = Yii::$app->navhelper->getData($service,$filter);
                
                break;
            case 'EOI':
                $service = Yii::$app->params['ServiceName']['RequestforEOI'];
                $NavData = Yii::$app->navhelper->getData($service,$filter);
                
                break;
            case 'TENDER':
                $service = Yii::$app->params['ServiceName']['ApprovedTenderCard'];
                $NavData = Yii::$app->navhelper->getData($service,$filter);

                break;
            case 'RFP':
                $service = Yii::$app->params['ServiceName']['RFPCard'];
                $NavData = Yii::$app->navhelper->getData($service,$filter);  
                             
                break;
            case 'PREQ':
                $service = Yii::$app->params['ServiceName']['RFPCard'];
                $NavData = Yii::$app->navhelper->getData($service,$filter);  
                           
                break;
            
            default:
                break;
        }
        
        $DataArray=[];
        $test = '';

        foreach($NavData as $v)
        {      
            $DataArray[]= [                
                'Key' => $v->Key,
                'Tender_No' => @$v->Document_No,
                'Title'=> @$v->Title,
                'Requisition_No'=>@$v->Requisition_No,                             
                'Description' => isset($v->Description)?$v->Description:'',
                'Start_Date' => date('d-m-Y', strtotime(@$v->Advert_Start_Date)),
                'Closing_Date'=>date('d-m-Y', strtotime(@$v->Closing_Date_Time)),         
            ];
            $test = isset($v->TOR_File_Name) ? $v->TOR_File_Name : '';
        }

        $Provider = new ArrayDataProvider([
        'allModels' => $DataArray,
        'pagination' => [
            'pageSize' => 10,
        ],
        'sort' => [
            //'attributes' => ['No', 'Title'],
        ],
        ]);       

        return $this->render('view_tender',['data'=>$DataArray,
            'Provider'=> $Provider,'id'=>$id, 'File_Link' => $test,
        ]);
    }
    public function actionTor($file){
        if (file_exists($file)) {
            return \Yii::$app->response->sendFile($file,basename($file),['inline'=>true]);
        }else{
            Yii::$app->session->setFlash('error', "Document not found");
            return $this->redirect(Yii::$app->request->referrer);
        }
    }
    /**
     * Logout action.
     *
     * @return string
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    public function actionAbout(){
        //$this->layout = 'external2';
        return $this->render('about');
    }

    public function actionVerifyEmail($token){
        $user = User::find()->where(array("auth_key" => $token, "status" => 0))->one();
        if ($user) {
            $user->status = $user::STATUS_ACTIVE;
            $user->DateUpdated = date('Y-m-d H:i:s');
            $user->save();
            Yii::$app->session->setFlash('success', 'Your account has been verified,please log in to proceed.');
        } else {
            Yii::$app->session->setFlash('error', 'Invalid URL,please recheck your email.If you are sure of the email,please try to reset your password for a new link');
        }
        return $this->redirect(['site/login']);
    }
    
    public function actionRegister(){
        $model = new SignupForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {            
            if ($user = $model->signup()) {
                if ($model->sendEmail()) {
                    Yii::$app->session->setFlash('success', 'Check your email for further instructions.');                    
                } 
                else {
                    Yii::$app->session->setFlash('error', 'Sorry, we are unable to send a verification email to the provided email address.');
                }
                return $this->redirect(['/site/login']);
            }
        }
        return $this->render('register', [
            'model' => $model,
        ]);
    }

    public function actionRequestpasswordreset(){
       $model = new PasswordResetRequestForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail()){                
                Yii::$app->session->setFlash('success', 'Check your email for further instructions.');
                return $this->goHome();//redirect to password reset form
                //return $this->redirect(['./site/reset-password']);
            } 
            else {
                Yii::$app->session->setFlash('error', 'Sorry, we are unable to reset password for the provided email address.');
            }
        }
        return $this->render('requestPasswordreset', [
            'model' => $model,
        ]);
    }

    public function actionResetPassword($token) {
        try {
            $model = new ResetPasswordForm($token);
        } catch (InvalidArgumentException $e) {
            throw new BadRequestHttpException($e->getMessage());
        }

        if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->resetPassword()) {
            Yii::$app->session->setFlash('success', 'New password saved.');
            return $this->goHome();
        }
        return $this->render('resetPassword', [
            'model' => $model,
        ]);
    }
}
