<?php
/*
    Architected by joseph.ngugi@gmail.com
    Written by francnjamb@gmail.com

*/
namespace procurement\library;
use yii;
use yii\base\Component;
use procurement\models\Services;

class Navhelper extends Component{
    //read data-> pass filters as get params
    public function getData($service,$params=[]){
        $identity = \Yii::$app->user->identity;
        $username = 'NCI\Administrator';
        $password = 'N2d$C@eCi';
        $creds = (object)[];
        $creds->UserName = $username;
        $creds->PassWord = $password; 
        
        $url = new Services($service);
        $soapWsdl=$url->getUrl();
        $filter = [];
        if(sizeof($params)){
            foreach($params as $key => $value){
                $filter[] = ['Field' => $key, 'Criteria' =>$value];
            }
        }
        if(!Yii::$app->navision->isUp($soapWsdl,$creds)) {
            throw new \yii\web\HttpException(503, 'Service unavailable');
        }
        $results = Yii::$app->navision->readEntries($creds, $soapWsdl,$filter);
        if(is_object($results->ReadMultiple_Result)){
            $lv =(array)$results->ReadMultiple_Result;
            return (isset($lv[$service])) ? $lv[$service] : [];    
        } else{
            return $results;
        }
    }
    //create record(s)-----> post data
    public function postData($service,$data, $Codeunit = ''){
        // $username = 'KEPROBA\Administrator';
        // $password = 'K3PR0B@ERP';
        $username = 'NCI\Administrator';
        $password = 'N2d$C@eCi';
        $creds = (object)[];
        $creds->UserName = $username;
        $creds->PassWord = $password; 

        $post = Yii::$app->request->post();
        $url = new Services($service);
        $soapWsdl = $url->getUrl($Codeunit);
        $entry = (object)[];
        $entryID = $service;
        foreach($data as $key => $value){
            if($key !=='_csrf-backend'){
                $entry->$key = $value;
            }
            
        }
        if(!Yii::$app->navision->isUp($soapWsdl,$creds)) {
            throw new \yii\web\HttpException(503, 'Service unavailable');

        }
        $results = Yii::$app->navision->addEntry($creds, $soapWsdl,$entry, $entryID);
        if(is_object($results)){
            $lv =(array)$results;
        
            return $lv[$service];
        }
        else{
            return $results;
        }
    }
    public function uploadAcceptanceLetter($service,$data, $Codeunit = ''){

        $username = 'NCI\Administrator';
        $password = 'N2d$C@eCi';
        $creds = (object)[];
        $creds->UserName = $username;
        $creds->PassWord = $password; 

        $post = Yii::$app->request->post();
        $url = new Services($service);
        $soapWsdl = $url->getUrl($Codeunit);
        $entryID = $service;

        if(!Yii::$app->navision->isUp($soapWsdl,$creds)) {
            throw new \yii\web\HttpException(503, 'Service unavailable');

        }
        $results = Yii::$app->navision->addAcceptaceLetter($creds, $soapWsdl,$data, $entryID);

        return $results;
    }
    public function AcceptanceLetterStatus($service,$data, $Codeunit = ''){
        $username = 'NCI\Administrator';
        $password = 'N2d$C@eCi';
        $creds = (object)[];
        $creds->UserName = $username;
        $creds->PassWord = $password; 

        $post = Yii::$app->request->post();
        $url = new Services($service);
        $soapWsdl = $url->getUrl($Codeunit);
        $entryID = $service;

        if(!Yii::$app->navision->isUp($soapWsdl,$creds)) {
            throw new \yii\web\HttpException(503, 'Service unavailable');

        }
        $results = Yii::$app->navision->addAcceptanceLetterStatu($creds, $soapWsdl,$data, $entryID);

        return $results;
    }

    public function uploadBidResponseDocument($service,$data, $Codeunit = ''){

        $username = 'NCI\Administrator';
        $password = 'N2d$C@eCi';
        $creds = (object)[];
        $creds->UserName = $username;
        $creds->PassWord = $password; 

        $post = Yii::$app->request->post();
        $url = new Services($service);
        $soapWsdl = $url->getUrl($Codeunit);
        $entryID = $service;

        if(!Yii::$app->navision->isUp($soapWsdl,$creds)) {
            throw new \yii\web\HttpException(503, 'Service unavailable');

        }
        $results = Yii::$app->navision->addBidResponseDocument($creds, $soapWsdl,$data, $entryID);

        return $results;
    }
    public function getAcceptanceAwardLetter($service,$filter, $Codeunit = ''){

        $username = 'NCI\Administrator';
        $password = 'N2d$C@eCi';
        $creds = (object)[];
        $creds->UserName = $username;
        $creds->PassWord = $password; 

        $post = Yii::$app->request->post();
        $url = new Services($service);
        $soapWsdl = $url->getUrl($Codeunit);

        if(!Yii::$app->navision->isUp($soapWsdl,$creds)) {
            throw new \yii\web\HttpException(503, 'Service unavailable');

        }
        $results = Yii::$app->navision->RetrieveResponseAcceptanceLetter($creds, $soapWsdl,$filter);

        return $results;
    }
    public function getBidDocument($service,$filter, $Codeunit = ''){

        $username = 'NCI\Administrator';
        $password = 'N2d$C@eCi';
        $creds = (object)[];
        $creds->UserName = $username;
        $creds->PassWord = $password; 

        $post = Yii::$app->request->post();
        $url = new Services($service);
        $soapWsdl = $url->getUrl($Codeunit);

        if(!Yii::$app->navision->isUp($soapWsdl,$creds)) {
            throw new \yii\web\HttpException(503, 'Service unavailable');

        }
        $results = Yii::$app->navision->RetrieveResponseBidDocument($creds, $soapWsdl,$filter);

        return $results;
    }
    
