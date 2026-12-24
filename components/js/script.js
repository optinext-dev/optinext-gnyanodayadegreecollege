// banner sliderr js start
let schoolHeroSliderCurrentIndexUnique4455 = 0;

const schoolHeroSliderTrackElementUnique4455 = document.getElementById(
  "schoolHeroSliderTrackWrapperUltraUnique54321",
);

const schoolHeroAllSlidesCollectionUnique4455 = document.querySelectorAll(
  ".schoolHeroSingleSlideItemMegaUnique11223",
);

const schoolHeroTotalSlidesCountUnique4455 =
  schoolHeroAllSlidesCollectionUnique4455.length;

const schoolHeroDotsContainerUnique4455 = document.getElementById(
  "schoolHeroPaginationDotsContainerUnique99887",
);

/* DOT CREATE */
schoolHeroAllSlidesCollectionUnique4455.forEach((_, index) => {
  let dotElementUnique4455 = document.createElement("span");
  if (index === 0) {
    dotElementUnique4455.classList.add("activeDotIndicatorUnique99887");
  }
  schoolHeroDotsContainerUnique4455.appendChild(dotElementUnique4455);
});

const schoolHeroDotsCollectionUnique4455 =
  schoolHeroDotsContainerUnique4455.children;

/* SHOW SLIDE */
function schoolHeroSliderUpdateViewFunctionUnique4455() {
  schoolHeroSliderTrackElementUnique4455.style.transform = `translateX(-${schoolHeroSliderCurrentIndexUnique4455 * 100}%)`;

  for (let i = 0; i < schoolHeroDotsCollectionUnique4455.length; i++) {
    schoolHeroDotsCollectionUnique4455[i].classList.remove(
      "activeDotIndicatorUnique99887",
    );
  }

  schoolHeroDotsCollectionUnique4455[
    schoolHeroSliderCurrentIndexUnique4455
  ].classList.add("activeDotIndicatorUnique99887");
}

/* NEXT */
function schoolHeroSliderNextSlideFunctionUnique1122() {
  schoolHeroSliderCurrentIndexUnique4455 =
    (schoolHeroSliderCurrentIndexUnique4455 + 1) %
    schoolHeroTotalSlidesCountUnique4455;
  schoolHeroSliderUpdateViewFunctionUnique4455();
}

/* PREV */
function schoolHeroSliderPreviousSlideFunctionUnique1122() {
  schoolHeroSliderCurrentIndexUnique4455 =
    (schoolHeroSliderCurrentIndexUnique4455 -
      1 +
      schoolHeroTotalSlidesCountUnique4455) %
    schoolHeroTotalSlidesCountUnique4455;
  schoolHeroSliderUpdateViewFunctionUnique4455();
}

/* AUTO */
setInterval(schoolHeroSliderNextSlideFunctionUnique1122, 4000);

// banner slides section end

// home abour js section start
const collegeAboutAnimatedElementsUltraPro1000 = document.querySelectorAll(
  ".collegeAboutImageContainerUltraPro993, .collegeAboutHeadingUltraPro995, .collegeAboutTextUltraPro996, .collegeAboutSingleStatBoxUltraPro998, .collegeAboutKnowMoreButtonUltraUnique556677",
);

function collegeAboutScrollAnimationUltraPro1000() {
  collegeAboutAnimatedElementsUltraPro1000.forEach((el, index) => {
    const top = el.getBoundingClientRect().top;

    if (top < window.innerHeight - 100) {
      setTimeout(() => {
        el.classList.add("collegeAboutAnimateActiveUltraPro999");
      }, index * 200);
    }
  });
}

window.addEventListener("scroll", collegeAboutScrollAnimationUltraPro1000);

// home about js section end

// arrow
document.addEventListener("DOMContentLoaded", function () {
  const scrollToTopBtn = document.getElementById("scrollToTop");

  window.addEventListener("scroll", function () {
    if (window.scrollY > 300) {
      scrollToTopBtn.classList.add("show");
    } else {
      scrollToTopBtn.classList.remove("show");
    }
  });

  scrollToTopBtn.addEventListener("click", function () {
    window.scrollTo({
      top: 0,
      behavior: "smooth",
    });
  });
});
// arrow end

