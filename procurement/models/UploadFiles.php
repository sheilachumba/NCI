<?php
namespace procurement\models;
use Yii;
use yii\base\Model;
use yii\web\UploadedFile;


//Sharepoint
use Office365\Runtime\Auth\ClientCredential;
//use Office365\Runtime\Utilities\UserCredentials;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Office365\Runtime\Auth\NetworkCredentialContext;
use Office365\Runtime\Auth\UserCredentials;
use Office365\SharePoint\ClientContext;
use Office365\Runtime\Auth\AuthenticationContext;
use Office365\Runtime\Utilities\RequestOptions;
use Office365\Runtime\ClientRuntimeContext;
use Office365\SharePoint\ListCreationInformation;
use Office365\SharePoint\SPList;
use Office365\SharePoint\Web;
use Office365\SharePoint\ListTemplateType;


use yii\httpclient\Client;

class UploadFiles extends Model
{
    /**
     * @var UploadedFile
     */
    public $uploadFile;

	//public $imageFile;

    public function rules()
    {
        return [
            ['uploadFile', 'file', 'skipOnEmpty' => false, 'extensions' => 'pdf' ],		
        ];
    }

    public function uploadfile1($DocumentMetadata){
        if ($this->validate()) {
            //$this->uploadFile->baseName
            $NewBaseName = Yii::$app->getSecurity()->generateRandomString(13).time();
            //$destination = Yii::getAlias('@webroot/attachments/'. $NewBaseName . '.' . $this->uploadFile->extension);
            $destination = Yii::getAlias('@webroot/attachments/'. Yii::$app->user->identity->ApplicantId.''.$this->uploadFile->name);
            if($this->uploadFile->saveAs($destination)){
                //upload to SharePoint
              //  $TargetLibrary = Yii::$app->params['SupplierDocumentsURL'];
                //$SharePointURL = $this->Shrpnt_attach($destination, $TargetLibrary, $DocumentMetadata);
                //return  $NewBaseName . '.' . $this->uploadFile->extension;
                $s = $this->Shrpnt_attach($destination, $DocumentMetadata);
                return $s;
            }            
        } 
        return  false;
    }
   
    protected function Shrpnt_attach($filepath, $metadata)
    {
        /* $Url = "https://keproba.sharepoint.com";
        $username = 'keproba@brand.ke';
        $password = 'Exports23'; */
        $Url = "http://rbadev-shrpnt";
        $username = 'rbadev\administrator';
        $password = 'rba123!!';

        $targetLibraryTitle = 'Documents';

        try {
            $authCtx = new AuthenticationContext($Url);
            $authCtx->acquireTokenForUser($username, $password);

            //$authCtx->AuthType = CURLAUTH_NTLM; //NTML Auth schema
            $ctx = new ClientContext($Url, $authCtx);
            $site = $ctx->getSite();
            $ctx->load($site); //load site settings
            $ctx->executeQuery();

            $list = $this->ensureList($ctx->getWeb(), $targetLibraryTitle, \Office365\SharePoint\ListTemplateType::DocumentLibrary);

            return $this->uploadFiles($filepath, $list, $metadata);
        } catch (\Exception $e) {
            print 'Authentication failed: ' . $e->getMessage() . "\n";
        }
    }

    protected function ensureList($web, $listTitle, $type, $clearItems = true)
    {
        $ctx = $web->getContext();
        $lists = $web->getLists()->filter("Title eq '$listTitle'")->top(1);
        $ctx->load($lists);
        $ctx->executeQuery();
        if ($lists->getCount() == 1) {
            $existingList = $lists->getData()[0];
            return $existingList;
        }
        return $this->createList($web, $listTitle, $type);
    }
    public static function createList(Web $web, $listTitle, $type) {
        $ctx = $web->getContext();
        $info = new ListCreationInformation($listTitle);
        $info->BaseTemplate = $type;
        $list = $web->getLists()->add($info);
        $ctx->executeQuery();
        return $list;
    }
    private function uploadFiles($localFilePath, \Office365\SharePoint\SPList $targetList, $metadata)
    {

        $ctx = $targetList->getContext();
        $fileCreationInformation = new \Office365\SharePoint\FileCreationInformation();
        $fileCreationInformation->Content = file_get_contents($localFilePath);
        $fileCreationInformation->Url = basename($localFilePath);

        $uploadFile = $targetList->getRootFolder()->getFiles()->add($fileCreationInformation);
        $ctx->executeQuery();

        $uploadFile->setProperty('Title', basename($localFilePath));
        $uploadFile->setProperty('Doc No', Yii::$app->user->identity->ApplicantId);
        //$uploadFile->getListItemAllFields()->setProperty('Description', $metadata['imprestNo']);
        // $uploadFile->getListItemAllFields()->setProperty('Document Type', 'Category');
        $uploadFile->getListItemAllFields()->update();

        $ctx->executeQuery();
        return $fileCreationInformation->Url;
    }


    public function uploadfile($DocumentMetadata)
    {
        if ($this->validate()) {
            $fileContent = file_get_contents(@$this->uploadFile->tempName);
            $base64File = base64_encode($fileContent);
            
            $navData = [
                'supplier_No' => strtoupper(Yii::$app->user->identity->{'ApplicantId'}),
                'document_Type' => $DocumentMetadata['DocumentType'],  
                'base64' => $base64File,
                'fileName' => $this->uploadFile->name 
            ];
            $result = Yii::$app->navhelper->postFile('PortalFunctions', $navData, 'PortalFunctions');
            return $result;  
        }
    
        return false;
    }
    
    public function uploadTenderFile($DocumentMetadata)
    {
        if ($this->validate()) {
            if (isset($this->uploadFile) && !empty($this->uploadFile->tempName)) {
                $fileContent = file_get_contents($this->uploadFile->tempName);
                if ($fileContent === false) {
                    Yii::error('Error reading the file: ' . $this->uploadFile->tempName);
                    return false;
                }
                $base64File = base64_encode($fileContent);
                $navData = [
                    'responseNo' => $DocumentMetadata['ResponseHeaderNo'],
                    'tenderNo' => $DocumentMetadata['TenderNumber'], 
                    'entryNo' => $DocumentMetadata['EntryNo'], 
                    'base64' => $base64File,
                    'fileName' => $this->uploadFile->name 
                ];
                $result = Yii::$app->navhelper->postTenderFile('PortalFunctions', $navData, 'PortalFunctions');
                return $result;  
            } else {
                Yii::error('No file uploaded or tempName is empty.');
                return false;
            }
        }
        
        return false;
    }

    
    public function saveBase64($base64String, $fileName) {
 
        $pdfData = base64_decode($base64String);
       
        if ($pdfData === false) {
            return false;
        }
 
        if (!is_dir(Yii::getAlias('@webroot') . '/uploads')) {
            mkdir(Yii::getAlias('@webroot') . '/uploads', 0777, true);
        }
        $filePath = Yii::getAlias('@webroot') . '/uploads/' . $fileName . '.pdf';
        if (!file_exists($filePath) || file_exists($filePath)) {
 
            $result = file_put_contents($filePath, $pdfData);
 
            if ($result === false) {
                return false;
            }
   
            return true;
        }
   
        return false;
    }
    public function save_Base64($base64String, $fileName) {

        $pdfData = base64_decode($base64String);
        $filePath = Yii::getAlias('@webroot') . '/uploads/' . $fileName . '.pdf';
        $directoryPath = dirname($filePath);

        if (!is_dir($directoryPath)) {
            mkdir($directoryPath, 0777, true);
        }
        $result = file_put_contents($filePath, $pdfData);

        return $filePath;
    }
}
