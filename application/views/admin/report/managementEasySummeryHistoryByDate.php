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
                                <!-- <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="isCut" class="control-label" > Inventry Loan <span class="required"></span> 
                                        <input type="radio" checked required="required" class="prd_icheck"  name="inv_loan" id="inv_loan" value="1"></label>
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">
                                      
                                        <label for="isCut" class="control-label" >Normal loans<span class="required"></span> 
                                        <input type="radio" checked required="required" class="prd_icheck"  name="inv_loan" id="inv_loan" value="2"></label>
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">
                                      
                                        <label for="isCut" class="control-label" >All loans<span class="required"></span> 
                                        <input type="radio" checked required="required" class="prd_icheck"  name="inv_loan" id="inv_loan" value="3"></label>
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
                                <div class="col-md-2">
                                    <select class="form-control" name="route" id="route">
                                        <option value="">--Select the location--</option>
                                        <?php foreach ($locations AS $loc) { ?>
                                            <option value="<?php echo $loc->id ?>"><?php echo $loc->name ?></option>
                                        <?php } ?>
                                    </select>
                                    <input type="hidden" name="route_ar" id="route_ar">
                                </div>
                                <div class="col-md-2">
                                    <select class="form-control" name="salesperson" id="salesperson">
                                        <option value="">--Select  Salesperson--</option>
                                        <?php foreach ($salesperson AS $loc) { ?>
                                            <option value="<?php echo $loc->RepID ?>"><?php echo $loc->RepName ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                               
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
                    <div class="table-responsive" style="max-height: 800px; overflow-y: auto;">
                        <table id="saletable" class="table table-bordered" style="width: 1500px">
                            <thead style="display: table-row-group">
                            <tr>
                            <td style="width: 80px;">Acc No</td>
                                <td style="width: 90px;">Start Date</td>
                                <td style="width: 150px;">End Date</td>
                                <td style="width: 300px;">Customer Name</td>
                                <td style="width: 110px;">Salesperson</td>
                                <td style="width: 50px;">Location</td>
                                <td style="width: 50px;">Loan </td>
                                <td style="width: 50px;">Loan  + interest</td>
                                <td style="width: 20px;">Terms</td>
                                <td style="width: 50px;">Installment</td>
                                <td style="width: 50px;">Paid Amount</td>
                            </tr>
                            </thead>
                            <tbody style="font-size: 14px;">
                            </tbody>
                            <tfoot style="font-size: 14px; display: table-row-group">
                            <tr>
                                <th colspan="2">Total loan</th>
                                <th id="onlyloan" style="text-align: right;color: #00aaf1;"></th>
                                <th></th>
                                <td colspan="3"><b>Total installments </b></td>
                                <th colspan="3" id="needcoll" style="text-align: right;color: #00aaf1;"></th>
                                <th></th>
                            </tr>
                            <tr>
                                <td colspan="2"><b>Total Loan and interest</b></td>
                                <th id="totala" style="text-align: right;color: #00aaf1;"></th>
                                <td></td>
                                <th colspan="3">Total Paid Amount</th>
                                <th colspan="3" id="totdaycoll" style="text-align: right;color: #00aaf1;"></th>
                                <td></td>
                            </tr>
                            <tr>
                                <td colspan="2"><b>Total loans</b></td>
                                <th id="loantotal" style="text-align: right;color: #00aaf1;"></th>
                                <td></td>
                                <th colspan="3"></th>
                                <th colspan="3" id="" style="text-align: right;color: #00aaf1;"></th>
                                <td></td>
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
    var payDtlOver = '';
    var payDtlToday = '';
    var needToCloseAmount = 0;
    var needToCloseCount = 0;
    var newTotalDue = 0;
    var todayCollection = 0;
    $('#filterform').submit(function (e) {
        e.preventDefault();
        $.ajax({
            type: 'POST',
            url: "managementEasypaymentnsummeryHistorybydate",
            data: $(this).serialize(),
            success: function (data) {
                var result = JSON.parse(data);
                payDtl = result.paidDetails;
                payDtlOver = result.paidDetailsOver;
                payDtlToday = result.todayPay;
                $('#saletable tbody').empty();
                drawTable(result.invHead,payDtl,payDtlToday);

                $('#FinishLoantotal').html(needToCloseCount);
                $('#FinishLoantotalAmount').html(accounting.formatMoney(needToCloseAmount));
                $('#todayCollection').html(accounting.formatMoney(todayCollection));

                $('#totala').html(accounting.formatMoney(sumcolumn('totalamount')));
                $('#onlyloan').html(accounting.formatMoney(sumcolumn('onlyloan')));
                $('#dueamount').html(accounting.formatMoney(sumcolumn('totaldue')));
                $('#totdaycoll').html(accounting.formatMoney(sumcolumn('totdaycoll')));
                $('#needcoll').html(accounting.formatMoney(sumcolumn('needcoll')));
                $('#paidtotal').html(accounting.formatMoney(sumcolumn('paidtotal')));
                $('#loantotal').html(result.invHead.length);
                $('#arrearstoaal').html(accounting.formatMoney(sumcolumn('arrearstoaal')));

                $('#totalneta').html(accounting.formatMoney(sumcolumn('netamount')));
                $('#totalpr').html(accounting.formatMoney(sumcolumn('profit')));
                $('#totalsettlle').html(accounting.formatMoney(sumcolumn('settlleamount')));
                $('#totalDue').html(accounting.formatMoney(sumcolumn('creditamount')-sumcolumn('settlleamount')));

                $("#showReport").attr('disabled',true);
            }
        })
    });

    function drawTable(data,payDtl,payDtlToday) {
        for (var i = 0; i < data.length; i++) {
            var headData = data[i];
            var payDtlObj = payDtl.find(function (item) {
                return item.InvNo === headData.InvNo;

            });

            var payDtlObjOverToday = payDtlToday.find(function (item) {
                return item.InvNo === headData.InvNo;

            });

            drawRow(headData,payDtlObj,payDtlObjOverToday);
        }
    }
    function drawRow(rowData,payDtlObj,payDtlObjOverToday) {

        var TodayDate = new Date().toISOString().slice(0, 10);

        if (rowData.firstPayment == 0.00){
            newTotalDue =  rowData.FinalAmount;
        } else {
            newTotalDue = rowData.TotalDue;
        }

        if (TodayDate === rowData.lastDate) {
            needToCloseCount += 1;
            needToCloseAmount += parseFloat(newTotalDue);
            var row = $("<tr style='background: #ff9ca6'>");
        } else {
            var row = $("<tr>");

        }

        if (payDtlObj == null) {
            todayCollection += parseFloat(rowData.InstallAmount);
        }


        $("#saletable").append(row);

        row.append($("<td style='width: '>" + rowData.AccNo + "</td>"));
        row.append($("<td>" + rowData.PayDate + " </td>"));
        row.append($("<td>" + rowData.lastDate + " <br>දු:ක &nbsp;"+ rowData.MobileNo + "</td>"));
        row.append($("<td><a href='<?php echo base_url() ?>admin/payment/view_customer/" + (rowData.CusCode) +"' >"+ rowData.CusName+ " " + rowData.RespectSign +" </a> </td>"));
        row.append($("<td class=''>" + rowData.RepName + "</td>"));
        row.append($("<td class=''>" + rowData.name + "</td>"));
        row.append($("<td class='onlyloan' align='right'>" + accounting.formatMoney(rowData.GrossAmount) + "</td>"));
        row.append($("<td class='totalamount' align='right'>" + accounting.formatMoney(rowData.FinalAmount) + "</td>"));
        row.append($("<td class='netamount' align='right'>" + parseFloat(rowData.FinalAmount/rowData.InstallAmount).toFixed(0) + "</td>"));
        row.append($("<td class='needcoll' align='right'>" + accounting.formatMoney(rowData.InstallAmount) + "</td>"));

        if (payDtlObjOverToday && payDtlObjOverToday.todayPay != 0) {
            row.append($("<td class='totdaycoll' align='right'>" + accounting.formatMoney(payDtlObjOverToday.todayPay) + "</td>"));
        } else {
            row.append($("<td class='totdaycoll' align='right'>" + accounting.formatMoney(0) + "</td>"));
        }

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