// under graduate section start
document.addEventListener("DOMContentLoaded", () => {
  const cards = document.querySelectorAll(".course-card");

  const observerOptions = {
    threshold: 0.15,
    rootMargin: "0px",
  };

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        const index = Array.from(cards).indexOf(entry.target);
        setTimeout(() => {
          entry.target.classList.add("card-visible");
        }, index * 200);

        observer.unobserve(entry.target);
      }
    });
  }, observerOptions);

  cards.forEach((card) => {
    observer.observe(card);
  });
});

// unde rgraduate section end

// psotgraduate section start
document.addEventListener("DOMContentLoaded", () => {
  const pgCards = document.querySelectorAll(".pg-card");

  const observerCallback = (entries) => {
    entries.forEach((entry, index) => {
      if (entry.isIntersecting) {
        // Unique delay logic: "Pop" effect one by one
        setTimeout(() => {
          entry.target.classList.add("reveal");
        }, index * 250);

        // Stop observing once revealed
        observer.unobserve(entry.target);
      }
    });
  };

  const observer = new IntersectionObserver(observerCallback, {
    threshold: 0.2,
  });

  pgCards.forEach((card) => observer.observe(card));
});

// post graduate section end

// why choose us section start

const cards = document.querySelectorAll(".info-card");
const observer = new IntersectionObserver(
  (entries) => {
    entries.forEach((entry, index) => {
      if (entry.isIntersecting) {
        // Staggered animation logic: index % 3 makes sure
        // a row of 3 cards pops up one by one.
        setTimeout(
          () => {
            entry.target.classList.add("reveal");
          },
          (index % 3) * 150,
        );
        observer.unobserve(entry.target);
      }
    });
  },
  { threshold: 0.1 },
);

cards.forEach((card) => observer.observe(card));

// why choose us section end

// counter section start
const initiateCounting = () => {
  const counters = document.querySelectorAll(".count-value");
  const speed = 200; // Animation speed

  counters.forEach((counter) => {
    const updateCount = () => {
      const target = +counter.getAttribute("data-target");
      const count = +counter.innerText;

      // Calculation for increment
      const inc = Math.ceil(target / speed);

      if (count < target) {
        counter.innerText = count + inc > target ? target : count + inc;
        setTimeout(updateCount, 15);
      } else {
        counter.innerText = target.toLocaleString();
      }
    };
    updateCount();
  });
};

/* --- Scroll Trigger Observer --- */
const observerOptions = {
  threshold: 0.5, // 50% section dikhne par trigger hoga
};

const scrollObserver = new IntersectionObserver((entries, observer) => {
  entries.forEach((entry) => {
    if (entry.isIntersecting) {
      initiateCounting();
      observer.unobserve(entry.target); // Sirf ek baar animate hoga
    }
  });
}, observerOptions);

scrollObserver.observe(document.querySelector(".edu-stats-wrapper"));

// counter section end

// gallery section start
(function () {
  const track = document.getElementById("gdc-track-element");
  const nextBtn = document.getElementById("gdc-next-trigger");
  const prevBtn = document.getElementById("gdc-prev-trigger");
  const items = track.children;

  let currentIndex = 0;
  const intervalTime = 4000; // 4 Seconds

  function getItemsInView() {
    if (window.innerWidth <= 640) return 1;
    if (window.innerWidth <= 1024) return 2;
    return 3;
  }

  function moveSlider() {
    const inView = getItemsInView();
    const maxIndex = items.length - inView;

    if (currentIndex > maxIndex) currentIndex = 0;
    if (currentIndex < 0) currentIndex = maxIndex;

    // Calculate exact width including gap (20px)
    const itemWidth = items[0].offsetWidth + 20;
    track.style.transform = `translateX(-${currentIndex * itemWidth}px)`;
  }

  // Controls
  nextBtn.addEventListener("click", () => {
    currentIndex++;
    moveSlider();
    resetTimer();
  });

  prevBtn.addEventListener("click", () => {
    currentIndex--;
    moveSlider();
    resetTimer();
  });

  // Auto Slide Logic
  let autoSlide = setInterval(() => {
    currentIndex++;
    moveSlider();
  }, intervalTime);

  function resetTimer() {
    clearInterval(autoSlide);
    autoSlide = setInterval(() => {
      currentIndex++;
      moveSlider();
    }, intervalTime);
  }

  // Resize adjustment
  window.addEventListener("resize", moveSlider);
})();

// gallery section end
