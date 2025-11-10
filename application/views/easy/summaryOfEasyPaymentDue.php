<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<!--<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>-->
<!--<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>-->
<!--<script src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.html5.min.js"></script>-->
<script src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.colVis.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
<style>
    tfoot input {
        width: 100%;
        padding: 3px;
        box-sizing: border-box;
    }

    tfoot {
        display: table-header-group;
    }
</style>
<div class="content-wrapper" id="app">
    <section class="content-header">
        <span style="font-size: 25px;"><?php echo $pagetitle; ?></span>
        <div class="row">
            <!--            <div class="col-md-12">-->
            <!--                <div class="box">-->
            <!--                    <div class="box-body">-->
            <!--                        --><?php //if (in_array("SM42", $blockAdd) || $blockAdd == null) { ?>
            <!--                            <b><span class="alert alert-success pull-left" id="lastProduct"></span></b>-->
            <!--                        --><?php //} ?>
            <!--                    </div>-->
            <!--                </div>-->
            <!--            </div>-->
        </div>
    </section>
    <section class="content">
        <div class="row">
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<!--            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">-->
<!--                SHOW/HIDE COLUMN-->
<!--            </button>-->

            <div class="modal fade bd-example-modal-sm"  id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-sm" role="document">
                    <div class="modal-content">
                        <div class="modal-body">
                            <div>
                                <a style="width: 250px; margin-bottom:5px;" class="toggle-vis btn btn-sm btn-primary" data-column="0">###</a><br>
                                <a style="width: 250px; margin-bottom:5px;" class="toggle-vis btn btn btn-sm btn-primary" data-column="1">Account No</a><br>
                                <a style="width: 250px; margin-bottom:5px;" class="toggle-vis btn btn btn-sm btn-primary" data-column="2">Customer</a><br>
                                <a style="width: 250px; margin-bottom:5px;" class="toggle-vis btn btn btn-sm btn-primary" data-column="3">Location</a><br>
                                <a style="width: 250px; margin-bottom:5px;" class="toggle-vis btn btn btn-sm btn-primary" data-column="4">Loan + Interest</a><br>
                                <a style="width: 250px; margin-bottom:5px;" class="toggle-vis btn btn btn-sm btn-primary" data-column="5">Loan Amount</a><br>
                                <a style="width: 250px; margin-bottom:5px;" class="toggle-vis btn btn btn-sm btn-primary" data-column="6">Instalment</a><br>
                                <a style="width: 250px; margin-bottom:5px;" class="toggle-vis btn btn btn-sm btn-primary" data-column="7">First Payment</a><br>
                                <a style="width: 250px; margin-bottom:5px;" class="toggle-vis btn btn btn-sm btn-primary" data-column="8">Paid</a><br>
                                <a style="width: 250px; margin-bottom:5px;" class="toggle-vis btn btn btn-sm btn-primary" data-column="9">Due</a><br>
                                <a style="width: 250px; margin-bottom:5px;" class="toggle-vis btn btn btn-sm btn-primary" data-column="10">Balance</a><br>
                                <a style="width: 250px; margin-bottom:5px;" class="toggle-vis btn btn btn-sm btn-primary" data-column="11">Term Type</a><br>
                                <a style="width: 250px; margin-bottom:5px;" class="toggle-vis btn btn btn-sm btn-primary" data-column="12">Terms</a><br>
                                <a style="width: 250px; margin-bottom:5px;" class="toggle-vis btn btn btn-sm btn-primary" data-column="13">First Day</a><br>
                                <a style="width: 250px; margin-bottom:5px;" class="toggle-vis btn btn btn-sm btn-primary" data-column="14">Last Day</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <table id="woonfunctietotaal" class="table table-bordered table-data3" cellspacing="0" width="100%" style="white-space: nowrap;">
                    <thead>
                    <tr style="background-color: #367fa9; color: white">
                        <th>###</th>
                        <th>Account No</th>
                        <th>Customer</th>
                        <th>Location</th>
                        <th>Loan + Interest</th>
                        <th>Loan Amount</th>
                        <th>Instalment</th>
                        <th>First Payment</th>
                        <th>Paid</th>
                        <th>Due</th>
                        <th>Balance</th>
                        <th>Term Type</th>
                        <th>Terms</th>
                        <th>First Day</th>
                        <th>Last Day</th>
                    </tr>
                    </thead>
                    <tbody id="dataBody">
                    </tbody>
                    <tfoot>
                    <tr align="right">
                        <td>Collection</td>
                        <td colspan="3">-</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td colspan="4">-</td>
                    </tr>
                    </tfoot>
                </table>
            </div>

        </div>
    </section>

    <!--  {"data": null, orderable: false, searchable: false,
                     mRender: function (data, type, row) {
                         if(row.IsPayment==0){
                         return '<a href="payment/job_payment/' + Base64.encode(row.JobInvNo) +'" class="btn btn-xs btn-primary" >Pay</a> &nbsp;';
                         }else{
                             return '<a href="#" disabled class="btn btn-xs btn-primary" >Pay</a> &nbsp;';
                         }
                     }
                 } -->
    <!--     "scrollX": true,-->
