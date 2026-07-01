const rrssMenu = document.getElementById("rrssMenu");
const header = document.querySelector('header');
const searchToggle = document.getElementById("searchToggle");
const searchDesktop = document.getElementById("searchDesktop");
const burger = document.getElementById("burgerToggle");
const overlay = document.getElementById("menuOverlay");
const sideMenu = document.getElementById("sideMenu");
const closeMenu = document.getElementById("closeMenu");
const adTop = document.getElementById("ad_top");
const adWrapper = document.querySelector(".ad-top-wrapper");

let isHidden = false;

document.addEventListener("DOMContentLoaded", () => {
  fetch("wp-content/themes/sociales-bbcl/assets/svg/iconos-rss.svg")
    .then(res => res.text())
    .then(svg => {
      document.getElementById("svg-container").innerHTML = svg;
    })
    .catch(err => console.error("Error al cargar iconos SVG:", err));
});



const swiper = new Swiper(".eventos-swiper", {
  slidesPerView: 'auto',
  spaceBetween: 16,
  grabCursor: true,
  autoplay: {
    delay: 200,
    disableOnInteraction: false,
  },
  loop: true,
  speed: 2000,

  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
  breakpoints: {
    992: {
      slidesPerView: 'auto',
      spaceBetween: 16,

    },
    361: {
      slidesPerView: 'auto',
      spaceBetween: 16,
    },

    360: {
      slidesPerView: 2.5,
      spaceBetween: 24,
    }
  }
});


window.addEventListener("scroll", () => {

  if (window.scrollY > 150) {
    header.style.padding = "8px 16px";
  } else {
    header.style.padding = "";
  }

  // ocultar anuncio
  if (window.scrollY > 150 && !isHidden) {
    adTop.style.maxHeight = "0px";
    adTop.style.opacity = "0";
    isHidden = true;
  }

  if (window.scrollY < 50 && isHidden) {
    adTop.style.maxHeight = "124px";
    adTop.style.opacity = "1";
    isHidden = false;
  }
});


burger.addEventListener("click", () => {

  if (isHidden) {
    sideMenu.style.top = "0px";
    adWrapper.style.display = "none";
  } else {
    sideMenu.style.top = "124px";
  }

  sideMenu.classList.add("active");
  overlay.classList.add("active");


  document.body.classList.add("no-scroll");

  adWrapper.classList.add("menu-open");
  adTop.classList.add("menu-open");

  burger.innerHTML = '<i class="fas fa-times"></i>';
});


function closePanel() {
  sideMenu.classList.remove("active");
  overlay.classList.remove("active");

  document.body.classList.remove("no-scroll");


  adWrapper.classList.remove("menu-open");
  adTop.classList.remove("menu-open");

  if (isHidden) {

    adWrapper.style.display = "none";
  } else {

    adWrapper.style.display = "block";
  }

  burger.innerHTML = '<i class="fas fa-bars"></i>';
}

closeMenu.addEventListener("click", closePanel);
overlay.addEventListener("click", closePanel);



searchToggle.addEventListener('click', () => {

  if (searchDesktop.classList.contains('active')) {
    searchDesktop.classList.remove('active');
    setTimeout(() => {
      if (!searchDesktop.classList.contains('active')) {
        searchDesktop.style.display = 'none';
      }
    }, 300);

  } else {
    searchDesktop.style.display = 'block';
    searchDesktop.classList.add('active');
  }

});

window.addEventListener('DOMContentLoaded', function () {
  googletag.cmd.push(function () {
    googletag.pubads().addEventListener('slotRenderEnded', function (event) {

      const id_banner = event.slot.getSlotElementId();

      if (id_banner !== "ad_sticky_footer" && id_banner !== "ITT_Desktop_BBCL" && id_banner !== "ITT_Mobile_BBCL" && id_banner !== "scroll_mobile") {

        const bannerElement = document.getElementById(id_banner);
        if (!bannerElement) return;

        let tries = 0;
        const waitIframe = setInterval(function () {

          const iframe = bannerElement.querySelector('iframe');

          if (iframe || tries >= 20) {
            clearInterval(waitIframe);

            if (iframe) {

              const height = iframe.offsetHeight;

              const hasRealAd = height > 20;

              if (hasRealAd && !event.isEmpty) {

                if (id_banner.match(/^banner-contenido-nota/)) {
                  const pBannerElement = bannerElement.parentNode;
                  const discMessage = document.createElement('div');
                  const newContent = document.createTextNode("Publicidad");
                  discMessage.setAttribute('class', 'adMessage');
                  discMessage.classList.add('visible');
                  discMessage.style.display = "block";
                  discMessage.appendChild(newContent);
                  pBannerElement.appendChild(discMessage);

                } else {
                  const discMessage = document.createElement('div');
                  const newContent = document.createTextNode("Publicidad");
                  discMessage.setAttribute('class', 'adMessage');
                  discMessage.classList.add('visible');
                  discMessage.style.display = "block";
                  discMessage.appendChild(newContent);
                  bannerElement.appendChild(discMessage);
                }
              }

            }

          }

          tries++;
        }, 50);

      }

    });
  });
},
  false
);