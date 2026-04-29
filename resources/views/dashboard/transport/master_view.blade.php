<div class="row">

    <div class="col-md-12">


<div class="clearfix">
   <div class="pull-left">
       <h4 class="text-blue h4">Stoppage List</h4>
   </div>
</div>


<table class="table hover data-table-export nowrap">
   <thead>
       <tr>
           {{-- <th class="table-plus datatable-nosort">Sr. No.</th> --}}
           <th>Sr.No</th>
           <th>Route Name</th>
           <th>Vehicle</th>
           <th>Stop Name</th>
           <th>Distance (KM)</th>
           <th>Charges (₹)</th>
           <th>Time</th>
       </tr>
   </thead>
   <tbody>
       @php $counter = 1 @endphp
       @foreach($allStopages as $stopage)
       <tr>
           <td class="table-plus">{{ $counter++ }}</td>
           <td>{{ $stopage->route }}</td>
           <td>{{ $stopage->vehicle_no ?? 'PP'}}</td>
           <td>{{ $stopage->stopage_name }}</td>
           <td>{{ $stopage->distance }} KM</td>
           <td>₹{{ $stopage->charges }}</td>
           <td>{{ date('h:i A', strtotime($stopage->time)) }}</td>
       </tr>
       @endforeach
   </tbody>
</table>

</div>
</div>
