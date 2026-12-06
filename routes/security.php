<?php

/*
|--------------------------------------------------------------------------
| Security Module Web Routes
|--------------------------------------------------------------------------
*/
   //Security Module Section Routes
Route::get('/securitydashboard' ,'SecurityDashboardController@index')->name('securitydashboard');


   // customer category controller routes
Route::get('/cuscategory' ,'Security_Module\Master\Customercategorycontroller@index')->name('cuscategory');
Route::post('/cuscatinsert' ,'Security_Module\Master\Customercategorycontroller@insert')->name('cuscatinsert');
Route::get('/cuscatlist' ,'Security_Module\Master\Customercategorycontroller@list')->name('cuscatlist');
Route::post('/cuscatedit' ,'Security_Module\Master\Customercategorycontroller@edit')->name('cuscatedit');
Route::post('/cuscatupdate' ,'Security_Module\Master\Customercategorycontroller@update')->name('cuscatupdate');
Route::post('/cuscatdelete' ,'Security_Module\Master\Customercategorycontroller@delete')->name('cuscatdelete');
Route::post('/cuscatapprove' ,'Security_Module\Master\Customercategorycontroller@approve')->name('cuscatapprove');
Route::get('/cuscatstatus/{id}/{stasus}','Security_Module\Master\Customercategorycontroller@status')->name('cuscatstatus');


// region controller routes
Route::get('/regions' ,'Security_Module\Master\Regioncontroller@index')->name('regions');
Route::post('/regioninsert' ,'Security_Module\Master\Regioncontroller@insert')->name('regioninsert');
Route::get('/regionlist' ,'Security_Module\Master\Regioncontroller@typelist')->name('regionlist');
Route::post('/regionedit' ,'Security_Module\Master\Regioncontroller@edit')->name('regionedit');
Route::post('/regionupdate' ,'Security_Module\Master\Regioncontroller@update')->name('regionupdate');
Route::post('/regiondelete' ,'Security_Module\Master\Regioncontroller@delete')->name('regiondelete');
Route::post('/regionapprove' ,'Security_Module\Master\Regioncontroller@approve')->name('regionapprove');
Route::get('/regionstatus/{id}/{stasus}','Security_Module\Master\Regioncontroller@status')->name('regionstatus');


// subregion controller routes
Route::get('/subregions' ,'Security_Module\Master\Subregioncontroller@index')->name('subregions');
Route::post('/subreginsert' ,'Security_Module\Master\Subregioncontroller@insert')->name('subreginsert');
Route::get('/subreglist' ,'Security_Module\Master\Subregioncontroller@typelist')->name('subreglist');
Route::post('/subregedit' ,'Security_Module\Master\Subregioncontroller@edit')->name('subregedit');
Route::post('/subregupdate' ,'Security_Module\Master\Subregioncontroller@update')->name('subregupdate');
Route::post('/subregdelete' ,'Security_Module\Master\Subregioncontroller@delete')->name('subregdelete');
Route::post('/subregapprove' ,'Security_Module\Master\Subregioncontroller@approve')->name('subregapprove');
Route::get('/subregstatus/{id}/{stasus}','Security_Module\Master\Subregioncontroller@status')->name('subregstatus');


// regionalmanager controller routes
Route::get('/regionalmanger/{id}' ,'Security_Module\Master\RegionalmanagerController@index')->name('regionalmanger');
Route::post('/regionalmangerinsert' ,'Security_Module\Master\RegionalmanagerController@insert')->name('regionalmangerinsert');
Route::get('/regionalmangerlist' ,'Security_Module\Master\RegionalmanagerController@list')->name('regionalmangerlist');
Route::post('/regionalmangeredit' ,'Security_Module\Master\RegionalmanagerController@edit')->name('regionalmangeredit');
Route::post('/regionalmangerupdate' ,'Security_Module\Master\RegionalmanagerController@update')->name('regionalmangerupdate');
Route::post('/regionalmangerdelete' ,'Security_Module\Master\RegionalmanagerController@delete')->name('regionalmangerdelete');
Route::post('/regionalmangerapprove' ,'Security_Module\Master\RegionalmanagerController@approve')->name('regionalmangerapprove');


