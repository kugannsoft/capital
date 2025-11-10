test<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>

<div class="content-wrapper">
    <section class="content-header">
        <?php echo $pagetitle; ?>
        <?php echo $breadcrumb; ?>

    <style>
        #saletable thead {
            position: sticky;
            top: 0;
            background-color: #a3e4d7;
            z-index: 1;  
        }

        .table-responsive {
            max-height: 800px;  /* Adjust the height as needed */
            overflow-y: auto;
        }
    </style>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-default">
                    <div class="box-body">
                        <div class="row">
                            <form id="filterform">
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="isall" class="control-label">
                                            <input class="rpt_icheck" type="checkbox" name="isall"> 
                                            All
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-daterange input-group" id="datepicker">
                                        <input type="text" class="form-control" name="startdate" value="<?php echo date("Y-m-d") ?>"/>
                                        <span class="input-group-addon">to</span>
                                        <input type="text" class="form-control" name="enddate"  id="enddate" value="<?php echo date("Y-m-d") ?>"/>
                                    </div>
                                </div>
                                <!-- <div class="col-lg-2">
                                    <div class="input-daterange input-group" id="datepicker">
                                        <input type="text" class="form-control" name="date" value="<?php echo date("Y-m-d") ?>"/>
                                    </div>
                                </div> -->
                               

                                <div class="col-md-2">
                                    <select class="form-control" name="inv_loan" id="inv_loan">
                                       
                                        <option value="1">--Inventry Loan--</option>
                                        <option value="2">--Normal loans--</option>
                                        <option value="3">--All loans--</option>
                                    </select> 
                                </div>

                                <div class="col-md-2">
                                    <select class="form-control" name="du_type" id="du_type">
                                        <option value="0">--ALL--</option>
                                        <option value="1">--Monthly--</option>
                                        <option value="2">--Weekly--</option>
                                        <option value="3">--Daily--</option>
                                    </select> 
                                </div>
                                <!-- <div class="col-md-2">
                                    <select class="form-control" name="route" id="route" multiple="multiple">
                                        <option value="">--Select Location--</option>
                                        <?php foreach ($locations AS $loc) { ?>
                                            <option value="<?php echo $loc->id ?>"><?php echo $loc->name ?></option>
                                        <?php } ?>
                                    </select>
                                    <input type="hidden" name="route_ar" id="route_ar">
                                </div>
                               <div class="col-md-2">
                                    <select class="form-control" name="salesperson" id="salesperson">
                                        <option value="">--Select Salesperson--</option>
                                        <?php foreach ($salesperson AS $loc) { ?>
                                            <option value="<?php echo $loc->RepID ?>"><?php echo $loc->RepName ?></option>
                                        <?php } ?>
                                    </select>
                                </div> -->
                                <div class="col-md-1">
                                    <button type="submit" id="showReport" class="btn btn-flat btn-success">Show</button>
                                </div>
                            </form>
                            <div class="col-md-1">
                                <button onclick="printdiv()" class="btn btn-flat btn-default">Print</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="box box-default">
                    <div class="table-responsive" style="max-height: 700px; overflow-y: auto;">
                        <table id="saletable" class="table table-bordered">
                            <thead>
                            <tr>
                                <td>Account No</td>
                                <td style="width: 150px;">Customer</td>
                                <td>Start Date</td>
                                <td>End Date</td>
                                <td>Phone</td>
                                <td>Loan</td>
                                <td>Period</td>
                                <td>Due</td>
                                <td>Due Terms</td>
                                <td> Arrears Amount </td>
                               
                                <td>Installment</td>
                                <td>Paid</td>
                                <td>Customer Signature</td>
                                <td>Employee Signature</td>
                            </tr>
                            </thead>
                            <tbody>
                            </tbody>
                            <tfoot style="font-size: 12px; display: table-row-group">
                            <tr>
                           
                                <th colspan="5">Total </th>
                                <th id="tatalwithoutInt" style="text-align: right;color: #00aaf1;"></th>
                         
                                 
                                <th></th>
                                <th id="dueamount" style="text-align: right;color: #00aaf1;"></th>
                                  <th></th>
                                 <th id="arrearstoaal" style="text-align: right;color: #00aaf1;"></th>
                                  <th id="needcoll" style="text-align: right;color: #00aaf1;"></th>
                                  <th id="paidtotal" style="text-align: right;color: #00aaf1;"></th>
                                <th></th>
                                <td colspan="2"><b>Total Loans</b></td>
                                <th id="loantotal" style="text-align: right;color: #00aaf1;"></th>
                           
                            </tr>
                            <!-- <tr>
                                <td colspan="2"><b>Paid Total Amount</b></td>
                                <th id="paidtotal" style="text-align: right;color: #00aaf1;"></th>
                                <td></td>
                                <td colspan="4"><b>Arrears For Today</b></td>
                                <th id="arrearstoaal" style="text-align: right;color: #00aaf1;"></th>
                                <td></td>
                                <th colspan="3"></th>
                                <th style="text-align: right;color: #00aaf1;"></th>
                            </tr>
                            <tr>
                                <td colspan="2"><b>Will Receive Amount</b></td>
                                <th id="dueamount" style="text-align: right;color: #00aaf1;"></th>
                                <td></td>
                                <td colspan="4"><b>Need Collection Today Total</b></td>
                                <th id="totdaycoll" style="text-align: right;color: #00aaf1;"></th>
                                <td></td>
                                <td colspan="3"><b>Total Loans</b></td>
                                <th id="loantotal" style="text-align: right;color: #00aaf1;"></th>
                            </tr> -->
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!--print view modal-->
        <div id="salesbydateprint" class="modal fade bs-add-category-modal-lg" tabindex="-1" role="dialog" aria-hidden="false">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <!-- load data -->
                </div>
            </div>
        </div>
    </section>
