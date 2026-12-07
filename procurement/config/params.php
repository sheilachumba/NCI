<?php
//http://KRB-SVR4.KRBHQS.GO.KE:8047/KRB/WS/Kenya%20Roads%20Board/Page/EmployeeCard

http://NCI:7047/BC220/WS/NCICPFA/Page/AccountantPortalActivityCues

return [
    'sessionTimeoutSeconds'=>1800,
    'adminEmail' => 'noreply@attain-es.com',
    'supportEmail' => 'noreply@attain-es.com',
    'AwardsDirectory'=>'C:\\Uploads\\Awards\\',    //Test Creds
    'key'=>'//2sdf}Dp,324s#',
    'server' => 'nci',
    'WebServicePort'=>'7057',
    'ServerInstance'=>'Development',
    'CompanyName'=>'NCI',
    // 'DbName' => 'KEPROBA',
    'DbName' => 'NCI',
    'ldPrefix'=>'ATTAIN-ES',//'rbadev',//'CGIARAD',//Change this while going live    
    'ServiceName'=>[
        'SupplierDataList'=>'SupplierDataList',
        'FinancialPeriod' => 'FinancialPeriod',
        'RequiredSuppliersDocuments' => 'RequiredSuppliersDocuments',
        'SupplierRequiredDocuments' => 'SupplierRequiredDocuments',
        'SupplierDataCard'=>'SupplierDataCard',
        'ProcurementManagement'=>'ProcurementManagement',
        'SupplierFavorites'=>'SupplierFavorites',
        'SupplierFavouritesCard'=>'SupplierFavouritesCard',
        'SupplierDocuments'=>'SupplierDocuments',
        'LetterOfAcceptance' => 'LetterOfAcceptance',
        'CountryRegions'=>'CountryRegions',
        'SupplierBanks'=>'SupplierBanks',
        'BankBranches'=>'BankBranches',
        'procurementmethod' => 'procurementmethod',
        'Attached_Documents' => 'Attached_Documents',
        'PostCodes'=>'PostCodes',
        'Requirements_EvaluationList'=>'Requirements_EvaluationList', //List 51511568
        'ResponsesList'=>'ResponsesList', //List 5155151159511567
        // 'codeunit'=>'TestCodeUnit',
        'AGPOCategories'=>'AGPOCategories',
        'PrequalificationRequestList'=>'PrequalificationRequestList',
        //Business Directors
        'BusinessDirectorsList'=>'BusinessDirectorsList',//51511903
        'BusinessDirectorsCard'=>'BusinessDirectorsCard',//51511902
        'FormsOfBusiness'=>'FormsOfBusiness', //51513004 list
        //Business Experience
        'FiscalYearCategories'=>'FiscalYearCategories',
        'PrequalificationAnalysisCard'=>'PrequalificationAnalysisCard',//Response
        'PrequalificationVendorLines'=>'PrequalificationVendorLines',
        'ResponseCard'=>'ResponseCard',  ///51511596
        'ResponseList'=>'ResponseList', //Applied Tenders
        'ApprovedRfxList'=>'ApprovedRfxList', //Applied Tenders
        
        'RequiredAttachments'=>'RequiredAttachments',
        'ResponseLines'=>'ResponseLines',
        'ResponseAnswers'=>'ResponseAnswers', //51513768
        'ResponseTypes'=>'ResponseTypes',
        'TorDocument'=>'TorDocument',

        'ApprovedPrequalificationCategories'=>'ApprovedPrequalificationCategories',
        'PreqRequisitionLine'=>'PreqRequisitionLine',

        'PrequalificationRequestHeaderCard'=>'PrequalificationRequestHeaderCard',
        'PrequalificationRequestList'=>'PrequalificationRequestList',
        'PrequalificationRequestLines'=>'PrequalificationRequestLines',
        'PreQualifiedSuppliers'=>'PreQualifiedSuppliers',
        'SupplierSelection'=>'SupplierSelection',
        'ProcurementRequestLines'=>'ProcurementRequestLines',
        'QuotationEvaluationList'=>'QuotationEvaluationList',
        'FinancialResponseLines'=>'FinancialResponseLines',
        'QuotationsOnPortalCard' => 'QuotationsOnPortalCard',
        //Business Directors
        'BusinessExperience'=>'BusinessExperience',//51511898
        'BusinessExperienceCard'=>'BusinessExperienceCard',//51511899
        //Expression Of Interest
        'ExpresionOfInterest'=>'ExpresionOfInterest',//51511550 (Page)		
		'RequestforEOI'=>'RequestforEOI',//51511551 (Card)		
		//Released RFP
        'ReleasedRFPList'=>'ReleasedRFPList',//51511573 (Page)
		'RFPCard'=>'RFPCard',//51511538 Card
		//Quotation Pending Opening
        'QuotationPendingOpening'=>'QuotationPendingOpening',//51511521 (Page)
		'Quotation'=>'Quotation',//51511517 Card
        'QuotationsVisibleOnPortal'=>'QuotationsVisibleOnPortal',
		//Approved Tender
        'ApprovedTenderList'=>'ApprovedTenderList',//51513753(Page)
		'ApprovedTenderCard'=>'ApprovedTenderCard',// Card
		//Direct Procurement
        //Open tender        
        'OpenedTenderList'=>'OpenedTenderList',//51511603(Page)
        'DirectProcurementList'=>'DirectProcurementList',//51511468 (Page)
		'DirectRFQ'=>'DirectRFQ',//51511473 Card
		//Tender Evaluation List
		'TenderEvaluationList'=>'TenderEvaluationList',
        'SupplyUser'=>'SupplyUser',//51511804 (page)
        'SupplyUserList'=>'SupplyUserList',
        //supplier categories list 51511481
        'SupplierCategories' => 'SupplierCategories',
        'PreqDocuments' => 'PreqDocuments',
        //prequalification application, and documents - 51511481, 51511996
        'PrequalificationApplication' => 'PrequalificationApplication',
        'CategoryDocuments' => 'CategoryDocuments',
        'DocumentTypes' => 'DocumentTypes',
        'SubmitPreqApplication' => 'SubmitPreqApplication',
        'PortalFunctions' => 'PortalFunctions' //51511511 CodeUnit

    ],
    'baseUrl' => 'http://localhost:9000',
    'sharepointUrl' => 'http://dms.rba.go.ke',
    'sharepointUsername' => 'rbss\\administrator',
    'sharepointPassword' => 'Upgr@d320!9',
    'SupplierDocumentsURL' => 'Supplier Documents',
];

