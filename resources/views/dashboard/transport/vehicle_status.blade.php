@extends('layouts.dashboardapp')

@section('content')
<style>
    .table-responsive {
        overflow-x: auto;
        width: 100%;
        margin-bottom: 1rem;
    }

    .defaulter {
        background-color: #f8d7da !important; /* Light red background for defaulter */
        color: #721c24 !important;            /* Dark red text */
    }

    .details-control {
        cursor: pointer;
    }
</style>
<div class="row">

    <div class="col-md-12">


<div class="clearfix">
   <div class="pull-left">
       <h4 class="text-blue h4">Vehicle Status</h4>
   </div>
</div>

      <div class="row">
                <div class="col-md-2 col-sm-12">
                    <div class="form-group">
                        <label>Vehicle</label>
                        <select id="vehicle_no" class="form-control">
                            <option value="">-- Select Vehicle --</option>
                            @foreach ($vehicles as $vehicle)
                                <option value="{{ $vehicle->vehicle_no }}">{{ $vehicle->vehicle_no }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
        </div>
        
<div class="row mt-3">
    <div class="col-md-12">
      
      <div class="accordion mt-3" id="vehicleAccordion" style="display:none;">

    <!-- Collapse 1: Daily Status -->
    <div class="card">
        <div class="card-header" id="headingOne">
            <h5 class="mb-0">
                <button class="btn btn-link" type="button"
                        data-toggle="collapse"
                        data-target="#dailyStatus"
                        aria-expanded="true">
                    📅 Day Wise Fuel & Distance Status
                </button>
            </h5>
        </div>

        <div id="dailyStatus" class="collapse show" data-parent="#vehicleAccordion">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dailyTable">
                        <thead class="thead-dark">
                            <tr>
                                <th>#</th>
                                <th>Date</th>
                                <th>Opening KM</th>
                                <th>Closing KM</th>
                                <th>Opening Fuel</th>
                                <th>Closing Fuel</th>
                                <th>Running Distance</th>
                                <th>Fuel Consumption</th>
                                <th>Average</th>
                                <th>Opening Pic</th>
                                <th>Closing Pic</th>
                            </tr>
                        </thead>
                        <tbody id="dailyTableBody"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Collapse 2: Fuel Filling -->
    <div class="card">
        <div class="card-header" id="headingTwo">
            <h5 class="mb-0">
                <button class="btn btn-link collapsed" type="button"
                        data-toggle="collapse"
                        data-target="#fuelFilling"
                        aria-expanded="false">
                    ⛽ Fuel Filling Details
                </button>
            </h5>
        </div>

        <div id="fuelFilling" class="collapse" data-parent="#vehicleAccordion">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="fuelTable">
                        <thead class="thead-dark">
                            <tr>
                                <th>#</th>
                                <th>Date</th>
                                <th>Fuel Filled?</th>
                                <th>Fuel Quantity</th>
                                <th>Fuel Rate</th>
                                <th>Meter Pic</th>
                                <th>Receipt</th>
                            </tr>
                        </thead>
                        <tbody id="fuelTableBody"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>

      
      
      
    </div>
</div>





</div>
</div>


<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">


<script>
$(document).ready(function () {

    $('#vehicle_no').change(function () {

        let vehicleNo = $(this).val();
        var clientId = "{{ $client }}";

        if (vehicleNo === '') {
            $('#vehicleTable').hide();
            return;
        }

        $.ajax({
            url: `/${clientId}/getVehicleDetails`,
            type: 'GET',
            data: {
                vehicle_no: vehicleNo
            },
            success: function (response) {
if (response.status) {

                let dailyRows = '';
                let fuelRows = '';
                let i = 1, j = 1;
            
                $.each(response.data, function (index, item) {
            
                   let openingActions = item.opening_meter_url
                ? `
                  <i class="fa fa-eye text-primary view-image"
                     data-img="${item.opening_meter_url}"
                     style="cursor:pointer;"></i>
                  &nbsp;
                  <a href="${item.opening_meter_url}"
                     download
                     title="Download">
                     <i class="fa fa-download text-success"></i>
                  </a>
                  `
                : 'N/A';
            
            let closingActions = item.closing_meter_url
                ? `
                  <i class="fa fa-eye text-primary view-image"
                     data-img="${item.closing_meter_url}"
                     style="cursor:pointer;"></i>
                  &nbsp;
                  <a href="${item.closing_meter_url}"
                     download
                     title="Download">
                     <i class="fa fa-download text-success"></i>
                  </a>
                  `
                : 'N/A';
            
            let fuelMeterActions = item.fuel_fill_mtr_reading_pic_url
                ? `
                  <i class="fa fa-eye text-primary view-image"
                     data-img="${item.fuel_fill_mtr_reading_pic_url}"
                     style="cursor:pointer;"></i>
                  &nbsp;
                  <a href="${item.fuel_fill_mtr_reading_pic_url}"
                     download
                     title="Download">
                     <i class="fa fa-download text-success"></i>
                  </a>
                  `
                : 'N/A';
            
            let receiptActions = item.fuel_filled_recpt_pic_url
                ? `
                  <i class="fa fa-eye text-primary view-image"
                     data-img="${item.fuel_filled_recpt_pic_url}"
                     style="cursor:pointer;"></i>
                  &nbsp;
                  <a href="${item.fuel_filled_recpt_pic_url}"
                     download
                     title="Download">
                     <i class="fa fa-download text-success"></i>
                  </a>
                  `
                : 'N/A';

        /* -------- Collapse 1 : Daily Status -------- */
        dailyRows += `
            <tr>
                <td>${i++}</td>
                <td>${item.formatted_datetime ?? '-'}</td>
                <td>${item.opening_km_reading ?? '-'} KM</td>
                <td>${item.closing_km_reading ?? '-'} KM</td>
                <td>${item.opening_fuel_reading ?? '-'} Lt.</td>
                <td>${item.closing_fuel_reading ?? '-'} KM</td>
                <td>${item.closing_km_reading > 0 ? (item.closing_km_reading - item.opening_km_reading)+'KM' : '-'} </td>
                <td>${ item.today_fuel_consumption ?  item.today_fuel_consumption+'Lt.' :  '-'}</td>
                <td>${item.average ?? '-'}</td>
                <td class="text-center">${openingActions}</td>
                <td class="text-center">${closingActions}</td>
            </tr>
        `;

        /* -------- Collapse 2 : Fuel Filling -------- */
        if (item.is_fuel_fielled_today == 'YES') {
            fuelRows += `
                <tr>
                    <td>${j++}</td>
                    <td>${item.formatted_datetime ?? '-'}</td>
                    <td>Yes</td>
                    <td>${item.fuel_filled ?? '-'} Lt</td>
                    <td>${item.fuel_rate_per_ltr ?? '-'} /Lt</td>
                    <td class="text-center">${fuelMeterActions}</td>
                    <td class="text-center">${receiptActions}</td>
                </tr>
            `;
        }
    });

    $('#dailyTableBody').html(dailyRows);
    $('#fuelTableBody').html(fuelRows);

    $('#vehicleAccordion').show();
}
 else {
                    $('#vehicleTableBody').html('');
                    $('#vehicleTable').hide();
                    alert(response.message);
                }
            },
            error: function () {
                alert('Server error!');
            }
        });
    });
    
    
    

});

$(document).on('click', '.view-image', function () {
    let imgSrc = $(this).data('img');
    $('#meterImage').attr('src', imgSrc);
    $('#meterImageModal').modal('show');
});
</script>
<div class="modal fade" id="meterImageModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Meter Image</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body text-center">
                <img id="meterImage" src="" class="img-fluid rounded">
            </div>
        </div>
    </div>
</div>



@endsection