</div>

<script>
$(document).ready(function () {
    $('input[name="isall"]').change(function () {
        if ($(this).is(':checked')) {
            
            $('#startdate, #enddate').closest('.input-group, .form-group').hide(); 
            $('#inv_loan, #du_type').closest('.col-md-2').hide();
            $('#reportrange').closest('.col-lg-2').hide();
        } else {
            
            $('#startdate, #enddate').closest('.input-group, .form-group').show();
            $('#inv_loan, #du_type').closest('.col-md-2').show();
            $('#reportrange').closest('.col-lg-2').show();
        }
    });
});
</script>
<script>
    $('body').addClass('sidebar-collapse');
    $('.input-daterange').datepicker({
        autoclose: true,
        format: 'yyyy-mm-dd'
    });

    $("#route").select2({
        placeholder: "Select Route"
    });
    var loc =[];
    $("#route").change(function(){
        loc.length=0;

        $("#route :selected").each(function(){
            loc.push($(this).val());
        });
        $("#route_ar").val(JSON.stringify(loc));
    });

    var payDtl = '';
    var needToCloseAmount = 0;
    var needToCloseCount = 0;
    var newTotalDue = 0;
    $('#filterform').submit(function (e) {
        e.preventDefault();
        $.ajax({
            type: 'POST',
            url: "ArrearsAndTargetByMonth",
            data: $(this).serialize(),
            success: function (data) {
                var result = JSON.parse(data);
                payDtl = result.paidDetails;
                $('#saletable tbody').empty();
                drawTable(result.invHead,payDtl);

                  let uniqueAccounts = new Set(result.invHead.map(row => row.CusCode));
                    $('#loantotal').html(uniqueAccounts.size);

                $('#totala').html(accounting.formatMoney(sumcolumn('totalamount')));
                $('#dueamount').html(accounting.formatMoney(sumcolumn('totaldue')));
                $('#totdaycoll').html(accounting.formatMoney(sumcolumn('needcoll')+ sumcolumn('arrearstoaal')));
                $('#needcoll').html(accounting.formatMoney(sumcolumn('needcoll')));
                $('#paidtotal').html(accounting.formatMoney(sumcolumn('paidtotal')));
                $('#arrearstoaal').html(accounting.formatMoney(sumcolumn('arrearstoaal')));

                $('#totalneta').html(accounting.formatMoney(sumcolumn('netamount')));
                $('#totalpr').html(accounting.formatMoney(sumcolumn('profit')));
                $('#totalsettlle').html(accounting.formatMoney(sumcolumn('settlleamount')));
                $('#totalDue').html(accounting.formatMoney(sumcolumn('creditamount')-sumcolumn('settlleamount')));
                $("#showReport").attr('disabled',true);
                $('#tatalwithoutInt').html(accounting.formatMoney(sumcolumn('tatalwithoutInt')));
            }
        })
    });

    function drawTable(data, payDtl) {
 
    const groupedData = groupBy(data, 'name');


    $('#saletable tbody').empty();


    for (const location in groupedData) {
      
        $('#saletable tbody').append(`
            <tr>
                <th colspan="16" style="text-align: left; background-color: #f0f0f0;">
                    Location: ${location}
                </th>
            </tr>
        `);

       
        const locationData = groupedData[location];
        locationData.forEach(rowData => {
            const payDtlObj = payDtl.find(item => item.InvNo === rowData.InvNo);
            drawRow(rowData, payDtlObj);
        });
    }
}


