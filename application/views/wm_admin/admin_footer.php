 <!-- /.content-wrapper -->
  <footer class="main-footer">
   Copyright &copy; 2018 Web Mingo <a href="#"></a>. All Rights Reserved.
  </footer>
</div>
<!-- ./wrapper --> 
    <!-- jQuery 3 -->
    <script src="<?php echo base_url(); ?>assets/vendor_components/jquery/dist/jquery.js"></script>
    
    <!-- jQuery UI 1.11.4 -->
    <script src="<?php echo base_url(); ?>assets/vendor_components/jquery-ui/jquery-ui.js"></script>
    
    <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
    <script>
      $.widget.bridge('uibutton', $.ui.button);
    </script>
    
    <!-- popper -->
    <script src="<?php echo base_url(); ?>assets/vendor_components/popper/dist/popper.min.js"></script>
    
    <!-- Bootstrap 4.0-->
    <script src="<?php echo base_url(); ?>assets/vendor_components/bootstrap/dist/js/bootstrap.js"></script> 
    
    <!-- DataTables -->
    <script src="<?php echo base_url(); ?>assets/vendor_components/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/vendor_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
    <!-- Sparkline -->
    <script src="<?php echo base_url(); ?>assets/vendor_components/jquery-sparkline/dist/jquery.sparkline.js"></script>

    
    <!-- daterangepicker -->
    <script src="<?php echo base_url(); ?>assets/vendor_components/moment/min/moment.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/vendor_components/bootstrap-daterangepicker/daterangepicker.js"></script>
    
    <!-- datepicker -->
    <script src="<?php echo base_url(); ?>assets/vendor_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.js"></script>
    
    <!-- Bootstrap WYSIHTML5 -->
    <script src="<?php echo base_url(); ?>assets/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js"></script>
    
    <!-- Slimscroll -->
    <script src="<?php echo base_url(); ?>assets/vendor_components/jquery-slimscroll/jquery.slimscroll.js"></script>
    <!-- This is data table -->
    <script src="<?php echo base_url(); ?>assets/vendor_plugins/DataTables-1.10.15/media/js/jquery.dataTables.min.js"></script>
    <!-- FastClick -->
    <script src="<?php echo base_url(); ?>assets/vendor_components/fastclick/lib/fastclick.js"></script>
    <!-- start - This is for export functionality only -->
    <script src="<?php echo base_url(); ?>assets/vendor_plugins/DataTables-1.10.15/extensions/Buttons/js/dataTables.buttons.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/vendor_plugins/DataTables-1.10.15/extensions/Buttons/js/buttons.flash.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/vendor_plugins/DataTables-1.10.15/ex-js/jszip.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/vendor_plugins/DataTables-1.10.15/ex-js/pdfmake.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/vendor_plugins/DataTables-1.10.15/ex-js/vfs_fonts.js"></script>
    <script src="<?php echo base_url(); ?>assets/vendor_plugins/DataTables-1.10.15/extensions/Buttons/js/buttons.html5.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/vendor_plugins/DataTables-1.10.15/extensions/Buttons/js/buttons.print.min.js"></script>
    <!-- end - This is for export functionality only -->
    <!-- for Data Table -->
    <script src="<?php echo base_url(); ?>assets/js/pages/data-table.js"></script>
    <!--  App -->
    <script src="<?php echo base_url(); ?>assets/js/template.js"></script>

    <script src="<?php echo base_url(); ?>assets/js/pages/dashboard.js"></script>

    <script src="<?php echo base_url(); ?>assets/js/demo.js"></script>
    <!-- Form validator JavaScript -->
    <script src="<?php echo base_url(); ?>assets/js/pages/validation.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/custom.js"></script>
    <script>
    ! function(window, document, $) {
        "use strict";
        $("input,select,textarea").not("[type=submit]").jqBootstrapValidation(), $(".skin-square input").iCheck({
            checkboxClass: "icheckbox_square-green",
            radioClass: "iradio_square-green"
        }), $(".touchspin").TouchSpin(), $(".switchBootstrap").bootstrapSwitch();
    }(window, document, jQuery);
    </script>

</body>

</html>
