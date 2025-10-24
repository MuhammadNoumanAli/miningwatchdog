<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<div class="row justify-content-center">
    <div class="col-md-12">
        <form class="attr-spec-frm--js">
            <div class="specifications-form"></div>
            <div class="specifications-list"></div>
            <input type="hidden" name="selProdId" value="<?php echo $selProdId; ?>">
        </form>
    </div>
</div>

<script type="text/javascript">
    selProdSpecForm()
    selProdSpecifications()
</script>
<style>
    .toggle-other-lang-data {
        cursor: pointer;
        width: auto;
        display: inline;
    }
</style>