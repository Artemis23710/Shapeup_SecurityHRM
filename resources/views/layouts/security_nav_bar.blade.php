<div class="row nowrap" style="padding-top: 5px;padding-bottom: 5px;">
 
  <div class="dropdown">
    <a role="button" data-toggle="dropdown" class="btn navbtncolor" href="#" id="securitymaster">
      Master Data<span class="caret"></span></a>
        <ul class="dropdown-menu multi-level dropdownmenucolor" role="menu" aria-labelledby="dropdownMenu">
         
          <li><a class="dropdown-item" href="{{ route('cuscategory')}}"> Client Category</a></li>
          
          <li><a class="dropdown-item" href="{{ route('regions')}}">Region</a></li>

          <li><a class="dropdown-item" href="{{ route('subregions')}}">Sub Region</a></li>

          <li><a class="dropdown-item" href="{{ route('customers')}}">Client</a></li>

          <li><a class="dropdown-item" href="{{ route('subcustomers')}}">Sub Client</a></li>

          <li><a class="dropdown-item" href="{{ route('branchers')}}">Client Branch</a></li>

        </ul>
  </div>
 

 
  <div class="dropdown">
    <a role="button" data-toggle="dropdown" class="btn navbtncolor" href="#" id="newbusness_link"> New Bussiness <span class="caret"></span></a>
        <ul class="dropdown-menu multi-level dropdownmenucolor" role="menu" aria-labelledby="dropdownMenu">
        
            <li><a class="dropdown-item" href="{{ route('newbusinessproposal')}}">New Bussiness</a></li>

            <li><a class="dropdown-item" href="{{ route('recreport') }}">Rec Report</a></li>

            <li><a class="dropdown-item" href="{{ route('quotation') }}">Quotation</a></li>
        </ul>
  </div>

  
  <a role="button" class="btn navbtncolor" href="{{ route('customerrequest') }}" id="authorizedcardelink">Authorized Cadre<span class="caret"></span></a>


  <div class="dropdown">
    <a role="button" data-toggle="dropdown" class="btn navbtncolor" href="javascript:void(0);" id="security_attendancelink">
      Security Staff Attendance <span class="caret"></span></a>
        <ul class="dropdown-menu multi-level dropdownmenucolor" role="menu" aria-labelledby="dropdownMenu">
           
            <li><a class="dropdown-item" href="{{ route('allocation')}}">Employee Transfer</a></li>

            <li><a class="dropdown-item" href="{{ route('empattendance')}}" >Security Attendance</a></li>

            <li><a class="dropdown-item" href="{{ route('attendanceapprove')}}" id="travelrequest_link">Attendance Approve</a></li>
          
        </ul>
  </div> 


   <a role="button" class="btn navbtncolor"  href="{{ route('clientattendanceapprovel') }}" id="clientattendanceapprovellink"> Client Attendance Approvel <span class="caret"></span> </a>


   <a role="button" class="btn navbtncolor" href="{{ route('attendancefinalapprove')}}" id="attendancefinalapproval">Attendance Final Approvel <span class="caret"></span></a>

</div>