<?php

namespace backend\controllers;

use Yii;
use yii\data\ArrayDataProvider;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\web\Controller;
/**
 * Site controller
 */
class VacancyController extends Controller
{
    public function actionIndex($closed = 0)
    {
    	if (Yii::$app->user->isGuest) {
            $this->layout = 'guesttest';
        }
        $jobs = json_decode($this->Getvacancy($closed));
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
                    'Type' => isset($job->Appointment_Type) ? $job->Appointment_Type : 'Not Set',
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

        return $this->render('index', [
            'jobs' => $jobs,
            'provider' => $vacanciesProvider,
        ]);
    }
    public function actionTest()
    {
        $mailer = Yii::$app->mailer->compose()
        ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->name])
        ->setTo('paulmburu034@gmail.com')
        ->setCc('paulmburu034@gmail.com')
        ->setHtmlBody("Test Email")
        ->setSubject('Account registration at ' . Yii::$app->name)
        ->send();
    }
    public function Getvacancy($closed = 0)
    {

        if ($closed == 1)
            $service = Yii::$app->params['ServiceName']['RecruitmentNeedsClosed'];
        else
            $service = Yii::$app->params['ServiceName']['RecruitmentNeeds'];

        
        $result = Yii::$app->navhelper->getData($service);

        return json_encode($result); //Array of objects


    }
    public function actionInternships()
    {
    	if (Yii::$app->user->isGuest) {
            $this->layout = 'guesttest';
        }

        $jobs = json_decode($this->Getinternships());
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
                    'Type' => isset($job->Appointment_Type) ? $job->Appointment_Type : 'Not Set',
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
    public function Getinternships()
    {
        $service = Yii::$app->params['ServiceName']['Recruitment_Needs'];
        $filter['Appointment_Type'] = 'INTERNSHIP';
        $result = Yii::$app->navhelper->getData($service, $filter);
        if (is_array($result) and count($result)) {
            return json_encode($result); //Array of objects
        } else {
            return json_encode(['error' => $result]);
        }
    }
    public function actionView($id)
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
            $required = [];
            $myDocuments = [];
            //check required documents
            {
                $missingDocuments = [];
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
       
        return $this->render('view', [
            'card' => $result,
            'missingDocuments' => $missingDocuments,
            'categories' => $categories,

        ]);
    }
}