// sub regionalmanager controller routes
Route::get('/subregionalmanger/{id}' ,'Security_Module\Master\SubRegionalmanagerController@index')->name('subregionalmanger');
Route::post('/subregionalmangerinsert' ,'Security_Module\Master\SubRegionalmanagerController@insert')->name('subregionalmangerinsert');
Route::get('/subregionalmangerlist' ,'Security_Module\Master\SubRegionalmanagerController@list')->name('subregionalmangerlist');
Route::post('/subregionalmangeredit' ,'Security_Module\Master\SubRegionalmanagerController@edit')->name('subregionalmangeredit');
Route::post('/subregionalmangerupdate' ,'Security_Module\Master\SubRegionalmanagerController@update')->name('subregionalmangerupdate');
Route::post('/subregionalmangerdelete' ,'Security_Module\Master\SubRegionalmanagerController@delete')->name('subregionalmangerdelete');
Route::post('/subregionalmangerapprove' ,'Security_Module\Master\SubRegionalmanagerController@approve')->name('subregionalmangerapprove');


// customer controller
Route::get('/customers' ,'Security_Module\Master\Customercontroller@index')->name('customers');
Route::post('/customerinsert' ,'Security_Module\Master\Customercontroller@insert')->name('customerinsert');
Route::get('/customerlist' ,'Security_Module\Master\Customercontroller@list')->name('customerlist');
Route::post('/customeredit' ,'Security_Module\Master\Customercontroller@edit')->name('customeredit');
Route::post('/customerupdate' ,'Security_Module\Master\Customercontroller@update')->name('customerupdate');
Route::post('/customerdelete' ,'Security_Module\Master\Customercontroller@delete')->name('customerdelete');
Route::post('/customerapprove' ,'Security_Module\Master\Customercontroller@approve')->name('customerapprove');
Route::get('/customerstatus/{id}/{stasus}','Security_Module\Master\Customercontroller@status')->name('customerstatus');


// customercontact controller
Route::get('/cuscontact/{id}' ,'Security_Module\Master\Customercontactcontroller@index')->name('cuscontact');
Route::post('/cuscontactinsert' ,'Security_Module\Master\Customercontactcontroller@insert')->name('cuscontactinsert');
Route::get('/cuscontactlist' ,'Security_Module\Master\Customercontactcontroller@list')->name('cuscontactlist');
Route::post('/cuscontactedit' ,'Security_Module\Master\Customercontactcontroller@edit')->name('cuscontactedit');
Route::post('/cuscontactupdate' ,'Security_Module\Master\Customercontactcontroller@update')->name('cuscontactupdate');
Route::post('/cuscontactdelete' ,'Security_Module\Master\Customercontactcontroller@delete')->name('cuscontactdelete');


// sub customer controller
Route::get('/subcustomers' ,'Security_Module\Master\Subcustomercontroller@index')->name('subcustomers');
Route::post('/subcustomerinsert' ,'Security_Module\Master\Subcustomercontroller@insert')->name('subcustomerinsert');
Route::get('/subcustomerlist' ,'Security_Module\Master\Subcustomercontroller@list')->name('subcustomerlist');
Route::post('/subcustomeredit' ,'Security_Module\Master\Subcustomercontroller@edit')->name('subcustomeredit');
Route::post('/subcustomerupdate' ,'Security_Module\Master\Subcustomercontroller@update')->name('subcustomerupdate');
Route::post('/subcustomerdelete' ,'Security_Module\Master\Subcustomercontroller@delete')->name('subcustomerdelete');
Route::post('/subcustomerapprove' ,'Security_Module\Master\Subcustomercontroller@approve')->name('subcustomerapprove');
Route::get('/subcustomerstatus/{id}/{stasus}','Security_Module\Master\Subcustomercontroller@status')->name('subcustomerstatus');


// sub customercontact controller
Route::get('/subcuscontact/{id}' ,'Security_Module\Master\Subcustomercontactcontroller@index')->name('subcuscontact');
Route::post('/subcuscontactinsert' ,'Security_Module\Master\Subcustomercontactcontroller@insert')->name('subcuscontactinsert');
Route::get('/subcuscontactlist' ,'Security_Module\Master\Subcustomercontactcontroller@list')->name('subcuscontactlist');
Route::post('/subcuscontactedit' ,'Security_Module\Master\Subcustomercontactcontroller@edit')->name('subcuscontactedit');
Route::post('/subcuscontactupdate' ,'Security_Module\Master\Subcustomercontactcontroller@update')->name('subcuscontactupdate');
Route::post('/subcuscontactdelete' ,'Security_Module\Master\Subcustomercontactcontroller@delete')->name('subcuscontactdelete');


