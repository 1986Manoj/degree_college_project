@extends('layouts.dashboardapp')

@section('content')


<style>
    body {
      font-family: Arial, sans-serif;
      margin: 40px;
      color: #000;
    }
    .salaryheader {
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 2px solid #000;
      padding-bottom: 10px;
    }
    .salaryheader img {
      height: 80px;
    } 
    .salaryheader .stitle {
      font-weight: bold;
      font-size: 18px;
      margin-left:40px;
    }
    .sub-title {
      font-size: 14px;
      color: #333;
    }
    .section {
      margin-top: 20px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 20px;
    }
    td, th {
      border: 1px solid #000;
      padding: 8px;
      font-size: 14px;
    }
    .bold {
      font-weight: bold;
    }
    .no-border td {
      border: none;
    }
    .amount-words {
      font-weight: bold;
      font-size: 14px;
      margin-top: 20px;
    }
    .footer-note {
      font-size: 12px;
      color: #555;
    }
  </style>
<!-- Print Button -->
<button onclick="printPayslip()" style="margin-bottom: 20px; padding: 10px 20px;">Print</button>
<div id="print-area">
     <!-- Watermark logo (faded background) -->
    <img src="{{ asset(getSchoolLogo($client)) }}" 
         style="
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            opacity: 0.1;
            width: 500px;
            height: auto;
            z-index: 0;
         " 
         alt="Watermark Logo" />

    <!-- Payslip Content (z-index above background) -->
    <div style="position: relative; z-index: 1;">
        {{-- All your payslip HTML content here --}}
        {{-- Everything from .salaryheader to .footer-note --}}
    </div>
  <div class="salaryheader">
    <div>
 <table style="border: none; border-collapse: collapse;">
  <tr>
    <td style="border: none;">                <img src="{{ asset(getSchoolLogo($client)) }}" style="height: 100px; width: 100px;"
                    alt="" class="light-logo"></td>
    <td style="border: none;"><h3>Sister Neetu International Intermediate College</h3></td>
  </tr>
</table>


            
    </div>
    <!--<div class="stitle">-->
    <!--  Sister Neetu International Intermediate College-->
      
    <!--</div>-->
    <table style="border: none; border-collapse: collapse;">
     <tr><td  style="border: none;"><span class="sub-title">Payslip For : FEB-2025</span></td></tr>
      <tr><td  style="border: none;"><strong>Amount in INR</strong></td></tr>
    </table>
  </div>

  <div class="section">
    <table>
      <tr><td style="background-color:LightGray;">Employee Code</td><td>1071</td>     <td style="background-color:LightGray;">Name</td><td>Sumit Singh</td></tr>
      <tr><td style="background-color:LightGray;">Bank Name</td><td>ICICI</td>            <td style="background-color:LightGray;">Bank A/c No.</td><td>044301509601</td></tr>
      <tr><td style="background-color:LightGray;">Date of Joining</td><td>22-FEB-2025</td>  <td style="background-color:LightGray;">LOP Days</td><td>21</td></tr>
      <tr><td style="background-color:LightGray;">IFSC Code</td><td>ICIC0007407</td>      <td style="background-color:LightGray;">LOP Reversal</td><td>0</td></tr>
      <tr><td style="background-color:LightGray;">PF No.</td><td>DSNHP093532702983</td>   <td style="background-color:LightGray;">STD Days</td><td>28</td></tr>
      <tr><td style="background-color:LightGray;">Location</td><td>SULTANPUR</td>           <td style="background-color:LightGray;">Worked Days</td><td>07</td></tr>
      <tr><td style="background-color:LightGray;">Department</td><td>Administration</td> <td style="background-color:LightGray;">Designation</td><td> MANAGER </td></tr>
      <tr><td style="background-color:LightGray;">PAN</td><td>FMBPS5998K</td><td style="background-color:LightGray;"> UAN No </td><td> 100592740093 </td> </tr>
  
    </table>
  </div>

  <div class="section">
    <table>
      <tr>
        <th>Earnings</th><th>Amount in Rs.</th>
        <th>Deductions</th><th>Amount in Rs.</th>
      </tr>
      <tr><td>BASIC SALARY</td><td>11,064.00</td><td>PROVIDENT FUND</td><td>  450.00  </td></tr>
      <tr><td>HOUSE RENT ALLOWANCE</td><td>4,426.00</td><td></td><td></td></tr>
      <tr><td>ORGANISATION ALLOWANCE</td><td>5,060.00</td><td></td><td></td></tr>
      <tr><td>CONVEYANCE ALLOWANCE</td><td>2,500.00</td><td></td><td></td></tr>
      <tr class="bold"><td>GROSS EARNINGS</td><td>23,050.00</td><td>GROSS DEDUCTIONS</td><td> 450.00 </td></tr>
      <tr class="bold"><td colspan="3">NET PAY</td><td>22,600.00</td></tr>
    </table>
  </div>

  <div class="amount-words"> 
    <tr>
   <td> Amount in Words: Twenty Three Thousand Six Hundred Only </td>
  </tr>
  </div>

  <div class="footer-note">
    ** This is a computer generated payslip and does not require signature and stamp.
  </div>
  
  </div>


<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
<script>
function printPayslip() {
    const printArea = document.getElementById('print-area');

    html2canvas(printArea, { scale: 2 }).then(canvas => {
        const win = window.open('', '_blank');
        win.document.write('<html><head><title>Print Payslip</title>');
        win.document.write('<style>body{font-family: Arial, sans-serif;} img {max-width: 100%;}</style>');
        win.document.write('</head><body>');
        win.document.body.appendChild(canvas);
        win.document.write('</body></html>');
        win.document.close();
        win.focus();

        // Delay print to allow canvas to render
        setTimeout(() => {
            win.print();
            win.close();
        }, 1000);
    });
}
</script>


@endsection
