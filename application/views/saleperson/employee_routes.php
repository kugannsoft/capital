<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<style>
    .dropdown-menu label {
    display: block;
    margin: 5px 0;
    }

    .dropdown-menu input[type="checkbox"] {
        margin-right: 10px;
    }
</style>
<div class="content-wrapper">
    <section class="content-header">
        <?php echo $pagetitle; ?>
        <?php echo $breadcrumb; ?>
    </section>
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-success">
                <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success">
                        <?php echo $this->session->flashdata('success'); ?>
                    </div>
                <?php endif; ?>

                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger">
                        <?php echo $this->session->flashdata('error'); ?>
                    </div>
                <?php endif; ?>
                    <div class="box-header">
                        <form id="saveForm" action="<?php echo base_url('admin/sales/saveemployeeroutes'); ?>" method="POST">
                            
                            <div class="row">
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="customer_type" class="control-label">Salespersons<span class="required">*</span></label>
                                            <select class="form-control" name="salesperson" id="salesperson">
                                                <option value="0">-Select-</option>
                                                <?php foreach ($emp AS $t) { ?>
                                                    <option value="<?php echo $t->RepID ?>"><?php echo $t->RepName ?></option>
                                                <?php } ?>
                                            </select>
                                        
                                    </div>
                                </div>

                                <div class="col-lg-3">
                                    
                                    <div class="form-group">
                                        <label for="code" class="col-sm-5 control-label">Code <span class="required">*</span></label>
                                        <input type="text" class="form-control" required="required"  name="code" id="code" placeholder="" maxlength="4" pattern="\d{1,4}" title="Please enter up to 4 digits only."oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 4);"/>

                                    </div> 
                                </div>

                                <div class="col-lg-3">
                                    
                                    <div class="form-group">
                                        <label for="invDate" class="col-sm-5 control-label">Date & time <span class="required">*</span></label>
                                        <input type="date" class="form-control" required="required"  name="invDate" id="invDate" placeholder="">
                                    </div> 
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="category" class="control-label">Routes<span class="required">*</span></label>
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" id="dropdownMenu" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                Select Routes
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu" aria-labelledby="dropdownMenu" style="padding: 10px; max-height: 200px; overflow-y: auto;">
                                                <?php foreach ($root as $t) { ?>
                                                    <li style="list-style: none;">
                                                        <label>
                                                            <input type="checkbox" name="category[]" value="<?php echo $t->id; ?>">
                                                            <?php echo $t->name; ?>
                                                        </label>
                                                    </li>
                                                <?php } ?>
                                            </ul>
                                        </div>
                                    </div>

                                </div>
                            
                            </div>
                            <button type="submit" class="btn btn-flat btn-info pull-right">Save</button>

                            <button class="btn btn-danger pull-right" id='pay' style="margin-right: 20px;">Cancel </button>
                        </form>
                    </div>
                   

                    
                </div>
                
            </div>
        </div>

        <div class="box-body">
                        <h3>Saved Employee Routes</h3>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Salesperson</th>
                                    <th>Code</th>
                                    <th>Date</th>
                                    <th>Routes</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($employee_routes as $route): ?>
                                    <tr>
                                        <td><?php echo $route->RepName; ?></td>
                                        <td><?php echo $route->code; ?></td>
                                        <td><?php echo date('Y-m-d', strtotime($route->inv_date)); ?></td>
                                        <td><?php 
                                         $routes = json_decode($route->routes);
                                         if (!empty($routes)) {
                                            $route_names = [];
                                        }
                                        foreach ($routes as $route_id) {
                                            $route_name = array_filter($root, function($r) use ($route_id) {
                                                
                                                return $r->id == $route_id;
                                            });
                                            $route_names[] = current($route_name)->name;
                                        }
                                        echo implode(', ', $route_names);
                                         ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
    </section>
</div>
<script>
    document.addEventListener('click', function (e) {
        const dropdown = document.querySelector('.dropdown');
        if (!dropdown.contains(e.target)) {
            dropdown.classList.remove('open');
        }
    });

    document.querySelector('.dropdown-toggle').addEventListener('click', function (e) {
        e.stopPropagation();
        this.parentElement.classList.toggle('open');
    });

</script>


