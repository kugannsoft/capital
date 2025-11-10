<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>

<div class="content-wrapper">
    <section class="content-header">
        <?php echo $pagetitle; ?>
        <?php echo $breadcrumb; ?>
    </section>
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
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-default">
                    <div class="box-body">
                        <div class="row">
                            <form id="filterform">
                                <div class="input-daterange input-group" id="datepicker">
                                    <input type="hidden" class="form-control" name="startdate" id="startdate" >

                                    <input type="hidden" class="form-control" name="enddate" id="enddate" >
                                </div>
                                <div class="col-lg-2">
                                    <div id="reportrange" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 100%">
                                        <i class="fa fa-calendar"></i>&nbsp;
                                        <span></span>
                                        <i class="fa fa-caret-down"></i>
                                    </div>
                                </div>
                               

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

                                <div class="col-md-2">
                                    <select class="form-control" name="route" id="route">
                                        <option value="">--Select Route--</option>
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
                                </div>
                                <div class="col-md-1">
                                    <button type="submit" class="btn btn-flat btn-success">Show</button>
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
                                <td>Inv No</td>
                                <td>Acc No</td>
                                <td style="width: 90px;">Date</td>
                                <td style="width: 150px;">Customer</td>
                                <td>Loan</td>
                                <td>Loan + Interest</td>
                                <td>Terms</td>
                                <td>Intrest Received</td>
                                <!-- <td>Total Paid</td> -->
                                <td>Due Terms</td>
                                <td>Due Amount</td>
                                <td>Paid Terms</td>
                                <td style='display:none;'>Arrears Amount</td>
                                <td style='display:none;'>Arrears Terms</td>
                                <td>Installment</td>
                                <td style='display:none;'>Need Collection</td>
                                <td>Day Paid Amount</td>
                                <!-- <td>Daily Profit</td> -->
                            </tr>
                            </thead>
                            <tbody>
                            </tbody>
                            <tfoot>
                            <tr>
                                <!-- <th colspan="2">Total Loan Amount</th>
                                <th id="tatalwithoutInt" style="text-align: right;color: #00aaf1;"></th>
                                <th></th>
                                <th colspan="3"></th>
                                <th id="totdaycoll" style="text-align: right;color: #00aaf1;"></th>
                                <th></th>
                                <th colspan="3"> Total Day Paid Amount</th>
                                <th id="TotalPayment" style="text-align: right;color: #00aaf1;"></th> -->
                            </tr>
                            <tr>
                                <td colspan=""><b>Total</b></td>
                                <th  colspan="7" id="TotaloneTerm" style="text-align: right;color: #00aaf1;"></th>
                               
                                <th  colspan="2" id="dueamount" style="text-align: right;color: #00aaf1;"></th>
                                <th  colspan="3" id="TotalPayment" style="text-align: right;color: #00aaf1;"></th>
                            </tr>

                            <tr>
                                <td colspan=""><b>Total Loan</b></td>
                                <th  colspan="7" id="loantotal" style="text-align: right;color: #00aaf1;"></th>
                               
                            </tr>
                            <tr>
                                <!-- <td colspan="2"><b>Total Paid Amount</b></td>
                                <th id="paidtotal" style="text-align: right;color: #00aaf1;"></th>
                                <td></td>
                                <td colspan="3"><b>Total Loan</b></td>
                                <th id="loantotal" style="text-align: right;color: #00aaf1;"></th>
                                <td></td>
                                <td colspan="3"><b></b></td> -->
                                <!-- row.append($("<td class='accProfit' align='right'>" + parseFloat((rowData.PayAmount/rowData.InstallAmount)*(rowData.Interest/rowData.InterestTerm)).toFixed(3) + "</td>")); -->
                            </tr>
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
$('body').addClass('sidebar-collapse');
    $('.input-daterange').datepicker({
        autoclose: true,
        format: 'yyyy-mm-dd'
    });

    $("#route").select2({
        placeholder: "Select a Route"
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
    $('#filterform').submit(function (e) {
        e.preventDefault();
        $.ajax({
            type: 'POST',
            url: "easypaymentnsummerybydate",
            data: $(this).serialize(),
            success: function (data) {
                var result = JSON.parse(data);
                payDtl = result.paidDetails;
                paidAmount = result.paidAmount;
                $('#saletable tbody').empty();
                drawTable(result.invHead,payDtl,paidAmount);

                  let uniqueAccounts = new Set(result.invHead.map(row => row.CusCode));
                    $('#loantotal').html(uniqueAccounts.size);

                $('#totdaycoll').html(accounting.formatMoney(sumcolumn('totalamount')));
                $('#dueamount').html(accounting.formatMoney(sumcolumn('totaldue')));
               
                $('#needcoll').html(accounting.formatMoney(sumcolumn('oneTerm')));
                $('#paidtotal').html(accounting.formatMoney(sumcolumn('PayAmount')));
               
                $('#arrearstoaal').html(accounting.formatMoney(sumcolumn('arrearstoaal')));

                $('#totalneta').html(accounting.formatMoney(sumcolumn('netamount')));
                $('#totalpr').html(accounting.formatMoney(sumcolumn('profit')));
                $('#totalsettlle').html(accounting.formatMoney(sumcolumn('settlleamount')));
                $('#totalDue').html(accounting.formatMoney(sumcolumn('creditamount')-sumcolumn('settlleamount')));
                $('#tatalwithoutInt').html(accounting.formatMoney(sumcolumn('tatalwithoutInt')));
                $('#TotalPayment').html(accounting.formatMoney(sumcolumn('TotalPayment')));
                $('#TotalProfit').html(accounting.formatMoney(sumcolumn('accProfit')));
                $('#TotaloneTerm').html(accounting.formatMoney(sumcolumn('oneTerm')));
            }
        })
    });

    function drawTable(data,payDtl,paidAmount) {
        for (var i = 0; i < data.length; i++) {
            var headData = data[i];
            var payDtlObj = payDtl.find(function (item) {
                return item.InvNo === headData.InvNo;

            });

            drawRow(headData,payDtlObj,paidAmount);
        }
    }

    function drawRow(rowData,payDtlObj,paidAmountObj) {

        console.log(rowData);
        var row = $("<tr/>");

        $("#saletable").append(row);

        row.append($("<td><a href='<?php echo base_url() ?>admin/Salesinvoice/view_sales_invoice/"+Base64.encode(rowData.InvNo)+"' >" + rowData.InvNo + "</a></td>"));
        row.append($("<td>"+ rowData.AccNo +"</td>"));
        row.append($("<td>" + rowData.PayDate + " <br> TP No</td>"));
        row.append($("<td><a href='<?php echo base_url() ?>admin/payment/view_customer/" + (rowData.CusCode) +"' >" + rowData.RespectSign +" "+ rowData.CusName+ "</a> <br>"+ rowData.ContactNo + " </td>"));
        row.append($("<td class='tatalwithoutInt' align='right'>" + accounting.formatMoney(rowData.GrossAmount) + "</td>"));
        row.append($("<td class='totalamount' align='right'>" + accounting.formatMoney(rowData.FinalAmount) + "</td>"));
        row.append($("<td class='netamount' align='right'>" + parseFloat(rowData.FinalAmount/rowData.InstallAmount).toFixed(0) + "</td>"));
        row.append($("<td class='oneTerm' align='right'>" + parseFloat((rowData.FinalAmount-rowData.GrossAmount)/(rowData.FinalAmount/rowData.InstallAmount)).toFixed(2) + "</td>"));
       
        row.append($("<td class='paidtotalterm' align='right'>" + parseFloat(rowData.PayAmount/rowData.InstallAmount).toFixed(3) + "</td>"));
        row.append($("<td class='totaldue' align='right'>" + accounting.formatMoney(rowData.TotalDue) + "</td>"));
        row.append($("<td class='totalduetem' align='right'>" + parseFloat((rowData.FinalAmount/rowData.InstallAmount)-(rowData.PayAmount/rowData.InstallAmount)).toFixed(3) + "</td>"));
        if (payDtlObj) {
            row.append($("<td class='arrearstoaal' align='right' style='display:none;'>" + accounting.formatMoney(rowData.InstallAmount * payDtlObj.dueterm) + "</td>"));
            row.append($("<td class='arrearsterm' align='right' style='display:none;'>" + payDtlObj.dueterm + "</td>"));
        } else {
            row.append($("<td class='arrearstoaal' align='right' style='display:none;'>" + accounting.formatMoney(0) + "</td>"));
            row.append($("<td class='arrearsterm' align='right' style='display:none;'>" + 0 + "</td>"));
        }
        row.append($("<td class='needcoll' align='right'>" + accounting.formatMoney(rowData.InstallAmount) + "</td>"));
        if (payDtlObj) {
            row.append($("<td class='totdaycoll' align='right' style='display:none;'>" + accounting.formatMoney(parseFloat(rowData.InstallAmount) + (parseFloat(rowData.InstallAmount) * parseFloat(payDtlObj.dueterm))) + "<br>......................</td>"));
        } else {
            row.append($("<td class='totdaycoll' align='right' style='display:none;'>" + accounting.formatMoney(rowData.InstallAmount) + "<br>......................</td>"));
        };
        row.append($("<td class='TotalPayment' align='right'>" + parseFloat(rowData.TotalPayment).toFixed(3) + "</td>"));
        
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