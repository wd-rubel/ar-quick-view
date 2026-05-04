(function($) {
    window.ARQVWWAdmin = {
        init: function() {
            ARQVWWAdmin.pluginOptions();
        },
        inputScripts: function() {
            $(function() {
                $('input[type="wpcolor"]').wpColorPicker({
                    change: function () { 
                        ARQVWWAdmin.enableSaveButton();
                    }
                });
            });
        },
        pluginOptions: function (that) {
            // Click function
            $('.arqvww-settings-tabs  #tabs-nav li').click(function(){
                $('.arqvww-settings-tabs  #tabs-nav li').removeClass('active');
                $(this).addClass('active');
                $('.arqvww-settings-tabs  .tab-content').hide();
                var activeTab = $(this).find('a').attr('href');
                $(activeTab).fadeIn();
                return false;
            });
            $('input.wp-color-picker').wpColorPicker();
            $('input[type="checkbox"]').on('change', function() {
                const isChecked = $(this).is(':checked'); // Check if checkbox is checked
                const value = isChecked ? 'yes' : 'no';  // Set value based on checked state
                $(this).attr('value', value);
            });
        },
        
    };

    ARQVWWAdmin.init();
})(jQuery);





  
 

  


  