    public function postFile($service, $data, $Codeunit = '')
    {
        $username = 'NCI\Administrator';
        $password = 'N2d$C@eCi';

        $creds = (object)[];
        $creds->UserName = $username;
        $creds->PassWord = $password; 

        $entry = (object)[];
        foreach($data as $key => $value){
            if ($key !== '_csrf-backend') {
                $entry->$key = $value;
            }
        }
        $url = new Services($service);
        $soapWsdl = $url->getUrl($Codeunit);
        
        if (!Yii::$app->navision->isUp($soapWsdl, $creds)) {
            throw new \yii\web\HttpException(503, 'Service unavailable');
        }
        
        $results = Yii::$app->navision->addFile($creds, $soapWsdl, $entry, $service);
        
        if (is_object($results)) {
            
            $lv = (array)$results;
            return $results;//isset($lv[$service]) ? $lv[$service] : null;
        } else {
            return $results;
        }
        
    }
    public function postTenderFile($service, $data, $Codeunit = '')
    {
        $username = 'NCI\Administrator';
        $password = 'N2d$C@eCi';

        $creds = (object)[];
        $creds->UserName = $username;
        $creds->PassWord = $password; 

        $entry = (object)[];
        foreach($data as $key => $value){
            if ($key !== '_csrf-backend') {
                $entry->$key = $value;
            }
        }
        $url = new Services($service);
        $soapWsdl = $url->getUrl($Codeunit);
        
        if (!Yii::$app->navision->isUp($soapWsdl, $creds)) {
            throw new \yii\web\HttpException(503, 'Service unavailable');
        }
        
        $results = Yii::$app->navision->uploadTenderFile($creds, $soapWsdl, $entry, $service);
        
        if (is_object($results)) {
            $lv = (array)$results;
            return isset($lv["return_value"]) ? $lv["return_value"] : null;
        } else {
            return $results;
        }
        
    }

    public function getFile($service, $data, $Codeunit = '')   
    {
        $username = 'NCI\Administrator';
        $password = 'N2d$C@eCi';

        $creds = (object)[];
        $creds->UserName = $username;
        $creds->PassWord = $password;
        
        $url = new Services($service);
        $soapWsdl = $url->getUrl($Codeunit);
        
        if (!Yii::$app->navision->isUp($soapWsdl, $creds)) {
            throw new \yii\web\HttpException(503, 'Service unavailable');
        }

        if (is_array($data) && isset($data[0])) {
            $firstDocument = $data[0]; 
            $navData = [
                'supplier_No' => strtoupper(Yii::$app->user->identity->{'ApplicantId'}),
                'document_Type' => $firstDocument->Document_Type,
            ];
        } else {
            Yii::$app->session->setFlash('error', 'No document data found.');
            return;
        }

        $entry = (object)[];
        foreach($navData as $key => $value){
            if ($key !== '_csrf-backend') {
                $entry->$key = $value;
            }
        }

        $results = Yii::$app->navision->readFile($creds, $soapWsdl, $entry, $service);
        
        if (is_object($results)) {
            $lv = (array)$results;
            // var_dump($lv[$service]); exit;
            return $lv;
        } else {
            return $results;
        }
    }
    public function getTenderFile($service, $data, $Codeunit = '')   
    {
        $username = 'NCI\Administrator';
        $password = 'N2d$C@eCi';

        $creds = (object)[];
        $creds->UserName = $username;
        $creds->PassWord = $password;
        
        $url = new Services($service);
        $soapWsdl = $url->getUrl($Codeunit);
        if (!Yii::$app->navision->isUp($soapWsdl, $creds)) {
            throw new \yii\web\HttpException(503, 'Service unavailable');
        }

        if (is_array($data) && !empty($data)) {
            $entry = (object)[];
            foreach($data as $key => $value){
                if ($key !== '_csrf-backend') {
                    $entry->$key = $value;
                }
            }
            $results = Yii::$app->navision->readTenderFile($creds, $soapWsdl, $entry, $service);
            if (is_object($results)) {
                $lv = (array)$results;
                return $lv;
            } else {
                return $results;
            }
        } else {
            Yii::$app->session->setFlash('error', 'No document data found.');
            return;
        }
    }
    public function getToR($service, $data, $Codeunit = '')   
    {
        $username = 'NCI\Administrator';
        $password = 'N2d$C@eCi';

        $creds = (object)[];
        $creds->UserName = $username;
        $creds->PassWord = $password;
        
        $url = new Services($service);
        $soapWsdl = $url->getUrl($Codeunit);
        
        if (!Yii::$app->navision->isUp($soapWsdl, $creds)) {
            throw new \yii\web\HttpException(503, 'Service unavailable');
        }
        
        if (is_array($data) && isset($data[0])) {
            $firstDocument = $data[0]; 
            $navData = [
                'document_Type' => 12,
                'documentNo' => $firstDocument->No,
                'documentName' => $firstDocument->Document_Name,
                'line_Noa46' => 0,
            ];
        } else {
            Yii::$app->session->setFlash('error', 'No document data found.');
            return;
        }
        $entry = (object)[];
        foreach($navData as $key => $value){
            if ($key !== '_csrf-backend') {
                $entry->$key = $value;
            }
        }
        
        $results = Yii::$app->navision->readTorFile($creds, $soapWsdl, $entry, $service);
        
        if (is_object($results)) {
            $lv = (array)$results;
            return $lv;
        } else {
            return $results;
        }
    }
    
