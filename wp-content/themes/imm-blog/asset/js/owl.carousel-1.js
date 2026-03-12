$(document).ready(function () {
// home slider
$("#carouselExampleIndicators").carousel({
  autoplay: true,
});

// client slider
$('.carousel-main').owlCarousel({
    items: 6,
    loop: true,
    autoplay: true,
    autoplayTimeout: 2000,
    margin: 0,
    nav: true,
    dots: false,
    navText: ['<img src="images/prev-arrow.png">','<img src="images/next-arrow.png">'],
      responsive: {
    0: {
      items: 1
    },

    600: {
      items: 3
    },

    1024: {
      items: 4
    },

    1366: {
      items: 6
    }
  }
})

$('.owl-client-says1').owlCarousel({
    loop:true,
    margin:20,
    autoplay: true,
    autoplayTimeout: 4000,
    dots: false,
    smartSpeed: 700,
    autoplayHoverPause: true,
    navText: ['<img src="images/down-arrow-1.png">','<img src="images/down-arrow-2.png">'],
    nav:true,
    responsive:{
        0:{
            items:1
        },
        600:{
            items:2
        },
        1000:{
            items:2
        }
    }
})

$('.owl-client-says2').owlCarousel({
    loop:true,
    margin:20,
    autoplay: true,
    autoplayTimeout: 4000,
    dots: false,
    smartSpeed: 700,
    autoplayHoverPause: true,
    navText: ['<img src="images/prev-arrow.png">','<img src="images/next-arrow.png">'],
    nav:true,
    responsive:{
        0:{
            items:1
        },
        600:{
            items:2
        },
        1000:{
            items:4
        }
    }
})


$('.owl-client-says').owlCarousel({
    loop:true,
    margin:20,
    autoplay: true,
    autoplayTimeout: 4000,
    dots: false,
    smartSpeed: 700,
    autoplayHoverPause: true,
    navText: ['<img src="images/prev-arrow.png">','<img src="images/next-arrow.png">'],
    nav:true,
    responsive:{
        0:{
            items:1
        },
        600:{
            items:2
        },
        1000:{
            items:3
        }
    }
})



// Gallery Slider
$(function(){
var owl = $('.owl-carousel');
owl.owlCarousel({
  autoplay:false,
  items:3,
  loop: true,
  nav: true,
  dots: false,
  navText: ['<img src="images/prv.png">','<img src="images/next-light.png">'],
  onInitialized  : counter, //When the plugin has initialized.
  onTranslated : counter, //When the translation of the stage has finished.
    responsiveClass: true,
    responsive: {
        0:{
          items: 1
        },
        480:{
          items: 1
        },
        769:{
          items: 3
        }
    }
});

function counter(event) {
   var element   = event.target;         // DOM element, in this example .owl-carousel
    var items     = event.item.count;     // Number of items
    var item      = event.item.index + 1;     // Position of the current item
  
  // it loop is true then reset counter from 1
  if(item > items) {
    item = item - items
  }
  $('#counter').html("<div class='title text-white'><h2 class='font-weight-bold'> 0"+item+"<span>/"+"0"+items+"</span></h2></div>")
}
});


// ---------------hdhmr-board-slider script start----------------------
// hdhmr-board-slider...

var sync1 = $(".slider");
var sync2 = $(".navigation-thumbs");

var thumbnailItemClass = '.owl-item';

var slides = sync1.owlCarousel({
    video:false,
  startPosition: 0,
  items:1,
  loop:false,
  margin:0,
  autoplay:false,
  autoplayTimeout:6000,
  autoplayHoverPause:false,
  nav: false,
  dots: false
}).on('changed.owl.carousel', syncPosition);

function syncPosition(el) {
  $owl_slider = $(this).data('owl.carousel');
  var loop = $owl_slider.options.loop;

  if(loop){
    var count = el.item.count-1;
    var current = Math.round(el.item.index - (el.item.count/2) - .5);
    if(current < 0) {
        current = count;
    }
    if(current > count) {
        current = 0;
    }
  }else{
    var current = el.item.index;
  }

  var owl_thumbnail = sync2.data('owl.carousel');
  var itemClass = "." + owl_thumbnail.options.itemClass;


  var thumbnailCurrentItem = sync2
  .find(itemClass)
  .removeClass("synced")
  .eq(current);

  thumbnailCurrentItem.addClass('synced');

  if (!thumbnailCurrentItem.hasClass('active')) {
    var duration = 300;
    sync2.trigger('to.owl.carousel',[current, duration, true]);
  }   
}
var thumbs = sync2.owlCarousel({
  startPosition: 0,
  items:5,
  loop:false,
  margin:20,
  autoplay:false,
  nav: true,
  dots: false,
  navText:['<img src="images/prev.png">', '<img src="images/next.png">'],
  onInitialized: function (e) {
    var thumbnailCurrentItem =  $(e.target).find(thumbnailItemClass).eq(this._current);
    thumbnailCurrentItem.addClass('synced');
  },
  responsiveClass: true,
    responsive: {
        0:{
          items: 2
        },
        600:{
          items: 3
        },
        1024: {
         items: 4
        },

        1366: {
          items: 5
        }
    }
})
.on('click', thumbnailItemClass, function(e) {
    e.preventDefault();
    var duration = 300;
    var itemIndex =  $(e.target).parents(thumbnailItemClass).index();
    sync1.trigger('to.owl.carousel',[itemIndex, duration, true]);
})

// -----hdhmr-board-slider script end-----


})
