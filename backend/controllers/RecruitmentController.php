<?php

namespace backend\controllers;

use Yii;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\web\UploadedFile;
use common\models\LoginForm;
use backend\models\Services;
use backend\models\Recruitment;
use backend\models\Qualification;
use backend\models\Experience;
use backend\models\Referee;
use backend\models\Attachment;
use backend\models\Comment;
use backend\models\User;
use backend\models\Hruser;
use yii\base\NotSupportedException;
use yii\helpers\Html;
use yii\data\ArrayDataProvider;

use Office365\PHP\Client\Runtime\Auth\NetworkCredentialContext;
use Office365\PHP\Client\SharePoint\ClientContext;
use Office365\PHP\Client\Runtime\Auth\AuthenticationContext;
use Office365\PHP\Client\Runtime\Utilities\RequestOptions;

use Office365\PHP\Client\SharePoint\ListCreationInformation;
use Office365\PHP\Client\SharePoint\SPList;
use Office365\PHP\Client\SharePoint\Web;

/**
 * Site controller
 */
class RecruitmentController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'rules' => [
                    [
                        'actions' => ['login', 'error', 'test', 'register', 'registeruser', 'vacancies', 'internships', 'jobcard'],
                        'allow' => true,
                    ],
                    [
                        'actions' => ['logout', 'user', 'general', 'communication', 'qualifications', 'experience',
                            'attachments', 'referee', 'comments', 'educationlevels', 'academicgrades', 'academiccerts', 'rneeds', 'apply', 'countries', 'ethnic', 'jobcard', 'profile', 'jobapplication', 'applications', 'updategeneral', 'viewdoc', 'purgedoc', 'deletecomment', 'deletereferee', 'deleteexperience', 'deletequalification', 'general', 'index', 'success', 'help', 'mandatorydocs', 'counties', 'subcounties', 'Sendmail','getdocname'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                    [
                        'actions' => ['communication', 'qualifications', 'experience',
                            'attachments', 'referee', 'comments', 'educationlevels', 'academicgrades', 'academiccerts', 'rneeds', 'vacancies', 'internships', 'countries', 'ethnic', 'jobcard', 'index', 'help', 'vacancytest'],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    //'logout' => ['post'],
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
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */


    public function actionIndex()
    {
        if (isset($_GET['create'])) {
            $countries = json_decode($this->actionCountries());
            $ethnic = json_decode($this->actionEthnic());
            $levels = json_decode($this->actionEducationlevels());
            $grades = json_decode($this->actionAcademicgrades());
            $certificates = json_decode($this->actionAcademiccerts());
            $model = new Recruitment();
            $modelq = new Qualification();
            $modelexperience = new Experience();
            $referee = new Referee();
            $attachment = new Attachment();
            $comment = new Comment();
            $model->Citizenship = 'KENYA';
            return $this->render('_general', [
                'countries' => $countries,
                'ethnic' => $ethnic,
                'levels' => $levels,
                'grades' => $grades,
                'certs' => $certificates,
                'model' => $model,//applicant
                'modelqualification' => $modelq,
                'modelexperience' => $modelexperience,
                'modelreferee' => $referee,
                'modelattachment' => $attachment,
                'modelcomment' => $comment,
            ]);

        }

        return $this->redirect(['vacancies']);
    }

    public function actionUpdategeneral()
    {
        $service = Yii::$app->params['ServiceName']['Applicant_Card'];
        $filter = ['No' => Yii::$app->user->identity->ApplicantId];
        $countries = json_decode($this->actionCountries());
        $ethnic = json_decode($this->actionEthnic());
        $model = new Recruitment();
        $datamodel = Yii::$app->navhelper->getData($service, $filter);
        
        
        if (Yii::$app->request->post('Recruitment')) {
            $result = Yii::$app->navhelper->updateData($service, $_POST['Recruitment']);
            if (is_object($result)) {

                Yii::$app->session->setFlash('success', " General Information Updated Successfully .");
                //return json_encode($update);
            } else {
                Yii::$app->session->setFlash('error', "Error Saving Applicant General Information :" . $result);
                
            }
            return $this->redirect(Yii::$app->request->referrer);
            
        }
        // if (Yii::$app->recruitment->hasprofile()) {
        //     foreach ($datamodel[0] as $key => $val) {
        //         if (!is_object($val)) {
        //             //print $val.'<br>';
                    
        //             $model->$key = $val;
                    
        //         }
        //     }
        // }


        return $this->render('_updategeneral', [
            'model' => $model,
            'datamodel' => $datamodel[0],
            'update' => 1,
            'countries' => $countries,
            'ethnic' => $ethnic,
        ]);
    }

    /*public function actionVacancies($closed = 0)
    {
        if (Yii::$app->user->isGuest) {
            $this->layout = 'guesttest';
        }
        $jobs = json_decode($this->actionRneeds($closed));
        // var_dump($jobs);exit;
        $model = [];
        $id = 0;

        if (is_array($jobs)) {
            foreach ($jobs as $job) {
                ++$id;
                $model[] = [

                    'Key' => $job->Key,
                    'id' => $id,
                    'No' => $job->No,
                    'Job_ID' => isset($job->Job_ID) ? $job->Job_ID : 'Not Set',
                    'Date' => isset($job->Date) ? $job->Date : 'Not Set',
                    'Description' => isset($job->Description) ? $job->Description : 'Not Set',
                    'Global_Dimension_1_Code' => isset($job->Global_Dimension_1_Code) ? $job->Global_Dimension_1_Code : 'Not Set',
                    'Reason_for_Recruitment' => isset($job->Reason_for_Recruitment) ? $job->Reason_for_Recruitment : 'Not Set',
                    'Requested_By' => isset($job->Requested_By) ? $job->Requested_By : 'Not Set',
                    'Type' => isset($job->Job_ID) ? $job->Job_ID : 'Not Set',
                    'Expected_Reporting_Date' => isset($job->Expected_Reporting_Date) ? $job->Expected_Reporting_Date : 'Not Set',
                    'Status' => isset($job->Status) ? $job->Status : 'Not Set',
                    'Start Date' => isset($job->Start_Date) ? $job->Start_Date : 'Not Set',
                    'Application Deadline' => isset($job->End_Date) ? date('d/m/Y', strtotime($job->End_Date)) : 'Not Set',
                ];
            }
        }

        $vacanciesProvider = new ArrayDataProvider([
            'allModels' => $model,
            'pagination' => [
                'pageSize' => 10,
            ],
            'sort' => [
                'attributes' => ['No', 'Description', 'Type', 'Application Deadline'],
            ],
        ]);

        return $this->render('vacancies', [
            'jobs' => $jobs,
            'provider' => $vacanciesProvider,
        ]);
    }*/
    public function actionVacancies($closed = 0)
{
    if (Yii::$app->user->isGuest) {
        $this->layout = 'guesttest';
    }

    $jobs = json_decode($this->actionRneeds($closed));
    $model = [];
    $id = 0;

    $currentDate = date('Y-m-d'); 

    if (is_array($jobs)) {
        foreach ($jobs as $job) {
            $jobEndDate = isset($job->End_Date) ? date('Y-m-d', strtotime($job->End_Date)) : null;
            
            if (($closed == 0 && $jobEndDate >= $currentDate) || ($closed == 1 && $jobEndDate < $currentDate)) {
                ++$id;
                $model[] = [
                    'Key' => $job->Key,
                    'id' => $id,
                    'No' => $job->No,
                    'Job_ID' => isset($job->Job_ID) ? $job->Job_ID : 'Not Set',
                    'Date' => isset($job->Date) ? $job->Date : 'Not Set',
                    'Description' => isset($job->Description) ? $job->Description : 'Not Set',
                    'Global_Dimension_1_Code' => isset($job->Global_Dimension_1_Code) ? $job->Global_Dimension_1_Code : 'Not Set',
                    'Reason_for_Recruitment' => isset($job->Reason_for_Recruitment) ? $job->Reason_for_Recruitment : 'Not Set',
                    'Requested_By' => isset($job->Requested_By) ? $job->Requested_By : 'Not Set',
                    'Type' => isset($job->Job_ID) ? $job->Job_ID : 'Not Set',
                    'Expected_Reporting_Date' => isset($job->Expected_Reporting_Date) ? $job->Expected_Reporting_Date : 'Not Set',
                    'Status' => isset($job->Status) ? $job->Status : 'Not Set',
                    'Start Date' => isset($job->Start_Date) ? $job->Start_Date : 'Not Set',
                    'Application Deadline' => isset($job->End_Date) ? date('d/m/Y', strtotime($job->End_Date)) : 'Not Set',
                ];
            }
        }
    }

    $vacanciesProvider = new ArrayDataProvider([
        'allModels' => $model,
        'pagination' => [
            'pageSize' => 10,
        ],
        'sort' => [
            'attributes' => ['No', 'Description', 'Type', 'Application Deadline'],
        ],
    ]);

    return $this->render('vacancies', [
        'jobs' => $jobs,
        'provider' => $vacanciesProvider,
    ]);
}



    public function actionVacancytest()
    {
        /*if(Yii::$app->user->isGuest){
            $this->layout = 'guest';
        }*/
        $this->layout = 'guesttest';
        $jobs = json_decode($this->actionRneeds());
        $model = [];
        $id = 0;
        foreach ($jobs as $job) {
            ++$id;
            $model[] = [

                'Key' => $job->Key,
                'id' => $id,
                'No' => $job->No,
                'Job_ID' => isset($job->Job_ID) ? $job->Job_ID : 'Not Set',
                'Date' => isset($job->Date) ? $job->Date : 'Not Set',
                'Description' => isset($job->Description) ? $job->Description : 'Not Set',
                'Global_Dimension_1_Code' => isset($job->Global_Dimension_1_Code) ? $job->Global_Dimension_1_Code : 'Not Set',
                'Reason_for_Recruitment' => isset($job->Reason_for_Recruitment) ? $job->Reason_for_Recruitment : 'Not Set',
                'Requested_By' => isset($job->Requested_By) ? $job->Requested_By : 'Not Set',
                'Type' => isset($job->Job_ID) ? $job->Job_ID : 'Not Set',
                'Expected_Reporting_Date' => isset($job->Expected_Reporting_Date) ? $job->Expected_Reporting_Date : 'Not Set',
                'Status' => isset($job->Status) ? $job->Status : 'Not Set',
                'Start Date' => isset($job->Start_Date) ? $job->Start_Date : 'Not Set',
                'Application Deadline' => isset($job->End_Date) ? date('d/m/Y', strtotime($job->End_Date)) : 'Not Set',
            ];
        }

        $vacanciesProvider = new ArrayDataProvider([
            'allModels' => $model,
            'pagination' => [
                'pageSize' => 10,
            ],
            'sort' => [
                'attributes' => ['No', 'Description'],
            ],
        ]);

        return $this->render('vacancies', [
            'jobs' => $jobs,
            'provider' => $vacanciesProvider,
        ]);
    }


    /***********Internship vacancies**************/


    public function actionInternships()
    {
        //echo phpinfo(); exit;
        if (Yii::$app->user->isGuest) {
            //$this->layout = 'guest';
            $this->layout = 'guesttest';
        }

        $jobs = json_decode($this->actionInternshipneeds());
        $model = [];
        $id = 0;

        if (is_array($jobs)) {
            foreach ($jobs as $job) {
                ++$id;
                $model[] = [

                    'Key' => $job->Key,
                    'id' => $id,
                    'No' => $job->No,
                    'Job_ID' => isset($job->Job_ID) ? $job->Job_ID : 'Not Set',
                    'Date' => isset($job->Date) ? $job->Date : 'Not Set',
                    'Description' => isset($job->Description) ? $job->Description : 'Not Set',
                    'Global_Dimension_1_Code' => isset($job->Global_Dimension_1_Code) ? $job->Global_Dimension_1_Code : 'Not Set',
                    'Reason_for_Recruitment' => isset($job->Reason_for_Recruitment) ? $job->Reason_for_Recruitment : 'Not Set',
                    'Requested_By' => isset($job->Requested_By) ? $job->Requested_By : 'Not Set',
                    'Type' => isset($job->Job_ID) ? $job->Job_ID : 'Not Set',
                    'Expected_Reporting_Date' => isset($job->Expected_Reporting_Date) ? $job->Expected_Reporting_Date : 'Not Set',
                    'Status' => isset($job->Status) ? $job->Status : 'Not Set',
                    'Start Date' => isset($job->Start_Date) ? $job->Start_Date : 'Not Set',
                    'Application Deadline' => isset($job->End_Date) ? date('d/m/Y', strtotime($job->End_Date)) : 'Not Set',
                ];
            }
        }

        $vacanciesProvider = new ArrayDataProvider([
            'allModels' => $model,
            'pagination' => [
                'pageSize' => 10,
            ],
            'sort' => [
                'attributes' => ['No', 'Description', 'Type', 'Application Deadline'],
            ],
        ]);

        return $this->render('internships', [
            'jobs' => $jobs,
            'provider' => $vacanciesProvider,
        ]);
    }

    public function actionGeneral()
    { //Applicant_Card  

        $service = Yii::$app->params['ServiceName']['Applicant_Card'];
        $userservice = Yii::$app->params['ServiceName']['HRUser'];
        //initiaize session g array
        $session = \Yii::$app->session;
        $model = new Recruitment();

        if (Yii::$app->request->post()) {

            if (Yii::$app->request->post('Recruitment')) {
                $result = Yii::$app->navhelper->postData($service, $_POST['Recruitment']);
                if (is_object($result)) {
                    $session->set('Applicantid', $result->No);
                    $session->set('Key', $result->Key);
                    Yii::$app->session->setFlash('success', "General Information for Applicant:  <b>" . $result->No . " </b> Saved successfully.");
                    // $userdata = ['Key'=>$currentuser[0]->Key,'ApplicantId'=>$result->No];
                    //$update = Yii::$app->navhelper->updateData($userservice,$userdata);

                    $this->actionUser($result->No);

                    //return json_encode($update);
                } else {
                    Yii::$app->session->setFlash('error', "Error Saving Applicant General Information :" . $result);
                    //exit($result);
                }
                return $this->redirect(Yii::$app->request->referrer);

            }
            //display the result on users form
            //return $this->redirect(Yii::$app->request->referrer);
        }
        if (!Yii::$app->request->isAjax) {
            return $this->render('index');
        }
    }

    //communication

    public function actionCommunication()
    {//update -->Applicant_Card

        $service = Yii::$app->params['ServiceName']['Applicant_Card'];

        if (Yii::$app->request->post()) {
            $result = Yii::$app->navhelper->updateData($service, $_POST);

            if (is_object($result)) {
                Yii::$app->session->setFlash('success', "Communication Information for Applicant:  <b>" . $result->No . " </b> Created successfully.");
            } else {
                Yii::$app->session->setFlash('error', "Error Saving Applicant Communication Information :" . $result);
            }
            //display the result on users form
            return $this->redirect(Yii::$app->request->referrer);

        }
        return $this->render('_communication');

    }

    //Qualifications

    public function actionQualifications()
    {//appQualifications  

        $service = Yii::$app->params['ServiceName']['Qualifications'];
        $modelq = new Qualification();
        
        if (Yii::$app->request->post()) {
            
            
            print_r($_POST['Qualification']); 
            $result = Yii::$app->navhelper->postData($service, $_POST['Qualification']);
            
            if (is_object($result)) {
                Yii::$app->session->setFlash('success', "Qualification for Applicant:  <b>" . $result->Applicant_No . " </b> Created successfully.");
            } else {
                Yii::$app->session->setFlash('error', "Error Saving Applicant Qualification :" . $result);
            }
            //display the result on users form
            return $this->redirect(Yii::$app->request->referrer);
            
        }
        //fetch drop down data and pass it to view
        $levels = json_decode($this->actionEducationlevels());
        $grades = json_decode($this->actionAcademicgrades());
        $certificates = json_decode($this->actionAcademiccerts());
        $instituitions = json_decode($this->actionAcademicInstitutions());
        
        
        /*print '<pre>';
        print_r($certificates);
        exit;*/
        return $this->render('_qualifications', [
            'levels' => $levels,
            'grades' => $grades,
            'certs' => $certificates,
            'instituitions' => $instituitions,
            'modelqualification' => $modelq,
        ]);

    }


    //Experience

    public function actionExperience()
    {//appExperience
        $service = Yii::$app->params['ServiceName']['experience'];
        // $service = Yii::$app->params['ServiceName']['experience'];
        
        if (Yii::$app->request->post()) {
            $result = Yii::$app->navhelper->postData($service, $_POST);
            
            // var_dump($result).exit;
            if (is_object($result)) {
                Yii::$app->session->setFlash('success', "Experience for Applicant:  <b>" . $result->Applicant_No . " </b> Saved successfully.");
            } else {
                Yii::$app->session->setFlash('error', "Error Saving Applicant Experience :" . $result);
            }
            //display the result on users form
            return $this->redirect(Yii::$app->request->referrer);

        }

        return $this->render('_experience');

    }


    //referee

    public function actionReferee()
    {//appReferees
        $service = Yii::$app->params['ServiceName']['referees'];

        if (Yii::$app->request->post()) {
            $result = Yii::$app->navhelper->postData($service, $_POST);

            if (is_object($result)) {
                Yii::$app->session->setFlash('success', "Referee for Applicant:  <b>" . $result->No . " </b> Saved successfully.");
                return $this->redirect(Yii::$app->request->referrer);
            } else {
                Yii::$app->session->setFlash('error', "Error Saving Applicant Referee :" . $result);
                return $this->redirect(Yii::$app->request->referrer);
            }
            //display the result on users form
            return $this->redirect(Yii::$app->request->referrer);

        }

        return $this->render('_referees');
    }


    //Applicant Documents
    public function actionAttachments($closed = 0)
    {
        $service = Yii::$app->params['ServiceName']['Attachments'];
        // var_dump($service).exit;
        if (Yii::$app->request->post()) {
            //var_dump(Yii::$app->request->post()['DocumentNo']).exit();
            if (sizeof($_FILES)) {
                $path_local = '../web/attachments/';
                //temp file
                $temp = $_FILES['attachment']['tmp_name'];
                //image path
                $actual_upload_file = $_FILES['attachment']['name'];
                $file_parts = pathinfo($actual_upload_file);
                $ext = @$file_parts['extension'];
                if (!isset($ext) || $ext == " " || $ext == NULL) {
                    $size_err = 'File Extension Error: The file you attached appears to have no extension. e.g .pdf, .xls, .doc etc.., Verify the file integrity and re-upload. ';
                    Yii::$app->session->setFlash('error', $size_err);

                    return $this->redirect(Yii::$app->request->referrer);
                }
                //path to upload the file--> the basename solves uploading inconsistencies
                $target_file = $path_local . basename($actual_upload_file);
                $file_size = round(($_FILES["attachment"]["size"]) / (1024 * 1024));

                if ($file_size > 3) {
                    $size_err = 'File Size Error: You have exceeded file size limit of 3MB, your file size:  ' . $file_size . ' MBs update leave request below accordingly. ';

                    Yii::$app->session->setFlash('error', $size_err);

                    return $this->redirect(Yii::$app->request->referrer);
                }
                //files upload errors

                $error_messages = array(
                    UPLOAD_ERR_OK => 'There is no error, the file uploaded with success',
                    UPLOAD_ERR_INI_SIZE => 'The uploaded file exceeds the upload_max_filesize directive in php.ini',
                    UPLOAD_ERR_FORM_SIZE => 'The uploaded file exceeds the MAX_FILE_SIZE directive that was specified in the HTML form',
                    UPLOAD_ERR_PARTIAL => 'The uploaded file was only partially uploaded',
                    UPLOAD_ERR_NO_FILE => 'No file was uploaded',
                    UPLOAD_ERR_NO_TMP_DIR => 'Missing a temporary folder',
                    UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
                    UPLOAD_ERR_EXTENSION => 'A PHP extension stopped the file upload',
                );


                if (move_uploaded_file($temp, $target_file)) {
                    $_POST['Document_Link'] = $target_file;
                    $_POST['Document_Description'] = $this->actionGetdocname(Yii::$app->request->post()['DocumentNo']);
                    $_POST['Line_No'] = time();//this was a fix after nav failed on this table


                    $result = Yii::$app->navhelper->postData($service, $_POST);

                    //upload to sharepoint

                    $desc = $result->Document_Description;
                    $applicantno = $result->Applicant_No;
                    $docno = $result->Line_No;
                    $key = $result->Key;//for sp path update

                    $metadata = [
                        $desc,
                        $applicantno,
                        $docno
                    ];

                    $session = \Yii::$app->session;
                    $session->set('metadata', $metadata);

                    //$sp = $this->actionShrpnt_attach($target_file);
                    /*Update Navision with new sharepoint link*/
                    $filename = basename($actual_upload_file);
                    $sp_path = Yii::$app->params['sharepointUrl'] . '/' . Yii::$app->params['library'] . '/' . $filename;
                    $data = ['Key' => $key, 'Sharepoint_Link' => $sp_path];
                    $update = Yii::$app->navhelper->updateData($service, $data);


                    if (is_object($result)) {
                        Yii::$app->session->setFlash('success', "Document for Applicant:  <b>" . $result->Applicant_No . " </b> Created successfully.");
                        return $this->redirect(Yii::$app->request->referrer);
                    } else {
                        Yii::$app->session->setFlash('error', "Error Saving Applicant Document :" . $result);
                        return $this->redirect(Yii::$app->request->referrer);
                    }


                } else {

                    $error = $error_messages[$_FILES['attachment']['error']];
                    Yii::$app->session->setFlash('error', "Error Saving Applicant Document :" . $error);
                    return $this->redirect(Yii::$app->request->referrer);


                }

            }
        }

        $service = Yii::$app->params['ServiceName']['HrDocuments'];
        $result = Yii::$app->navhelper->getData($service);
        return $this->render('_attachments', [
            'documents' => $result
        ]);
    }

    //get Ethnic groups

    public function actionEthnic()
    {
        $service = Yii::$app->params['ServiceName']['Ethnic'];

        $result = Yii::$app->navhelper->getData($service);
        
        return json_encode($result); 
    }

    public function actionGetdocname($doc_no){
        $filter = ['Code' => $doc_no];
        $result = Yii::$app->navhelper->getData('HrDocuments', $filter);
        return $result->ReadMultiple_Result->HRDocuments[0]->Description;
    }

    public function actionDocuments()
    {
        echo $service = Yii::$app->params['ServiceName']['hrdocuments'];

        $result = Yii::$app->navhelper->getData($service);
        
        return json_encode($result); 
    }

//comments ---> assumed to be used as applicants brief commenents on themselves

    public function actionComments()
    {

        if (Yii::$app->request->post()) {
            $result = Yii::$app->navhelper->postData('appComments', $_POST);

            if (is_object($result)) {
                Yii::$app->session->setFlash('success', "Applicant Comments <b>" . $result->Applicant_No . " </b> Created successfully."
                    . Html::a('Apply Job', ['./recruitment/vacancies'], ['class' => 'btn btn-primary', 'name' => 'login-button']));
                return $this->redirect(Yii::$app->request->referrer);
            } else {
                Yii::$app->session->setFlash('error', "Error Creatin Refereee Details in Application :" . $result);
            }
            //display the result on users form

            return $this->redirect(Yii::$app->request->referrer);

        }
        return $this->render('_comments');
    }

    //get  edu levels
    public function actionEducationlevels()
    {
        $result = Yii::$app->navhelper->getData('Education_Levels');
        return json_encode($result); 
    }

    //get Academic Certificates
    public function actionAcademiccerts($educationlevelid = "")
    {
        if ($educationlevelid) {
            $filter = ['EducationLevelID' => $educationlevelid];
            $result = Yii::$app->navhelper->getData('Academic_Certificates', $filter);
            $html = [];
            if (sizeof($result)) {
                $html[] = '<option>Select Certificate</option>';
                foreach ($result as $r) {
                    $html[] = '<option value="' . $r->CertificateID . '">' . $r->CertificateName . '</option>';
                }

                print_r($html);


            } else {

                return '<option></option>';
                //exit('ll');
            }


        }
        $result = Yii::$app->navhelper->getData('Academic_Certificates');
        return json_encode($result); 

    }

    //get Academic Institutions
    public function actionAcademicInstitutions($educationinstitutionid = "")
    {
        if ($educationinstitutionid) {
            $filter = ['Institution' => $educationlevelid];
            $result = Yii::$app->navhelper->getData('AcademicInstitutions', $filter);
            $html = [];
            if (sizeof($result)) {
                $html[] = '<option>Select Institution</option>';
                foreach ($result as $r) {
                    $html[] = '<option value="' . $r->Key . '">' . $r->Institution . '</option>';
                }

                print_r($html);


            } else {

                return '<option></option>';
                //exit('ll');
            }


        }
        $result = Yii::$app->navhelper->getData('AcademicInstitutions');
        return json_encode($result); 

    }

    //get Academic Grades

    public function actionAcademicgrades($certificateid = "")
    {


        if ($certificateid) {
            $filter = ['CertificateID' => $certificateid];
            $result = Yii::$app->navhelper->getData('Academic_Grades_List', $filter);
            $html = [];
            if (sizeof($result)) {
                $html[] = '<option>Select Grade</option>';
                foreach ($result as $r) {
                    $html[] = '<option value="' . $r->GradeID . '">' . $r->GradeName . '</option>';
                }
                print_r($html);
            } else {

                return '<option></option>';

            }


        }


        $result = Yii::$app->navhelper->getData('Academic_Grades_List');
        return json_encode($result); 

    }


    //get recruitment Needs

    public function actionRneeds($closed = 0)
    {

        if ($closed == 1){
            // $service = Yii::$app->params['ServiceName']['RecruitmentNeedsClosed'];
            $service = Yii::$app->params['ServiceName']['RecruitmentNeeds'];
        }
        else
        $service = Yii::$app->params['ServiceName']['RecruitmentNeeds'];
    
        $result = Yii::$app->navhelper->getData($service);

        return json_encode($result); 
    }

    //get intership positions

    public function actionInternshipneeds()
    {
        $service = Yii::$app->params['ServiceName']['RecruitmentNeeds'];
        $filter['Job_ID'] = 'INTERNSHIP';
        $result = Yii::$app->navhelper->getData($service, $filter);
        if (is_array($result) and count($result)) {
            return json_encode($result); 
        } else {
            return json_encode(['error' => $result]);
        }
    }


    public function actionUser($applicantId)
    {
        $model = Yii::$app->user->identity;
        $model->ApplicantId = $applicantId;
        if ($model->save(false)) {
        } else {
            print_r($this->getErrors());
        }


    }
    public function actionCountries()
    {
        $service = Yii::$app->params['ServiceName']['CountryRegions'];
        $result = Yii::$app->navhelper->getData($service);
        return json_encode($result);
    }
    public function actionJobcard($id)
    {
        $jobid = Yii::$app->recruitment->jobid($id);
        $rescategories = Yii::$app->recruitment->jobresponsibilitiescategories($jobid);
        if (Yii::$app->user->isGuest) {
            $this->layout = 'guesttest';
        }
        $service = Yii::$app->params['ServiceName']['RecruitmentRequest'];
        $filter = ['No' => $id];
        $result = Yii::$app->navhelper->getData($service, $filter);      
        $categories = json_decode($rescategories, true) ?? [];
        $missingDocuments = [];
        if (count($categories) > 0) {
            $documents = $result[0]->Mandatory_Documents;
            $required = [] ;
            $myDocuments = [];
            {
                foreach ($required as $key => $val) {
                    $exists = false;
                    foreach ($myDocuments as $k => $value) {
                        if ($value->DocumentNo == $val->Document_No) {
                            $exists = true;
                            break;
                        }
                    }
                    if (!$exists) {
                        $missingDocuments[] = $val->Document_No . " - " . $val->Document_Name;
                    }

                }

            }
        }
       
        return $this->render('jobcard', [
            'card' => $result,
            'missingDocuments' => $missingDocuments,
            'categories' => $categories,

        ]);
    }

    //Get Applicant Profile
    public function actionProfile()
    {
        $identity = Yii::$app->user->identity;
        $profile = [];
        $id = new Class
        {
        };
        if (Yii::$app->recruitment->hasprofile()) {
            $service = Yii::$app->params['ServiceName']['Applicant_Card'];
            $filter = ['No' => Yii::$app->user->identity->ApplicantId];
            $result = Yii::$app->navhelper->getData($service, $filter);
            $profile = $result;
            // print_r('<pre>');
            // var_dump($profile);exit;

        } else {
            $id->First_Name = $identity->FirstName;
            $id->Middle_Name = $identity->MiddleName;
            $id->Last_Name = $identity->LastName;
            $id->E_Mail = $identity->Email;
            $id->Cellular_Phone_Number = $identity->Cell;
            $id->Gender = $identity->Gender;
            $profile[] = $id;
        }
        return $this->render('profile', ['profile' => $profile]);

    }

    //Get Applicant Profile

    public function actionJobapplication($jobapplicantid)
    {
        $service = Yii::$app->params['ServiceName']['Job_Application_Card'];
        $filter = ['ApplicationNo' => $jobapplicantid];

        // var_dump($filter);exit; 
        $result = Yii::$app->navhelper->getData($service, $filter);
        return $this->render('application', ['application' => $result]);


    }

    //get All my applications

    public function actionApplications()
    {
        $service = Yii::$app->params['ServiceName']['Job_Applications'];
        $applicantid = Yii::$app->user->identity->ApplicantId;
        $filter = ['Applicant_ID' => $applicantid];
        
        $result = Yii::$app->navhelper->getData($service, $filter);
        // var_dump($result);exit; 
        $model = [];
        $count = 0;
        if ($applicantid) {
            if (is_array($result) && count($result)) {
                foreach ($result as $app) {
                    
                    if (property_exists($app, 'ApplicationNo')) {
                        ++$count;
                        $model[] = [
                            'id' => $count,
                            // 'No' => $app->No,
                            'ApplicationNo' => $app->ApplicationNo,
                            'Application_Date' => $app->Application_Date,
                            'Recruitment_Need_Code' => $app->Recruitment_Need_Code,
                            'Applicant_ID' => $app->Applicant_ID,
                            'JobDescription' => $app->JobDescription,

                        ];
                    }
                }
            }
        }


        //create a data provider here
        $Provider = new ArrayDataProvider([
            'allModels' => $model,
            'pagination' => [
                'pageSize' => 10,
            ],
            'sort' => [
                'attributes' => ['ApplicationNo', 'JobDescription'],
            ],
        ]);

        return $this->render('applications', ['applications' => $result, 'provider' => $Provider]);
    }


    /**
     * Login action.
     *
     * @return string
     */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        } else {
            $model->password = '';

            return $this->render('login', [
                'model' => $model,
            ]);
        }
    }
    public function Sendmail($description){
        $mailer = Yii::$app->mailer->compose()
        ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->name])
        ->setTo(Yii::$app->user->identity->Email)
        ->setCc('ramgjunior@gmail.com')
        ->setHtmlBody("<b>Dear ".Yii::$app->user->identity->FirstName."</b><br><p>The application for the job addressed in the subject above was recieved successfully</p>")
        ->setSubject('Job applied successfully ' . $description)
        ->send();
    }
    public function actionApply($id)
    {
        Yii::$app->controller->enableCsrfValidation = false;
        $service = Yii::$app->params['ServiceName']['Job_Application_Card'];
        $session = \Yii::$app->session;
        $data = [];
        if ($id) {
            $data['Recruitment_Need_Code'] = $id;
            $data['ApplicantID'] = Yii::$app->user->identity->ApplicantId;
            $data['Application_Date'] = date('Y-m-d');
            $data['Submitted']= 1;
            if (Yii::$app->user->identity->ApplicantId == null) {

                Yii::$app->session->setFlash('error', "Sorry,incomplete profile,please complete profile first. ");
                $session = Yii::$app->session;

                $session->set('jobId', $id);

                return $this->redirect(['index', 'create' => 1]);

            }
            if (Yii::$app->recruitment->hasapplied(Yii::$app->user->identity->ApplicantId, $id)) {

                Yii::$app->session->setFlash('error', "You already applied for this job,please try another job. ");
                return $this->redirect(Yii::$app->request->referrer);

            }
            $result = Yii::$app->navhelper->postData($service, $data);
            if (is_object($result)) {
                // var_dump($result);exit;
                $this->Sendmail($result->JobDescription);
                return $this->render('success');
                if ($this->commitapplication($result->ApplicationNo, $result->Key)) {
                    Yii::$app->session->setFlash('success', "Job <b>" . $result->ApplicationNo . " </b> Applied successfully.");
                    return $this->redirect(Yii::$app->request->referrer);
                } else {
                    Yii::$app->session->setFlash('error', "Error applying for the job: " . $result);
                    return $this->redirect(Yii::$app->request->referrer);
                }
                $session->set('ApplicationNo', $result->ApplicationNo);
                $session->set('ApplicationKey', $result->Key);
            } else {
                Yii::$app->session->setFlash('error', "Error Applying Job :" . $result);
            }
            return $this->redirect(Yii::$app->request->referrer);

        }
    }

    public function commitapplication($application_no, $key)
    {
        $data = [];
        $data['ApplicantID'] = $application_no;
        $data['Application_Date'] = date('Y-m-d');
        $service = Yii::$app->params['ServiceName']['Job_Applicant_Card'];
        $result = Yii::$app->navhelper->updateData($service, $data);

        if (is_object($result)) {
            return true;
        } else {
            return false;
        }
    }

    public function actionRegister()
    {
        $service = Yii::$app->params['ServiceName']['HRUser'];
        if (Yii::$app->user->isGuest) {
            $this->layout = 'guesttest';
        }
        $model = new Hruser();
        $countries = json_decode($this->actionCountries());

        if (Yii::$app->request->post()) {

            if ($model->load(Yii::$app->request->post())) {

                $data = [];
                $data = [
                    'FirstName' => ucfirst($model->FirstName),
                    'MiddleName' => ucfirst($model->MiddleName),
                    'LastName' => ucfirst($model->LastName),

                    'Cell' => $model->Cell,
                    'Gender' => $model->Gender,

                    'Password' => Yii::$app->recruitment->hash($model->pwd),//get message digest of the chosen password
                    'Email' => $model->Email,
                    'RecoveryPassword' => \Yii::$app->recruitment->hash($model->pwd),//Hash this password -> 2 way enc
                    'DateCreated' => date('Y-m-d'),
                ];

                $result = Yii::$app->navhelper->postData($service, $data);//Just pass

                if (is_object($result)) {
                    \Yii::$app->session->setFlash('success', "Account for <b>" . $result->FirstName . " " . $result->LastName . "</b> Created successfully.");
                    return $this->redirect(['register']);
                } else {
                    print_r($model->getErrors());
                    exit;
                    \Yii::$app->session->setFlash('error', "Error creating account, try later." . $result);
                    return $this->redirect(['register']);
                }
            }
        }


        return $this->render('adduser', ['model' => $model, 'countries' => $countries]);
    }

    public function actionUpdateuser()
    {
        //$this->layout = 'external2';
        return $this->render('updateuser');
    }

    public function actionRegisteruser()
    {
        // print_r($_POST);
        // exit;
        $service = Yii::$app->params['ServiceName']['HRUser'];
        $model = new Hruser();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {

             print_r(\Yii::$app->request->post('Hruser')); exit;
            $model->RecoveryPassword = \Yii::$app->recruitment->encrypt($p->pwd);
            $modelDateCreated = date('Y-m-d');

            // print_r($model);
            // exit;
            /*$p = (object)Yii::$app->request->post('Hruser');
            $data = [];
            $data = [
            'FirstName' => ucfirst($p->FirstName),
            'MiddleName' => ucfirst($p->MiddleName),
            'LastName' => ucfirst($p->LastName),
           // 'Phone' => isset(),
            'Cell' => $p->Cell,
            'Gender' => $p->Gender,
            //'Extension' => $p->Extension,
            'Password' => md5($p->pwd),//get message digest of the chosen password
            'Email' => $p->Email,
            'RecoveryPassword' => \Yii::$app->recruitment->encrypt($p->pwd),//Hash this password -> 2 way enc
            'DateCreated' => date('Y-m-d'),
            ];*/

            $result = Yii::$app->navhelper->postData($service, $data);//Just pass

             var_dump($result); exit;            

            if (is_object($result)) {
                \Yii::$app->session->setFlash('success', "Account for <b>" . $result->FirstName . " " . $result->LastName . "</b> Created successfully.");
                return $this->redirect(['register']);
            } else {
                \Yii::$app->session->setFlash('error', "Error creating account, try later." . $result);
                return $this->redirect(['register']);
            }

        }


    }

    /**
     * Logout action.
     *
     * @return string
     */
    public function actionLogout()
    {
        $this->layout = 'login';
        Yii::$app->user->logout();
        Yii::$app->session->destroy();
        return $this->redirect(['site/login']);
        //return $this->goHome();
    }


    public function actionViewdoc()
    {
        // list($f,$f1,$f2,$appno,$docname) = explode('/',$path);
// var_dump('Hello').exit;
        if (Yii::$app->request->get('path')) {
            $path = Yii::$app->request->get('path');

            return \Yii::$app->response->sendFile($path, 'Document', ['inline' => true]);
        } else {
            throw new \yii\web\HttpException(503, 'Resource unavailable.');
        }


    }

    //delete a doc record from Nav, still remains in our web server

    public function actionPurgedoc()
    {
        $service = Yii::$app->params['ServiceName']['Attachments'];
        if (Yii::$app->request->get('serial')) {
            $key = Yii::$app->request->get('serial');
            $result = Yii::$app->navhelper->deleteData($service, $key);

            /*print '<pre>';
            var_dump($result); exit;*/
            if (is_object($result)) {
                Yii::$app->session->setFlash('success', " Document Purged Successfully .");
            } else {
                Yii::$app->session->setFlash('error', " Error Purging Document : " . $result);
            }
            return $this->redirect(Yii::$app->request->referrer);
        } else {
            throw new \yii\web\HttpException(503, 'Resource unavailable.');
        }
    }

    //delete comments

    public function actionDeletecomment()
    {
        $service = Yii::$app->params['ServiceName']['appComments'];
        if (Yii::$app->request->get('serial')) {
            $key = Yii::$app->request->get('serial');
            $result = Yii::$app->navhelper->deleteData($service, $key);

            if (is_object($result)) {
                Yii::$app->session->setFlash('success', " Comment Purged Successfully .");
            } else {
                Yii::$app->session->setFlash('error', " Error Purging Comment : " . $result);
            }
            return $this->redirect(Yii::$app->request->referrer);
        } else {
            throw new \yii\web\HttpException(503, 'Resource unavailable.');
        }
    }

