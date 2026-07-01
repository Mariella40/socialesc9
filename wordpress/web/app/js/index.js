

const shareToggle = document.getElementById("shareToggle");
const rrssMenu = document.getElementById("rrssMenu");

document.addEventListener("DOMContentLoaded", () => {
  fetch("assets/svg/iconos-rss.svg")
    .then(res => res.text())
    .then(svg => {
      document.getElementById("svg-container").innerHTML = svg;
    })
    .catch(err => console.error("Error al cargar iconos SVG:", err));
});



shareToggle.addEventListener("click", () => {
  rrssMenu.classList.toggle("show");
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

// Forzar control manual
document.querySelector('.swiper-button-next').addEventListener('click', () => {
  swiper.autoplay.stop();
  swiper.slideNext();
  swiper.autoplay.start();
});

document.querySelector('.swiper-button-prev').addEventListener('click', () => {
  swiper.autoplay.stop();
  swiper.slidePrev();
  swiper.autoplay.start();
});

  window.addEventListener('DOMContentLoaded', function () {
    googletag.cmd.push(function () {
      googletag.pubads().addEventListener('slotRenderEnded', function(event) {

        const id_banner = event.slot.getSlotElementId();

        if (id_banner !== "ad_sticky_footer" && id_banner !== "ITT_Desktop_BBCL" && id_banner !== "ITT_Mobile_BBCL" && id_banner !== "scroll_mobile") 
        {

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