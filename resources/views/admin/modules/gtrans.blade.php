@extends('admin.includes.body')
@section('title', 'Transaction')
@section('subtitle','Transaction')
@section('content')
    <div class="card">

        <div class="card-body">
            <table id="transactions" class="table table-striped table-hover custom-list-table">
                <thead>
                <tr>
                    <th>Shortcode</th>
                    <th>Customer Name</th>
                    <th>Telephone No</th>
                    <th>TransId</th>
                    <th>Account</th>

                    <th>Origin</th>
                    <th>Channel</th>
                    <th>Time</th>
                    <th>Amount</th>
                </tr>
                </thead>
                <tfoot>
                <tr>

                    <th colspan="8" class="text-right">Total</th>
                    <th></th>
                </tr>
                </tfoot>
            </table>

        </div>
    </div>
@endsection
@section("script")

        @if($service != null)
            <script>
                $(document).ready(function(){
                    $('#transactions').DataTable({
                        "processing": true,
                        "serverSide": true,
                        "ajax":{
                            "url": "{{ url('servicetrans') }}",
                            "dataType": "json",
                            "type": "POST",
                            "data":{ _token: "{{csrf_token()}}","service":"{{ $service }}","shortcode":"{{ $shortcode }}"}
                        },
                        "columns": [
                            { "data": "shortcode" },
                            { "data": "customer_name" },
                            { "data": "msisdn" },
                            { "data": "transaction_code" },
                            { "data": "account" },
                            { "data": "origin" },
                            { "data": "channel" },
                            { "data": "transaction_time" },
                            { "data": "amount" }
                        ],
                        "order": [[ 7, "desc" ]],
                        "dom": 'Bfrtip',
                        "buttons": [
                            {
                                extend: 'copy',
                                className: 'green glyphicon glyphicon-duplicate',
                                exportOptions:
                                    {
                                        columns: [0, 1, 2, 3, 4, 5, 6]
                                    }
                            },
                            {
                                extend: 'print',
                                className: 'green glyphicon glyphicon-print',
                                title: 'Report',
                                text: 'Print',
                                exportOptions:
                                    {
                                        modifier:
                                            {
                                                page: 'current'
                                            }
                                    }
                            },
                            {
                                extend: 'excel',
                                className: 'green glyphicon glyphicon-list-alt',
                                title: 'Report',
                                filename: 'Report',
                                exportOptions:
                                    {
                                        columns: [0, 1, 2, 3, 4, 5, 6]
                                    }
                            },
                            'csv',
                            {
                                extend: 'pdf',
                                className: 'green glyphicon glyphicon-file',
                                title: 'Report',
                                filename: 'Report',
                                exportOptions:
                                    {
                                        columns: [0, 1, 2, 3, 4, 5, 6]
                                    }
                            },
                            'pageLength'

                        ],
                        "lengthMenu": [
                            [ 10, 25, 50,100,500,1000,5000,10000,18446744073709551615 ],
                            [ '10 rows', '25 rows', '50 rows','100 rows','500 rows', '1,000 rows','5,000 rows','10,000 rows','Show all' ]
                        ],


                    });
                });
            </script>
        @else
            <script>
                $(document).ready(function(){
                    $('#transactions').DataTable({
                        "processing": true,
                        "serverSide": true,
                        "ajax":{
                            "url": "{{ url('shortcodetrans') }}",
                            "dataType": "json",
                            "type": "POST",
                            "data":{ _token: "{{csrf_token()}}","shortcode":"{{ $shortcode }}" }
                        },
                        "columns": [
                            { "data": "shortcode" },
                            { "data": "customer_name" },
                            { "data": "msisdn" },
                            { "data": "transaction_code" },
                            { "data": "account" },
                            { "data": "origin" },
                            { "data": "channel" },
                            { "data": "transaction_time" },
                            { "data": "amount" }
                        ],
                        "order": [[ 7, "desc" ]],
                        "dom": 'Bfrtip',
                        "buttons": [
                            {
                                extend: 'copy',
                                className: 'green glyphicon glyphicon-duplicate',
                                exportOptions:
                                    {
                                        columns: [0, 1, 2, 3, 4, 5, 6]
                                    }
                            },
                            {
                                extend: 'print',
                                className: 'green glyphicon glyphicon-print',
                                title: 'Report',
                                text: 'Print',
                                exportOptions:
                                    {
                                        modifier:
                                            {
                                                page: 'current'
                                            }
                                    }
                            },
                            {
                                extend: 'excel',
                                className: 'green glyphicon glyphicon-list-alt',
                                title: 'Report',
                                filename: 'Report',
                                exportOptions:
                                    {
                                        columns: [0, 1, 2, 3, 4, 5, 6]
                                    }
                            },
                            'csv',
                            {
                                extend: 'pdf',
                                className: 'green glyphicon glyphicon-file',
                                title: 'Report',
                                filename: 'Report',
                                exportOptions:
                                    {
                                        columns: [0, 1, 2, 3, 4, 5, 6]
                                    }
                            },
                            'pageLength'

                        ],
                        "lengthMenu": [
                            [ 10, 25, 50,100,500,1000,5000,10000,18446744073709551615 ],
                            [ '10 rows', '25 rows', '50 rows','100 rows','500 rows', '1,000 rows','5,000 rows','10,000 rows','Show all' ]
                        ],


                    });
                });
            </script>
        @endif

@endsection
