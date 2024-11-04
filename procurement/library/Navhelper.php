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
        $username = 'TOTALENERGIES\Administrator';
        $password = 'gY3nE$Cp4';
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
        // var_dump($results);exit;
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
        $username = 'TOTALENERGIES\Administrator';
        $password = 'gY3nE$Cp4';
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

    public function postFile($service, $data, $Codeunit = '')
    {
        $username = 'TOTALENERGIES\Administrator';
        $password = 'gY3nE$Cp4';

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
        // var_dump($results); exit;
        
        if (is_object($results)) {
            $lv = (array)$results;
            return isset($lv[$service]) ? $lv[$service] : null;
        } else {
            return $results;
        }
        
    }

    public function getFile($service, $data, $Codeunit = '')   
    {
        $username = 'TOTALENERGIES\Administrator';
        $password = 'gY3nE$Cp4';

        $creds = (object)[];
        $creds->UserName = $username;
        $creds->PassWord = $password;
        
        $url = new Services($service);
        $soapWsdl = $url->getUrl($Codeunit);
        
        if (!Yii::$app->navision->isUp($soapWsdl, $creds)) {
            throw new \yii\web\HttpException(503, 'Service unavailable');
        }
        
        $results = Yii::$app->navision->readFile($creds, $soapWsdl, $data, $service);
        var_dump($results); exit;

        if (is_object($results)) {
            $lv = (array)$results;
            return isset($lv[$service]) ? $lv[$service] : null;
        } else {
            return $results;
        }
    }
    
    //create prequalification entries
    public function prequalification($service,$SupplierID, $Codeunit = ''){
        $username = 'TOTALENERGIES\Administrator';
        $password = 'gY3nE$Cp4';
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
        $username = 'TOTALENERGIES\Administrator';
        $password = 'gY3nE$Cp4';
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
        $username = 'TOTALENERGIES\Administrator';
        $password = 'gY3nE$Cp4';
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
        $username = 'TOTALENERGIES\Administrator';
        $password = 'gY3nE$Cp4';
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