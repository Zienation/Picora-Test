// var swiper = new Swiper(".mySwiper", {
//   effect: "coverflow",
//   grabCursor: true,
//   centeredSlides: false,
//   slidesPerView: 3,
//   loop: false, // disable infinite loop so slider has hard ends (mentok)
//   slidesPerView: "auto",
//   freeMode: false, // disable free flicking so slides snap into place
//   slideToClickedSlide: true, // click a slide to snap to it
//   spaceBetween: 16,
//   resistance: true,
//   resistanceRatio: 0.85,
//   // enable mouse wheel so users can scroll the slider without clicking/holding
//   mousewheel: {
//     forceToAxis: true,
//     releaseOnEdges: true,
//   },
//   // allow keyboard navigation
//   keyboard: {
//     enabled: true,
//     onlyInViewport: true,
//   },
//   coverflowEffect: {
//     rotate: 0,
//     stretch: 0,
//     depth: 150,
//     modifier: 3,
//     slideShadows: false,
//   },
//   breakpoints: {
//     640: {
//       slidesPerView: 2
//     },
//     1024: {
//       slidesPerView: 3
//     }
//   }
// });

// Swiper init
var swiper = new Swiper(".mySwiper", {
  loop: true,
  pagination: {
    el: ".swiper-pagination",
    clickable: true,
  },
  autoplay: {
    delay: 3000,
    disableOnInteraction: false,
  },
  effect: "slide", // efek simpel
  speed: 700,
});

