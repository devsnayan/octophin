// window.onscroll = function() {myFunction()};

// function myFunction() {
//   var winScroll = document.body.scrollTop || document.documentElement.scrollTop;
//   var height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
//   var scrolled = (winScroll / height) * 100;
//   document.getElementById("myBar").style.width = scrolled + "%";
// }


$('#cont2').ScrollSubMenu({

    // jQuery Object | string
    menuTarget : null,
  
    // String [top|middle|bottom] | Number
    lineActive : 'middle',
  
    // String [top|middle|bottom] | Number
    deltaSectionEnd: 'middle',
  
    // default CSS classes & attributes
    subSelector: 'ssm-section',
    // number
    animWhileDelay: 100,
    animWhileEnd: 1000,
  
    // callback events
    animExitFn: null,
    animEnterFn: null,
    animWhileFn: null,
    clickHandlerFn: null,
    elementCreateCallback: null,
    scrollStepCallback: null,
    
  });


  $('.demo').ripples({

// Image Url
imageUrl: null,

resolution: 256,

// The size (in pixels) of the drop that results by clicking or moving the mouse over the canvas.
dropRadius: 20,

// Basically the amount of refraction caused by a ripple. 
// 0 means there is no refraction.
perturbance: 0.04,

// Whether mouse clicks and mouse movement triggers the effect.
interactive: true,

// The crossOrigin attribute to use for the affected image. 
crossOrigin: ''

});


// carousel js



$('.goal').owlCarousel({
  center: true,
  items:4,
  loop:true,
  margin:10,
  autoplay:true,
  responsive:{
      0:{
          items:1,
          nav:true,
      },
      767:{
          items:2,
          nav:false,
      },
      900:{
          items:4,
          nav:false,
      }
  }
});

// popup plugin

$(document).ready(function() {
    $('.parent-container').magnificPopup({
      delegate: 'a',
      type: 'image',
      tLoading: 'Loading image #%curr%...',
      mainClass: 'mfp-img-mobile',
      gallery: {
        enabled: true,
        navigateByImgClick: true,
        preload: [0,1] // Will preload 0 - before current, and 1 after the current image
      },
      image: {
        tError: '<a href="%url%">The image #%curr%</a> could not be loaded.',
        titleSrc: function(item) {
          return item.el.attr('title') + '<small>Sohag</small>';
        }
      }
    });
  });

// owl carosel

  $('.contens').owlCarousel({
    loop:false,
    margin:10,
    autoplay:false,
    nav:true,
    margin: 30,
    responsiveClass:true,
    responsive:{
        0:{
            items:1,
            nav:true,
        },
        600:{
            items:3,
            nav:true,
        },
        1000:{
            items:3,
            nav:true,
            loop:true,
        }
    }
});


// youtube video plugin

$('.video').magnificPopup({
  type: 'iframe',
  markup: '<div class="mfp-iframe-scaler">'+
            '<div class="mfp-close"></div>'+
            '<iframe class="mfp-iframe" frameborder="0" allowfullscreen></iframe>'+
          '</div>', 
  
  iframe: {
  patterns: {
    youtube: {
      index: 'youtube.com/', // String that detects type of video (in this case YouTube). Simply via url.indexOf(index).

      id: 'v=', // String that splits URL in a two parts, second part should be %id%
      // Or null - full URL will be returned
      // Or a function that should return %id%, for example:
      // id: function(url) { return 'parsed id'; }

      src: 'https://www.youtube.com/embed/%id%?autoplay=1' // URL that will be set as a source for iframe.
    },
  }
  
}
});

// counter up plugin

jQuery(document).ready(function($) {
  $('.counter').counterUp({
      delay: 10,
      time: 1000
  });
});

new WOW().init();



// dropdoen menu script 


$('ul.nav li.dropdown').hover(function() {
  $(this).find('.dropdown-menu').stop(true, true).delay(200).fadeIn(500);
}, function() {
  $(this).find('.dropdown-menu').stop(true, true).delay(200).fadeOut(500);
});


// toltip 

$(function () {
  $('[data-toggle="tooltip"]').tooltip()
})