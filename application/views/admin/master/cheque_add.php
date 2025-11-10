<form id="addExtraChargesform">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-power-off myclose"></i></button>
        <h4>Add Cheque</h4>
    </div>
    <div class="modal-body">
        <div class="row">
            <div class="col-md-12">
                <label for="productCode" class="control-label">Bank<span class="required">*</span></label>
                <select name="bank" id="bank" class="form-control">
                    <option value="0">--Select a Bank--</option>
                    <?php foreach ($banks as $bank) { ?>
                        <option value="<?php echo $bank->BankCode; ?>"><?php echo $bank->BankName; ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label for="productCode" class="control-label">Cheque No<span class="required">*</span></label>
                    <input type="text" class="form-control" required="required"  name="chequeNo" id="chequeNo">
                </div>
            </div>
           
            <div class="col-md-12">
                <div class="form-group">
                    <label for="productCode" class="control-label">Amount<span class="required">*</span></label>
                    <input type="text" class="form-control" required="required"  name="amount" id="amount">
                </div>
            </div>

        </div>
    </div>
    <div class="modal-footer">
        <span id="errProduct1" class="pull-left"></span>
        <button class="btn btn-success btn-flat" id="savepro" type="submit">Save</button>
    </div>
</form>
<script>
    $('.prd_icheck').iCheck({
        checkboxClass: 'icheckbox_square-blue',
        radioClass: 'iradio_square-blue',
        increaseArea: '50%'
    });

    $('#addExtraChargesform').submit(function(e) {
        $('#savepro').attr('disabled', true);
        e.preventDefault();
        $.ajax({
            url: "<?php echo base_url('admin/master/addCheque/') ?>",
            type: "POST",
            data: $(this).serializeArray(),
            success: function(data) {
                var newdata = JSON.parse(data);
                var fb = newdata.fb;

                if (fb) {
                    $('#savepro').attr('disabled', false);
                    $("#amount").val('');
                    $("#bank").val('');
                    $("#chequeNo").val('');
                } else {
                    $("#lastProduct").html('');
                    $('#savepro').attr('disabled', false);
                }
            }
        });
    });

</script>