// branch controller
Route::get('/branchers' ,'Security_Module\Master\BranchController@index')->name('branchers');
Route::post('/branchinsert' ,'Security_Module\Master\BranchController@insert')->name('branchinsert');
Route::get('/branchlist' ,'Security_Module\Master\BranchController@list')->name('branchlist');
Route::post('/branchedit' ,'Security_Module\Master\BranchController@edit')->name('branchedit');
Route::post('/branchupdate' ,'Security_Module\Master\BranchController@update')->name('branchupdate');
Route::post('/branchdelete' ,'Security_Module\Master\BranchController@delete')->name('branchdelete');
Route::post('/branchapprove' ,'Security_Module\Master\BranchController@approve')->name('branchapprove');
Route::get('/branchstatus/{id}/{stasus}','Security_Module\Master\BranchController@status')->name('branchstatus');
Route::get('/branchgetsubcustomers/{customerId}', 'Security_Module\Master\BranchController@getSubCustomers')->name('branchgetsubcustomers');


// customercontact controller
Route::get('/branchcontact/{id}' ,'Security_Module\Master\Branchcontactcontroller@index')->name('branchcontact');
Route::post('/branchcontactinsert' ,'Security_Module\Master\Branchcontactcontroller@insert')->name('branchcontactinsert');
Route::get('/branchcontactlist' ,'Security_Module\Master\Branchcontactcontroller@list')->name('branchcontactlist');
Route::post('/branchcontactedit' ,'Security_Module\Master\Branchcontactcontroller@edit')->name('branchcontactedit');
Route::post('/branchcontactupdate' ,'Security_Module\Master\Branchcontactcontroller@update')->name('branchcontactupdate');
Route::post('/branchcontactdelete' ,'Security_Module\Master\Branchcontactcontroller@delete')->name('branchcontactdelete');


// New Business Proposal controller routes
Route::get('/newbusinessproposal' ,'Security_Module\Newproposal\Newbusinessproposalcontroller@index')->name('newbusinessproposal');
Route::get('/newbusinessproposallist' ,'Security_Module\Newproposal\Newbusinessproposalcontroller@requestlist')->name('newbusinessproposallist');
Route::post('/newbusinessproposalinsert' ,'Security_Module\Newproposal\Newbusinessproposalcontroller@insert')->name('newbusinessproposalinsert');
Route::post('/newbusinessproposaledit' ,'Security_Module\Newproposal\Newbusinessproposalcontroller@edit')->name('newbusinessproposaledit');
Route::post('/newbusinessproposalupdate' ,'Security_Module\Newproposal\Newbusinessproposalcontroller@update')->name('newbusinessproposalupdate');
Route::post('/newbusinessproposaldelete' ,'Security_Module\Newproposal\Newbusinessproposalcontroller@delete')->name('newbusinessproposaldelete');
Route::post('/newbusinessproposalapprove' ,'Security_Module\Newproposal\Newbusinessproposalcontroller@approve')->name('newbusinessproposalapprove');
Route::get('/newbusinessproposalstatus/{id}/{stasus}','Security_Module\Newproposal\Newbusinessproposalcontroller@status')->name('newbusinessproposalstatus');
Route::post('/newbusinessgetvat' ,'Security_Module\Newproposal\Newbusinessproposalcontroller@newbusinessgetvat')->name('newbusinessgetvat');
Route::post('/newbusinessdocno', 'Security_Module\Newproposal\Newbusinessproposalcontroller@getdocno')->name('newbusinessdocno');
Route::post('/newbusinessapprovel_details' ,'Security_Module\Newproposal\Newbusinessproposalcontroller@approvel_details')->name('newbusinessapprovel_details');
Route::post('/newbusinessview_details' ,'Security_Module\Newproposal\Newbusinessproposalcontroller@view_details')->name('newbusinessview_details');
Route::post('/newbusinessgetprint' ,'Security_Module\Newproposal\Newbusinessproposalcontroller@print')->name('newbusinessgetprint');


