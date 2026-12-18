<div class="container container-padding-footer"> 
  <!-- WRAPPER - FOOTER HEIGHT // START -->
  <div class="container container-padding-header container-padding-footer">   
    <!-- CONTENT // START -->
    <div class="container container-padding-tb-6 container-padding-lr-5 responsive-content">
      <div class="container margin-top-30 clearfix responsive-filter" style="background-color:#FFFFFF; padding:26px;">

		<? if($this->session->flashdata('type') == 'success' && $this->session->flashdata('notification') != ''){?>
        <div class="marB20">
            <div style="padding:5px; font-weight:400; color:#093;">
                <?= $this->session->flashdata('notification'); ?><br/><br/>
                Click <a href='<?=base_url()?>'><span style="color:blue;text-decoration: underline;">here</span></a> to continue.
            </div>
        </div>
        <? }else if($this->session->flashdata('type') == 'error' && $this->session->flashdata('notification') != ''){ ?>
        <div class="marB20">
            <div style="padding:5px; font-weight:400; color:red;">
                <?= $this->session->flashdata('notification'); ?><br/><br/>
                Click <a href='<?=base_url()?>'><span style="color:blue;text-decoration: underline;">here</span></a> to continue.
            </div>            
        </div>
        <? } ?>

</div>
</div>
</div>
</div>
