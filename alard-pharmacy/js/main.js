$(".testimonials_01").owlCarousel({
    autoplay: true,
    autoplayTimeout: 2000,
    smartSpeed: 1000,
    margin: 0,
    loop: true,
    center: 0,
    dots: true,
    nav: true,
    navText: ['<i class="bi bi-chevron-left"></i>', '<i class="bi bi-chevron-right"></i>'],
    responsive: {
        0: {
            items: 1
        },
        768: {
            items: 2
        },
        991: {
            items: 4
        }
    }
});
$(".placement_01").owlCarousel({
    autoplay: true,
    autoplayTimeout: 2000,
    smartSpeed: 1000,
    margin: 0,
    loop: true,
    center: 0,
    dots: true,
    nav: true,
    navText: ['<i class="bi bi-chevron-left"></i>', '<i class="bi bi-chevron-right"></i>'],
    responsive: {
        0: {
            items: 2
        },
        480: {
            items: 3
        },
        575: {
            items: 4
        },
        700: {
            items: 5
        },
        1150: {
            items: 6
        }
    }
});

$(".gallery_01").owlCarousel({
    autoplay: true,
    autoplayTimeout: 2000,
    smartSpeed: 1000,
    margin: 0,
    loop: true,
    center: true,
    dots: true,
    nav: true,
    navText: ['<i class="bi bi-chevron-left"></i>', '<i class="bi bi-chevron-right"></i>'],
    responsive: {
        0: {
            items: 1
        },
        768: {
            items: 2
        },
        991: {
            items: 3
        }
    }
});

$(".faculty_01").owlCarousel({
    autoplay: true,
    autoplayTimeout: 2000,
    smartSpeed: 1000,
    margin: 0,
    loop: true,
    center: 0,
    dots: true,
    nav: true,
    navText: ['<i class="bi bi-chevron-left"></i>', '<i class="bi bi-chevron-right"></i>'],
    responsive: {
        0: {
            items: 1
        },
        625: {
            items: 2
        },
        850: {
            items: 3
        },
        1100: {
            items: 4
        },
        1350: {
            items: 5
        }
    }
});

// Get the button
const backToTopButton = document.getElementById('backToTop');

// Show the button when scrolling down
window.onscroll = function() {
  if (document.body.scrollTop > 100 || document.documentElement.scrollTop > 100) {
    backToTopButton.style.display = 'block';
  } else {
    backToTopButton.style.display = 'none';
  }
};

// Scroll smoothly to the top when the button is clicked
backToTopButton.addEventListener('click', function() {
  window.scrollTo({
    top: 0,
    behavior: 'smooth'
  });
});