// Rec Report  controller routes
Route::get('/recreport' ,'Security_Module\Newproposal\RecReportcontroller@index')->name('recreport');
Route::get('/recreportlist' ,'Security_Module\Newproposal\RecReportcontroller@requestlist')->name('recreportlist');
Route::post('/recreportinsert' ,'Security_Module\Newproposal\RecReportcontroller@insert')->name('recreportinsert');
Route::post('/recreportedit' ,'Security_Module\Newproposal\RecReportcontroller@edit')->name('recreportedit');
Route::post('/recreportupdate' ,'Security_Module\Newproposal\RecReportcontroller@update')->name('recreportupdate');
Route::post('/recreportdelete' ,'Security_Module\Newproposal\RecReportcontroller@delete')->name('recreportdelete');
Route::post('/recreportapprove' ,'Security_Module\Newproposal\RecReportcontroller@approve')->name('recreportapprove');
Route::get('/recreportstatus/{id}/{stasus}','Security_Module\Newproposal\RecReportcontroller@status')->name('recreportstatus');
Route::post('/recreportgetempdetails' ,'Security_Module\Newproposal\RecReportcontroller@empdetails')->name('recreportgetempdetails');
Route::post('/recreportinsertattachment' ,'Security_Module\Newproposal\RecReportcontroller@insertattachment')->name('recreportinsertattachment');
Route::post('/recreportapprovel_details' ,'Security_Module\Newproposal\RecReportcontroller@approvel_details')->name('recreportapprovel_details');
Route::post('/recreportdownloadattachment' ,'Security_Module\Newproposal\RecReportcontroller@downloadattachment')->name('recreportdownloadattachment');
Route::post('/recreportprint' ,'Security_Module\Newproposal\RecReportcontroller@print')->name('recreportprint');


// Quotation controller routes
Route::get('/quotation' ,'Security_Module\Newproposal\QuotationController@index')->name('quotation');
Route::get('/quotationlist' ,'Security_Module\Newproposal\QuotationController@requestlist')->name('quotationlist');
Route::post('/quotationinsert' ,'Security_Module\Newproposal\QuotationController@insert')->name('quotationinsert');
Route::post('/quotationedit' ,'Security_Module\Newproposal\QuotationController@edit')->name('quotationedit');
Route::post('/quotationupdate' ,'Security_Module\Newproposal\QuotationController@update')->name('quotationupdate');
Route::post('/quotationdelete' ,'Security_Module\Newproposal\QuotationController@delete')->name('quotationdelete');
Route::post('/quotationapprove' ,'Security_Module\Newproposal\QuotationController@approve')->name('quotationapprove');
Route::get('/quotationstatus/{id}/{stasus}','Security_Module\Newproposal\QuotationController@status')->name('quotationstatus');
Route::post('/quotationgetvat' ,'Security_Module\Newproposal\QuotationController@newbusinessgetvat')->name('quotationgetvat');
Route::post('/quotationdocno', 'Security_Module\Newproposal\QuotationController@getdocno')->name('quotationdocno');
Route::post('/quotationapprovel_details' ,'Security_Module\Newproposal\QuotationController@approvel_details')->name('quotationapprovel_details');
Route::post('/quotationview_details' ,'Security_Module\Newproposal\QuotationController@view_details')->name('quotationview_details');
Route::post('/quotationgetprint' ,'Security_Module\Newproposal\QuotationController@print')->name('quotationgetprint');
Route::post('/quotationgetnewbusinessdetails' ,'Security_Module\Newproposal\QuotationController@getnewbusinessdetails')->name('quotationgetnewbusinessdetails');


