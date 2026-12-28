<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php if(!empty($this->session->flashdata('danger'))) { ?>
    <div class="alert alert-danger" role="alert">
        <?php echo $this->session->flashdata('danger'); ?>
        <button type="button" class="lr-alert-close" aria-label="Dismiss"></button>
    </div>
<?php } ?>

<?php if(!empty($this->session->flashdata('success'))) { ?>
    <div class="alert alert-success" role="alert">
        <?php echo $this->session->flashdata('success'); ?>
        <button type="button" class="lr-alert-close" aria-label="Dismiss"></button>
    </div>
<?php } ?>