</div>
<script type="text/javascript">
    $('body').addClass('sidebar-collapse');

    var tab = null;
    var instTypeMap = {};
    instTypeMap[3] = 'Daily';instTypeMap[2] = 'Weekly';instTypeMap[1] = 'Monthly';
    $(document).ready(function() {

        $('#job-woonfunctietotaal').DataTable().destroy();
        $('#dataBody').empty();
        createFilters();
        var table = $('#woonfunctietotaal').DataTable( {
            "processing": true,
            "scrollX":        true,
            "scrollCollapse": true,
            "lengthChange": false,
            "ajax": {
                "url": "easypaymentnsummerybydateforsearchDue",
                "type": "POST"
            },

            "columns": [
                { "data": "AccNo",  render: function (data, type, row) {
                        if (row.AccNo){
                            return '<a href="../EasyPayment/invoicePrint?ac_no=' + row.AccNo + '" class="btn btn-xs btn-primary" >බැලීම</a>' +
                                ' &nbsp; <a href="../EasyPayment/easyPaymentSettlement?ac_no=' + row.AccNo + '" class="btn btn-xs btn-warning" >පියවීම</a>';
                        }
                        return 0;
                    } , "orderable": false},
                { "data": "AccNo" },
                { "data": "CusName" },
                { "data": "collector" , render: function (data, type, row) {
                        return row.name;
                    } },
                {"sClass": "text-right", "data": "FinalAmount",  render: function (data, type, row) {
                        return  accounting.formatNumber(data);
                    }},
                {"sClass": "text-right", "data": "GrossAmount",  render: function (data, type, row) {
                        return  accounting.formatNumber(data);
                    } },
                {"sClass": "text-right", "data": "InstallAmount",  render: function (data, type, row) {
                        return  accounting.formatNumber(data);
                    }},
                {"sClass": "text-right", "data": "firstPayment",  render: function (data, type, row) {
                        return  accounting.formatNumber(data);
                    }},
                {"sClass": "text-right", "data": "TotalPaid",  render: function (data, type, row) {
                        return  accounting.formatNumber(data);
                    }},
                {"sClass": "text-right", "data": "InstallAmount",  render: function (data, type, row) {
                        if (row.dueterm){
                            if (row.dueterm >= 4){
                                return  '<div class="table-data-feature text-danger"><b>' + accounting.formatNumber(data*row.dueterm) + '</b></div>';
                            } else if (row.dueterm >= 3){
                                return '<div class="table-data-feature text-primary"><b>' + accounting.formatNumber(data*row.dueterm) + '</b></div>';
                            } else if (row.dueterm > 1) {
                                return '<div class="table-data-feature text-info"><b>' + accounting.formatNumber(data*row.dueterm) + '</b></div>';
                            }
                        }
                        return '<div class="table-data-feature text-success"><b>' + accounting.formatNumber(data) + '</b></div>';
                    } },
                {"sClass": "text-right", "data": "TotalDue",  render: function (data, type, row) {
                        return  accounting.formatNumber(data);
                    }},
                { "data" : "payt_type", "mRender" : function (data, type, row) {
                        return instTypeMap[data];
                    }},
                {"sClass": "text-right", "data": "Installments",  render: function (data, type, row) {
                        return  accounting.formatNumber(data);
                    }},
                { "data": "InvDate" },
                { "data": "lastDate" }

            ],
            "select": true,

            footerCallback: function (row,data,start,end,display) {
                var api = this.api();
                var totalAmount = api.column(4,{page:'current'}).data().reduce(function ( a, b ) {
                    return parseFloat(a) + parseFloat(b);
                }, 0);
                $(api.column(4).footer()).html(accounting.formatNumber(totalAmount));

                totalAmount = api.column(5,{page:'current'}).data().reduce(function ( a, b ) {
                    return parseFloat(a) + parseFloat(b);
                }, 0);
                $(api.column(5).footer()).html(accounting.formatNumber(totalAmount));

                totalAmount = api.column(6,{page:'current'}).data().reduce(function ( a, b ) {
                    return parseFloat(a) + parseFloat(b);
                }, 0);
                $(api.column(6).footer()).html(accounting.formatNumber(totalAmount));

                totalAmount = api.column(7,{page:'current'}).data().reduce(function ( a, b ) {
                    return parseFloat(a) + parseFloat(b);
                }, 0);
                $(api.column(7).footer()).html(accounting.formatNumber(totalAmount));

                totalAmount = api.column(8,{page:'current'}).data().reduce(function ( a, b ) {
                    return parseFloat(a) + parseFloat(b);
                }, 0);
                $(api.column(8).footer()).html(accounting.formatNumber(totalAmount));

                var dueAmount = data.map(function (value, index) {
                    if (!display.includes(index)){
                        return 0;
                    }
                    if (!value.payDtl){
                        return 0;
                    }
                    return value.InstallAmount*value.payDtl.dueterm;
                });

                totalAmount = dueAmount.reduce(function ( a, b ) {
                    return parseFloat(a) + parseFloat(b);
                }, 0);
                $(api.column(9).footer()).html(accounting.formatNumber(totalAmount));

                totalAmount = api.column(10,{page:'current'}).data().reduce(function ( a, b ) {
                    return parseFloat(a) + parseFloat(b);
                }, 0);
                $(api.column(10).footer()).html(accounting.formatNumber(totalAmount));
            },

            searchDelay: 1500,
            "rowCallback": function( row, data ) {

            },
            "preDrawCallback": function( settings ) {
            },
            "order": [[ 1, 'asc' ]],
            orderCellsTop: true,
            fixedHeader: true,
            lengthMenu: [[-1, 10, 25, 100], ["All", 10, 25, 100]],
            dom: 'Bfrtip',
            buttons: [
                {
                    extend : 'colvis',
                    text : '<i class="fa fa-eye"/> / <i class="fa fa-eye-slash"/>',
                    titleAttr : 'Show/Hide columns'
                },
                {
                    extend: 'print',
                    text : '<i class="fa fa-print" />',
                    exportOptions: {
                        columns: ':visible',
                    }
                }
            ],
            columnDefs: [ {
                targets: -2,
                visible: false
            } ],
            "sScrollX": "100%",
            "scrollY": "400px"
        } );

        tab = table;

        $('a.toggle-vis').on( 'click', function (e) {
            e.preventDefault();

            var column = table.column( $(this).attr('data-column') );

            column.visible( ! column.visible() );
        } );
    });

    function clearFilters()
    {
        $('.filter-sel option:selected').removeAttr("selected");
        $('.filter-sel').val("-1");
        tab.search('').columns().search('').draw();
    }

    function createFilters()
    {
        $('#woonfunctietotaal thead tr:eq(1)').remove();
        $('#woonfunctietotaal thead tr').clone(true).appendTo( '#woonfunctietotaal thead' ).prop('id', 'cloned-th');
        var search = $.fn.dataTable.util.throttle(
            function ( i, val ) {
                tab.column(i).search( val ).draw(false);
            },
            1000
        );
        $('#woonfunctietotaal thead tr:eq(1) th').each( function (i) {
            switch (i)
            {
                case 0:
                    $(this).html( '/' ); return;
                case 12:
                    var str = '<select class="filter-sel form-control my-table-filter"><option  class="my-table-filter" value="0">- All -</option>'
                        + '<option class="my-table-filter"  value="3">Daily</option>'
                        + '<option class="my-table-filter"  value="2">Weekly</option>'
                        + '<option class="my-table-filter"  value="1">Monthly </option>'
                        +'</select>  ';
                    $(this).html(str);
                    break;

                default:
                    var title = $(this).text();
                    $(this).html( '<input class="form-control my-table-filter" type="text" placeholder="Search '+title+'" />' );
                    break;
            }
            $( 'input', this ).on( 'keyup change', function () {
                if ( tab.column(i).search() !== this.value ) {
                    search( i, this.value );
                }
            });
            $( 'select', this ).on( 'change', function () {
                if ( tab.column(i).search() !== this.value ) {
                    search( i, this.value );
                }
            });
        });
    }



    var Base64 = {
        _keyStr: "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789+/=",
        encode: function(input) {
            var output = "";
            var chr1, chr2, chr3, enc1, enc2, enc3, enc4;
            var i = 0;

            input = Base64._utf8_encode(input);

            while (i < input.length) {

                chr1 = input.charCodeAt(i++);
                chr2 = input.charCodeAt(i++);
                chr3 = input.charCodeAt(i++);

                enc1 = chr1 >> 2;
                enc2 = ((chr1 & 3) << 4) | (chr2 >> 4);
                enc3 = ((chr2 & 15) << 2) | (chr3 >> 6);
                enc4 = chr3 & 63;

                if (isNaN(chr2)) {
                    enc3 = enc4 = 64;
                } else if (isNaN(chr3)) {
                    enc4 = 64;
                }

                output = output +
                    this._keyStr.charAt(enc1) + this._keyStr.charAt(enc2) +
                    this._keyStr.charAt(enc3) + this._keyStr.charAt(enc4);

            }

            return output;
        },

        decode: function(input) {
            var output = "";
            var chr1, chr2, chr3;
            var enc1, enc2, enc3, enc4;
            var i = 0;

            input = input.replace(/[^A-Za-z0-9\+\/\=]/g, "");

            while (i < input.length) {

                enc1 = this._keyStr.indexOf(input.charAt(i++));
                enc2 = this._keyStr.indexOf(input.charAt(i++));
                enc3 = this._keyStr.indexOf(input.charAt(i++));
                enc4 = this._keyStr.indexOf(input.charAt(i++));

                chr1 = (enc1 << 2) | (enc2 >> 4);
                chr2 = ((enc2 & 15) << 4) | (enc3 >> 2);
                chr3 = ((enc3 & 3) << 6) | enc4;

                output = output + String.fromCharCode(chr1);

                if (enc3 != 64) {
                    output = output + String.fromCharCode(chr2);
                }
                if (enc4 != 64) {
                    output = output + String.fromCharCode(chr3);
                }

            }

            output = Base64._utf8_decode(output);

            return output;

        },

        _utf8_encode: function(string) {
            string = string.replace(/\r\n/g, "\n");
            var utftext = "";

            for (var n = 0; n < string.length; n++) {

                var c = string.charCodeAt(n);

                if (c < 128) {
                    utftext += String.fromCharCode(c);
                }
                else if ((c > 127) && (c < 2048)) {
                    utftext += String.fromCharCode((c >> 6) | 192);
                    utftext += String.fromCharCode((c & 63) | 128);
                }
                else {
                    utftext += String.fromCharCode((c >> 12) | 224);
                    utftext += String.fromCharCode(((c >> 6) & 63) | 128);
                    utftext += String.fromCharCode((c & 63) | 128);
                }

            }

            return utftext;
        },

        _utf8_decode: function(utftext) {
            var string = "";
            var i = 0;
            var c = c1 = c2 = 0;

            while (i < utftext.length) {

                c = utftext.charCodeAt(i);

                if (c < 128) {
                    string += String.fromCharCode(c);
                    i++;
                }
                else if ((c > 191) && (c < 224)) {
                    c2 = utftext.charCodeAt(i + 1);
                    string += String.fromCharCode(((c & 31) << 6) | (c2 & 63));
                    i += 2;
                }
                else {
                    c2 = utftext.charCodeAt(i + 1);
                    c3 = utftext.charCodeAt(i + 2);
                    string += String.fromCharCode(((c & 15) << 12) | ((c2 & 63) << 6) | (c3 & 63));
                    i += 3;
                }

            }

            return string;
        }

    };
</script>