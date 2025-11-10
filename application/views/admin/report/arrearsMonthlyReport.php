<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>

<div class="content-wrapper">
    <section class="content-header">
        <?php echo $pagetitle; ?>
        <?php echo $breadcrumb; ?>
    </section>
<style>
    #saletable thead th {
    position: sticky;
    top: 0;
    background: #f4f4f4;
    z-index: 1;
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
                    <div style="max-height: 700px; overflow-y: auto;">
                        <table id="saletable" class="table table-bordered" style="width: 100%; border-collapse: collapse;">
                            <thead>
                            <tr>
                                
                            </tr>
                            </thead>
                            <tbody>
                            </tbody>
                            <tfoot>
                            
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


    $('#filterform').submit(function (e) {
    e.preventDefault();

    $.ajax({
        type: 'POST',
        url: "allAccountsArrers",
        data: $(this).serialize(),
        dataType: 'json',
        success: function (response) {
            $('#saletable').empty(); 

            if (response.months && response.months.length > 0) {
                response.months.forEach(function (monthItem) {
                        let totals = {
                            TotalAmount: 0,
                            TotalPaid: 0,
                            TotalBlanceDue: 0,
                            InstallAmount: 0,
                            TotalDue: 0,
                            SettleAmount: 0,
                            BlanceDueAmt: 0
                        };
                    $('#saletable').append(`
                        <thead>
                            <tr>
                                <th colspan="2" style="background:#f4f4f4; text-align:left; font-size:16px;">
                                    ${monthItem.month}
                                </th>
                            </tr>

                            <tr>
                                <th>Paid Date</th>
                                <th>Account No</th>
                                <th>Terms</th>
                                <th>Due Terms</th>
                                <th>Total Lo.Amt</th>
                                <th>Total Paid.Amt</th>
                                <th>Blance Total Due.Amt</th>
                                <th>Ins.Amt</th>
                                <th>Due Amt</th>
                                <th>Paid Due.Amt</th>
                                <th>Term Arrers.Amt</th>
                            </tr>
                        </thead>
                        <tbody id="tbody-${monthItem.month}">
                        </tbody>
                    `);

                   
                    monthItem.data.forEach(function (item) {

                         totals.TotalAmount += parseFloat(item.TotalAmount || 0);
                        totals.TotalPaid += parseFloat(item.TotalPaid || 0);
                        totals.TotalBlanceDue += parseFloat(item.TotalBlanceDue || 0);
                        totals.InstallAmount += parseFloat(item.InstallAmount || 0);
                        totals.TotalDue += parseFloat(item.TotalDue || 0);
                        totals.SettleAmount += parseFloat(item.SettleAmount || 0);
                        totals.BlanceDueAmt += parseFloat(item.BlanceDueAmt || 0);
                        $(`#tbody-${monthItem.month}`).append(`
                            <tr>
                                <td>${item.PaymentDate}</td>
                                <td>${item.acc_no}</td>
                                <td>${item.Installments}</td>
                                <td>${item.DueTerms}</td>
                                <td>${item.TotalAmount}</td>
                                <td>${item.TotalPaid}</td>
                                <td>${item.TotalBlanceDue}</td>
                                <td>${item.InstallAmount}</td>
                                <td>${item.TotalDue}</td>
                                <td>${item.SettleAmount}</td>
                                <td>${item.BlanceDueAmt}</td>
                            </tr>
                        `);
                    });

                    $(`#tbody-${monthItem.month}`).append(`
                          <tr style="font-weight:bold; background:#e8f8e4;">
                            <td colspan="4" style="text-align:right;">Monthly Total:</td>
                            <td>${totals.TotalAmount.toFixed(2)}</td>
                            <td>${totals.TotalPaid.toFixed(2)}</td>
                            <td>${totals.TotalBlanceDue.toFixed(2)}</td>
                            <td>${totals.InstallAmount.toFixed(2)}</td>
                            <td>${totals.TotalDue.toFixed(2)}</td>
                            <td>${totals.SettleAmount.toFixed(2)}</td>
                            <td>${totals.BlanceDueAmt.toFixed(2)}</td>
                        </tr>
                        `);
                });
            } else {
                $('#saletable').append('<tr><td colspan="2">No data available.</td></tr>');
            }
        },
        error: function () {
            alert('Something went wrong while loading data.');
        }
    });
});

  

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