    //create prequalification entries
    public function prequalification($service,$SupplierID, $Codeunit = ''){
        $username = 'NCI\Administrator';
        $password = 'N2d$C@eCi';
        $creds = (object)[];
        $creds->UserName = $username;
        $creds->PassWord = $password; 
        $post = Yii::$app->request->post();
        $url = new Services($service);
        $soapWsdl = $url->getUrl($Codeunit);
        if(!Yii::$app->navision->isUp($soapWsdl,$creds)) {
            throw new \yii\web\HttpException(503, 'Service unavailable');
        }        
        $results = Yii::$app->navision->addPrequalifications($creds, $soapWsdl,$SupplierID);
        if(is_object($results)){
            $lv =(array)$results;        
            return $lv;
        }
        else{
            return $results;
        }
    }

    //update data   -->post data
    public function updateData($service,$data){
        
        $identity = \Yii::$app->user->identity;
        $username = 'NCI\Administrator';
        $password = 'N2d$C@eCi';
        $creds = (object)[];
        $creds->UserName = $username;
        $creds->PassWord = $password; 

        $post = Yii::$app->request->post();
        $url = new Services($service);
        $soapWsdl=$url->getUrl();
        $entry = (object)[];        
        $entryID = $service;
        
        foreach($data as $key => $value){
            if($key !=='_csrf-backend'){
                $entry->$key = $value;
            }
        }      
        
        if(!Yii::$app->navision->isUp($soapWsdl,$creds)) {
            throw new \yii\web\HttpException(503, 'Service unavailable');

        }
        
        $results = Yii::$app->navision->updateEntry($creds, $soapWsdl,$entry, $entryID);
        // var_dump($entry);exit;
       
         if(is_object($results))
         {

            $lv =(array)$results;        
                return $lv[$service];
            }
        else
        {
            
            return $results;
        }
    }




    public function updateBatchData($service,$data){
        
        $identity = \Yii::$app->user->identity;
        $username = 'NCI\Administrator';
        $password = 'N2d$C@eCi';
        $creds = (object)[];
        $creds->UserName = $username;
        $creds->PassWord = $password; 

        $post = Yii::$app->request->post();
        $url = new Services($service);
        $soapWsdl=$url->getUrl();
        $entry = (object)[];        
        $entryID = $service;        
       
        foreach($data as $key => $value){
            if($key !=='_csrf-backend'){
                $entry->$key = $value;
            }
            
        }       

        if(!Yii::$app->navision->isUp($soapWsdl,$creds)) {
            throw new \yii\web\HttpException(503, 'Service unavailable');

        }
        
        $results = Yii::$app->navision->updateMultiple($creds, $soapWsdl,$entry, $entryID);
       
         if(is_object($results))
         {

            $lv =(array)$results;        
                return $lv[$service];
            }
        else
        {
            
            return $results;
        }
    }

    //purge data --> pass key as get param
    public function deleteData($service,$key){
        $identity = \Yii::$app->user->identity;
        $username = 'NCI\Administrator';
        $password = 'N2d$C@eCi';
        $creds = (object)[];
        $creds->UserName = $username;
        $creds->PassWord = $password; 
        $url = new Services($service);
        $soapWsdl = $url->getUrl();
        $result = Yii::$app->navision->deleteEntry($creds, $soapWsdl, $key);
        return $result;

    }
}


?>