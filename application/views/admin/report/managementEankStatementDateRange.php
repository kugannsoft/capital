<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>

<div class="content-wrapper">
    <section class="content-header">
        <?php echo $pagetitle; ?>
        <?php echo $breadcrumb; ?>
    </section>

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
                                <div class="col-lg-3">
                                    <div id="reportrange" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 100%">
                                        <i class="fa fa-calendar"></i>&nbsp;
                                        <span></span>
                                        <i class="fa fa-caret-down"></i>
                                    </div>
                                </div>

                                <div class="col-md-1">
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
                    <div class="box-body table-responsive">
                        <table id="saletable" class="table table-bordered">
                            <thead>
                            <tr>
                                <td style="text-align: center"> Date</td>
                                
                                <td style="text-align: center">Receipts (obtained from bank)</td>
                                <td style="text-align: center">Payment for loans</td>
                                <td style="text-align: center">Other Payments</td>
                            </tr>
                            </thead>
                            <tbody>
                            </tbody>
                            <tfoot style="font-size: 15px; display: table-row-group">
                            <tr>
                                <th  style="text-align: right;">Total Amount</th>
                                <th id="totalaincome" style="text-align: right;color: #00aaf1;"></th>
                                <th id="totala" style="text-align: right;color: #00aaf1;"></th>
                                <th id="paidtotalexp" style="text-align: right;color: #00aaf1;"></th>
                            </tr>
                            <tr>
                                <th  style="text-align: right;">The remaining amount</th>
                                <th colspan="3" id="balanceAmount" style="text-align: right;color: #00aaf1;"></th>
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
    var needToCloseAmount = 0;
    var needToCloseCount = 0;
    var newTotalDue = 0;
    var todayCollection = 0;
    $('#filterform').submit(function (e) {
        e.preventDefault();
        const startDate = $('#startdate').val();
        const endDate = $('#enddate').val();

        $.ajax({
            type: 'POST',
            url: "getManagementEankStatementDateRange",
            data: $(this).serialize(),
            success: function (data) {
                var result = JSON.parse(data);
                $('#saletable tbody').empty();
                drawTable(result,startDate,endDate);


                $('#totalaincome').html(accounting.formatMoney(sumcolumn('paidtotalIncome')));
                $('#totala').html(accounting.formatMoney(sumcolumn('paidtotal')));
                $('#paidtotalexp').html(accounting.formatMoney(sumcolumn('paidtotalexp')));
                $('#balanceAmount').html(accounting.formatMoney(sumcolumn('paidtotalIncome') - (sumcolumn('paidtotal') + sumcolumn('paidtotalexp')) ));

                $("#showReport").attr('disabled',true);
            }
        })
    });

 function enumerateDaysBetweenDates(startDate, endDate) {
        var dates = [];

        var currDate = moment(startDate).startOf('day');
        var lastDate = moment(endDate).add(1, 'days').endOf('day');
     console.log(currDate,lastDate);
        while(currDate.add(1, 'days').diff(lastDate) < 0) {
            var currentDate = currDate.clone();
            dates.push(currentDate.subtract(1, 'days').toDate());
        }

        return dates;
    }

    function drawTable(data,startDate,endDate) {

        var dateRange =  enumerateDaysBetweenDates(startDate,endDate);
        console.log(startDate,endDate,dateRange);

        console.log(data);
        for (var i = 0; i < dateRange.length; i++) {
            var Date = dateRange[i];

            var loanTotal = data.invHead.find(function (invData) {

                return moment(invData.InvDate).isSame(Date);
            });

            var Expences = data.invExp.find(function (invExpData) {

                return moment(invExpData.FlotDate).isSame(Date);

            });
            var Erning = data.invErn.find(function (invErnData) {

                return moment(invErnData.FlotDate).isSame(Date);
            });


            console.log('loanTotal',Date,Expences);



            drawRow({
                total:loanTotal?.total || 0,
                Expen:Expences?.Exp || 0,
                Ern:Erning?.Ern || 0,
                PayDate:moment(Date).format('YYYY/MM/DD')
            });
        }
    }
    function drawRow(rowData) {

        var TodayDate = new Date().toISOString().slice(0, 10);
        var row = $("<tr>");
        $("#saletable").append(row);
        row.append($("<td class=''>" + rowData.PayDate + "</td>"));
        row.append($("<td class='paidtotalIncome' align='right'>" + accounting.formatMoney(rowData.Ern) + "</td>"));
        row.append($("<td class='paidtotal' align='right'>" + accounting.formatMoney(rowData.total) + "</td>"));
        row.append($("<td class='paidtotalexp' align='right'>" + accounting.formatMoney(rowData.Expen) + "</td>"));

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