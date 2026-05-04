(function($) {
    var ARQVWWPublic = {
        init: function() {
            this.enableSlider();
            $(document)
                .on('click.ARQVWWPublic', '.arqvww-quick-view-button', this.showModal)
                .on('click.ARQVWWPublic', '.arqvww-quick-view-close', this.hideModal)

        },
        ajaxLoader: function(display = true) {
            $('#arqvww-quick-view-modal .arqvww-ajax-loader').css('display', display ? 'flex' : 'none');
        },
        hideModal: function(e) {
          e.preventDefault();
          $('#arqvww-quick-view-modal').fadeOut();
        },
        
        showModal: function(e) {

          e.preventDefault();
      
          var modal = $('#arqvww-quick-view-modal'),
              modalBody = $('#arqvww-quick-view-modal .arqvww-modal-body'),
              arqvwwContent = modal.find('.arqvww-modal-body .arqvww-quick-view-content'),
           
              product_id = $(this).attr('data-product_id');
              
          $(modal).fadeIn();
          $(arqvwwContent).html('');
      
          ARQVWWPublic.ajaxLoader(true);
      
    
          // Fetch the quick view content
          $.ajax({
              url: arqvww_vars.ajaxurl,
              data: {
                action: 'arqvww_get_quick_view_contents',
                product_id: product_id,
                nonce: arqvww_vars.nonce
              },
              type: 'POST',
              success: function(response) {
                  if (response.success) {

                      arqvwwContent.html(response.data.html);

                      if($('.variations_form').length){
                        // Reinitialize WooCommerce variation handling
                        $('.variations_form').each(function () {
                            $(this).wc_variation_form();
                        });

                        // Reinitialize WooCommerce scripts for the variation form
                        $(document.body).trigger('wc_variation_form');
                        $(document.body).trigger('wc_init_gallery');
                      }
                    

                    // Enable sliders after the content is loaded
                    ARQVWWPublic.enableSlider();
    
                    // Show the modal content
                    $(modalBody).fadeIn();
    
                    ARQVWWPublic.ajaxLoader(false);
    
                    // Attach variation change handler
                    ARQVWWPublic.attachVariationChangeHandler();
                    ARQVWWPublic.resetSliderImage();

                  }
              },
          });
        },
      
        enableSlider: function () {

            thumbSlider = '';

            if($('.arqvww-thumb-slider').length){
                var thumbSlider = new Swiper('.arqvww-thumb-slider', {
                    spaceBetween: 10,
                    slidesPerView: 4,
                    watchSlidesProgress: true,
                    freeMode: true,
                    autoHeight: true,
                    navigation: {
                        nextEl: '.thumb-next',
                        prevEl: '.thumb-prev',
                    },
                    breakpoints: {
                        320: { // Mobile
                            slidesPerView: 1,
                            spaceBetween: 5
                        },
                        480: { // Small tablets
                            slidesPerView: 2,
                            spaceBetween: 6
                        },
                        768: { // Tablets
                            slidesPerView: 2,
                            spaceBetween: 8
                        },
                        1024: { // Desktops
                            slidesPerView: 4,
                            spaceBetween: 10
                        }
                    }
                });
                
            }
            
        
            var mainSlider = new Swiper('.arqvww-main-slider', {
                spaceBetween: 10,
                thumbs: {
                    swiper: thumbSlider,
                },
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
            });

            

        },
        
        updateSliderImage: function (variationImageId) { 
            $.ajax({
                url: arqvww_vars.ajaxurl,
                data: {
                    action: 'arqvww_get_variation_image_by_id',
                    variation_image_id: variationImageId,
                    nonce: arqvww_vars.nonce
                },
                type: 'POST',
                success: function (response) {
                    
                    if( response.success ){

                        $('#arqvww-quick-view-modal .arqvww-main-slider .swiper-slide-active img').attr('src', response.data.preview);
                        $('#arqvww-quick-view-modal .arqvww-thumb-slider .swiper-slide-active img').attr('src', response.data.thumb);

                    }

                }
            });
        },
        
        attachVariationChangeHandler: function() {
            const self = this;
        
            // Listen for variation changes
            $('#arqvww-quick-view-modal').on('found_variation', '.variations_form', function (event, variation) {

                if(variation){

                    variationImageId = variation.image_id;

                    ARQVWWPublic.updateSliderImage(variationImageId);
                }
                
                
            });
        
            
        },

        resetSliderImage: function (defaultPreview, defaultThumb) { 
            
            
            // Reset sliders on reset
            $('#arqvww-quick-view-modal').on('reset_data', '.variations_form', function () {
                console.log('reset');
                let defaultPreview = $('#arqvww-quick-view-modal .arqvww-main-slider').attr('data-default_image');
                let defaultThumb = $('#arqvww-quick-view-modal .arqvww-thumb-slider').attr('data-default_image');
                $('#arqvww-quick-view-modal .arqvww-main-slider .swiper-slide-active img').attr('src', defaultPreview);
                $('#arqvww-quick-view-modal .arqvww-thumb-slider .swiper-slide-active img').attr('src', defaultThumb);
            });
        }
    
    };


    ARQVWWPublic.init();
    
  
})(jQuery);





  
 

  


  