function groupBy(array, key) {
    return array.reduce((result, currentItem) => {
        const groupKey = currentItem[key];
        if (!result[groupKey]) {
            result[groupKey] = [];
        }
        result[groupKey].push(currentItem);
        return result;
    }, {});
}

function drawRow(rowData, payDtlObj) {
    const row = $("<tr>");

    $("#saletable tbody").append(row);

    row.append($("<td>" + rowData.AccNo + "</td>"));
    row.append($("<td><a href='<?php echo base_url() ?>admin/payment/view_customer/" + (rowData.CusCode) + "' >" + rowData.CusName + " " + rowData.RespectSign + " </a>" + " </td>"));
    row.append($("<td>" + rowData.InvDate + " </td>"));
    row.append($("<td>" + rowData.lastDate + " </td>"));
    row.append($("<td>" +rowData.ContactNo + "</td>"));
    
    row.append($("<td class='tatalwithoutInt' align='right'>" + accounting.formatMoney(rowData.GrossAmount) + "</td>"));
    
    row.append($("<td class='netamount' align='right'>" + parseFloat(rowData.FinalAmount / rowData.InstallAmount).toFixed(0) + "</td>"));
    row.append($("<td class='totaldue' align='right'>" + accounting.formatMoney(rowData.FinalAmount - rowData.TotalPaid) + "</td>"));
    row.append($("<td class='totalduetem' align='right'>" + (parseFloat(rowData.FinalAmount / rowData.InstallAmount) - parseFloat(rowData.TotalPaid / rowData.InstallAmount)).toFixed(3) + "</td>"));
    if (payDtlObj) {
        row.append($("<td class='arrearstoaal' align='right'>" + accounting.formatMoney(rowData.InstallAmount * payDtlObj.dueterm) + "</td>"));
        
    } else {
        row.append($("<td class='arrearstoaal' align='right'>" + accounting.formatMoney(rowData.FinalAmount - rowData.TotalPaid) + "</td>"));
       
    }

    row.append($("<td class='needcoll' align='right'>" + accounting.formatMoney(rowData.InstallAmount) + "</td>"));
    row.append($("<td class='paidtotal' align='right'>" + accounting.formatMoney(rowData.TotalPaid) + "</td>"));
    row.append($("<td>" +  + "</td>"));
    row.append($("<td>" +  + "</td>"));
}

    function sumcolumn(rclass){
        var sum = 0;
        var elemnt = document.getElementsByClassName(rclass);
        $(elemnt).each(function () {
            var value = accounting.unformat($(this).text());

            if (!isNaN(value) && value.length != 0) {
                sum += parseFloat(value);
            }
        });
        return sum;
    }

    function loadprint() {
        $('.modal-content').load('<?php echo base_url() ?>admin/report/', function (result) {
            $('#salesbydateprint').modal({show: true});
        });
    }

    function printdiv() {
        $("#saletable").print({
            prepend:"<h3 style='text-align:center'>Date vise Sales Report</h3><hr/>",
            title:'Date vise Sales Report'
        });
    }

    $(function() {

        var start = moment().subtract(29, 'days');
        var end = moment();

        function cb(start, end) {
            $('#reportrange span').html(start.format('YYYY-MM-DD') + ' - ' + end.format('YYYY-MM-DD'));
            $('#startdate').val(start.format('YYYY-MM-DD'));
            $('#enddate').val(end.format('YYYY-MM-DD'));
        }

        $('#reportrange').daterangepicker({
            startDate: start,
            endDate: end,
            ranges: {
                'Today': [moment(), moment()],
                'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                'This Month': [moment().startOf('month'), moment().endOf('month')],
                'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
            }
        }, cb);

        cb(start, end);

    });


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