//delete a referee
    public function actionDeletereferee()
    {
        $service = Yii::$app->params['ServiceName']['referees'];
        if (Yii::$app->request->get('serial')) {
            $key = Yii::$app->request->get('serial');
            $result = Yii::$app->navhelper->deleteData($service, $key);

            if (is_object($result)) {
                Yii::$app->session->setFlash('success', " Referee Purged Successfully .");
            } else {
                Yii::$app->session->setFlash('error', " Error Purging Referee : " . $result);
            }
            return $this->redirect(Yii::$app->request->referrer);
        } else {
            throw new \yii\web\HttpException(503, 'Resource unavailable.');
        }
    }

    //delete a referee
    public function actionDeleteexperience()
    {
        $service = Yii::$app->params['ServiceName']['experience'];
        if (Yii::$app->request->get('serial')) {
            $key = Yii::$app->request->get('serial');
            $result = Yii::$app->navhelper->deleteData($service, $key);

            if (is_object($result)) {
                Yii::$app->session->setFlash('success', " Experience Purged Successfully .");
            } else {
                Yii::$app->session->setFlash('error', " Error Purging Experience : " . $result);
            }
            return $this->redirect(Yii::$app->request->referrer);
        } else {
            throw new \yii\web\HttpException(503, 'Resource unavailable.');
        }
    }


    //delete qualification

    public function actionDeletequalification()
    {
        $service = Yii::$app->params['ServiceName']['Qualifications'];
        if (Yii::$app->request->get('serial')) {
            $key = Yii::$app->request->get('serial');
            $result = Yii::$app->navhelper->deleteData($service, $key);

            if (is_object($result)) {
                Yii::$app->session->setFlash('success', " Qualification Purged Successfully .");
            } else {
                Yii::$app->session->setFlash('error', " Error Purging Qualification : " . $result);
            }
            return $this->redirect(Yii::$app->request->referrer);
        } else {
            throw new \yii\web\HttpException(503, 'Resource unavailable.');
        }
    }

    public function actionSuccess()
    {
        return $this->render('success');
    }

    public function actionHelp()
    {
        return $this->render('help');
    }

    public function actionMandatorydocs()
    {
        $service = Yii::$app->params['ServiceName']['Mandatorydocs'];
        $result = Yii::$app->navhelper->getData($service);

        print '<pre>';
        print_r($result);
    }

    public function actionCounties()
    {
        $service = Yii::$app->params['ServiceName']['Counties'];
        $result = Yii::$app->navhelper->getData($service);
        print '<pre>';
        print_r($result);
    }

    public function actionSubcounties()
    {

        $service = Yii::$app->params['ServiceName']['Subcountry'];
        $result = Yii::$app->navhelper->getData($service);
        print '<pre>';
        print_r($result);
    }

    //Sharepoint


    public function actionShrpnt_attach($filepath)  //read list
    {
        // $this->actionShrpnt_attach($target_file,$desc,$applicantno,$docno); 
        $Url = Yii::$app->params['sharepointUrl'];//"http://rbadev-shrpnt";
        $username = Yii::$app->params['sharepointUsername'];//'rbadev\administrator';
        $password = Yii::$app->params['sharepointPassword']; //'rba123!!';

        $localPath = $filepath;

        $targetLibraryTitle = \Yii::$app->params['library'];

        try {
            $authCtx = new NetworkCredentialContext($username, $password);

            $authCtx->AuthType = CURLAUTH_NTLM; //NTML Auth schema
            $ctx = new ClientContext($Url, $authCtx);
            $site = $ctx->getSite();
            $ctx->load($site); //load site settings
            $ctx->executeQuery();

            $list = $this->ensureList($ctx->getWeb(), $targetLibraryTitle, \Office365\PHP\Client\SharePoint\ListTemplateType::DocumentLibrary);

            $localFilePath = realpath($localPath);
            $this->uploadFiles($localFilePath, $list);
        } catch (Exception $e) {
            print 'Authentication failed: ' . $e->getMessage() . "\n";
        }
    }


    public static function ensureList(Web $web, $listTitle, $type, $clearItems = true)
    {
        $ctx = $web->getContext();
        $lists = $web->getLists()->filter("Title eq '$listTitle'")->top(1);
        $ctx->load($lists);
        $ctx->executeQuery();
        if ($lists->getCount() == 1) {
            $existingList = $lists->getData()[0];
            if ($clearItems) {
                //self::deleteListItems($existingList);
            }
            return $existingList;
        }
        return ListExtensions::createList($web, $listTitle, $type);
    }


    /**
     * @param Web $web
     * @param $listTitle
     * @param $type
     * @return SPList
     * @internal param ClientRuntimeContext $ctx
     */
    public static function createList(Web $web, $listTitle, $type)
    {
        $ctx = $web->getContext();
        $info = new ListCreationInformation($listTitle);
        $info->BaseTemplate = $type;
        $list = $web->getLists()->add($info);
        $ctx->executeQuery();
        return $list;
    }


    /**
     * @param \Office365\PHP\Client\SharePoint\SPList $list
     */
    public static function deleteList(\Office365\PHP\Client\SharePoint\SPList $list)
    {
        $ctx = $list->getContext();
        $list->deleteObject();
        $ctx->executeQuery();
    }


    private static function uploadFiles($localFilePath, \Office365\PHP\Client\SharePoint\SPList $targetList)
    {

        $ctx = $targetList->getContext();

        $session = Yii::$app->session;

        if ($session->has('metadata')) {
            $metadata = $session->get('metadata');
        }


        $fileCreationInformation = new \Office365\PHP\Client\SharePoint\FileCreationInformation();
        $fileCreationInformation->Content = file_get_contents($localFilePath);
        $fileCreationInformation->Url = basename($localFilePath);

        //print_r($fileCreationInformation); exit;

        $uploadFile = $targetList->getRootFolder()->getFiles()->add($fileCreationInformation);
        $ctx->executeQuery();
        print "File {$uploadFile->getProperty('Name')} has been uploaded\r\n";

        //print_r($metadata[2]); exit;

        $uploadFile->getListItemAllFields()->setProperty('Title', basename($localFilePath));
        $uploadFile->getListItemAllFields()->setProperty('Application_x0020_Number', $metadata[1]);//Document_x0020_Number
        $uploadFile->getListItemAllFields()->setProperty('Document_x0020_Number', $metadata[2]);//
        $uploadFile->getListItemAllFields()->setProperty('Document_x0020_Description', $metadata[0]);
        $uploadFile->getListItemAllFields()->update();
        $ctx->executeQuery();
    }


}
