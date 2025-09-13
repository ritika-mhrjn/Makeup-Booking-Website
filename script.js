
//=======================Home==========================
var swiper = new Swiper(".home-swiper", {
    spaceBetween: 30,
    centeredSlides: true,
    autoplay: {
      delay: 2500,
      disableOnInteraction: false,
    },
    
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    }
  });

//=======================Shop==========================

var swiper = new Swiper(".shop-swiper", {
  slidesPerView: 4, // Display 4 slides at a time
  slidesPerGroup: 4, // Move 4 slides at once
  spaceBetween: 20, // Space between slides
  autoplay: {
    delay: 2500, // Automatic slide delay
    disableOnInteraction: false,
  },
  pagination: {
    el: ".swiper-pagination", // Pagination element
    clickable: true,
  },
  navigation: {
    nextEl: ".swiper-button-next", // Next button
    prevEl: ".swiper-button-prev", // Previous button
  },
  breakpoints: {
    640: {
      slidesPerView: 2,
      slidesPerGroup: 2,
      spaceBetween: 20,
    },
    924: {
      slidesPerView: 3,
      slidesPerGroup: 3,
      spaceBetween: 30,
    },
    1200: {
      slidesPerView: 4,
      slidesPerGroup: 4,
      spaceBetween: 40,
    },
  },
});

  


  //=======================Testimonial==========================
var swiper = new Swiper(".testimonial-swiper", {
  spaceBetween: 30,
  centeredSlides: true,
  autoplay: {
    delay: 2500,
    disableOnInteraction: false,
  },

  
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
  pagination: {
    e1:".swiper-pagination",
    clickable: true,
  },
});
//=======================MyList==========================

const menuBtn = document.querySelector(".lnr-menu");
const navList = document.querySelector(".navlist");

menuBtn.onclick = function(){
  menuBtn.classList.toggle("lnr-chevron-up");
  navList.classList.toggle("active");
}
//=======================Scroll Reveal==========================
const sr= ScrollReveal({
  distance : '60px',
  duration: 2500,
  delay: 400,
  reset: false,
})
sr.reveal('.home-container .left' , {delay: 200, origin: 'left'});
sr.reveal('.about-container .left' , {delay: 200, origin: 'left'});
sr.reveal('.services-container .right' , {delay: 200, origin: 'top'});
sr.reveal('.expert-container ' , {delay: 200, origin: 'top'});
sr.reveal('.blog-container' , {delay: 200, origin: 'left'});
sr.reveal('.contact-container .left' , {delay: 200, origin: 'bottom'});
sr.reveal('.contact-container .right' , {delay: 200, origin: 'top'});
sr.reveal('.footer-container ' , {delay: 200, origin: 'top'});