// Customers Request Controller Routes
Route::get('/customerrequest','Security_Module\Carder\CustomerrequestController@index')->name('customerrequest');
Route::post('/insert','Security_Module\Carder\CustomerrequestController@insert')->name('insert');
Route::get('/displaycustomerrequest','Security_Module\Carder\CustomerrequestController@displaycustomerrequest')->name('displaycustomerrequest');
Route::post('/delete','Security_Module\Carder\CustomerrequestController@delete')->name('delete');
Route::post('/customerrequestedit' ,'Security_Module\Carder\CustomerrequestController@edit')->name('customerrequestedit');
Route::post('/customerrequestapprove' ,'Security_Module\Carder\CustomerrequestController@approve')->name('customerrequestapprove');
Route::post('/customerrequestupdate' ,'Security_Module\Carder\CustomerrequestController@update')->name('customerrequestupdate');
Route::get('/customerrequeststatus/{id}/{stasus}','Security_Module\Carder\CustomerrequestController@status')->name('customerrequeststatus');
Route::get('/getsubcustomers/{customerId}', 'Security_Module\Carder\CustomerrequestController@getSubCustomers')->name('getsubcustomers');
// Route::get('/getbranch/{subcustomerId}', 'Security_Module\Carder\CustomerrequestController@getbranch')->name('getbranch');
Route::get('/getbranch/{customerId}', 'Security_Module\Carder\CustomerrequestController@getbranch')->name('getbranch');
Route::post('/requestlist' ,'Security_Module\Carder\CustomerrequestController@requestlist')->name('requestlist');
Route::post('/requestdetailedit' ,'Security_Module\Carder\CustomerrequestController@editlist')->name('requestdetailedit');
Route::post('/customerrequestapprovel_details' ,'Security_Module\Carder\CustomerrequestController@approvel_details')->name('customerrequestapprovel_details');
Route::post('/customerrequestdetaildelete' ,'Security_Module\Carder\CustomerrequestController@deletelist')->name('customerrequestdetaildelete');
Route::get('/getbranchsubcustomerfilter/{subcustomerId}/{customerId}', 'Security_Module\Carder\CustomerrequestController@getbranchsubcustomerfilter')->name('getbranchsubcustomerfilter');
Route::get('/customerrequestgetstafflist/{subregion_id}', 'Security_Module\Carder\CustomerrequestController@getstafflist')->name('customerrequestgetstafflist');
Route::post('/customerrequeststaffdetaildelete' ,'Security_Module\Carder\CustomerrequestController@deletestafflist')->name('customerrequeststaffdetaildelete');
Route::post('/customerrequestgetsearchempinfo', 'Security_Module\Carder\CustomerrequestController@getsearchempinfo')->name('customerrequestgetsearchempinfo');
Route::post('/specialrequestinsert','Security_Module\Carder\CustomerrequestController@specialrequestinsert')->name('specialrequestinsert');
Route::post('/specialcustomerrequestedit' ,'Security_Module\Carder\CustomerrequestController@specialcustomerrequestedit')->name('specialcustomerrequestedit');
Route::post('/customerspecialrequestupdate' ,'Security_Module\Carder\CustomerrequestController@specialupdate')->name('customerspecialrequestupdate');
Route::get('/getsubcustomerbranchfilter/{areaId}', 'Security_Module\Carder\CustomerrequestController@getsubcustomerbranchfilter')->name('getsubcustomerbranchfilter');
Route::post('/customerrequestdocument' ,'Security_Module\Carder\CustomerrequestController@customerrequestdocument')->name('customerrequestdocument');
Route::post('/customersprequestapprovel_details' ,'Security_Module\Carder\CustomerrequestController@specialapprovel_details')->name('customersprequestapprovel_details');
Route::post('/customersprequestgetnewbusinessdetails' ,'Security_Module\Carder\CustomerrequestController@getnewbusinessdetails')->name('customersprequestgetnewbusinessdetails');
Route::get('/getsubregion_id/{areaId}', 'Security_Module\Carder\CustomerrequestController@getSubregionId')->name('getsubregion_id');

// employee allocation controller routes
Route::get('/allocation' ,'Security_Module\Attendance\EmpallocationController@index')->name('allocation');
Route::post('/emptransferinsert' ,'Security_Module\Attendance\EmpallocationController@insert')->name('emptransferinsert');
Route::get('/emptransferlist' ,'Security_Module\Attendance\EmpallocationController@displaytransferlist')->name('emptransferlist');
Route::post('/emptransferedit' ,'Security_Module\Attendance\EmpallocationController@edit')->name('emptransferedit');
Route::post('/transferdetailedit' ,'Security_Module\Attendance\EmpallocationController@editlist')->name('transferdetailedit');
Route::post('/transferdetailedelete' ,'Security_Module\Attendance\EmpallocationController@deletelist')->name('transferdetailedelete');
Route::post('/emptransferupdate' ,'Security_Module\Attendance\EmpallocationController@update')->name('emptransferupdate');
Route::get('/emptransferstatus/{id}/{stasus}','Security_Module\Attendance\EmpallocationController@status')->name('emptransferstatus');
Route::post('/emptransferdelete' ,'Security_Module\Attendance\EmpallocationController@delete')->name('emptransferdelete');
Route::post('/transferdetailapprove' ,'Security_Module\Attendance\EmpallocationController@approvedetails')->name('transferdetailapprove');
Route::post('/transferapprove' ,'Security_Module\Attendance\EmpallocationController@approve')->name('transferapprove');
Route::get('/allocationgetbranchsubcustomerfilter/{subcustomerId}/{customerId}', 'Security_Module\Attendance\EmpallocationController@getbranchsubcustomerfilter')->name('allocationgetbranchsubcustomerfilter');
Route::get('/emptransfergetstafflist/{subregion_id}', 'Security_Module\Attendance\EmpallocationController@getstafflist')->name('emptransfergetstafflist');
Route::post('/transfergetsearchempinfo', 'Security_Module\Attendance\EmpallocationController@getsearchempinfo')->name('transfergetsearchempinfo');
Route::post('/transferemployeedetails' ,'Security_Module\Attendance\EmpallocationController@employeeselect')->name('transferemployeedetails');
Route::post('/emptransfervalidate' ,'Security_Module\Attendance\EmpallocationController@validatetransfers')->name('emptransfervalidate');


//employee attendance controller routes
Route::get('/empattendance' ,'Security_Module\Attendance\Empattendancescontroller@index')->name('empattendance');
Route::get('/empattendanceadd' ,'Security_Module\Attendance\Empattendancescontroller@addattendace')->name('empattendanceadd');
Route::post('/attendencgetrequest' ,'Security_Module\Attendance\Empattendancescontroller@allocationdetails')->name('attendencgetrequest');
Route::get('/empattendancegetstafflistall/{subregion_id}/{shiftId}/{today}', 'Security_Module\Attendance\Empattendancescontroller@getstafflistall')->name('empattendancegetstafflistall');
Route::post('/emplastshift', 'Security_Module\Attendance\Empattendancescontroller@getlastshift')->name('emplastshift');
Route::post('/empattendancegetsearchempinfo', 'Security_Module\Attendance\Empattendancescontroller@getsearchempinfo')->name('empattendancegetsearchempinfo');
Route::post('/attendenceinsert' ,'Security_Module\Attendance\Empattendancescontroller@insert')->name('attendenceinsert');
Route::post('/attendenceedit' ,'Security_Module\Attendance\Empattendancescontroller@edit')->name('attendenceedit');
Route::post('/attendenceupdate' ,'Security_Module\Attendance\Empattendancescontroller@update')->name('attendenceupdate');
Route::post('/attendenceemployeedetails' ,'Security_Module\Attendance\Empattendancescontroller@employeeselect')->name('attendenceemployeedetails');
Route::post('/getsearchempinfo', 'Security_Module\Attendance\Empattendancescontroller@getsearchempinfoall')->name('getsearchempinfo');


// employee attendance approve controller routes
Route::get('/attendanceapprove' ,'Security_Module\Attendance\Empattendancesapprovecontroller@index')->name('attendanceapprove');
Route::post('/attendencedelete' ,'Security_Module\Attendance\Empattendancesapprovecontroller@delete')->name('attendencedelete');
Route::post('/attendanceapprove' ,'Security_Module\Attendance\Empattendancesapprovecontroller@approve')->name('attendanceapprove');
Route::post('/attendencesingledelete' ,'Security_Module\Attendance\Empattendancesapprovecontroller@singledelete')->name('attendencesingledelete');


// client attendance approve  controller routes
Route::get('/clientattendanceapprovel' ,'Security_Module\Attendance\ClientAttendanceApprovelController@index')->name('clientattendanceapprovel');
Route::post('/clientattendanceapprovel_approve' ,'Security_Module\Attendance\ClientAttendanceApprovelController@approve')->name('clientattendanceapprovel_approve');


// employee  attendance Final approve controller routes
Route::get('/attendancefinalapprove' ,'Security_Module\Attendance\EmpattendancesFinalapprovecontroller@index')->name('attendancefinalapprove');
Route::post('/finalattendanceapprove' ,'Security_Module\Attendance\EmpattendancesFinalapprovecontroller@approve')->name('finalattendanceapprove');